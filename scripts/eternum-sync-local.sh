#!/usr/bin/env bash
#
# Local development: pull a fresh snapshot of «Вечность» reference tables from production over SSH
# into the local Docker MySQL (database eternum_src) and run the import.
#   ETERNUM_SSH="ssh -i ~/.ssh/eternum_vps deploy@79.143.187.21" scripts/eternum-sync-local.sh
set -euo pipefail
cd "$(dirname "$0")/../.."   # project root with docker-compose.yaml

SSH_CMD="${ETERNUM_SSH:?Set ETERNUM_SSH, e.g. \"ssh -i ~/.ssh/eternum_vps deploy@host\"}"
CONTAINER="${ETERNUM_CONTAINER:-onlinegame-prod-mysql-1}"

TABLES="$(docker compose exec -T php-www php artisan eternum:import --list-tables --no-ansi | tr -d '\r')"
docker compose exec -T mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -e "CREATE DATABASE IF NOT EXISTS eternum_src CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"'

$SSH_CMD "docker exec $CONTAINER sh -c 'MYSQL_PWD=\"\$MYSQL_PASSWORD\" mysqldump -u\"\$MYSQL_USER\" --single-transaction --quick --no-tablespaces --skip-triggers --set-gtid-purged=OFF --default-character-set=utf8mb4 game $TABLES' | gzip -c" \
    | gunzip -c \
    | docker compose exec -T mysql sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot --default-character-set=utf8mb4 eternum_src'

docker compose exec -T php-www php artisan eternum:import
