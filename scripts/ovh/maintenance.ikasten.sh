#!/bin/bash
set -euo pipefail
docker compose exec -T app npm run maintenance
