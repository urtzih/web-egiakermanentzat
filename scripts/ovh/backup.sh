#!/bin/bash
# Invoked only under projectctl's per-project lock. Run from the installation root.
set -euo pipefail
umask 077
name=$(basename "$(dirname "$PWD")")
stamp=$(date -u +%Y%m%dT%H%M%SZ)
destination="$PWD/backups/$stamp.partial"
mkdir -m 700 "$destination"
case "$PWD" in
  /srv/projects/ikasten/production)
    docker compose stop --timeout 60 app
    # The lock prevents off/on from interleaving with this restart.
    trap 'docker compose start app' EXIT
    docker compose exec -T db sh -c 'exec pg_dump -U "$POSTGRES_USER" -d "$POSTGRES_DB" --format=custom --no-owner --no-privileges' > "$destination/database.dump"
    docker compose exec -T db sh -c 'pg_restore --list' < "$destination/database.dump" >/dev/null
    docker run --rm -v ikasten_private:/data:ro postgres:17.7-alpine tar -cf - -C /data . > "$destination/private.tar"
    tar -tf "$destination/private.tar" >/dev/null
    ;;
  /srv/projects/web-egiakermanentzat/staging)
    docker compose stop --timeout 60 wordpress cron
    trap 'docker compose start wordpress cron' EXIT
    docker compose exec -T db sh -c 'exec mariadb-dump --single-transaction --quick --lock-tables=false -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"' | gzip > "$destination/database.sql.gz"
    docker run --rm -v web-egiakermanentzat_web_egiakermanentzat_wordpress_data:/data:ro wordpress:7.0.2-php8.4-apache tar -czf - --exclude=./wp-config.php -C /data . > "$destination/wordpress.tar.gz"
    gzip -t "$destination/database.sql.gz"
    tar -tzf "$destination/wordpress.tar.gz" >/dev/null
    ;;
  *) echo 'Instalación no registrada' >&2; exit 2 ;;
esac
tar -czf "$destination/repository.tar.gz" --exclude=.git --exclude=node_modules --exclude=.next -C repository .
cp compose.yml "$destination/compose.yml"
cp .env "$destination/environment.private"
git -C repository rev-parse HEAD > "$destination/source-sha.txt" 2>/dev/null || true
(cd "$destination"; find . -type f ! -name SHA256SUMS -print0 | sort -z | xargs -0 sha256sum > SHA256SUMS; sha256sum -c SHA256SUMS)
mv "$destination" "${destination%.partial}"
# Only dated complete copies created by this script; migration backups are retained.
python3 - <<'PY'
from pathlib import Path
import re, shutil
root=Path.cwd()/'backups'
copies=sorted((p for p in root.iterdir() if re.fullmatch(r'\d{8}T\d{6}Z',p.name) and p.is_dir() and not p.is_symlink()), reverse=True)
for p in copies[14:]:
    assert p.resolve().parent == root.resolve()
    shutil.rmtree(p)
PY
echo "Copia verificada: ${destination%.partial}"
