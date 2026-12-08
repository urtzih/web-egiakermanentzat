# Staging en OVH

URL: https://egiakermanentzat.staging.saretu.es/. Frontal público sin Basic Auth;
WordPress conserva sus cuentas. Entorno staging con noindex también en archivos
estáticos. Sender, suscripción pública y Analytics están desactivados.

Consulta [la operación completa](docs/OVH_OPERATIONS.md) para controlar recursos,
copias, actualizaciones y recuperación.

## Control rápido desde PowerShell

```powershell
.\scripts\projectctl.ps1 status
.\scripts\projectctl.ps1 off egia-staging
.\scripts\projectctl.ps1 on egia-staging
.\scripts\projectctl.ps1 off ikasten
.\scripts\projectctl.ps1 on ikasten
```

También puedes editar `/srv/infrastructure/projects/projects.env` y ejecutar
`sudo projectctl apply`. El apagado detiene aplicación, base y cron, conserva
datos y persiste después de reiniciar Docker y el VPS.

## Instalación

- SSH: `saretu-ovh`.
- Raíz: `/srv/projects/web-egiakermanentzat/staging`.
- Código: `repository/`, rama `main`.
- Compose: `compose.yml`, desde `scripts/ovh/compose.egia-staging.yml`.
- Secretos: `.env` en la raíz de instalación, fuera del repositorio.
- Copias: `backups/` en la instalación.
- Salud interna desde el VPS: `http://127.0.0.1:18081/`.

El nombre Compose sigue siendo `web-egiakermanentzat`. El Compose histórico
`compose.staging.yml` describe el origen LAN y no se usa para operar el VPS.

## Despliegue y revisión

```powershell
Copy-Item .env.staging.example .env.staging.local
.\scripts\staging.ps1 status
.\scripts\staging.ps1 pull
.\scripts\staging.ps1 deploy -ExpectedSha <sha>
.\scripts\staging.ps1 migrate -ExpectedSha <sha>
.\scripts\staging.ps1 verify -ExpectedSha <sha>
.\scripts\staging.ps1 logs
```

La configuración explícita de `.env.staging.local` prevalece sobre `.env`.
No se necesitan `STAGING_FRONT_USER` ni `STAGING_FRONT_PASSWORD`.
Los comandos utilizan sudo y el bloqueo compartido con `projectctl`.
Un proyecto apagado debe encenderse antes de desplegar, migrar o reiniciar.
`deploy` prepara código y planifica migración; `migrate` crea y prueba una copia
SQL/uploads, aplica la migración editorial y exige idempotencia.

La verificación comprueba SHA, checkout, WordPress/MariaDB/cron, plugin editorial,
rutas ES/EU, vídeos parciales, HTTPS, CSP, cookies anónimas y noindex.
Las rutas de suscripción no se exigen cuando la suscripción está desactivada.

## Copias y recuperación

```powershell
.\scripts\projectctl.ps1 run egia-staging backup
python scripts/ovh/pull-backups.py
```

Las copias diarias se omiten con el proyecto apagado; retención de 14 copias
fechadas. El origen se conserva y su VM vuelve a estar apagada.
No usar `down -v`, borrar volúmenes ni seed como restauración.

Las copias de `staging.ps1 migrate` mantienen el formato SQL/uploads y su flujo
`restore -BackupId <UTC-sha> -ConfirmRestore`. Las copias completas de `projectctl`
usan otro formato descrito en `docs/OVH_OPERATIONS.md`; sus identificadores no
se deben pasar al restaurador SQL/uploads.
