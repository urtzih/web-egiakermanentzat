<?php
defined('ABSPATH') || exit;
$language = kermanentzat_language();
$other = $language === 'es' ? 'eu' : 'es';
?>
</main>
<footer class="site-footer">
    <div class="site-footer__top">
        <div class="site-footer__brand">Egia <strong>Kermanentzat</strong> Elkartea</div>
        <a class="site-footer__language" href="<?php echo esc_url(kermanentzat_language_switch_url($other)); ?>"
            lang="<?php echo esc_attr($other); ?>" hreflang="<?php echo esc_attr($other); ?>">
            <?php echo $other === 'eu' ? 'Ikusi euskaraz' : 'Ver en castellano'; ?>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
    <div class="site-footer__meta">
        <span>NIF G93797744</span>
        <a href="mailto:justiziakermanentzat@gmail.com">justiziakermanentzat@gmail.com</a>
        <a href="https://www.instagram.com/justizia.kermanentzat/" target="_blank" rel="noopener noreferrer">Instagram · @justizia.kermanentzat</a>
    </div>
    <nav class="site-footer__legal" aria-label="<?php echo $language === 'eu' ? 'Lege-informazioa' : 'Información legal'; ?>">
        <a href="<?php echo esc_url(kermanentzat_url($language, 'legal')); ?>" aria-label="<?php echo $language === 'eu' ? 'Lege-oharra' : 'Aviso legal'; ?>">
            <span class="site-footer__label--full"><?php echo $language === 'eu' ? 'Lege-oharra' : 'Aviso legal'; ?></span>
            <span class="site-footer__label--compact" aria-hidden="true"><?php echo $language === 'eu' ? 'Lege-oharra' : 'Legal'; ?></span>
        </a>
        <a href="<?php echo esc_url(kermanentzat_url($language, 'privacy')); ?>" aria-label="<?php echo $language === 'eu' ? 'Pribatutasuna' : 'Privacidad'; ?>">
            <span class="site-footer__label--full"><?php echo $language === 'eu' ? 'Pribatutasuna' : 'Privacidad'; ?></span>
            <span class="site-footer__label--compact" aria-hidden="true"><?php echo $language === 'eu' ? 'Pribatutasuna' : 'Privacidad'; ?></span>
        </a>
        <a href="<?php echo esc_url(kermanentzat_url($language, 'cookies')); ?>" aria-label="<?php echo $language === 'eu' ? 'Cookie-politika' : 'Política de cookies'; ?>">
            <span class="site-footer__label--full"><?php echo $language === 'eu' ? 'Cookie-politika' : 'Política de cookies'; ?></span>
            <span class="site-footer__label--compact" aria-hidden="true"><?php echo $language === 'eu' ? 'Cookieak' : 'Cookies'; ?></span>
        </a>
        <?php if (kermanentzat_has_optional_services()) : ?>
            <?php kermanentzat_render_consent_controls('footer'); ?>
        <?php endif; ?>
    </nav>
    <div class="site-footer__closing">
        <p>
            <?php echo $language === 'eu' ? 'Kermanen oroimenez. Egiaren, justiziaren eta erreparazioaren alde.' : 'En memoria de Kerman. Por la verdad, la justicia y la reparación.'; ?>
            <span class="site-footer__credit"><?php if ($language === 'eu') : ?><a href="https://saretu.es" target="_blank" rel="noopener noreferrer">Saretu.es</a>-ek sortua.<?php else : ?>Creada por <a href="https://saretu.es" target="_blank" rel="noopener noreferrer">Saretu.es</a>.<?php endif; ?></span>
        </p>
    </div>
</footer>
<?php kermanentzat_render_consent_controls('banner'); ?>
<?php wp_footer(); ?>
</body>
</html>
