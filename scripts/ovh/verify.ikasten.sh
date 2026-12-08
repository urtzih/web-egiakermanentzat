#!/bin/bash
set -euo pipefail
docker compose exec -T app node -e "fetch('http://127.0.0.1:3000/api/health').then(r=>{if(!r.ok)process.exit(1)})"
curl -fsS https://ikasten.saretu.es/api/health
