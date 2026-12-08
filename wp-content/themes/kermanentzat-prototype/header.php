<?php
defined('ABSPATH') || exit;
$language = kermanentzat_language();
$other = $language === 'es' ? 'eu' : 'es';
$key = kermanentzat_page_key();
?><!doctype html>
<html lang="<?php echo esc_attr($language); ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php echo $language === 'eu' ? 'Joan edukira' : 'Saltar al contenido'; ?></a>
<header class="site-header">
    <a class="site-brand" href="<?php echo esc_url(kermanentzat_url($language, 'home')); ?>" aria-label="Egia Kermanentzat">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/images/elkartearen-anagrama.webp')); ?>" width="117" height="108" alt="">
        <span>Egia<br>Kermanentzat</span>
    </a>
    <details class="mobile-nav">
        <summary>
            <span class="mobile-nav__icon" aria-hidden="true"></span>
            <span class="mobile-nav__label mobile-nav__label--closed"><?php echo $language === 'eu' ? 'Menua' : 'Menú'; ?></span>
            <span class="mobile-nav__label mobile-nav__label--open"><?php echo $language === 'eu' ? 'Itxi' : 'Cerrar'; ?></span>
        </summary>
        <nav aria-label="<?php echo $language === 'eu' ? 'Nabigazio nagusia' : 'Navegación principal'; ?>">
            <?php $navGroupName = 'mobile-sections'; require get_theme_file_path('navigation.php'); ?>
        </nav>
    </details>
    <nav class="desktop-nav" aria-label="<?php echo $language === 'eu' ? 'Nabigazio nagusia' : 'Navegación principal'; ?>">
        <?php $navGroupName = 'desktop-sections'; require get_theme_file_path('navigation.php'); ?>
    </nav>
    <a class="header-contact" href="<?php echo esc_url(kermanentzat_url($language, 'contact')); ?>"
        aria-label="<?php echo $language === 'eu' ? 'Kontaktua' : 'Contacto'; ?>">
        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
        </svg>
    </a>
    <a class="language-switch" href="<?php echo esc_url(kermanentzat_language_switch_url($other)); ?>" hreflang="<?php echo esc_attr($other); ?>">
        <span class="language-muted"><?php echo strtoupper($language); ?></span><span aria-hidden="true">/</span><strong><?php echo strtoupper($other); ?></strong>
        <span class="screen-reader-text"><?php echo $language === 'eu' ? 'Gaztelaniaz ikusi' : 'Ikusi euskaraz'; ?></span>
    </a>
</header>
<main id="main-content" tabindex="-1">
