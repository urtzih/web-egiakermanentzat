#!/bin/bash
set -euo pipefail
docker compose --profile tools run --rm --interactive=false --no-deps -T wpcli kermanentzat editorial verify
for route in / /es/ /berriak/ /es/actualidad/ /kasuaren-laburpena/ /es/resumen-del-caso/; do
  headers=$(mktemp)
  body=$(mktemp)
  curl -fsS -D "$headers" -o "$body" "https://egiakermanentzat.staging.saretu.es$route"
  grep -qi '^X-Robots-Tag:.*noindex' "$headers"
  if grep -qi '^Set-Cookie:' "$headers" || grep -Eq 'https://(cdn|stats)\.sender\.net' "$body"; then
    echo "Cookie anónima o Sender en $route" >&2; exit 1
  fi
  rm -f "$headers" "$body"
done
