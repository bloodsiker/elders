<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Copies «Вечность» reference data (config/eternum.php) from the source
 * connection into local "eternum_*" tables.
 *
 * Every table is first built as "<table>__new"; only when all of them are
 * ready they are swapped in with a single atomic RENAME TABLE.
 */
class EternumImportCommand extends Command
{
    protected $signature = 'eternum:import
        {--only=* : Import only these source tables (for debugging)}
        {--list-tables : Print the whitelisted source tables (used by scripts/eternum-sync.sh) and exit}';

    protected $description = 'Import «Вечность» reference data from the game DB snapshot';

    private const CHUNK = 500;

    private const META_FILE = 'eternum/import.json';

    public function handle(): int
    {
        if ($this->option('list-tables')) {
            $this->line(implode(' ', array_keys(config('eternum.tables'))));

            return self::SUCCESS;
        }

        $source = DB::connection(config('eternum.source_connection'));
        $target = DB::connection();
        $prefix = config('eternum.table_prefix');

        $tables = config('eternum.tables');
        if ($only = $this->option('only')) {
            $tables = array_intersect_key($tables, array_flip($only));
        }

        $built = [];
        $counts = [];

        try {
            foreach ($tables as $sourceTable => $spec) {
                $targetTable = $prefix . $sourceTable;
                $counts[$targetTable] = $this->buildTable($source, $target, $sourceTable, $targetTable . '__new', $spec);
                $built[] = $targetTable;
                $this->line(sprintf('  %-40s %6d', $targetTable, $counts[$targetTable]));
            }
        } catch (Throwable $e) {
            foreach ($built as $table) {
                $target->statement("DROP TABLE IF EXISTS `{$table}__new`");
            }
            $this->error('Import failed, live tables were not touched: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->swap($target, $built);

        Storage::put(self::META_FILE, json_encode([
            'imported_at' => now()->toIso8601String(),
            'counts' => $counts,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // sitemaps list Eternum pages: drop cached copies so new ids show up immediately
        \Illuminate\Support\Facades\Cache::forget('sitemap:index');
        foreach (['pages', 'monsters', 'items', 'maps', 'locations', 'npcs', 'quests', 'dungeons', 'spells'] as $section) {
            \Illuminate\Support\Facades\Cache::forget('sitemap:eternum-' . $section);
        }

        $this->info('Imported ' . count($built) . ' tables.');

        return self::SUCCESS;
    }

    /** @return int number of copied rows */
    private function buildTable(Connection $source, Connection $target, string $sourceTable, string $newTable, array $spec): int
    {
        $sourceColumns = collect($source->select(
            'SELECT COLUMN_NAME AS name, COLUMN_TYPE AS type, DATA_TYPE AS data_type
               FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$sourceTable]
        ))->keyBy('name');

        if ($sourceColumns->isEmpty()) {
            throw new \RuntimeException("Source table `{$sourceTable}` does not exist");
        }

        $translate = $spec['translate'] ?? [];
        $columns = [];
        foreach ($spec['columns'] as $column) {
            if (! $sourceColumns->has($column)) {
                if ($column === 'id') {
                    throw new \RuntimeException("`{$sourceTable}`.id is missing");
                }
                $this->warn("  skip missing column {$sourceTable}.{$column}");

                continue;
            }
            $columns[] = $column;
        }

        // Column definitions: translatable → plain text, everything else keeps the source type (nullable)
        $definitions = [];
        foreach ($columns as $column) {
            if (array_key_exists($column, $translate)) {
                $type = in_array($column, ['name', 'title'], true) ? 'VARCHAR(255)' : 'TEXT';
            } else {
                $type = $sourceColumns[$column]->type;
            }
            $definitions[] = "`{$column}` {$type} " . ($column === 'id' ? 'NOT NULL' : 'NULL');
        }
        if (in_array('id', $columns, true)) {
            $definitions[] = 'PRIMARY KEY (`id`)';
        }
        foreach ($columns as $column) {
            if ($column !== 'id' && (str_ends_with($column, '_id') || in_array($column, ['north', 'south', 'east', 'west', 'up', 'down'], true))) {
                $definitions[] = "KEY `idx_{$column}` (`{$column}`)";
            }
        }

        $target->statement("DROP TABLE IF EXISTS `{$newTable}`");
        $target->statement("CREATE TABLE `{$newTable}` (" . implode(', ', $definitions) . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        // What to read from the source: selected columns + legacy fallbacks for translatable ones
        $select = $columns;
        foreach ($translate as $column => $legacy) {
            if ($legacy && $sourceColumns->has($legacy) && in_array($column, $columns, true)) {
                $select[] = $legacy;
            }
        }
        $select = array_values(array_unique($select));

        $query = $source->table($sourceTable)->select($select);
        if (! empty($spec['where'])) {
            $query->whereRaw($spec['where']);
        }

        $count = 0;
        $query->orderBy('id')->chunk(self::CHUNK, function ($rows) use ($target, $newTable, $columns, $translate, &$count) {
            $insert = [];
            foreach ($rows as $row) {
                $row = (array) $row;
                $record = [];
                foreach ($columns as $column) {
                    $record[$column] = array_key_exists($column, $translate)
                        ? $this->translated($row[$column] ?? null, $translate[$column] ? ($row[$translate[$column]] ?? null) : null)
                        : $row[$column];
                }
                $insert[] = $record;
            }
            $target->table($newTable)->insert($insert);
            $count += count($insert);
        });

        return $count;
    }

    /** {"ru": "...", "uk": "..."} → Russian text (fallback: other locale, then legacy column) */
    private function translated(?string $json, ?string $legacy): ?string
    {
        if ($json !== null && $json !== '') {
            $decoded = json_decode($json, true);
            if (is_array($decoded)) {
                foreach ([config('eternum.locale'), config('eternum.fallback_locale')] as $locale) {
                    if (! empty($decoded[$locale])) {
                        return $decoded[$locale];
                    }
                }
                $first = collect($decoded)->first(fn ($v) => is_string($v) && $v !== '');
                if ($first !== null) {
                    return $first;
                }
            } elseif (is_string($decoded)) {
                return $decoded;
            }
        }

        return $legacy !== '' ? $legacy : null;
    }

    /** Swap "<table>__new" in place of "<table>" in one atomic statement. */
    private function swap(Connection $target, array $tables): void
    {
        $existing = collect($target->select('SELECT TABLE_NAME AS name FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()'))
            ->pluck('name')->flip();

        $renames = [];
        $drops = [];
        foreach ($tables as $table) {
            if ($existing->has($table)) {
                $target->statement("DROP TABLE IF EXISTS `{$table}__old`");
                $renames[] = "`{$table}` TO `{$table}__old`";
                $drops[] = "{$table}__old";
            }
            $renames[] = "`{$table}__new` TO `{$table}`";
        }

        $target->statement('RENAME TABLE ' . implode(', ', $renames));

        foreach ($drops as $table) {
            $target->statement("DROP TABLE IF EXISTS `{$table}`");
        }
    }
}
