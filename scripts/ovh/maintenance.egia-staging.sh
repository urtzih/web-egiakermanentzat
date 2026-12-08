#!/bin/bash
set -euo pipefail
# WordPress cron already runs inside this project's cron service.
docker compose --profile tools run --rm --interactive=false --no-deps -T wpcli cron event run --due-now --quiet
