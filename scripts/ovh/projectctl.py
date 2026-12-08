#!/usr/bin/env python3
"""Persistent, locked lifecycle control for explicitly registered Compose projects."""
import contextlib
import datetime
import fcntl
import json
import os
from pathlib import Path
import subprocess
import sys
import tempfile

ROOT = Path('/srv/infrastructure/projects')
REGISTRY = {
    'egia-staging': ('EGIA_STAGING_ENABLED', '/srv/projects/web-egiakermanentzat/staging', 'web-egiakermanentzat', ['db', 'wordpress', 'cron']),
    'ikasten': ('IKASTEN_ENABLED', '/srv/projects/ikasten/production', 'ikasten', ['db', 'app']),
}

def states():
    values = {}
    for line in (ROOT / 'projects.env').read_text().splitlines():
        line = line.strip()
        if not line or line.startswith('#'):
            continue
        key, separator, value = line.partition('=')
        if not separator or key not in [p[0] for p in REGISTRY.values()] or value not in ('true', 'false') or key in values:
            raise ValueError('projects.env: clave duplicada, desconocida o valor distinto de true/false')
        values[key] = value == 'true'
    if set(values) != {p[0] for p in REGISTRY.values()}:
        raise ValueError('projects.env: faltan estados; no se aplica ningún cambio')
    return values

def save(values):
    fd, filename = tempfile.mkstemp(dir=ROOT, prefix='.projects-')
    try:
        with os.fdopen(fd, 'w') as output:
            output.write('# Estado deseado. Ejecutar sudo projectctl apply después de editar.\n')
            for key, value in values.items():
                output.write(f'{key}={str(value).lower()}\n')
            output.flush()
            os.fsync(output.fileno())
        os.replace(filename, ROOT / 'projects.env')
    finally:
        if os.path.exists(filename):
            os.unlink(filename)

@contextlib.contextmanager
def lock(name):
    with (ROOT / f'{name}.lock').open('a') as handle:
        fcntl.flock(handle, fcntl.LOCK_EX)
        yield

def compose(name, *args, capture=False):
    _, directory, project, _ = REGISTRY[name]
    return subprocess.run(['docker', 'compose', '--project-directory', directory, '-p', project,
                           '--env-file', directory + '/.env', '-f', directory + '/compose.yml', *args],
                          check=True, text=True, capture_output=capture)

def audit(name, action, result):
    with (ROOT / 'operations.log').open('a') as output:
        output.write(f'{datetime.datetime.now(datetime.timezone.utc).isoformat()} {name} {action} {result}\n')

def reconcile(name, enabled):
    if enabled:
        # Explicit services + --no-deps prevent the migrate job from running on start.
        compose(name, 'up', '-d', '--no-deps', '--no-build', '--pull', 'never', '--wait', '--wait-timeout', '180', *REGISTRY[name][3])
    else:
        compose(name, 'stop', '--timeout', '60')
        # Include any detached one-off tool container carrying this project's label.
        ids = subprocess.check_output(['docker', 'ps', '-q', '--filter', f'label=com.docker.compose.project={REGISTRY[name][2]}'], text=True).split()
        if ids:
            subprocess.run(['docker', 'stop', '--time', '60', *ids], check=True)

def status():
    desired = states()
    for name, (key, _, project, services) in REGISTRY.items():
        ids = subprocess.check_output(['docker', 'ps', '-aq', '--filter', f'label=com.docker.compose.project={project}'], text=True).split()
        containers = json.loads(subprocess.check_output(['docker', 'inspect', *ids], text=True)) if ids else []
        active = [c for c in containers if c['State']['Running']]
        running_services = {c['Config']['Labels'].get('com.docker.compose.service') for c in active}
        healthy = all(c['State'].get('Health', {}).get('Status', 'healthy') == 'healthy' for c in active)
        actual = ('on' if set(services) <= running_services and healthy else 'degraded') if active else 'off'
        print(f'{name}: deseado={"on" if desired[key] else "off"} real={actual} contenedores={len(active)}', flush=True)
        if active:
            subprocess.run(['docker', 'stats', '--no-stream', '--format', '  {{.Name}} memoria={{.MemUsage}} CPU={{.CPUPerc}}', *[c['Id'] for c in active]], check=True)
        for c in containers:
            state = c['State']
            if desired[key] and (state.get('Error') or (state['Running'] and state.get('Health', {}).get('Status') == 'unhealthy') or (state.get('ExitCode') and not state['Running'])):
                print(f'  error: {c["Name"]}: {state.get("Error") or state.get("Health", {}).get("Status") or state.get("ExitCode")}')

def main():
    if os.geteuid() != 0:
        raise ValueError('Ejecutar con sudo.')
    args = sys.argv[1:]
    if args == ['status']:
        status()
        return
    if len(args) == 2 and args[0] == 'require-enabled' and args[1] in REGISTRY:
        if not states()[REGISTRY[args[1]][0]]:
            raise ValueError(f'{args[1]} está apagado. Ejecuta sudo projectctl on {args[1]}')
        return
    if args == ['apply']:
        states()  # Validate the entire file before changing either project.
        failures = []
        for name in REGISTRY:
            try:
                with lock(name):
                    reconcile(name, states()[REGISTRY[name][0]])
                    audit(name, 'apply', 'ok')
            except Exception as error:
                audit(name, 'apply', 'failed')
                failures.append(f'{name}: {error}')
        if failures:
            raise ValueError('; '.join(failures))
        return
    if len(args) not in (2, 3) or args[1] not in REGISTRY:
        raise ValueError('Uso: projectctl status | apply | on/off PROYECTO | run PROYECTO backup/maintenance/deploy/restart/verify')
    action, name = args[:2]
    if action not in ('on', 'off', 'run') or (action == 'run') != (len(args) == 3):
        raise ValueError('Argumentos no válidos')
    with lock(name):
        key, directory, _, services = REGISTRY[name]
        if action in ('on', 'off'):
            # Serialize read-modify-write across both projects without lock inversion.
            with lock('config'):
                desired = states()
                desired[key] = action == 'on'
                save(desired)
            reconcile(name, action == 'on')
        else:
            task = args[2]
            if task not in ('backup', 'maintenance', 'deploy', 'restart', 'verify'):
                raise ValueError('Tarea no registrada')
            if not states()[key]:
                if task in ('backup', 'maintenance'):
                    print(f'{name}: {task} omitido; proyecto apagado')
                    audit(name, task, 'skipped-disabled')
                    return
                raise ValueError(f'{name} está apagado. Ejecuta sudo projectctl on {name}')
            if task == 'restart':
                compose(name, 'restart', *services)
            else:
                script = Path(directory) / 'ops' / f'{task}.sh'
                if not script.is_file():
                    raise ValueError(f'Tarea aún no instalada: {task}')
                subprocess.run(['bash', str(script)], cwd=directory, check=True)
        audit(name, ' '.join(args), 'ok')

if __name__ == '__main__':
    try:
        main()
    except (ValueError, OSError, subprocess.CalledProcessError) as error:
        print(f'projectctl: {error}', file=sys.stderr)
        sys.exit(1)
