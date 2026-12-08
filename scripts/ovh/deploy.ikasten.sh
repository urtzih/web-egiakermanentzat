#!/bin/bash
# The operator updates repository/ first. Invoked with projectctl's lock.
set -euo pipefail
bash ops/backup.sh
docker compose --profile tools build migrate
docker compose stop --timeout 60 app
# On migration failure keep app stopped; restore data and image together.
docker compose --profile tools run --rm --interactive=false --no-deps -T migrate
docker compose up -d --no-deps --no-build --pull never --wait app
bash ops/verify.sh
