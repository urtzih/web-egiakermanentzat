#!/bin/bash
set -euo pipefail
test -z "$(git -C repository status --porcelain)" || { echo 'Checkout con cambios; revisar antes de desplegar.' >&2; exit 2; }
bash ops/backup.sh
git -C repository fetch origin main
git -C repository merge --ff-only origin/main
docker compose up -d --wait db wordpress cron
docker compose --profile tools run --rm --interactive=false --no-deps -T wpcli eval-file wp-content/themes/kermanentzat-prototype/inc/seed-odt-pages.php
docker compose --profile tools run --rm --interactive=false --no-deps -T wpcli kermanentzat editorial migrate --dry-run --strict
bash ops/verify.sh
