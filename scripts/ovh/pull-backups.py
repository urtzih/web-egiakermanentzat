"""Copy complete VPS backups over SSH to this PC, checking the archive checksum."""
import datetime
import hashlib
from pathlib import Path
import subprocess
import sys
import tarfile
import shlex

root = Path(__file__).resolve().parents[2] / 'backups' / 'ovh'
root.mkdir(parents=True, exist_ok=True)
stamp = datetime.datetime.now(datetime.timezone.utc).strftime('%Y%m%dT%H%M%SZ')
for project, remote in [('egia-staging','web-egiakermanentzat/staging'), ('ikasten','ikasten/production')]:
    # Only complete dated backups and the original migration copy; no .partial copies.
    target = root / f'{project}-{stamp}.tar.gz'
    partial = target.with_suffix('.partial')
    outgoing = '/home/ubuntu/ovh-migration-20261114/' + target.name
    script = f"set -euo pipefail; cd /srv/projects/{remote}/backups; find . -maxdepth 1 -type d \\( -name '[0-9]*Z' -o -name 'migration-*' \\) -print0 | tar --null -T - -czf {outgoing}; chown ubuntu:ubuntu {outgoing}; chmod 600 {outgoing}"
    subprocess.run(['ssh','-o','BatchMode=yes','saretu-ovh','sudo','-n','bash','-c', shlex.quote(script)], check=True)
    expected_archive = subprocess.check_output(['ssh','-o','BatchMode=yes','saretu-ovh','sha256sum',outgoing], text=True).split()[0]
    subprocess.run(['scp','saretu-ovh:'+outgoing,str(partial)],check=True)
    if hashlib.sha256(partial.read_bytes()).hexdigest() != expected_archive:
        raise ValueError('Hash del archivo de transporte incorrecto')
    # Verify transport and all per-backup manifests before accepting the local copy.
    with tarfile.open(partial, 'r:gz') as archive:
        members = {member.name.removeprefix('./'): member for member in archive.getmembers() if member.isfile()}
        for name, member in members.items():
            if name.endswith('/SHA256SUMS'):
                parent = name.rsplit('/', 1)[0]
                for line in archive.extractfile(member).read().decode().splitlines():
                    expected, relative = line.split(None, 1)
                    item = members[parent + '/' + relative.strip().removeprefix('./')]
                    checksum = hashlib.sha256()
                    with archive.extractfile(item) as content:
                        for chunk in iter(lambda: content.read(1024*1024), b''):
                            checksum.update(chunk)
                    if checksum.hexdigest() != expected:
                        raise ValueError(f'Hash incorrecto: {item.name}')
    partial.rename(target)
    digest = hashlib.sha256(target.read_bytes()).hexdigest()
    target.with_suffix('.sha256').write_text(digest+'  '+target.name+'\n')
    subprocess.run(['ssh','-o','BatchMode=yes','saretu-ovh','rm','--',outgoing],check=True)
    print(f'{project}: copia local {target.name}, SHA256={digest}')
