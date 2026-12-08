#!/bin/bash
set -euo pipefail
incoming=$(cd -- "$(dirname -- "$0")" && pwd)
[ "$(id -u)" = 0 ] || { echo "Ejecutar con sudo" >&2; exit 1; }
install -d -m 700 /srv/infrastructure/projects
install -m 755 "$incoming/projectctl.py" /usr/local/bin/projectctl
install -m 644 "$incoming/projects-apply.service" /etc/systemd/system/projects-apply.service
control=/srv/infrastructure/projects
if [ ! -f "$control/projects.env" ]; then
  printf 'EGIA_STAGING_ENABLED=true\nIKASTEN_ENABLED=true\n' > "$control/projects.env"
  chmod 600 "$control/projects.env"
fi
for pair in 'egia-staging /srv/projects/web-egiakermanentzat/staging' 'ikasten /srv/projects/ikasten/production'; do
  read -r name base <<< "$pair"
  test -f "$base/compose.yml"
  install -d -m 700 "$base/ops"
  install -m 700 "$incoming/deploy.$name.sh" "$base/ops/deploy.sh"
  install -m 700 "$incoming/maintenance.$name.sh" "$base/ops/maintenance.sh"
  install -m 700 "$incoming/backup.sh" "$base/ops/backup.sh"
  install -m 700 "$incoming/verify.$name.sh" "$base/ops/verify.sh"
  cat > "/etc/systemd/system/project-backup-$name.service" <<EOF
[Unit]
Description=Backup $name if enabled
After=docker.service
[Service]
Type=oneshot
ExecStart=/usr/local/bin/projectctl run $name backup
TimeoutStartSec=1800
EOF
  cat > "/etc/systemd/system/project-backup-$name.timer" <<EOF
[Unit]
Description=Daily backup $name
[Timer]
OnCalendar=*-*-* 04:00:00 Europe/Madrid
RandomizedDelaySec=900
Persistent=true
[Install]
WantedBy=timers.target
EOF
done
install -m 700 "$incoming/maintenance.ikasten.sh" /srv/projects/ikasten/production/ops/maintenance.sh
cat > /etc/systemd/system/project-maintenance-ikasten.service <<'EOF'
[Unit]
Description=Ikasten daily maintenance if enabled
After=docker.service
[Service]
Type=oneshot
ExecStart=/usr/local/bin/projectctl run ikasten maintenance
TimeoutStartSec=300
EOF
cat > /etc/systemd/system/project-maintenance-ikasten.timer <<'EOF'
[Unit]
Description=Ikasten daily maintenance
[Timer]
OnCalendar=*-*-* 05:00:00 Europe/Madrid
Persistent=true
[Install]
WantedBy=timers.target
EOF
systemctl daemon-reload
systemctl enable projects-apply.service
systemctl enable --now project-backup-egia-staging.timer project-backup-ikasten.timer project-maintenance-ikasten.timer
projectctl status
