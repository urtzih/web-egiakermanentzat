<?php
defined('ABSPATH') || exit;

if (!kermanentzat_is_language_entry()) {
    require get_theme_file_path('page.php');
    return;
}

$association = kermanentzat_legal_config();
$photo = get_theme_file_uri('assets/images/elkarretaratzea.webp');
$photoSmall = get_theme_file_uri('assets/images/elkarretaratzea-small.webp');
?><!doctype html>
<html lang="eu">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <?php wp_head(); ?>
</head>
<body <?php body_class('language-entry'); ?>>
<?php wp_body_open(); ?>
<main class="entry" id="main-content">
    <div class="entry__content">
        <div class="entry__identity">
            <img class="entry__mark" src="<?php echo esc_url(get_theme_file_uri('assets/images/elkartearen-anagrama.webp')); ?>" width="117" height="108" alt="">
            <h1>Egia Kermanentzat <span>Elkartea</span></h1>
        </div>
        <div class="entry__selection">
            <p class="entry__prompt" id="entry-prompt">Aukeratu hizkuntza <span aria-hidden="true">/</span> <span lang="es">Elige el idioma</span></p>
            <nav class="entry__languages" aria-labelledby="entry-prompt">
                <a href="<?php echo esc_url(kermanentzat_url('eu', 'home')); ?>" lang="eu" hreflang="eu">Euskara <span aria-hidden="true">&rarr;</span></a>
                <a href="<?php echo esc_url(kermanentzat_url('es', 'home')); ?>" lang="es" hreflang="es">Castellano <span aria-hidden="true">&rarr;</span></a>
            </nav>
        </div>
    </div>
    <img class="entry__photo" src="<?php echo esc_url($photo); ?>"
        srcset="<?php echo esc_url($photoSmall); ?> 800w, <?php echo esc_url($photo); ?> 1600w"
        sizes="100vw" width="1600" height="462" alt="Egia Kermanentzat Elkartearen elkarretaratzea" fetchpriority="high">
</main>
<footer class="entry__footer">
    <span>IFK / <span lang="es">NIF</span> <?php echo esc_html($association['nif']); ?></span>
    <a href="<?php echo esc_url('mailto:' . $association['email']); ?>"><?php echo esc_html($association['email']); ?></a>
    <a href="<?php echo esc_url(kermanentzat_url('eu', 'legal')); ?>">Lege-oharra</a>
    <a href="<?php echo esc_url(kermanentzat_url('es', 'legal')); ?>" lang="es">Aviso legal</a>
    <?php if (kermanentzat_has_optional_services()) {
        kermanentzat_render_consent_controls('footer');
    } ?>
</footer>
<?php kermanentzat_render_consent_controls('banner'); ?>
<?php wp_footer(); ?>
</body>
</html>
