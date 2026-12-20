<?php
defined('ABSPATH') || exit;

require_once get_theme_file_path('inc/case-media-content.php');

/**
 * Move the established case sections into the reading pages without changing
 * their saved WordPress source or dropping unexpected editorial content.
 */
function kermanentzat_case_reading_parts(string $source): array
{
    preg_match_all('~<section\b[^>]*>.*?</section>~is', $source, $matches);
    $segments = [];
    foreach ($matches[0] as $section) {
        foreach ([
            'facts' => 'id="video-geldiketa"',
            'instruction' => 'id="video-doloa"',
            'judicial' => 'id="video-kontakizuna"',
            'hypothesis' => 'id="video-apustua"',
            'municipal' => 'id="respuesta-institucional"',
        ] as $key => $marker) {
            if (str_contains($section, $marker)) {
                if (isset($segments[$key])) {
                    return [];
                }
                $segments[$key] = $section;
            }
        }
    }

    $layout = [
        'facts' => ['p', 'video-geldiketa', 'p', 'video-itxaronaldia', 'p', 'video-prestaketa', 'p', 'video-erasoa'],
        'instruction' => ['p', 'p', 'video-doloa', 'p'],
        'judicial' => ['p', 'p', 'video-kontakizuna', 'p', 'video-probintzia_auzitegia', 'p', 'p'],
        'hypothesis' => ['p', 'video-apustua'],
    ];
    $chunks = [];
    foreach ($layout as $key => $expected) {
        if (!isset($segments[$key]) || !preg_match(
            '~<div class="reading-copy"[^>]*>(.*?)</div>\s*</div>\s*</section>$~is',
            $segments[$key],
            $body
        )) {
            return [];
        }
        preg_match_all('~<p\b[^>]*>.*?</p>|<figure\b[^>]*>.*?</figure>~is', $body[1], $nodes);
        $types = array_map(static function (string $node): string {
            return preg_match('~^<figure\b[^>]*\bid="([^"]+)"~i', $node, $id) ? $id[1] : 'p';
        }, $nodes[0]);
        // Decline to redistribute content if an edited section has a different shape.
        if ($types !== $expected || preg_replace('~>\s+<~', '><', trim($body[1])) !==
                preg_replace('~>\s+<~', '><', implode('', $nodes[0]))) {
            return [];
        }
        $chunks[$key] = $nodes[0];
    }
    if (!isset($segments['municipal'])) {
        return [];
    }

    return [$segments, [
        'facts' => [
            'iritsiera' => array_slice($chunks['facts'], 0, 2),
            'itxaronaldia' => array_slice($chunks['facts'], 2, 2),
            'bilera' => array_slice($chunks['facts'], 4, 2),
            'erasoa' => array_slice($chunks['facts'], 6, 2),
            'apustua' => $chunks['hypothesis'],
        ],
        'judicial' => [
            'instrukzioa' => $chunks['instruction'],
            'fiskaltza' => array_slice($chunks['judicial'], 1, 2),
            'probintzia-auzitegia' => [$chunks['judicial'][0], ...array_slice($chunks['judicial'], 3, 2)],
            'auzitegi-gorena' => array_slice($chunks['judicial'], 5, 2),
        ],
    ]];
}

function kermanentzat_case_reading_index(array $topics, string $language): string
{
    $eu = $language === 'eu';
    $labels = [
        'facts' => $eu ? 'Gertaerak' : 'Los hechos',
        'judicial' => $eu ? 'Prozesu judiziala' : 'Proceso judicial',
        'municipal' => $eu ? 'Udal gobernua' : 'Gobierno municipal',
        'society' => $eu ? 'Gizartea' : 'Sociedad',
    ];
    $html = '<section class="content-band case-reading-index"><div class="content-wrap"><h2 class="section-heading">'
        . ($eu ? 'Kasuaren atalak' : 'Explorar el caso') . '</h2><ul>';
    $assets = kermanentzat_case_media_assets();
    foreach ($labels as $key => $label) {
        $url = kermanentzat_url($language, $key);
        $html .= '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
        $links = [];
        foreach ($topics[$key] ?? [] as $anchor => $pieces) {
            foreach ($pieces as $piece) {
                if (!preg_match('~<figure\b[^>]*\bid="(video-([^"]+))"~i', $piece, $id)) {
                    continue;
                }
                $asset = $assets[$id[2]];
                $links[] = '<a id="' . esc_attr($id[1]) . '" href="' . esc_url($url . '#' . $anchor) . '">'
                    . esc_html($asset['title'][$language]) . '</a>';
            }
        }
        if ($key === 'judicial') {
            $links[] = '<a id="tribunal-supremo" href="' . esc_url($url . '#auzitegi-gorena') . '">'
                . ($eu ? 'Auzitegi Gorena' : 'Tribunal Supremo') . '</a>';
        }
        if ($key === 'municipal') {
            $links[] = '<a id="respuesta-institucional" href="' . esc_url($url . '#respuesta-institucional') . '">'
                . ($eu ? 'Erakundeen erantzuna' : 'Respuesta institucional') . '</a>';
        }
        if ($links) {
            $html .= '<ul><li>' . implode('</li><li>', $links) . '</li></ul>';
        }
        $html .= '</li>';
    }
    return $html . '</ul></div></section>';
}

function kermanentzat_case_reading_content(string $content): string
{
    $key = kermanentzat_page_key();
    if (!is_main_query() || !in_the_loop() || !in_array($key, ['case', 'facts', 'judicial', 'municipal'], true)) {
        return $content;
    }
    $language = kermanentzat_language();
    $case = get_page_by_path(trim(kermanentzat_page_map()[$language]['case'], '/'));
    if (!$case) {
        return $content;
    }

    // Use the live WordPress page as the source, including edits and media markup.
    $source = $key === 'case' ? $content : do_blocks($case->post_content);
    if ($key !== 'case') {
        $source = kermanentzat_case_legacy_anchors($source);
    }
    $parts = kermanentzat_case_reading_parts($source);
    if (!$parts) {
        return $content;
    }
    [$segments, $topics] = $parts;
    // Keep the full summary live if a destination has not been installed.
    foreach (['facts', 'judicial', 'municipal'] as $destination) {
        $target = get_page_by_path(trim(kermanentzat_page_map()[$language][$destination], '/'));
        if (!$target || $target->post_status !== 'publish') {
            return $content;
        }
        foreach (array_keys($topics[$destination] ?? []) as $anchor) {
            if (!str_contains($target->post_content, 'id="' . $anchor . '"')) {
                return $content;
            }
        }
    }

    if ($key === 'case') {
        $index = kermanentzat_case_reading_index($topics, $language);
        return str_replace(array_values($segments), '', substr_replace(
            $content, $index, strpos($content, $segments['facts']), 0
        ));
    }
    $summaryUrl = kermanentzat_url($language, 'case');
    $documentAnchor = $language === 'eu' ? 'dokumentazioa' : 'documentacion';
    $sourceLinks = '<nav class="case-reading-links" aria-label="'
        . ($language === 'eu' ? 'Kasuaren dokumentazioa' : 'Documentación del caso') . '"><a href="'
        . esc_url($summaryUrl) . '">' . ($language === 'eu' ? 'Kasuaren laburpena' : 'Resumen del caso')
        . '</a><a href="' . esc_url($summaryUrl . '#' . $documentAnchor) . '">'
        . ($language === 'eu' ? 'Txosten osoa' : 'Informe completo') . '</a></nav>';
    $content = preg_replace_callback(
        '~</div>\s*</header>~i',
        static fn (): string => $sourceLinks . '</div></header>',
        $content,
        1
    ) ?? $content;
    if ($key === 'municipal') {
        $content = str_replace($summaryUrl . '#respuesta-institucional', '#respuesta-institucional', $content);
        $content = str_replace(
            kermanentzat_page_map()[$language]['case'] . '#respuesta-institucional',
            '#respuesta-institucional',
            $content
        );
        $institutional = str_replace('<h2 class="section-heading" id="respuesta-institucional">', '<h2 class="section-heading">', $segments['municipal']);
        $institutional = preg_replace('~<section\b[^>]*>~i', '<section class="content-band content-band--light editorial-topic" id="respuesta-institucional">', $institutional, 1);
        return preg_replace_callback('~</header>~i', static fn (): string => '</header>' . $institutional, $content, 1) ?? $content;
    }
    $reading = preg_replace_callback('~(<section\b[^>]*\bid="([^"]+)"[^>]*>.*?<div class="reading-copy">).*?(</div></div></section>)~is',
        static function (array $match) use ($topics, $key): string {
            if (!isset($topics[$key][$match[2]])) {
                return $match[0];
            }
            if (str_contains($match[0], '<p class="case-editorial-copy">')) {
                $figures = array_filter($topics[$key][$match[2]], static fn (string $piece): bool => str_starts_with($piece, '<figure'));
                return substr($match[0], 0, -strlen($match[3])) . implode('', $figures) . $match[3];
            }
            return $match[1] . implode('', $topics[$key][$match[2]]) . $match[3];
        }, $content) ?? $content;
    if ($key === 'judicial') {
        preg_match_all('~<section\b[^>]*>.*?</section>~is', $source, $sections);
        foreach ($sections[0] as $section) {
            if (str_contains($section, 'case-timeline') || str_contains($section, 'kerman-timeline-section')
                || str_contains($section, 'id="' . $documentAnchor . '"')) {
                $reading .= $section;
            }
        }
    }
    return $reading;
}
add_filter('the_content', 'kermanentzat_case_reading_content', 15);

add_filter('the_content', static function (string $content): string {
    if (!is_main_query() || !in_the_loop() || !in_array(kermanentzat_page_key(), ['case', 'facts'], true)) {
        return $content;
    }
    $id = (int) get_option('kermanentzat_erasoa_video');
    $url = $id && get_post_mime_type($id) === 'video/mp4' ? wp_get_attachment_url($id) : false;
    if (!$url) {
        return $content;
    }
    $url = wp_make_link_relative($url);
    return preg_replace_callback(
        '~(<figure\b[^>]*id="video-erasoa"[^>]*>.*?<video\b[^>]*>).*?(</video>)~s',
        static fn (array $match): string => preg_replace('~\s+poster="[^"]*"~', '', $match[1])
            . '<source src="' . esc_url($url) . '" type="video/mp4">' . $match[2],
        $content
    ) ?? $content;
}, 19);
