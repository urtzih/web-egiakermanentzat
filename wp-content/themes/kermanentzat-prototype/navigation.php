<?php
defined('ABSPATH') || exit;

$inBasque = $language === 'eu';
$factsUrl = kermanentzat_url($language, 'facts');
$judicialUrl = kermanentzat_url($language, 'judicial');
$updatesUrl = kermanentzat_url($language, 'updates');
$archivePath = kermanentzat_page_map()[$language]['press_archive'];
$archivePage = get_page_by_path(trim($archivePath, '/'));
$hasArchive = $archivePage instanceof WP_Post && $archivePage->post_status === 'publish';
$archiveAnchor = $inBasque ? '#argitalpenak' : '#publicaciones';
$groups = [
    [$inBasque ? 'Gertaerak' : 'Los hechos', [
        [$inBasque ? 'Gertaera guztiak' : 'Ver todos los hechos', $factsUrl],
        [$inBasque ? 'Iritsiera' : 'Llegada', $factsUrl . '#iritsiera'],
        [$inBasque ? 'Itxaronaldia' : 'Espera', $factsUrl . '#itxaronaldia'],
        [$inBasque ? 'Azken instrukzioak' : 'Últimas instrucciones', $factsUrl . '#bilera'],
        [$inBasque ? 'Erasoa' : 'Agresión', $factsUrl . '#erasoa'],
        [$inBasque ? 'Apostuaren zantzuak' : 'Indicios de una apuesta', $factsUrl . '#apustua'],
    ]],
    [$inBasque ? 'Prozesu judiziala' : 'Proceso judicial', [
        [$inBasque ? 'Prozesu osoa' : 'Ver el proceso completo', $judicialUrl],
        [$inBasque ? 'Instrukzioa' : 'Instrucción', $judicialUrl . '#instrukzioa'],
        [$inBasque ? 'Fiskaltza' : 'Fiscalía', $judicialUrl . '#fiskaltza'],
        [$inBasque ? 'Probintzia Auzitegia' : 'Audiencia Provincial', $judicialUrl . '#probintzia-auzitegia'],
        [$inBasque ? 'Auzitegi Gorena' : 'Tribunal Supremo', $judicialUrl . '#auzitegi-gorena'],
    ]],
    [$inBasque ? 'Udal gobernua' : 'Gobierno municipal', [
        [$inBasque ? 'Udal gobernua ikusi' : 'Ver gobierno municipal', kermanentzat_url($language, 'municipal')],
        [$inBasque ? 'Ukazioa' : 'Denegación de información', kermanentzat_url($language, 'municipal') . '#ukazioa'],
        [$inBasque ? 'Oztopoak' : 'Obstáculos', kermanentzat_url($language, 'municipal') . '#oztopoak'],
    ]],
    [$inBasque ? 'Gizartea' : 'Sociedad', [
        [$inBasque ? 'Gizartea ikusi' : 'Ver sociedad', kermanentzat_url($language, 'society')],
        [$inBasque ? 'Legebiltzarra' : 'Parlamento Vasco', kermanentzat_url($language, 'society') . '#legebiltzarra'],
        [$inBasque ? 'Segurtasun Saila' : 'Departamento de Seguridad', kermanentzat_url($language, 'society') . '#segurtasun-saila'],
        [$inBasque ? 'Hiritarrak' : 'Ciudadanía', kermanentzat_url($language, 'society') . '#hiritarrak'],
    ]],
    [$inBasque ? 'Berriak' : 'Actualidad', [
        [$inBasque ? 'Jarduerak' : 'Actividades', $hasArchive ? add_query_arg('mota', 'activity', $updatesUrl) . $archiveAnchor : $updatesUrl],
        [$inBasque ? 'Hemeroteka' : 'Hemeroteca', $hasArchive ? home_url($archivePath) : $updatesUrl . '#updates-heading-' . $language],
    ]],
];
?>
<a href="<?php echo esc_url(kermanentzat_url($language, 'association')); ?>" <?php echo $key === 'association' ? 'aria-current="page"' : ''; ?>><?php echo $inBasque ? 'Nor gara' : 'Quiénes somos'; ?></a>
<?php foreach ($groups as [$label, $items]) : ?>
    <details class="nav-group" name="<?php echo esc_attr($navGroupName); ?>">
        <summary><?php echo esc_html($label); ?></summary>
        <ul class="nav-group__items">
            <?php foreach ($items as [$itemLabel, $url]) : ?>
                <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($itemLabel); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </details>
<?php endforeach; ?>
<a href="<?php echo esc_url(kermanentzat_url($language, 'support')); ?>" <?php echo $key === 'support' ? 'aria-current="page"' : ''; ?>><?php echo $inBasque ? 'Lagundu' : 'Ayuda'; ?></a>
<?php if (kermanentzat_subscription_is_public()) : ?>
    <a href="<?php echo esc_url(kermanentzat_url($language, 'subscription')); ?>" <?php echo $key === 'subscription' ? 'aria-current="page"' : ''; ?>><?php echo $inBasque ? 'Harpidetza' : 'Suscripción'; ?></a>
<?php endif; ?>
