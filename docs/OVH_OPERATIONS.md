# Proyectos en OVH

Instalación verificada el 14-11-2026. SSH: `saretu-ovh`, IP `15.235.249.243`.

| Proyecto | URL | Instalación | Servicios operativos |
|---|---|---|---|
| `egia-staging` | https://egiakermanentzat.staging.saretu.es | `/srv/projects/web-egiakermanentzat/staging` | MariaDB, WordPress, cron |
| `ikasten` | https://ikasten.saretu.es | `/srv/projects/ikasten/production` | PostgreSQL, aplicación |

## Apagar, encender y consultar recursos

Desde este repositorio, en PowerShell:

```powershell
.\scripts\projectctl.ps1 status
.\scripts\projectctl.ps1 off egia-staging
.\scripts\projectctl.ps1 on egia-staging
.\scripts\projectctl.ps1 off ikasten
.\scripts\projectctl.ps1 on ikasten
```

Directamente en el VPS:

```bash
sudo projectctl status
sudo projectctl off egia-staging
sudo projectctl on egia-staging
sudo projectctl off ikasten
sudo projectctl on ikasten
```

`off` detiene el proyecto completo y libera memoria/CPU; conserva datos, imágenes,
código y secretos en disco. La web deja de estar disponible y sus publicaciones
programadas no se ejecutan hasta encenderlo. El apagado espera el cierre ordenado
de los servicios. `on` comprueba salud, no reconstruye imágenes ni ejecuta migraciones.

Los estados persisten en `/srv/infrastructure/projects/projects.env`:

```dotenv
EGIA_STAGING_ENABLED=true
IKASTEN_ENABLED=true
```

Después de editarlo: `sudo projectctl apply`. Se aceptan exclusivamente `true` y
`false`; una configuración inválida se rechaza antes de aplicar cambios.
`projects-apply.service` reconcilia los estados al arrancar el VPS. Los contenedores
usan `unless-stopped`. Se comprobó que ambos permanecen apagados tras reiniciar Docker.

`status` muestra estado deseado, real, memoria/CPU por contenedor y errores.
Un fallo de arranque conserva el estado deseado y se ve como apagado/degradado.
Logs de operaciones: `/srv/infrastructure/projects/operations.log`.

Solo se registran estos dos proyectos. FreeLiga, ntfy, Kuma y Traefik quedan fuera.
La infraestructura se mantiene activa aunque ambos proyectos estén apagados.

## Operación y copias

```powershell
.\scripts\projectctl.ps1 run ikasten backup
.\scripts\projectctl.ps1 run ikasten maintenance
.\scripts\projectctl.ps1 run ikasten verify
.\scripts\projectctl.ps1 run egia-staging backup
.\scripts\projectctl.ps1 run egia-staging verify
```

Cada instalación contiene `compose.yml`, `.env`, `repository/`, `ops/` y `backups/`.
El archivo `.env` tiene permisos privados. No usar `docker compose down -v`.

Las copias diarias se ejecutan a las 04:00 Europe/Madrid, con hasta 15 minutos de
retraso aleatorio; mantenimiento de Ikasten a las 05:00. Se conservan 14 copias
completas fechadas y la copia de migración original. Una copia detiene brevemente
la aplicación y sus productores para conservar coherencia; verifica archivos y
hashes antes de publicarla. Los secretos están incluidos en las nuevas copias
privadas: no compartir ni servir su directorio por HTTP.

Las tareas usan el mismo bloqueo que `on/off`, despliegues y el script de staging.
Si el proyecto está desactivado, backup/mantenimiento se omiten y un reinicio o
despliegue se rechaza. No ejecutar comandos Docker operativos al margen de este
control: root puede saltárselo y provocar divergencia.

Copiar y verificar las copias fuera del VPS:

```powershell
python scripts/ovh/pull-backups.py
```

El destino es `backups/ovh/` en este equipo, excluido de Git. Las copias incluyen
datos y configuración privada. El comando verifica SHA-256 del transporte y de
los manifiestos; necesita SSH por clave disponible. Una máquina apagada no puede
recibir copias; conservar las copias originales y revisar los errores de las tareas.
La tarea de Windows `Saretu-OVH-Backups` realiza esta descarga diariamente a las
05:45, con ventana oculta, cuando la sesión de Urtzi está disponible. Si se pierde
la hora programada, se ejecuta cuando sea posible. Log: `backups/ovh/transfer.log`.

Para actualizar Ikasten, preparar primero `repository/` y ejecutar
`sudo projectctl run ikasten deploy`: copia previa, compilación, migración y salud.
Staging admite el flujo con SHA esperado de `scripts/staging.ps1` y también
`sudo projectctl run egia-staging deploy`, que incorpora `origin/main` y solo
planifica la migración editorial. Encender nunca equivale a desplegar.

Para restaurar: apagar el proyecto, verificar el manifiesto y seleccionar código,
imagen y copia compatibles; restaurar base y archivos con la aplicación detenida.
Usar las credenciales de la copia seleccionada y migrar únicamente cuando lo
requiera su versión. Encender y verificar antes de admitir uso. No restaurar una
base sobre otra activa ni mezclar una base de desarrollo con los archivos de Docker.

## Red y privacidad

Traefik conserva 80/443 y emite certificados Let's Encrypt. Los dos registros A
son Solo DNS, TTL 300. Redes de proxy separadas; bases sin puertos publicados.
WordPress dispone además de `127.0.0.1:18081` para verificaciones por SSH.

Staging mantiene acceso WordPress autenticado, frontal público sin Basic Auth,
cabecera `X-Robots-Tag` también en estáticos y meta `noindex`. `robots.txt` permite
leer esa directiva; no se usa un bloqueo global como sustituto de `noindex`.
Sender, suscripción pública y analítica están desactivados sin token Sender en
destino. No se ha alterado la activación de servicios en producción.

## Evidencia de la migración

- Staging conserva el código desplegado `e31826e`, 275 registros de `wp_posts`,
  medios y usuarios. Se reemplazaron URLs con WP-CLI, simulación previa y datos serializados.
- Ikasten utiliza el código local empaquetado, incluidos cambios sin commit;
  datos exclusivamente de Docker: 3 asignaturas, 15 materiales, 3 archivos, 4 usuarios.
- Ambas bases se restauraron correctamente en bases temporales aisladas.
- Ikasten: compilación/TypeScript y 15 pruebas de integración/seguridad correctas.
- Los 15 archivos privados originales de Ikasten y los hashes de contraseña
  coinciden exactamente con Docker; no se muestran valores de autenticación.
- Control: 7 pruebas automatizadas; apagado repetido, tareas omitidas, reinicio
  rechazado estando apagado, reinicio real de Docker, reconciliación y encendido verificados.
- Bloqueo compartido ensayado con dos procesos: el apagado esperó al bloqueo y
  detuvo staging en 4 segundos contando esa espera, tras ajustar el cierre de cron.
- Comprobaciones de privacidad: 60 superadas con los servicios opcionales desactivados.
- Staging: rutas ES/EU, vídeos parciales, cabeceras, ausencia de cookies anónimas
  y Sender desactivado verificados. FreeLiga, ntfy y Kuma comprobados tras reiniciar Docker.
- La VM origen `apps-staging` (211) vuelve a estar apagada; no se borraron sus datos.
