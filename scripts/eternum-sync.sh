#!/usr/bin/env bash
#
# Refresh «Вечность» data on the production server (run from the Elders app root, e.g. by cron):
#   1. dump the whitelisted reference tables from the game MySQL container (read-only, consistent snapshot)
#   2. load them into the staging DB (ETERNUM_DB_DATABASE, default "eternum_src") on the host MySQL
#   3. php artisan eternum:import — copies them into eternum_* tables with an atomic swap
#
# Env overrides: ETERNUM_CONTAINER (default onlinegame-prod-mysql-1), ETERNUM_GAME_DB (default game)
set -euo pipefail
cd "$(dirname "$0")/.."

CONTAINER="${ETERNUM_CONTAINER:-onlinegame-prod-mysql-1}"
GAME_DB="${ETERNUM_GAME_DB:-game}"

env_value() { # read KEY from .env (strips optional quotes)
    local v
    v=$(grep -E "^$1=" .env | tail -1 | cut -d= -f2- | tr -d '\r') || true
    v="${v%\"}"; v="${v#\"}"; v="${v%\'}"; v="${v#\'}"
    printf '%s' "$v"
}

HOST="$(env_value ETERNUM_DB_HOST)"; HOST="${HOST:-$(env_value DB_HOST)}"
PORT="$(env_value ETERNUM_DB_PORT)"; PORT="${PORT:-$(env_value DB_PORT)}"
USER="$(env_value ETERNUM_DB_USERNAME)"; USER="${USER:-$(env_value DB_USERNAME)}"
PASS="$(env_value ETERNUM_DB_PASSWORD)"; PASS="${PASS:-$(env_value DB_PASSWORD)}"
SRC_DB="$(env_value ETERNUM_DB_DATABASE)"; SRC_DB="${SRC_DB:-eternum_src}"

CNF="$(mktemp)"; chmod 600 "$CNF"
trap 'rm -f "$CNF"' EXIT
printf '[client]\nhost=%s\nport=%s\nuser=%s\npassword="%s"\ndefault-character-set=utf8mb4\n' \
    "${HOST:-127.0.0.1}" "${PORT:-3306}" "$USER" "$(printf '%s' "$PASS" | sed 's/\\/\\\\/g; s/"/\\"/g')" > "$CNF"

TABLES="$(php artisan eternum:import --list-tables --no-ansi)"

echo "[$(date '+%F %T')] dumping ${GAME_DB} from ${CONTAINER} into ${SRC_DB}…"
docker exec "$CONTAINER" sh -c "MYSQL_PWD=\"\$MYSQL_PASSWORD\" mysqldump -u\"\$MYSQL_USER\" --single-transaction --quick --no-tablespaces --skip-triggers --set-gtid-purged=OFF --default-character-set=utf8mb4 ${GAME_DB} ${TABLES}" \
    | mysql --defaults-extra-file="$CNF" "$SRC_DB"

php artisan eternum:import --no-ansi
echo "[$(date '+%F %T')] done"
