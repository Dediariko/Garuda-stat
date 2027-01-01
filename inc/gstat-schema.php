<?php
/** Schema otomatis Garuda /stat: NewsArticle / Article / FAQPage / ItemList
 *  dikeluarkan tema dari data post. Penulis tidak menulis JSON.
 *  Meta _gstat_schema_override hanya override langka (menggantikan generator). */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    foreach (['_gstat_source_name', '_gstat_source_url', '_gstat_related_statistik',
              '_gstat_number_day', '_gstat_number_value', '_gstat_number_suffix',
              '_gstat_number_caption', '_gstat_date_label'] as $key) {
        register_post_meta('news', $key, ['show_in_rest' => true, 'single' => true, 'type' => 'string',
            'auth_callback' => function () { return current_user_can('edit_posts'); }]);
    }
});

function gstat_schema_publisher() {
    return ['@type' => 'Organization', 'name' => 'Garuda Website', 'url' => 'https://garuda.website/',
        'logo' => ['@type' => 'ImageObject', 'url' => home_url('/assets/favicon-teal-192.png'),
            'width' => 192, 'height' => 192]];
}

function gstat_schema_faq($content) {
    // Pola FAQ blok standar: heading "FAQ", lalu pasangan h3 + paragraf sampai h2 berikutnya.
    if (!preg_match('/<h2[^>]*>\s*FAQ\s*<\/h2>(.*?)(?=<h2|\z)/s', $content, $m)) return null;
    if (!preg_match_all('/<h3[^>]*>(.*?)<\/h3>(?:\s|<!--.*?-->)*<p[^>]*>(.*?)<\/p>/s', $m[1], $pairs, PREG_SET_ORDER)) return null;
    $items = [];
    foreach ($pairs as $pair) {
        $q = trim(wp_strip_all_tags($pair[1]));
        $a = trim(wp_strip_all_tags($pair[2]));
        if ($q && $a) $items[] = ['@type' => 'Question', 'name' => $q,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    }
    return $items ? ['@type' => 'FAQPage', 'mainEntity' => $items] : null;
}

add_action('wp_head', function () {
    if (!is_singular(['page', 'statistik', 'news'])) return;
    if (get_post_meta(get_queried_object_id(), '_gstat_schema_override', true)) return; // override ditangani hook lain
    $post = get_queried_object();
    if ($post->post_type === 'page' && !get_post_meta($post->ID, '_gstat_explorer', true)) {
        // Halaman biasa (About/Contact/legal): WebPage, AboutPage, atau ContactPage.
        $slug = $post->post_name;
        $type = in_array($slug, ['about', 'tentang'], true) ? 'AboutPage'
            : (in_array($slug, ['contact', 'kontak'], true) ? 'ContactPage' : 'WebPage');
        $lang = get_post_meta($post->ID, '_gstat_lang', true) ?: 'en';
        $page = ['@type' => $type, '@id' => get_permalink($post->ID),
            'url' => get_permalink($post->ID), 'name' => get_the_title($post->ID),
            'description' => get_post_meta($post->ID, '_gstat_meta_description', true) ?: get_the_excerpt($post->ID),
            'inLanguage' => $lang === 'id' ? 'id-ID' : 'en',
            'datePublished' => get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
            'publisher' => gstat_schema_publisher(),
            'isPartOf' => ['@type' => 'WebSite', 'name' => 'GARUDA /stat', 'url' => home_url('/')]];
        $graph = [$page];
        $faq = gstat_schema_faq($post->post_content);
        if ($faq) $graph[] = $faq;
        echo '<script type="application/ld+json">' .
            wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
            '</script>' . "\n";
        return;
    }
    $id = $post->ID;
    $lang = get_post_meta($id, '_gstat_lang', true) ?: 'en';
    $img = get_the_post_thumbnail_url($id, 'full');
    $base = [
        'headline' => get_the_title($id),
        'description' => get_the_excerpt($id),
        'datePublished' => get_the_date('c', $id),
        'dateModified' => get_the_modified_date('c', $id),
        'author' => ['@type' => 'Organization', 'name' => 'Garuda Website', 'url' => 'https://garuda.website/'],
        'publisher' => gstat_schema_publisher(),
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => get_permalink($id)],
        'inLanguage' => $lang === 'id' ? 'id-ID' : 'en',
    ];
    if ($img) $base['image'] = [$img];
    $graph = [];
    if ($post->post_type === 'news') {
        $article = array_merge(['@type' => 'NewsArticle'], $base);
        $src_name = get_post_meta($id, '_gstat_source_name', true) ?: get_post_meta($id, '_gstat_source', true);
        $src_url = get_post_meta($id, '_gstat_source_url', true);
        if ($src_name || $src_url) {
            $cite = ['@type' => 'CreativeWork'];
            if ($src_name) $cite['name'] = $src_name;
            if ($src_url) $cite['url'] = $src_url;
            $article['isBasedOn'] = $cite;
            $article['citation'] = $cite;
        }
        $related = (int) get_post_meta($id, '_gstat_related_statistik', true);
        if ($related) $article['about'] = ['@type' => 'WebPage', 'url' => get_permalink($related), 'name' => get_the_title($related)];
        $graph[] = $article;
    } else {
        $graph[] = array_merge(['@type' => 'Article'], $base);
        $explorer = json_decode(get_post_meta($id, '_gstat_explorer', true), true);
        if ($explorer && ($explorer['kind'] ?? '') === 'pilar' && !empty($explorer['rows'])) {
            $items = [];
            foreach ($explorer['rows'] as $row) {
                $items[] = ['@type' => 'ListItem', 'position' => (int) $row['rank'],
                    'name' => $row['name'] . ' (' . $row['domain'] . ')'];
            }
            $graph[] = ['@type' => 'ItemList', 'name' => get_the_title($id),
                'numberOfItems' => count($items), 'itemListElement' => $items];
        }
        $faq = gstat_schema_faq($post->post_content);
        if ($faq) $graph[] = $faq;
    }
    echo '<script type="application/ld+json">' .
        wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
        '</script>' . "\n";
});

