# Egia Kermanentzat — entorno local

Versión final local del MVP bilingüe de Egia Kermanentzat Elkartea. Utiliza WordPress 7.0.2 y MariaDB en Docker. La web permite consultar el caso, copiar los datos bancarios verificados y abrir los canales oficiales de contacto.

## Arranque

1. Abrir Docker Desktop.
2. Ejecutar `docker compose up -d`.
3. Ejecutar `powershell -ExecutionPolicy Bypass -File scripts/setup-local.ps1` la primera vez o para sincronizar el contenido del MVP.
4. Abrir `http://localhost:8082/` para elegir idioma. Las portadas están en `/eu/` y `/es/`.

El panel queda en `http://localhost:8082/wp-admin/`. Las credenciales de desarrollo están en `.env`, archivo ignorado por Git. Para detener el entorno: `docker compose down`. No usar `docker compose down -v` salvo que se quiera borrar deliberadamente la base de datos local.

## Skills y calidad web

Las skills compartidas del proyecto viven únicamente en `.agents/skills`, que
también utiliza Codex. Para actualizar los workflows generados de OpenSpec sin
dejar copias en `.codex/skills`, ejecutar:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/update-openspec-skills.ps1
```

El procedimiento de SEO, rendimiento, accesibilidad y auditoría está en
[`docs/quality/web-quality-runbook.md`](docs/quality/web-quality-runbook.md).

## Gestión editorial

- [Manual editorial ilustrado de WordPress](docs/README-ADMIN-WORDPRESS.md)
- [Operación técnica editorial y suscripciones](docs/EDITORIAL_OPERATIONS.md)
- [Evidencia y límites de aceptación del despliegue en staging](docs/STAGING_EDITORIAL_ACCEPTANCE.md)
- [Publicación de noticias del 16/09/2026](docs/BERRIAK_20260916_PUBLICATION.md)
- [Publicación de producción del 17/09/2026](docs/PRODUCTION_RELEASE_20260917.md)

## Entorno y publicación

- La raíz es la entrada bilingüe. Las portadas en euskera y castellano están en `/eu/` y `/es/` respectivamente.
- El entorno local lleva `X-Robots-Tag: noindex`, bloquea correo e integraciones y solo escucha en `127.0.0.1`.
- En `production` se desactivan únicamente los bloqueos de indexación, correo e integraciones; las cabeceras de seguridad del frontal se mantienen.
- La transferencia publica únicamente titular, IBAN, BIC y concepto; el certificado bancario no forma parte del sitio.
- Antes del despliegue aún deben configurarse hosting, dominio, HTTPS, copias y correo operativo, y validarse jurídicamente los textos legales bilingües.

## Privacidad y mantenimiento legal

Sin Analytics configurado, la navegación pública anónima no crea cookies ni usa almacenamiento del navegador. Cuando el servicio está aprobado en producción, permanece bloqueado hasta una elección afirmativa y el rechazo solo guarda la preferencia mínima. Para sincronizar las seis páginas legales y el contenido de aportaciones, ejecutar `scripts/setup-local.ps1`. La auditoría, el inventario y los datos pendientes están en `docs/PRIVACY_AUDIT.md`, `docs/COOKIE_INVENTORY.md` y `docs/LEGAL_INFORMATION_REQUIRED.md`.

Google Analytics 4 está preparado como servicio opcional y permanece ausente salvo en producción con un ID válido, `KERMANENTZAT_GA_APPROVED=true` y consentimiento afirmativo. La puesta en marcha institucional de GA4 y Search Console está documentada en `docs/GOOGLE_ANALYTICS_FUTURE_SETUP.md`. El sitemap público que debe enviarse a Search Console es `https://egiakermanentzat.eus/sitemap.xml`.

Después de cualquier cambio relacionado con servicios, scripts, embeds, formularios, hosting o terceros, actualizar primero el inventario y la versión del registro y ejecutar:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/test-privacy.ps1
```

Para comprobar producción, donde el servicio opcional de Analytics está
configurado pero debe seguir bloqueado hasta una elección afirmativa, ejecutar:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/test-privacy.ps1 `
  -BaseUrl 'https://egiakermanentzat.eus' `
  -ConsentService active `
  -SkipPhpLint
```

No registrar ni cargar un servicio opcional sin definir su adaptador, base jurídica, textos bilingües y pruebas. Mientras el registro opcional esté vacío no se renderizan banner, panel ni almacenamiento de consentimiento.
