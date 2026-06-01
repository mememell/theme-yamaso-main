#!/usr/bin/env bash
set -euo pipefail
# wp-cli コンテナは起動後すぐ終了するため、docker exec ではなく compose run を使う。
# このスクリプトは wp-techno ルートへ移動してから実行します。
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
# cli → inc → witc-tec → themes → wp-content → プロジェクトルート（5 段）
WP_TECHNO_ROOT="$(cd "$SCRIPT_DIR/../../../../.." && pwd)"
cd "$WP_TECHNO_ROOT"

compose_run() {
	if docker compose version &>/dev/null; then
		docker compose "$@"
	else
		docker-compose "$@"
	fi
}

compose_run run --rm wpcli wp eval-file wp-content/themes/witc-tec/inc/cli/seed-recruit-search-fixtures.php --path=/var/www/html
