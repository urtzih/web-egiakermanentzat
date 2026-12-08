#!/bin/bash
set -euo pipefail
docker compose --profile tools run --rm --interactive=false --no-deps -T wpcli kermanentzat editorial verify
routes=(
  / /eu/ /es/ /berriak/ /es/actualidad/ /kasuaren-laburpena/ /es/resumen-del-caso/
  /nor-gara/ /es/quienes-somos/ /gertaerak/ /es/hechos/
  /prozesu-judiziala/ /es/proceso-judicial/ /udal-gobernua/ /es/gobierno-municipal/
  /gizartea/ /es/sociedad/
)
for route in "${routes[@]}"; do
  headers=$(mktemp)
  body=$(mktemp)
  curl -fsS -D "$headers" -o "$body" "https://egiakermanentzat.staging.saretu.es$route"
  grep -qi '^X-Robots-Tag:.*noindex' "$headers"
  if grep -qi '^Set-Cookie:' "$headers" || grep -Eq 'https://(cdn|stats)\.sender\.net' "$body"; then
    echo "Cookie anónima o Sender en $route" >&2; exit 1
  fi
  rm -f "$headers" "$body"
done
