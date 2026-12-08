# Inventario de cookies, almacenamiento y servicios

## Staging OVH: revisión del 14-11-2026

El nuevo staging es `egiakermanentzat.staging.saretu.es`, alojado en la VPS OVH
`15.235.249.243` con Traefik y HTTPS. Frontal público sin Basic Auth; administración
WordPress autenticada. Meta robots y X-Robots-Tag noindex, también en estáticos.
Bases de datos, secretos y copias fuera del acceso público.

Sender, suscripción pública y Analytics están desactivados; no se ha transferido
el token Sender real. Registro opcional efectivo vacío, sin banner ni almacenamiento
de consentimiento. La versión 3.3.0 no cambia: se modifica la configuración de este
entorno, sin alterar adaptadores ni decisiones de consentimiento de producción.
Las referencias históricas siguientes a Sender activo describen el staging anterior.

Traefik registra solicitudes sin cabeceras y Docker rota los logs por tamaño.
La retención temporal, ubicación contractual de la VPS, condiciones de encargado
y posibles garantías de transferencias siguen pendientes de validación documental.
No se deducen del nombre del servidor ni se afirma cumplimiento jurídico completo.

Ambas bases se restauraron en bases temporales aisladas; cuentas, contenido y
medios conservados. Operación y evidencias: `docs/OVH_OPERATIONS.md`.

Versión del registro: `3.3.0`. Revisión técnica: 2026-08-12.

## Estados de la navegación pública

| Estado | Almacenamiento | Solicitudes externas | Comportamiento |
|---|---|---|---|
| Analytics no configurado | Ninguno | Ninguna | No se renderizan controles de consentimiento |
| Sin elección | Ninguno | Ninguna | Se muestra el banner; Google permanece bloqueado |
| Analítica rechazada | `kermanentzat_consent` | Ninguna | Se recuerda el rechazo durante un máximo de seis meses |
| Analítica aceptada | `kermanentzat_consent`, `_ga`, `_ga_*` | Google Tag y Analytics | Se miden páginas, procedencia aproximada, interacción y dos eventos de copia |
| Consentimiento retirado | `kermanentzat_consent` | Ninguna futura | Se bloquea Analytics, se borran `_ga`/`_ga_*` y se recarga la página |

`kermanentzat_consent` contiene solo la versión `3.3.0`, un booleano para analítica y una fecha ISO. No contiene identificadores. Caduca lógicamente a los 183 días o al cambiar la versión. La suscripción no reutiliza esta elección: tiene consentimiento y confirmación propios.

## Servicios opcionales

| Campo | Google Analytics 4 |
|---|---|
| Categoría | `analytics` |
| Proveedor | Google Ireland Limited |
| Finalidad | Estadísticas de páginas, fuente/medio/campaña, país aproximado, idioma, sesiones, interacción y acciones de copia bancaria |
| Datos/eventos propios | `page_view`, `user_engagement`, `copy_iban`, `copy_bank_details` |
| Exclusiones | No se envía IBAN, titular, concepto, importe, correo ni contenido copiado |
| Activación | Producción + ID `G-…` válido + `KERMANENTZAT_GA_APPROVED=true` + consentimiento afirmativo |
| Base jurídica | Consentimiento |
| Conservación configurada | Datos de usuario/eventos: 2 meses; preferencia y cookies: hasta 6 meses |
| Retirada | Control permanente en el pie; bloqueo, borrado de cookies y recarga |
| Publicidad | Google Signals, personalización, User-ID y Google Ads desactivados |
| Transferencias | Activación operativa autorizada el 29-07-2026; conservar la evidencia de las condiciones y garantías de Google y completar su validación jurídica |

| Campo | Sender |
|---|---|
| Categoría | `marketing`, independiente de Analytics |
| Proveedor | UAB Sender.lt, Lvivo st. 25, Vilnius, Lituania |
| Finalidad | Gestionar alta confirmada, baja y avisos de nuevas publicaciones |
| Datos | Email y estados técnicos de confirmación, entrega y supresión gestionados por el proveedor |
| Activación | `KERMANENTZAT_SUBSCRIPTION_PUBLIC=true` + aprobación explícita + token/grupo/remitente + formulario bilingüe con double opt-in; el SDK se carga automáticamente solo en `/harpidetza/` y `/es/suscripcion/` |
| Base jurídica | Consentimiento específico y double opt-in |
| Conservación | Hasta la baja; después, supresión o conservación mínima conforme al contrato validado y las obligaciones aplicables |
| Retirada | Enlace de baja en cada mensaje o solicitud al responsable |
| Transferencias | DPA, subencargados, transferencias y criterio de conservación/supresión aprobados el 12-08-2026; evidencia archivada fuera de Git |
| Almacenamiento local | WordPress no guarda emails; solo estado técnico de campaña sin destinatarios |

Dominios permitidos por CSP cuando el adaptador está activo:

- `www.googletagmanager.com`, exclusivamente para descargar `gtag.js` tras aceptar.
- `www.google-analytics.com` y `region1.google-analytics.com`, exclusivamente para recopilación de GA4 tras aceptar.
- `cdn.sender.net`, para cargar en las rutas específicas de suscripción el SDK, la configuración pública y sus recursos del formulario.
- `stats.sender.net`, para renderizar y enviar el formulario; `www.cloudflare.com`, para la comprobación técnica de red que realiza el SDK.

No se usa Google Tag Manager, una CMP, píxeles publicitarios, fuentes remotas, vídeos embebidos, `sessionStorage`, IndexedDB ni `sendBeacon` propio. Sender puede crear internamente un marco para el formulario. Sus recursos se cargan al visitar la ruta específica de suscripción, pero no en Actualidad/Berriak, Contacto/Kontaktua ni el resto del sitio.

Los videos y el PDF publicados en el resumen del caso se sirven desde
`wp-content/uploads/kermanentzat-case-media/` en el propio dominio. Los
reproductores usan controles nativos y `preload="none"`; no incorporan iframes,
CDN de video, proveedores externos, cookies ni almacenamiento del navegador.
Esta publicacion no modifica la version del registro.

## Administración restringida de WordPress

| Patrón | Propósito | Alcance | Duración/categoría |
|---|---|---|---|
| `wordpress_test_cookie` | Comprobar soporte de cookies | Pantalla de acceso | Sesión; necesaria |
| `wordpress_sec_*` | Proteger autenticación | Administración autenticada | Según sesión; necesaria |
| `wordpress_logged_in_*` | Mantener sesión | Administración autenticada | Según opción de acceso; necesaria |
| `wp-settings-*` | Preferencias administrativas | Administración autenticada | Duración técnica de WordPress; necesaria |

## Terceros enlazados

Instagram, saretu.es y el correo siguen siendo enlaces iniciados por la persona visitante. No reciben datos durante la carga. Sender recibe solicitudes técnicas al abrir la página específica de suscripción; las llamadas mostradas en Actualidad/Berriak y Contacto/Kontaktua son enlaces locales y no contactan con Sender.

## Regla de cambio

No se puede activar Analytics únicamente configurando el ID. La activación
operativa fue autorizada el 29-07-2026 y se estableció
`KERMANENTZAT_GA_APPROVED=true`. La asociación debe conservar evidencia de las
condiciones de tratamiento, garantías de transferencia, propiedad
institucional, retención de dos meses, accesos y configuración sin publicidad,
además de completar la revisión jurídica.

La revisión del 12-08-2026 consolida un único formulario bilingüe y sustituye el
iframe alojado por el SDK explícito de Sender. La integración directa en la
página específica y las llamadas locales en páginas secundarias elevan el
registro a `3.3.0`. La asociación confirmó el 12-08-2026 la revisión contractual,
subencargados, transferencias, conservación/supresión, DNS, double opt-in y
textos bilingües; la evidencia se conserva fuera de Git. Cambiar el flag a `false` retira el servicio
del registro y bloquea formularios y nuevos envíos.

Desde el 16-09-2026 las rutas `/harpidetza/` y `/es/suscripcion/` quedan
condicionadas por `KERMANENTZAT_SUBSCRIPTION_PUBLIC`. Con el flag en `false`, se
retiran de navegación y sitemaps, las llamadas secundarias no se renderizan y la
ruta dedicada queda oculta. Con el flag en `true`, las rutas vuelven a enlazarse
y, cuando Sender está configurado, cargan su SDK y formulario; las demás rutas no
contactan con el proveedor. Staging usa expresamente el grupo real y el flag
activo para revisión, mientras producción permanece con el flag apagado hasta
una activación separada.
