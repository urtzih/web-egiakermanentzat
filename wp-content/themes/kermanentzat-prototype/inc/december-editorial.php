<?php
defined('ABSPATH') || exit;

add_filter('media_row_actions', static function (array $actions, WP_Post $attachment): array {
    if ($attachment->post_mime_type !== 'video/mp4' || !current_user_can('edit_others_pages') ||
        !current_user_can('edit_post', $attachment->ID)) {
        return $actions;
    }
    $selected = (int) get_option('kermanentzat_erasoa_video');
    $id = $attachment->ID === $selected ? 0 : $attachment->ID;
    $label = $id ? 'Erabili Erasoa atalean / Usar en Agresión' : 'Leheneratu aurrekoa / Restaurar el anterior';
    $url = wp_nonce_url(admin_url('admin-post.php?action=kermanentzat_erasoa_video&video=' . $id), 'kermanentzat_erasoa_video_' . $id);
    $actions['kermanentzat_erasoa'] = '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
    return $actions;
}, 10, 2);

add_action('admin_post_kermanentzat_erasoa_video', static function (): void {
    $id = absint($_GET['video'] ?? 0);
    check_admin_referer('kermanentzat_erasoa_video_' . $id);
    if (!current_user_can('edit_others_pages') || ($id && (
        !current_user_can('edit_post', $id) || get_post_type($id) !== 'attachment' || get_post_mime_type($id) !== 'video/mp4'
    ))) {
        wp_die('Baimenik gabe / Sin autorización', '', ['response' => 403]);
    }
    update_option('kermanentzat_erasoa_video', $id);
    wp_safe_redirect(admin_url('upload.php?mode=list'));
    exit;
});

add_filter('the_content', static function (string $content): string {
    if (!is_main_query() || !in_the_loop() || kermanentzat_page_key() !== 'support' || str_contains($content, 'id="bizum"')) {
        return $content;
    }
    $eu = kermanentzat_language() === 'eu';
    $recipient = 'ASOCIACION EGIA KERMANENTZAT ELKARTEA';
    $label = $eu ? 'Dohaintza bidali' : 'Enviar donación';
    $copy = $eu ? 'Kopiatu kodea' : 'Copiar código';
    $copied = $eu ? 'Kodea kopiatu da.' : 'Código copiado.';
    $section = '<section class="content-band content-band--light" id="bizum"><div class="content-wrap split-grid">'
        . '<div><h2 class="section-heading">Bizum</h2></div><div class="reading-copy"><div class="bank-preview">'
        . '<p>' . esc_html($label) . '</p><p><strong>' . esc_html($recipient) . '</strong></p>'
        . '<p><code>15344</code></p><button class="button button--primary" type="button" data-copy-value="15344" '
        . 'data-feedback-target="#copy-bizum" data-success-message="' . esc_attr($copied) . '">' . esc_html($copy)
        . '</button><p class="copy-feedback" id="copy-bizum" role="status"></p></div></div></div></section>';
    return preg_replace_callback('~</header>~i', static fn (): string => '</header>' . $section, $content, 1) ?? $content;
}, 20);
