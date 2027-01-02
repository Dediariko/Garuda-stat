<?php
/**
 * Garuda Stat — tema laporan data stat.garuda.website
 * Desain terkunci dari mockup 2026-12-20/21: gelap minimalis tanpa kapsul,
 * logo GARUDA /stat, menu desktop sebaris logo, hamburger mobile dua garis
 * tak sama panjang dengan panel solid, tabel ramping palet Garuda Themes,
 * tautan kontekstual saja (tanpa kotak Read also/Baca juga).
 */
if (!defined('ABSPATH')) exit;

/** Yoast SEO fondasi standar (pemilik, 2027-01-02): bila Yoast aktif,
 *  canonical/meta/OG/schema dasar/sitemap milik Yoast; tema hanya
 *  hreflang EN/ID, FAQ, ItemList, Dataset, breadcrumb News, news-sitemap. */
function gstat_yoast_active() { return defined('WPSEO_VERSION'); }
add_filter('wpseo_schema_article_post_types', function ($types) { return array_merge($types, ['statistik', 'news']); });
/* Locale per halaman (2027-01-02): Yoast memakai locale situs en_US untuk
   semua halaman; halaman ID wajib og:locale id_ID dan inLanguage id-ID. */
add_filter('wpseo_og_locale', function ($locale) {
    return function_exists('gstat_lang') && gstat_lang() === 'id' ? 'id_ID' : 'en_US';
});
add_filter('wpseo_schema_graph', function ($graph) {
    $lang = function_exists('gstat_lang') && gstat_lang() === 'id' ? 'id-ID' : 'en-US';
    $fix = function ($node) use (&$fix, $lang) {
        if (!is_array($node)) return $node;
        foreach ($node as $k => $v) {
            if ($k === 'inLanguage') $node[$k] = $lang;
            elseif (is_array($v)) $node[$k] = $fix($v);
        }
        return $node;
    };
    return $fix($graph);
}, 20);


add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo');
    register_nav_menus([
        'primary'    => __('Menu utama (EN)', 'garuda-stat'),
        'primary_id' => __('Menu utama (ID)', 'garuda-stat'),
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('garuda-stat', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
    wp_enqueue_script('garuda-stat', get_template_directory_uri() . '/assets/garuda-stat.js', [], wp_get_theme()->get('Version'), true);
});

/** Preload gambar hero (pemilik, 2026-12-28, aset gagal dimuat di
 *  Search Console): hero template hanya tampil di desktop >=861px
 *  (di HP .gstat-hero-bg display:none), jadi <picture> dan preload
 *  dibatasi media itu — render mobile Google tidak lagi mengunduh
 *  gambar yang tidak ditampilkan. Hero News tampil di semua lebar,
 *  preload tanpa batas media. */
add_action('wp_head', function () {
    if (!is_singular(['page', 'statistik', 'news']) || is_front_page()) return;
    $id = get_queried_object_id();
    if (!$id || !has_post_thumbnail($id)) return;
    $is_news = get_post_type($id) === 'news';
    if (!$is_news && !get_post_meta($id, '_gstat_hero_title', true)) return;
    $img = get_the_post_thumbnail_url($id, 'full');
    if (!$img) return;
    echo '<link rel="preload" as="image" href="' . esc_url($img) . '" fetchpriority="high"'
        . ($is_news ? '' : ' media="(min-width:861px)"') . '>' . "\n";
}, 1);

/** Bahasa halaman: meta _gstat_lang, slug id, atau default en. */
function gstat_lang() {
    if (is_post_type_archive('news') && (get_query_var('gstat_news_lang') === 'id' || (isset($_GET['lang']) && $_GET['lang'] === 'id'))) return 'id';
    $id = get_queried_object_id();
    if ($id) {
        $lang = get_post_meta($id, '_gstat_lang', true);
        if ($lang === 'id' || $lang === 'en') return $lang;
        $post = get_post($id);
        if ($post && $post->post_name === 'id') return 'id';
    }
    return 'en';
}

add_filter('language_attributes', function ($output) {
    return 'lang="' . (gstat_lang() === 'id' ? 'id' : 'en') . '"';
});

/** URL pengalih bahasa: ke pasangan halaman ini, bukan homepage.
 *  Pasangan dibaca dari _gstat_pair_id (dua arah: field di halaman ini,
 *  atau posting lain yang field-nya menunjuk ke halaman ini). Bila
 *  pasangan bahasa lain tidak terbit, kembalikan kosong: header tidak
 *  merender pilihan bahasa lain itu (bahasa saat ini tetap tampil).
 *  Homepage EN/ID adalah pasangan, arsip statistik/News/Top 10
 *  berpasangan lewat peta slug arsipnya. */
function gstat_lang_switch_url($target) {
    $target = $target === 'id' ? 'id' : 'en';
    $home = $target === 'id' ? home_url('/id/') : home_url('/');
    if (is_post_type_archive('statistik')) {
        return $target === 'id' ? home_url('/statistik/') : home_url('/statistics/');
    }
    if (is_post_type_archive('news')) {
        return $target === 'id' ? home_url('/berita/') : home_url('/news/');
    }
    if (is_front_page()) return $home;
    if (!is_singular()) return $target === gstat_lang() ? $home : '';
    $id = get_queried_object_id();
    $post = $id ? get_post($id) : null;
    if (!$post) return $target === gstat_lang() ? $home : '';
    if ($target === gstat_lang()) return get_permalink($post);
    $post_lang = function ($p) {
        $lang = get_post_meta($p->ID, '_gstat_lang', true);
        if ($lang === 'id' || $lang === 'en') return $lang;
        return $p->post_name === 'id' ? 'id' : 'en';
    };
    $pair = (int) get_post_meta($id, '_gstat_pair_id', true);
    if ($pair && $pair !== $id && get_post_status($pair) === 'publish') {
        $pair_post = get_post($pair);
        if ($pair_post && $post_lang($pair_post) === $target) {
            return get_permalink($pair_post);
        }
    }
    $reverse = get_posts([
        'post_type' => ['page', 'statistik', 'news'],
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_query' => [['key' => '_gstat_pair_id', 'value' => (string) $id]],
    ]);
    foreach ($reverse as $candidate) {
        if ($candidate->ID !== $id && $post_lang($candidate) === $target) {
            return get_permalink($candidate);
        }
    }
    $archive_pairs = [
        'statistik' => ['en' => '/statistics/', 'id' => '/statistik/'],
        'statistics' => ['en' => '/statistics/', 'id' => '/statistik/'],
        'top-10' => ['en' => '/top-10/', 'id' => '/10-teratas/'],
        '10-teratas' => ['en' => '/top-10/', 'id' => '/10-teratas/'],
    ];
    if (isset($archive_pairs[$post->post_name])) {
        return home_url($archive_pairs[$post->post_name][$target]);
    }
    /* Homepage EN (front page) dan ID (slug id) adalah pasangan. */
    if (is_front_page() || $post->post_name === 'id') return $home;
    return '';
}

/** CPT statistik (halaman hidup) + news (sumber angka). */
add_action('init', function () {
    register_post_type('statistik', [
        'labels' => ['name' => 'Statistics', 'singular_name' => 'Statistics'],
        'public' => true, 'has_archive' => true, 'show_in_rest' => true,
        'menu_icon' => 'dashicons-chart-bar',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'author'],
        'rewrite' => ['slug' => 'statistics'],
    ]);
    register_post_type('news', [
        'labels' => ['name' => 'News', 'singular_name' => 'News'],
        'public' => true, 'has_archive' => true, 'show_in_rest' => true,
        'menu_icon' => 'dashicons-megaphone',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'author'],
        'rewrite' => ['slug' => 'news'],
    ]);
    register_post_meta('news', '_gstat_source', ['show_in_rest' => true, 'single' => true, 'type' => 'string', 'auth_callback' => function () { return current_user_can('edit_posts'); }]);
    register_post_meta('news', '_gstat_lang', ['show_in_rest' => true, 'single' => true, 'type' => 'string', 'auth_callback' => function () { return current_user_can('edit_posts'); }]);
    register_post_meta('page', '_gstat_lang', ['show_in_rest' => true, 'single' => true, 'type' => 'string', 'auth_callback' => function () { return current_user_can('edit_posts'); }]);
    register_post_meta('statistik', '_gstat_lang', ['show_in_rest' => true, 'single' => true, 'type' => 'string', 'auth_callback' => function () { return current_user_can('edit_posts'); }]);
});

/** Media edisi: PDF komprehensif + CSV dataset memang diunggah ke Media
 *  (field dasbor menyuruh begitu), jadi mime-nya diizinkan eksplisit. */
add_filter('upload_mimes', function ($mimes) {
    $mimes['pdf'] = 'application/pdf';
    $mimes['csv'] = 'text/csv';
    return $mimes;
});
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename) {
    if (preg_match('/\.pdf$/i', $filename)) return ['ext' => 'pdf', 'type' => 'application/pdf', 'proper_filename' => $filename];
    if (preg_match('/\.csv$/i', $filename)) return ['ext' => 'csv', 'type' => 'text/csv', 'proper_filename' => $filename];
    return $data;
}, 10, 3);

/** Tabel tanpa outline proporsional: kelas gtable + jumlah kolom + aksen
 *  berputar, supaya CSS tema mengatur lebar kolom dan nilai selalu terlihat. */
add_filter('the_content', function ($content) {
    $colors = ['#FFD400', '#22D3EE', '#F472B6', '#A78BFA', '#FB923C', '#28C840'];
    $i = 0;
    /* Idempoten (pemilik, 2026-12-30, screenshot ruang kosong besar
       sesudah tabel Tahun/Indonesia): konten yang pernah tersimpan
       dari hasil render membawa pembungkus .gstat-tscroll-nya sendiri,
       lalu filter ini membungkus lagi tiap render — terukur tiga lapis
       bertumpuk, tiap lapis margin-bottom 30px + padding 8px, jadi
       ruang kosong sesudah tabel lebih dari 100px. Lepas pembungkus
       lama (satu atau bertumpuk) sebelum membungkus ulang sekali. */
    $content = preg_replace_callback(
        '#(?:<div class="gstat-tscroll">\s*)+(<table\b.*?</table>)(?:\s*</div>)+#s',
        function ($m) { return $m[1]; },
        $content
    );
    $content = preg_replace_callback('/<table\b([^>]*)>(.*?)<\/table>/s', function ($m) use (&$i, $colors) {
        $attrs = $m[1]; $inner = $m[2];
        preg_match_all('/<th[^>]*>(.*?)<\/th>/s', $inner, $ths);
        $heads = array_map(function ($h) { return trim(wp_strip_all_tags($h)); }, $ths[1]);
        $cols = max(1, count($heads));
        $classes = ['gtable', 'gstat-cols-' . $cols];
        /* Kolom peringkat (pemilik, 2026-12-30, preseden screenshot tabel
           provinsi: header "Peringkat 2025" bukan "#", jadi tidak kena
           gstat-hash-first dan kolom angka satu digit melebar 26% dari
           840px). Peringkat dikenali dari header peringkat/rank/nomor
           atau isi kolom pertama yang semuanya angka 1-3 digit. */
        $first_head = $heads[0] ?? '';
        $rank_first = (bool) preg_match('/^(#|no\.?|nomor|peringkat|rank|ranking)\b/iu', $first_head);
        if (!$rank_first && $cols >= 3) {
            preg_match_all('/<tr\b[^>]*>\s*<td\b[^>]*>(.*?)<\/td>/s', $inner, $first_cells);
            $vals = array_map(function ($v) { return trim(wp_strip_all_tags($v)); }, $first_cells[1]);
            $rank_first = count($vals) >= 3 && !array_filter($vals, function ($v) { return !preg_match('/^\d{1,3}$/', $v); });
        }
        if ($rank_first) $classes[] = 'gstat-hash-first';
        /* Kolom angka sempit (pemilik, 2026-12-30, screenshot tabel
           Indikator resmi/Angka/Basis: kolom ANGKA kosong selebar
           34% dari 560px geser, BASIS terpotong kanan). Header
           tahun/angka/nilai/persen/perubahan dan header tahun
           2022-2026 isinya pendek, jadi kolomnya ditandai sempit
           per posisi; ruangnya pindah ke kolom nama dan basis. */
        foreach ($heads as $hi => $head) {
            if (preg_match('/^(tahun|year|angka|nilai|value|persen|percent|percentage|perubahan|change|poin|points?)\b/iu', $head)
                || preg_match('/^\d{4}$/', $head)) {
                $classes[] = 'gstat-narrow-' . ($hi + 1);
            }
        }
        /* Tabel lebar umum (pemilik, 2026-12-26): 6+ kolom yang bukan
           tabel peringkat (# ...) tidak boleh memakai grid peringkat
           26px — kolom pertamanya nama sektor/negara, bukan nomor.
           Kelas gstat-wide membuat CSS menumpuknya berlabel di HP. */
        if ($cols >= 6 && !$rank_first) $classes[] = 'gstat-wide';
        $last = $heads ? end($heads) : '';
        if (preg_match('/value|nilai|rank|visits|change|share|users|reachable|reach|figure/i', $last)) $classes[] = 'gstat-num-last';
        if (preg_match('/class="([^"]*)"/', $attrs, $cm)) {
            $all = array_unique(array_filter(preg_split('/\s+/', trim($cm[1] . ' ' . implode(' ', $classes)))));
            $attrs = str_replace($cm[0], 'class="' . implode(' ', $all) . '"', $attrs);
        } else {
            $attrs .= ' class="' . implode(' ', $classes) . '"';
        }
        $inner = preg_replace_callback('/<tr>/', function () use (&$i, $colors) {
            $c = $colors[$i % count($colors)]; $i++;
            return '<tr style="--acc:' . $c . '">';
        }, $inner);
        /* Label kolom per sel (pemilik, 2026-12-21): di HP tabel lebar
           bertumpuk tanpa thead, jadi tiap sel membawa nama kolomnya
           (data-label) dan CSS menampilkannya di samping nilai. */
        if ($heads) {
            $inner = preg_replace_callback('/<tr\b[^>]*>(.*?)<\/tr>/s', function ($rm) use ($heads) {
                $col = 0;
                $row = preg_replace_callback('/<td\b([^>]*)>/', function ($tm) use (&$col, $heads) {
                    $label = $heads[$col] ?? '';
                    $col++;
                    if ($label === '' || strpos($tm[1], 'data-label') !== false || preg_match('/colspan\s*=\s*["\']?[2-9]/', $tm[1])) return $tm[0];
                    return '<td' . $tm[1] . ' data-label="' . esc_attr($label) . '">';
                }, $rm[1]);
                return str_replace($rm[1], $row, $rm[0]);
            }, $inner);
        }
        $table = '<table' . $attrs . '>' . $inner . '</table>';
        /* Pembungkus geser (pemilik, 2026-12-27, supersede muat-layar):
           tabel lebar (3+ kolom) di HP digeser kiri-kanan secara
           proporsional — kolom tidak menyempit sampai teks terputus
           per huruf, dan tidak dipaksa muat layar. Pengecualian yang
           memang muat tanpa pecah: tabel angka kunci #|statistik|nilai
           (3 kolom hash-first) dan kartu Top 10 (gstat-t10). */
        $hash_key = ($cols === 3 && $rank_first);
        $narrow_count = count(array_filter($classes, function ($c) { return strpos($c, 'gstat-narrow-') === 0; }));
        $fits_phone = $hash_key || ($cols === 3 && $narrow_count >= 1)
            || ($cols === 4 && $narrow_count >= 2)
            || ($cols === 5 && $narrow_count >= 4);
        if ($cols >= 3 && !$fits_phone && strpos($attrs, 'gstat-t10') === false) {
            $table = '<div class="gstat-tscroll">' . $table . '</div>';
        }
        return $table;
    }, $content);
    return $content;
});

/** Konten homepage/News/statistik adalah HTML terstruktur mockup: tanpa wpautop. */
add_action('wp', function () {
    if (is_front_page() || is_page(['id', 'statistik', 'best-websites-in-the-world']) || (is_page() && get_post_meta(get_queried_object_id(), '_gstat_top10_data', true)) || is_singular(['news', 'statistik'])) {
        remove_filter('the_content', 'wpautop');
    }
});

/** Arsip /statistics/ hanya versi EN; versi ID di halaman /statistik/. */
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && $q->is_post_type_archive('statistik')) {
        $q->set('meta_query', [['key' => '_gstat_lang', 'value' => 'en']]);
        /* Arsip = indeks lengkap: semua statistik tampil, tanpa pagination
           tersembunyi yang membuat halaman yatim dari crawl. */
        $q->set('posts_per_page', -1);
    }
    if (!is_admin() && $q->is_main_query() && $q->is_post_type_archive('news')) {
        $q->set('posts_per_page', -1);
        $q->set('orderby', 'date'); $q->set('order', 'DESC');
        /* Arsip News per bahasa tanpa mengubah URL dasar: /news/ = EN,
           /news/?lang=id = ID. Tidak lagi mencampur EN+ID. */
        $lang = (get_query_var('gstat_news_lang') === 'id' || (isset($_GET['lang']) && $_GET['lang'] === 'id')) ? 'id' : 'en';
        $q->set('meta_query', [['key' => '_gstat_lang', 'value' => $lang]]);
    }
});
/** Hero terstruktur pilar + statistik EN: judul/verdict/angka/caption/spark dari post meta, dirender template. */
add_action('init', function () {
    $hero_meta = ['_gstat_hero_title', '_gstat_hero_verdict', '_gstat_hero_big_label',
        '_gstat_hero_big_value', '_gstat_hero_big_decimals', '_gstat_hero_big_suffix',
        '_gstat_hero_caption', '_gstat_hero_spark', '_gstat_hero_spark_viewbox', '_gstat_schema_override'];
    foreach (['page', 'statistik'] as $type) {
        foreach ($hero_meta as $key) {
            register_post_meta($type, $key, ['show_in_rest' => true, 'single' => true, 'type' => 'string',
                'auth_callback' => function () { return current_user_can('edit_posts'); }]);
        }
    }
    foreach (['page', 'statistik', 'news'] as $type) {
        foreach (['_gstat_meta_description', '_gstat_pair_id', '_gstat_og_image'] as $key) {
            register_post_meta($type, $key, ['show_in_rest' => true, 'single' => true, 'type' => 'string',
                'auth_callback' => function () { return current_user_can('edit_posts'); }]);
        }
    }
    foreach (['_gstat_homepage', '_gstat_homepage_order', '_gstat_card_desc', '_gstat_card_accent',
              '_gstat_unpublished', '_gstat_unpublished_title', '_gstat_unpublished_text',
              '_gstat_unpublished_order', '_gstat_pdf_url', '_gstat_pdf_edition', '_gstat_pdf_editions',
              '_gstat_edition_of', '_gstat_edition_year', '_gstat_dataset_csv'] as $key) {
        register_post_meta('statistik', $key, ['show_in_rest' => true, 'single' => true, 'type' => 'string',
            'auth_callback' => function () { return current_user_can('edit_posts'); }]);
    }
    foreach (['page', 'statistik'] as $type) {
        foreach (['_gstat_top10', '_gstat_top10_order', '_gstat_top10_statistik', '_gstat_top10_data', '_gstat_pdf_url', '_gstat_pdf_edition', '_gstat_pdf_editions', '_gstat_dataset_csv'] as $key) {
            register_post_meta($type, $key, ['show_in_rest' => true, 'single' => true, 'type' => 'string',
                'auth_callback' => function () { return current_user_can('edit_posts'); }]);
        }
    }
});

/** Schema Article/FAQ dari post meta _gstat_schema (bukan script tempelan di isi). */
add_action('wp_head', function () {
    if (gstat_yoast_active()) return;
    if (!is_singular(['page', 'statistik'])) return;
    $schema = get_post_meta(get_queried_object_id(), '_gstat_schema_override', true);
    if ($schema) echo '<script type="application/ld+json">' . $schema . '</script>' . "\n";
});

/** Tautan badan ke arsip edisi yang belum terbit dilepas jadi teks
 *  biasa (pemilik, 2026-12-31): arsip tahun berjalan dijadwalkan
 *  terbit tahun berikutnya bertahap, halaman hidup tidak menaut
 *  arsip yang belum terbit. Tautan hidup lagi sendiri sesudah
 *  arsipnya terbit, tanpa edit konten. */
add_filter('the_content', function ($content) {
    if (strpos($content, '/statistics/') === false) return $content;
    static $future_slugs = null;
    if ($future_slugs === null) {
        $future_slugs = [];
        $future = get_posts(['post_type' => 'statistik', 'post_status' => 'future',
                             'posts_per_page' => -1, 'fields' => 'ids']);
        foreach ($future as $fid) $future_slugs[get_post_field('post_name', $fid)] = true;
    }
    if (!$future_slugs) return $content;
    return preg_replace_callback(
        '#<a\b[^>]*href="https://stat\.garuda\.website/statistics/([^"/]+)/"[^>]*>(.*?)</a>#s',
        function ($m) use ($future_slugs) {
            return isset($future_slugs[$m[1]]) ? $m[2] : $m[0];
        },
        $content
    );
}, 5);

/** Daftar arsip edisi PDF tahunan di awal halaman, tepat di bawah hero.
 *  Field dasbor _gstat_pdf_editions: JSON [{"year":2026,"label":"Desember 2026","url":"https://...pdf"}]
 *  atau baris "2026 | Desember 2026 | https://...pdf" per edisi. Edisi lama tetap
 *  tampil bertahun-tahun: orang yang menautkan edisi masa lalu tetap menemukan
 *  PDF-nya di halaman yang sama. Field lama _gstat_pdf_url/_gstat_pdf_edition
 *  tetap dibaca sebagai cadangan satu edisi. */
function gstat_pdf_editions_list($id) {
    $raw = trim((string) get_post_meta($id, '_gstat_pdf_editions', true));
    $items = [];
    if ($raw !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            foreach ($decoded as $row) {
                if (!is_array($row) || empty($row['url'])) continue;
                $items[] = ['year' => (int) ($row['year'] ?? 0),
                            'label' => sanitize_text_field($row['label'] ?? ''),
                            'value' => isset($row['value']) && is_numeric($row['value']) ? (float) $row['value'] : null,
                            'display' => sanitize_text_field($row['display'] ?? ''),
                            'metric' => sanitize_text_field($row['metric'] ?? ''),
                            'page' => esc_url_raw($row['page'] ?? ''),
                            'url' => esc_url_raw($row['url'])];
            }
        } else {
            foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
                $parts = array_map('trim', explode('|', $line));
                    if (count($parts) < 3 || !$parts[2]) continue;
                $items[] = ['year' => (int) $parts[0], 'label' => sanitize_text_field($parts[1]),
                                'value' => isset($parts[3]) && is_numeric(str_replace(',', '.', $parts[3])) ? (float) str_replace(',', '.', $parts[3]) : null,
                                'display' => sanitize_text_field($parts[4] ?? ''),
                                'metric' => sanitize_text_field($parts[5] ?? ''),
                            'page' => esc_url_raw($parts[6] ?? ''),
                            'url' => esc_url_raw($parts[2])];
            }
        }
    }
    if (!$items) {
        $url = get_post_meta($id, '_gstat_pdf_url', true);
        if ($url) {
            $label = (string) get_post_meta($id, '_gstat_pdf_edition', true);
            $year = 0;
            if (preg_match('/(20\d{2})/', $label . ' ' . $url, $m)) $year = (int) $m[1];
            $items[] = ['year' => $year, 'label' => $label, 'value' => null, 'display' => '', 'metric' => '', 'page' => '', 'url' => $url];
        }
    }
    /* Arsip online terbit setelah statistik berganti tahun (pemilik,
       2026-12-31): edisi tahun berjalan tidak tampil sebagai suplemen
       duplikat halaman hidup. Kartu edisi hanya tampil bila halaman
       arsipnya sudah terbit; edisi PDF tanpa halaman arsip hanya
       tampil untuk tahun-tahun sebelumnya. Kartu muncul sendiri
       sesudah arsipnya terbit, tanpa edit meta. */
    $current_year = (int) current_time('Y');
    $items = array_values(array_filter($items, function ($i) use ($current_year) {
        if (empty($i['url'])) return false;
        if (!empty($i['page'])) {
            $slug = trim((string) wp_parse_url($i['page'], PHP_URL_PATH), '/');
            $slug = basename($slug);
            $target = get_page_by_path($slug, OBJECT, 'statistik');
            if ($target) return $target->post_status === 'publish';
            return $i['year'] === 0 || $i['year'] < $current_year;
        }
        return $i['year'] === 0 || $i['year'] < $current_year;
    }));
    usort($items, function ($a, $b) { return $b['year'] <=> $a['year']; });
    return $items;
}
function gstat_pdf_edition_html($id = null) {
    $id = $id ?: get_queried_object_id();
    $items = gstat_pdf_editions_list($id);
    if (!$items) return '';
    $lang = get_post_meta($id, '_gstat_lang', true) ?: 'en';
    $head = $lang === 'id' ? 'Arsip edisi' : 'Edition archive';
    $word = $lang === 'id' ? 'Edisi PDF' : 'PDF edition';
    $archive_word = $lang === 'id' ? 'Arsip online' : 'Online archive';
    $note = $lang === 'id' ? 'Setiap edisi tersimpan sebagai halaman arsip online dan PDF komprehensif. Tautan edisi lama tetap hidup di halaman ini.'
                           : 'Every edition is kept as an online archive page and a comprehensive PDF. Past-edition links stay live on this page.';
    $accents = ['#FFD400', '#22D3EE', '#F472B6', '#A78BFA', '#FB923C', '#28C840'];
    $cards = '';
    foreach ($items as $i => $item) {
        $prev = $items[$i + 1] ?? null;
        $dir = '';
        if ($item['value'] !== null && $prev && $prev['value'] !== null && $prev['value'] != 0) {
            $pct = ($item['value'] - $prev['value']) / abs($prev['value']) * 100;
            $arrow = $pct > 0.05 ? '▲' : ($pct < -0.05 ? '▼' : '■');
            $cls = $pct > 0.05 ? 'up' : ($pct < -0.05 ? 'down' : 'flat');
            $num = number_format(abs($pct), 1, $lang === 'id' ? ',' : '.', '');
            $vs = $lang === 'id' ? 'vs ' . $prev['year'] : 'vs ' . $prev['year'];
            $dir = '<span class="gstat-ed-dir ' . $cls . '">' . $arrow . ' ' . esc_html($num) . '% ' . esc_html($vs) . '</span>';
        }
        $big = $item['display'] !== '' ? $item['display']
             : ($item['value'] !== null ? number_format($item['value'], 0, $lang === 'id' ? ',' : '.', $lang === 'id' ? '.' : ',') : '');
        $href = !empty($item['page']) ? $item['page'] : $item['url'];
        $cards .= '<div class="gstat-ed-card" style="--ed-accent:' . $accents[$i % count($accents)] . '">'
            . '<a class="gstat-ed-main" href="' . esc_url($href) . '">'
            . '<span class="gstat-ed-year">' . esc_html($item['year'] ?: $item['label']) . '</span>'
            . ($big !== '' ? '<span class="gstat-ed-big">' . esc_html($big) . '</span>' : '')
            . ($item['metric'] !== '' ? '<span class="gstat-ed-metric">' . esc_html($item['metric']) . '</span>' : '')
            . $dir . '</a>'
            /* Tautan arsip online tepat di dekat tautan edisi PDF (pemilik
               2026-12-26): edisi dibaca online sebagai halaman arsip yang
               tetap hidup, PDF komprehensifnya di sebelahnya. */
            . '<span class="gstat-ed-links">'
            . (!empty($item['page']) ? '<a class="gstat-ed-archive" href="' . esc_url($item['page']) . '">' . esc_html($archive_word) . ' ↗</a>' : '')
            . '<a class="gstat-ed-pdf" href="' . esc_url($item['url']) . '">' . esc_html($word . ($item['label'] && (string) $item['year'] !== $item['label'] ? ' · ' . $item['label'] : '')) . ' ↓</a>'
            . '</span>'
            . '</div>';
    }
    /* Grafik perbandingan antar tahun dari dataset edisi: hanya metrik yang
       sama dibandingkan dalam satu grafik; metrik berbeda dipisah berlabel. */
    $groups = [];
    foreach ($items as $item) {
        if ($item['value'] === null) continue;
        $groups[$item['metric'] ?: $head][] = $item;
    }
    $chart = '';
    if (count($items) > 1 && $groups) {
        $post = get_post($id);
        $chart_title = $lang === 'id' ? 'Perbandingan antar tahun' : 'Year-on-year comparison';
        $chart_note = $lang === 'id'
            ? 'Grafik dari dataset edisi halaman ini. Hanya metrik yang sama dibandingkan dalam satu grafik; metrik berbeda dipisah dan diberi label, tidak dicampur.'
            : 'Chart from this page edition dataset. Only the same metric is compared in one chart; different metrics are separated and labelled, never mixed.';
        $chart .= '<div class="gstat-ed-chart-wrap"><div class="gstat-ed-chart-head"><h3 class="gstat-ed-chart-title">'
            . esc_html($chart_title) . '</h3>'
            . (function_exists('gstat_toolbar_html') && $post ? gstat_toolbar_html($post, 'editions', $chart_note) : '')
            . '</div>';
        foreach ($groups as $metric => $rows) {
            usort($rows, function ($a, $b) { return $a['year'] <=> $b['year']; });
            $max = max(array_map(function ($r) { return abs($r['value']); }, $rows)) ?: 1;
            $metric_title = function_exists('mb_strtoupper') && function_exists('mb_substr')
                ? mb_strtoupper(mb_substr($metric, 0, 1)) . mb_substr($metric, 1)
                : ucfirst($metric);
            $chart .= '<section class="gstat-ed-group"><h4 class="gstat-ed-group-label" title="' . esc_attr($metric_title) . '">'
                . esc_html($metric_title) . '</h4>';
            foreach ($rows as $i => $r) {
                $w = max(4, abs($r['value']) / $max * 100);
                $disp = $r['display'] !== '' ? $r['display'] : $r['value'];
                $chart .= '<div class="gstat-ed-bar-row" data-year="' . esc_attr($r['year']) . '" data-metric="' . esc_attr($metric)
                    . '" data-value="' . esc_attr($r['value']) . '" data-display="' . esc_attr($disp) . '">'
                    . '<span class="gstat-ed-bar-year">' . esc_html($r['year']) . '</span>'
                    . '<span class="gstat-ed-bar-track"><span class="gstat-ed-bar" style="width:' . esc_attr(round($w, 1)) . '%;background:'
                    . $accents[$i % count($accents)] . '"></span></span>'
                    . '<span class="gstat-ed-bar-val">' . esc_html($disp) . '</span></div>';
            }
            $chart .= '</section>';
        }
        $chart .= '</div>';
    }
    return '<div class="gstat-pdfbar"><span class="gstat-pdf-edition">' . esc_html($head) . '</span>'
        . '<div class="gstat-ed-cards">' . $cards . '</div>' . $chart
        . '<span class="gstat-ed-note">' . esc_html($note) . '</span></div>';
}

/** Render hero Garuda /stat dari data post: kicker merek, judul, verdict, angka besar count-up, spark, caption, SCROLL. */

/** Breadcrumb halus di atas judul News saja (pemilik, 2026-12-31):
 *  menggantikan label NEWS dan tautan kembali, jalur sama dengan schema
 *  BreadcrumbList. Statistik, pilar, dan Top 10 tanpa breadcrumb.
 *  Judul pendek: judul hero atau judul sebelum titik dua. */
function gstat_breadcrumb_crumbs($id) {
    $post = get_post($id); if (!$post || $post->post_type !== 'news') return [];
    $lang = gstat_lang();
    $crumbs = [[$lang === 'id' ? 'Beranda' : 'Home', $lang === 'id' ? home_url('/id/') : home_url('/')]];
    $crumbs[] = ['News', $lang === 'id' ? home_url('/berita/') : home_url('/news/')];
    $short = get_post_meta($id, '_gstat_hero_title', true);
    if (!$short) { $short = get_the_title($id); $pos = mb_strpos($short, ':'); if ($pos !== false && $pos > 8) $short = mb_substr($short, 0, $pos); }
    $crumbs[] = [$short, get_permalink($id)];
    return $crumbs;
}
function gstat_breadcrumb_html() {
    /* Pemilik 2027-01-02: yang bentrok tema pakai Yoast, termasuk
       breadcrumb tampil News. Tema hanya membungkus gaya. */
    if (gstat_yoast_active() && function_exists('yoast_breadcrumb') && is_singular('news')) {
        $lang = gstat_lang();
        $bc = yoast_breadcrumb('<nav class="gstat-breadcrumb" aria-label="' . ($lang === 'id' ? 'Jejak halaman' : 'Breadcrumb') . '">', '</nav>', false);
        return $bc ?: '';
    }
    $crumbs = gstat_breadcrumb_crumbs(get_queried_object_id());
    if (count($crumbs) < 2) return '';
    $lang = gstat_lang();
    $out = '<nav class="gstat-breadcrumb" aria-label="' . ($lang === 'id' ? 'Jejak halaman' : 'Breadcrumb') . '"><ol>';
    foreach ($crumbs as $i => $c) {
        $last = $i === count($crumbs) - 1;
        $out .= '<li>' . ($last
            ? '<span aria-current="page">' . esc_html($c[0]) . '</span>'
            : '<a href="' . esc_url($c[1]) . '">' . esc_html($c[0]) . '</a>') . '</li>';
    }
    return $out . '</ol></nav>';
}

add_filter('wpseo_breadcrumb_links', function ($links) {
    if (!is_singular('news') || gstat_lang() !== 'id') return $links;
    foreach ($links as &$l) {
        if (($l['url'] ?? '') === home_url('/')) { $l['url'] = home_url('/id/'); $l['text'] = 'Beranda'; }
        if (($l['url'] ?? '') === home_url('/news/')) { $l['url'] = home_url('/berita/'); }
    }
    return $links;
});

function gstat_render_hero() {
    $id = get_queried_object_id();
    $title = get_post_meta($id, '_gstat_hero_title', true);
    /* Hero template hanya aktif bila Judul hero diisi. Angka besar tanpa judul hero
       tetap dipakai kartu homepage/arsip tanpa mengubah tampilan halaman. */
    if (!$title) return false;
    $verdict = get_post_meta($id, '_gstat_hero_verdict', true) ?: get_the_excerpt($id);
    $big_label = get_post_meta($id, '_gstat_hero_big_label', true);
    $value = get_post_meta($id, '_gstat_hero_big_value', true);
    $decimals = (int) get_post_meta($id, '_gstat_hero_big_decimals', true);
    $suffix = get_post_meta($id, '_gstat_hero_big_suffix', true);
    $caption = get_post_meta($id, '_gstat_hero_caption', true);
    $spark = get_post_meta($id, '_gstat_hero_spark', true);
    $spark_vb = get_post_meta($id, '_gstat_hero_spark_viewbox', true) ?: '0 0 420 54';
    $hero_img = get_the_post_thumbnail_url($id, 'full');
    $hero_src = $hero_img ? wp_get_attachment_image_src(get_post_thumbnail_id($id), 'full') : false;
    $hero_w = $hero_src ? (int) $hero_src[1] : 0;
    $hero_h = $hero_src ? (int) $hero_src[2] : 0;
    ?>
<?php echo '<' . 'header class="gstat-hero' . ($hero_img ? ' has-hero-img' : '') . (mb_strlen($title) > 34 ? ' gstat-hero-long' : '') . '">'; ?>
<?php if ($hero_img) : ?><picture class="gstat-hero-bg"><source media="(min-width:861px)" srcset="<?php echo esc_url($hero_img); ?>"><img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=="<?php if ($hero_w && $hero_h) : ?> width="<?php echo esc_attr($hero_w); ?>" height="<?php echo esc_attr($hero_h); ?>"<?php endif; ?> alt="" aria-hidden="true" fetchpriority="high" decoding="async"></picture><?php endif; ?>
<canvas class="ink" aria-hidden="true"></canvas>
<div class="gstat-hero-in">
<div class="gstat-hero-brand"><?php echo esc_html(get_theme_mod('gstat_hero_brand', 'DATA')); ?> <em><?php echo esc_html(get_theme_mod('gstat_hero_brand_suffix', '/report')); ?></em></div>
<h1><?php echo esc_html($title); ?></h1>
<?php if ($verdict) : ?><p class="verdict"><?php echo wp_kses($verdict, ['b' => [], 'strong' => [], 'em' => []]); ?></p><?php endif; ?>
<?php if ($big_label) : ?><div class="gstat-hero-biglabel"><?php echo esc_html($big_label); ?></div><?php endif; ?>
<?php if ($value !== '') : ?><div class="gstat-hero-big"><span data-countup="<?php echo esc_attr($value); ?>" data-decimals="<?php echo esc_attr($decimals); ?>" data-decimal-sep="<?php echo esc_attr(get_post_meta($id, '_gstat_lang', true) === 'id' ? ',' : '.'); ?>"><?php echo esc_html(number_format((float) $value, $decimals, get_post_meta($id, '_gstat_lang', true) === 'id' ? ',' : '.', '')); ?></span><small><?php echo esc_html($suffix); ?></small></div><?php endif; ?>
<?php if ($spark) : ?><svg class="gstat-hero-spark" viewBox="<?php echo esc_attr($spark_vb); ?>" aria-hidden="true"><path d="<?php echo esc_attr($spark); ?>"/></svg><?php endif; ?>
<?php if ($caption) : ?><p class="cap"><?php echo esc_html($caption); ?></p><?php endif; ?>
<?php echo gstat_share_html('top'); ?>
<a class="scrollcue" href="#chapters"><?php echo gstat_lang() === 'id' ? 'Gulir untuk data lengkap' : 'Scroll for the full data'; ?><span class="arrow" aria-hidden="true">↓</span></a>
</div>
</header>
    <?php
    return true;
}

/** Data explorer + checklist terstruktur di post meta; isi post cukup shortcode tema. */
add_action('init', function () {
    foreach (['page', 'statistik'] as $type) {
        foreach (['_gstat_explorer', '_gstat_checklist'] as $key) {
            register_post_meta($type, $key, ['show_in_rest' => true, 'single' => true, 'type' => 'string',
                'auth_callback' => function () { return current_user_can('edit_posts'); }]);
        }
    }
});

/** Satu kartu statistik dari data post: angka hero, judul hero/post,
 *  deskripsi kartu/excerpt, aksen, permalink. Dipakai homepage + arsip. */

/** Sistem tautan internal dari angka: peta domain -> slug statistik.
 *  Angka kunci (tabel pilar, kartu, baris Top 10, Rising/falling,
 *  Number of the day, explorer pilar) menaut langsung ke halaman
 *  statistiknya. Target hanya dipakai bila halaman statistiknya
 *  sudah terbit, jadi cluster baru otomatis tertaut tanpa edit manual. */
function gstat_stat_slug_for_domain($domain) {
    $map = [
        'google.com' => 'google-search-statistics', 'youtube.com' => 'youtube-statistics',
        'facebook.com' => 'facebook-statistics', 'instagram.com' => 'instagram-statistics',
        'chatgpt.com' => 'chatgpt-statistics', 'x.com' => 'x-statistics',
        'tiktok.com' => 'tiktok-statistics', 'whatsapp.com' => 'whatsapp-statistics',
        'bing.com' => 'bing-statistics', 'reddit.com' => 'reddit-statistics',
    ];
    return $map[strtolower(trim((string) $domain))] ?? '';
}
function gstat_stat_post_by_slug($slug) {
    static $cache = [];
    if (!$slug) return null;
    if (!array_key_exists($slug, $cache)) {
        $found = get_posts(['post_type' => 'statistik', 'name' => $slug,
            'post_status' => 'publish', 'posts_per_page' => 1]);
        $cache[$slug] = $found ? $found[0] : null;
    }
    return $cache[$slug];
}
function gstat_numlink($url, $number, $aria) {
    return '<a class="gstat-numlink" href="' . esc_url($url) . '" aria-label="' . esc_attr($aria) . '">'
        . esc_html($number) . '</a>';
}
/** Tabel pilar: sel angka kunjungan pada baris yang domainnya punya
 *  halaman statistik terbit otomatis menjadi tautan dari angkanya. */
add_filter('the_content', function ($content) {
    if (is_admin() || strpos($content, '<small>') === false) return $content;
    return preg_replace_callback(
        '#(<tr[^>]*><td>\d+</td><td><b>([^<]+)</b><small>([a-z0-9.-]+\.[a-z]+)</small></td><td>)([0-9]+(?:\.[0-9]+)?B)(</td>)#i',
        function ($m) {
            $post = gstat_stat_post_by_slug(gstat_stat_slug_for_domain($m[3]));
            if (!$post) return $m[0];
            $name = get_post_meta($post->ID, '_gstat_hero_title', true) ?: $m[2] . ' Statistics';
            return $m[1] . gstat_numlink(get_permalink($post), $m[4],
                $name . ': ' . $m[4] . ' monthly visits') . $m[5];
        }, $content);
}, 15);

function gstat_card_html($id) {
    $lang = get_post_meta($id, '_gstat_lang', true) ?: 'en';
    $value = get_post_meta($id, '_gstat_hero_big_value', true);
    $decimals = (int) get_post_meta($id, '_gstat_hero_big_decimals', true);
    $suffix = get_post_meta($id, '_gstat_hero_big_suffix', true);
    $number = $value === '' ? '' : number_format((float) $value, $decimals, $lang === 'id' ? ',' : '.', '') . $suffix;
    $title = get_post_meta($id, '_gstat_hero_title', true) ?: get_the_title($id);
    $desc = get_post_meta($id, '_gstat_card_desc', true) ?: get_the_excerpt($id);
    $accent = get_post_meta($id, '_gstat_card_accent', true);
    $style = $accent ? ' style="border-left-color:' . esc_attr($accent) . '"' : '';
    return '<a class="card" href="' . esc_url(get_permalink($id)) . '"' . $style
        . ' aria-label="' . esc_attr($title . ($number ? ': ' . $number : '')) . '">'
        . '<span class="tag">PLATFORM</span>'
        . '<div class="n">' . esc_html($number) . '<span class="narr" aria-hidden="true">↗</span></div>'
        . '<h3>' . esc_html($title) . '</h3>'
        . '<p>' . esc_html($desc) . '</p></a>';
}

/** [gstat_cards] — kartu statistik homepage otomatis dari data post statistik.
 *  Bahasa mengikuti halaman yang memuat shortcode. Hanya post publish yang
 *  ditandai "Tampil di homepage" di meta box, urut menurut "Urutan kartu". */
add_shortcode('gstat_cards', function () {
    $q = new WP_Query([
        'post_type' => 'statistik',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'meta_query' => [
            ['key' => '_gstat_lang', 'value' => gstat_lang()],
            ['key' => '_gstat_homepage', 'value' => '1'],
        ],
        'meta_key' => '_gstat_homepage_order',
        'orderby' => ['meta_value_num' => 'ASC', 'title' => 'ASC'],
    ]);
    if (!$q->have_posts()) return '';
    $out = '<div class="grid">';
    while ($q->have_posts()) { $q->the_post(); $out .= gstat_card_html(get_the_ID()); }
    $out .= '</div>';
    wp_reset_postdata();
    return $out;
});

/** [gstat_top10] — seksi Top 10: halaman/posting yang ditandai "Top 10"
 *  di meta box, baris bernomor kecil minimalis seperti Recent news.
 *  Bahasa mengikuti halaman; versi EN tanpa pasangan ID tetap tampil di
 *  homepage ID sampai versi Indonesianya dibuat. */
add_shortcode('gstat_top10', function ($atts) {
    /* Default 10 (pemilik, 2026-12-26): homepage hanya 10 daftar Top 10,
       sisanya di balik read more — sama seperti arsip Top 10. Pemakaian
       yang memang ingin semua baris bisa menulis limit="0". */
    $atts = shortcode_atts(['limit' => 10], $atts, 'gstat_top10');
    $limit = max(0, (int) $atts['limit']);
    $lang = gstat_lang();
    $q = new WP_Query([
        'post_type' => ['page', 'statistik'],
        'post_status' => 'publish',
        'posts_per_page' => 60,
        'meta_query' => [['key' => '_gstat_top10', 'value' => '1']],
        'meta_key' => '_gstat_top10_order',
        'orderby' => ['meta_value_num' => 'ASC', 'title' => 'ASC'],
    ]);
    if (!$q->have_posts()) return '';
    $rows = []; $n = 0;
    while ($q->have_posts()) {
        $q->the_post(); $id = get_the_ID();
        $item_lang = get_post_meta($id, '_gstat_lang', true) ?: 'en';
        if ($item_lang !== $lang) {
            $pair = (int) get_post_meta($id, '_gstat_pair_id', true);
            if (!($lang === 'id' && $item_lang === 'en' && !$pair)) continue;
        }
        $n++;
        $value = get_post_meta($id, '_gstat_hero_big_value', true);
        $number = $value === '' ? '' : number_format((float) $value,
            (int) get_post_meta($id, '_gstat_hero_big_decimals', true),
            $item_lang === 'id' ? ',' : '.', '')
            . get_post_meta($id, '_gstat_hero_big_suffix', true);
        $caption = get_post_meta($id, '_gstat_hero_caption', true);
        $title = get_post_meta($id, '_gstat_hero_title', true) ?: get_the_title($id);
        $stat_id = (int) get_post_meta($id, '_gstat_top10_statistik', true);
        $stat_url = $stat_id && get_post_status($stat_id) === 'publish'
            ? get_permalink($stat_id) : get_permalink($id);
        $small = $number
            ? gstat_numlink($stat_url, $number, $title . ': ' . $number)
              . ($caption ? ' ' . esc_html($caption) : '')
            : esc_html(get_the_excerpt($id));
        $rows[] = '<section class="chap"><div class="chaphead">'
            . '<span class="num">' . esc_html(sprintf('%02d', $n)) . '</span>'
            . '<span class="tt"><strong><a href="' . esc_url(get_permalink($id)) . '">'
            . esc_html($title) . '</a></strong>'
            . '<small>' . $small . '</small></span>'
            . '<a class="arr" href="' . esc_url(get_permalink($id)) . '" aria-hidden="true" tabindex="-1">↗</a>'
            . '</div></section>';
    }
    wp_reset_postdata();
    if (!$n) return '';
    $out = '<div style="margin-top:36px">';
    if ($limit && $n > $limit) {
        /* Homepage + arsip Top 10 (pemilik, 2026-12-23 & 2026-12-26):
           tampil 10 baris pertama, sisanya di balik read more.
           <details> tanpa JS, tautan tetap ada di HTML untuk perayap. */
        $out .= implode('', array_slice($rows, 0, $limit));
        $more = $lang === 'id' ? 'Baca selengkapnya' : 'Read more';
        $out .= '<details class="gstat-more"><summary>' . esc_html($more)
            . ' <span aria-hidden="true">↓</span></summary>'
            . implode('', array_slice($rows, $limit)) . '</details>';
    } else {
        $out .= implode('', $rows);
    }
    return $out . '</div>';
});


/** Tanggal News ringkas per bahasa; label manual opsional untuk data bulanan
 *  (mis. "Okt 2026" bila hari pastinya tidak diterbitkan sumber). */
function gstat_news_date_label($id) {
    $label = get_post_meta($id, '_gstat_date_label', true);
    if ($label) return $label;
    $lang = get_post_meta($id, '_gstat_lang', true) ?: 'en';
    if ($lang === 'id') {
        $bulan = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
        return get_the_date('j', $id) . ' ' . $bulan[(int) get_the_date('n', $id)] . ' ' . get_the_date('Y', $id);
    }
    return get_the_date('j M Y', $id);
}

/** [gstat_number_of_day] — Angka hari ini otomatis dari post News.
 *  Dipilih: News publish bahasa sama yang ditandai "Jadikan Number of the day"
 *  di meta box, terbaru menang. Cadangan: News publish terbaru yang punya
 *  angka besar. Angka/satuan/caption dibaca dari field News tersebut. */
add_shortcode('gstat_number_of_day', function () {
    $base = ['post_type' => 'news', 'post_status' => 'publish', 'posts_per_page' => 1,
             'orderby' => 'date', 'order' => 'DESC'];
    $q = new WP_Query($base + ['meta_query' => [
        ['key' => '_gstat_lang', 'value' => gstat_lang()],
        ['key' => '_gstat_number_day', 'value' => '1'],
    ]]);
    if (!$q->have_posts()) {
        $q = new WP_Query($base + ['meta_query' => [
            ['key' => '_gstat_lang', 'value' => gstat_lang()],
            ['key' => '_gstat_number_value', 'value' => '', 'compare' => '!='],
        ]]);
    }
    if (!$q->have_posts()) return '';
    $q->the_post(); $id = get_the_ID();
    $number = get_post_meta($id, '_gstat_number_value', true) . get_post_meta($id, '_gstat_number_suffix', true);
    $caption = get_post_meta($id, '_gstat_number_caption', true) ?: get_the_excerpt($id);
    $rel = (int) get_post_meta($id, '_gstat_related_statistik', true);
    $target = $rel && get_post_status($rel) === 'publish' ? get_permalink($rel) : get_permalink($id);
    $out = '<div class="big" style="color:#FB923C">'
         . gstat_numlink($target, $number, get_the_title($id) . ': ' . $number) . '</div>'
         . '<p class="lead">' . esc_html($caption) . '</p>';
    wp_reset_postdata();
    return $out;
});

/** [gstat_recent_news] — News terbaru otomatis: 3 News publish bahasa sama,
 *  urut tanggal kejadian terbaru, baris bernomor kecil minimalis. */
add_shortcode('gstat_recent_news', function () {
    $q = new WP_Query([
        'post_type' => 'news', 'post_status' => 'publish', 'posts_per_page' => 3,
        'orderby' => 'date', 'order' => 'DESC',
        'meta_query' => ['relation' => 'AND',
            ['key' => '_gstat_lang', 'value' => gstat_lang()],
            ['relation' => 'OR',
                ['key' => '_gstat_recent_hide', 'value' => '1', 'compare' => '!='],
                ['key' => '_gstat_recent_hide', 'compare' => 'NOT EXISTS']]],
    ]);
    if (!$q->have_posts()) return '';
    $out = '<div style="margin-top:36px">'; $n = 0;
    while ($q->have_posts()) {
        $q->the_post(); $n++; $id = get_the_ID();
        $src = get_post_meta($id, '_gstat_source_name', true) ?: get_post_meta($id, '_gstat_source', true);
        $small = esc_html(gstat_news_date_label($id) . ($src ? ' · ' . $src : ''));
        $rel = (int) get_post_meta($id, '_gstat_related_statistik', true);
        $num = get_post_meta($id, '_gstat_number_value', true)
            . get_post_meta($id, '_gstat_number_suffix', true);
        if ($rel && $num && get_post_status($rel) === 'publish') {
            $small = gstat_numlink(get_permalink($rel), $num, get_the_title($rel) . ': ' . $num)
                . ' · ' . $small;
        }
        $out .= '<section class="chap"><div class="chaphead">'
            . '<span class="num">' . esc_html(sprintf('%02d', $n)) . '</span>'
            . '<span class="tt"><strong><a href="' . esc_url(get_permalink($id)) . '">'
            . esc_html(get_the_title($id)) . '</a></strong>'
            . '<small>' . $small . '</small></span>'
            . '<a class="arr" href="' . esc_url(get_permalink($id)) . '" aria-hidden="true" tabindex="-1">↗</a>'
            . '</div></section>';
    }
    $out .= '</div>';
    wp_reset_postdata();
    return $out;
});

/** [gstat_rising_falling] — Yang naik, yang turun otomatis: News publish
 *  bahasa sama yang ditandai "Tampil di Rising/falling" di meta box, urut
 *  field urutan. Baris: judul (atau judul baris opsional), tanggal · sumber
 *  · arah, tautan ke News-nya. */
add_shortcode('gstat_rising_falling', function () {
    $lang = gstat_lang();
    $q = new WP_Query([
        'post_type' => 'news', 'post_status' => 'publish', 'posts_per_page' => 6,
        'meta_query' => [
            ['key' => '_gstat_lang', 'value' => $lang],
            ['key' => '_gstat_rising', 'value' => '1'],
        ],
        'meta_key' => '_gstat_rising_order',
        'orderby' => ['meta_value_num' => 'ASC', 'date' => 'DESC'],
    ]);
    if (!$q->have_posts()) return '';
    $labels = [
        'en' => ['naik' => 'rising', 'turun' => 'falling', 'diam' => 'falling silent'],
        'id' => ['naik' => 'naik', 'turun' => 'turun', 'diam' => 'diam'],
    ];
    $out = '<div style="margin-top:36px">'; $n = 0;
    while ($q->have_posts()) {
        $q->the_post(); $n++; $id = get_the_ID();
        $title = get_post_meta($id, '_gstat_rising_title', true) ?: get_the_title($id);
        $src = get_post_meta($id, '_gstat_rising_source_label', true)
            ?: get_post_meta($id, '_gstat_source_name', true)
            ?: get_post_meta($id, '_gstat_source', true);
        $dir = get_post_meta($id, '_gstat_rising_direction', true) ?: 'naik';
        $dir_label = get_post_meta($id, '_gstat_rising_direction_label', true)
            ?: ($labels[$lang][$dir] ?? $dir);
        $small = esc_html(gstat_news_date_label($id) . ($src ? ' · ' . $src : '') . ' · ' . $dir_label);
        $rel = (int) get_post_meta($id, '_gstat_related_statistik', true);
        $num = get_post_meta($id, '_gstat_number_value', true)
            . get_post_meta($id, '_gstat_number_suffix', true);
        if ($rel && $num && get_post_status($rel) === 'publish') {
            $small = gstat_numlink(get_permalink($rel), $num, get_the_title($rel) . ': ' . $num)
                . ' · ' . $small;
        }
        $out .= '<section class="chap"><div class="chaphead">'
            . '<span class="num">' . esc_html(sprintf('%02d', $n)) . '</span>'
            . '<span class="tt"><strong><a href="' . esc_url(get_permalink($id)) . '">'
            . esc_html($title) . '</a></strong>'
            . '<small>' . $small . '</small></span>'
            . '<a class="arr" href="' . esc_url(get_permalink($id)) . '" aria-hidden="true" tabindex="-1">↗</a>'
            . '</div></section>';
    }
    $out .= '</div>';
    wp_reset_postdata();
    return $out;
});

/** [gstat_unpublished] — Yang tidak diterbitkan perusahaan otomatis:
 *  statistik publish bahasa sama yang ditandai "Tampil di What companies
 *  don't publish" di meta box, urut field urutan. Baris bernomor kecil
 *  minimalis, tautan ke halaman statistiknya sendiri. */
add_shortcode('gstat_unpublished', function () {
    $q = new WP_Query([
        'post_type' => 'statistik', 'post_status' => 'publish', 'posts_per_page' => 6,
        'meta_query' => [
            ['key' => '_gstat_lang', 'value' => gstat_lang()],
            ['key' => '_gstat_unpublished', 'value' => '1'],
        ],
        'meta_key' => '_gstat_unpublished_order',
        'orderby' => ['meta_value_num' => 'ASC', 'title' => 'ASC'],
    ]);
    if (!$q->have_posts()) return '';
    $out = '<div style="margin-top:36px">'; $n = 0;
    while ($q->have_posts()) {
        $q->the_post(); $n++; $id = get_the_ID();
        $title = get_post_meta($id, '_gstat_unpublished_title', true)
            ?: get_post_meta($id, '_gstat_hero_title', true) ?: get_the_title($id);
        $small = get_post_meta($id, '_gstat_unpublished_text', true);
        $out .= '<section class="chap"><a class="chaphead" href="' . esc_url(get_permalink($id)) . '">'
            . '<span class="num">' . esc_html(sprintf('%02d', $n)) . '</span>'
            . '<span class="tt"><strong>' . esc_html($title) . '</strong>'
            . ($small ? '<small>' . esc_html($small) . '</small>' : '') . '</span>'
            . '<span class="arr">↗</span></a></section>';
    }
    $out .= '</div>';
    wp_reset_postdata();
    return $out;
});

/** [gstat_stats_count] — angka hero homepage otomatis: halaman statistik
 *  hidup publish EN+ID (arsip edisi dan payung tahunan tidak dihitung, draft tidak dihitung), label mengikuti bahasa
 *  halaman, bulan/tahun mengikuti tanggal sekarang. */
add_shortcode('gstat_stats_count', function () {
    $ids = get_posts(['post_type' => 'statistik', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids']);
    $n = 0;
    foreach ($ids as $sid) {
        $edition_of = (int) get_post_meta($sid, '_gstat_edition_of', true);
        if ($edition_of && $edition_of !== $sid) continue; // arsip edisi, bukan halaman hidup
        // Payung tahunan (Digital Indonesia YYYY) jenis terpisah dari halaman statistik hidup.
        if (preg_match('/^digital-indonesia-\d{4}$/', get_post_field('post_name', $sid))) continue;
        $n++;
    }
    $lang = gstat_lang();
    $now = current_datetime();
    $months = $lang === 'id'
        ? ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
        : ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    $label = $lang === 'id' ? 'halaman statistik' : ($n === 1 ? 'statistics page' : 'statistics pages');
    return '<div class="big" data-count>' . esc_html($n) . '</div>'
        . '<div class="cap">' . esc_html($label . ' · ' . $months[(int) $now->format('n') - 1] . ' ' . $now->format('Y')) . '</div>';
});

/** Meta description bersih dari data post: field khusus bila diisi, lalu
 *  excerpt, lalu verdict hero statistik. Tanpa shortcode/markup, dipangkas
 *  rapi ±160 karakter tanpa memotong kata. */
function gstat_meta_description($id) {
    $desc = get_post_meta($id, '_gstat_meta_description', true);
    if (!$desc) $desc = get_the_excerpt($id);
    if (!$desc) $desc = get_post_meta($id, '_gstat_hero_verdict', true);
    $desc = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags(strip_shortcodes((string) $desc))));
    if (mb_strlen($desc) > 160) {
        $cut = mb_substr($desc, 0, 157);
        $pos = mb_strrpos($cut, ' ');
        $desc = ($pos ? mb_substr($cut, 0, $pos) : $cut) . '…';
    }
    return $desc;
}

/** Meta description + hreflang + OG/Twitter otomatis dari data post.
 *  Satu sumber data, tanpa tag duplikat; canonical tetap dari WordPress. */
add_action('wp_head', function () {
    if (!is_singular(['page', 'statistik', 'news'])) return;
    $id = get_queried_object_id();
    $lang = gstat_lang();
    $desc = gstat_meta_description($id);
    $url = get_permalink($id);
    /* Gambar share khusus 1200x630 (pemilik, 2026-12-21): navy, angka
       besar, judul — pratinjau share indah dan terbaca. Mengalahkan
       gambar unggulan untuk og:image/twitter:image saja. */
    $img = get_post_meta($id, '_gstat_og_image', true);
    $og_custom = (bool) $img;
    if (!$img) $img = get_the_post_thumbnail_url($id, 'full');
    if (!$img) $img = gstat_og_fallback_image();
    if ($desc && !gstat_yoast_active()) echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    $pair = (int) get_post_meta($id, '_gstat_pair_id', true);
    $urls = null;
    if ($pair && get_post_status($pair) === 'publish') {
        $pair_lang = get_post_meta($pair, '_gstat_lang', true) ?: ($lang === 'en' ? 'id' : 'en');
        $urls = [$lang => $url, $pair_lang => get_permalink($pair)];
    } else {
        /* Halaman arsip berpasangan lewat peta slug (sama dengan pengalih
           bahasa): /statistik/ <-> /statistics/, /top-10/ <-> /10-teratas/,
           homepage EN <-> ID. Tanpa field pasangan pun hreflang keluar. */
        $slug = get_post_field('post_name', $id);
        $archive_pairs = [
            'statistik' => ['en' => home_url('/statistics/'), 'id' => home_url('/statistik/')],
            'top-10' => ['en' => home_url('/top-10/'), 'id' => home_url('/10-teratas/')],
            '10-teratas' => ['en' => home_url('/top-10/'), 'id' => home_url('/10-teratas/')],
            'id' => ['en' => home_url('/'), 'id' => home_url('/id/')],
        ];
        if (is_front_page()) $urls = ['en' => home_url('/'), 'id' => home_url('/id/')];
        elseif (isset($archive_pairs[$slug])) $urls = $archive_pairs[$slug];
        /* Tanpa pasangan bahasa: hreflang mandiri (self-referencing) +
           x-default ke diri sendiri, sesuai anjuran Google. Halaman ID
           boleh berdiri sendiri tanpa versi EN. */
        else $urls = [$lang => $url];
    }
    if ($urls) {
        foreach (['en', 'id'] as $l) {
            if (!empty($urls[$l])) echo '<link rel="alternate" hreflang="' . $l . '" href="' . esc_url($urls[$l]) . '">' . "\n";
        }
        $xdefault = !empty($urls['en']) ? $urls['en'] : $url;
        echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($xdefault) . '">' . "\n";
    }
    if (gstat_yoast_active()) return; // OG/Twitter milik Yoast, hreflang di atas tetap tema
    $type = is_front_page() || in_array(get_post_field('post_name', $id), ['id', 'statistik', 'top-10', '10-teratas'], true) ? 'website' : 'article';
    echo '<meta property="og:title" content="' . esc_attr(get_the_title($id)) . '">' . "\n";
    if ($desc) echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:type" content="' . $type . '">' . "\n";
    echo '<meta property="og:locale" content="' . ($lang === 'id' ? 'id_ID' : 'en_US') . '">' . "\n";
    echo '<meta property="og:site_name" content="GARUDA /stat">' . "\n";
    if ($img) {
        echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
        $thumb_id = get_post_thumbnail_id($id);
        $meta = $thumb_id ? wp_get_attachment_metadata($thumb_id) : null;
        if ($og_custom) {
            echo '<meta property="og:image:width" content="1200">' . "\n";
            echo '<meta property="og:image:height" content="630">' . "\n";
        } else {
            if (!empty($meta['width'])) echo '<meta property="og:image:width" content="' . (int) $meta['width'] . '">' . "\n";
            if (!empty($meta['height'])) echo '<meta property="og:image:height" content="' . (int) $meta['height'] . '">' . "\n";
        }
        $alt = $og_custom ? get_the_title($id) : ($thumb_id ? get_post_meta($thumb_id, '_wp_attachment_image_alt', true) : '');
        if ($alt) echo '<meta property="og:image:alt" content="' . esc_attr($alt) . '">' . "\n";
    }
    if ($urls) echo '<meta property="og:locale:alternate" content="' . ($lang === 'id' ? 'en_US' : 'id_ID') . '">' . "\n";
    if ($type === 'article') {
        echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c', $id)) . '">' . "\n";
        echo '<meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c', $id)) . '">' . "\n";
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr(get_the_title($id)) . '">' . "\n";
    if ($desc) echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
    if ($img) echo '<meta name="twitter:image" content="' . esc_url($img) . '">' . "\n";
});

/** Ikon kendali ala Cloudflare Radar + sematkan (pemilik, 2026-12-21):
 *  ⓘ Info, ⤢ Perbesar, ••• Menu (Unduh CSV, Kutip angka ini, Salin
 *  tautan, Sematkan) di penjelajah data dan tabel angka kunci semua
 *  halaman statistik/pilar. Semua dari data post — penulis tidak menulis
 *  apa pun. Pola semat mengikuti Garuda Blog: iframe ringan tinggi tetap,
 *  textarea kode + tombol "Salin kode semat". Di dalam widget tidak ada
 *  baris atribusi sumber (pemilik, 2026-12-31); kredit hanya di luar
 *  iframe pada kode salin pilot eksternal. */
function gstat_is_stat_page($post) {
    if (!$post) return false;
    if ($post->post_type === 'statistik') return true;
    return $post->post_type === 'page'
        && (get_page_template_slug($post) === 'page-pilar.php'
            || get_post_meta($post->ID, '_gstat_explorer', true));
}
function gstat_post_lang($post) {
    return get_post_meta($post->ID, '_gstat_lang', true) === 'id' ? 'id' : 'en';
}
function gstat_labels($lang) {
    return $lang === 'id' ? [
        'info' => 'Info', 'expand' => 'Perbesar', 'menu' => 'Menu',
        'csv' => 'Unduh CSV', 'cite' => 'Kutipan siap tempel',
        'link' => 'Salin tautan', 'embed' => 'Sematkan',
        'copy_embed' => 'Salin kode semat', 'copied' => 'Tersalin',
        'close' => 'Tutup', 'info_title' => 'Metodologi & sumber',
        'key_figure' => 'Angka utama', 'updated' => 'Diperbarui',
        'embed_title' => 'Data siap disematkan',
        'embed_subtitle' => 'Data penting yang layak dikutip, bebas disematkan. Judul di dalam widget menaut ke artikel asalnya.',
        'embed_preview' => 'Pratinjau di situs Anda', 'embed_site' => 'situs-anda.com',
        'embed_width' => 'Lebar', 'embed_height' => 'Tinggi', 'embed_theme' => 'Tema',
        'embed_responsive' => 'Responsif', 'embed_compact' => 'Ringkas', 'embed_wide' => 'Lebar',
        'embed_standard' => 'Standar', 'embed_tall' => 'Tinggi',
        'embed_auto' => 'Otomatis', 'embed_dark' => 'Gelap', 'embed_light' => 'Terang',
        'embed_note' => 'Satu iframe ringan, tinggi tetap sejak awal agar halaman penyemat tidak melompat.',
        'kind_hero' => 'Angka utama', 'kind_table' => 'Tabel angka kunci',
        'kind_explorer' => 'Penjelajah data', 'kind_editions' => 'Grafik perbandingan antar tahun',
        'source' => 'Sumber',
    ] : [
        'info' => 'Info', 'expand' => 'Expand', 'menu' => 'Menu',
        'csv' => 'Download CSV', 'cite' => 'Ready-to-paste citation',
        'link' => 'Copy link', 'embed' => 'Embed',
        'copy_embed' => 'Copy embed code', 'copied' => 'Copied',
        'close' => 'Close', 'info_title' => 'Methodology & sources',
        'key_figure' => 'Key figure', 'updated' => 'Updated',
        'embed_title' => 'Data ready to embed',
        'embed_subtitle' => 'Important data worth citing, free to embed. The title inside the widget links to the source article.',
        'embed_preview' => 'Preview on your site', 'embed_site' => 'your-site.com',
        'embed_width' => 'Width', 'embed_height' => 'Height', 'embed_theme' => 'Theme',
        'embed_responsive' => 'Responsive', 'embed_compact' => 'Compact', 'embed_wide' => 'Wide',
        'embed_standard' => 'Standard', 'embed_tall' => 'Tall',
        'embed_auto' => 'Auto', 'embed_dark' => 'Dark', 'embed_light' => 'Light',
        'embed_note' => 'One lightweight iframe with a fixed height from the start, so the host page does not jump.',
        'kind_hero' => 'Key figure', 'kind_table' => 'Key figures table',
        'kind_explorer' => 'Data explorer', 'kind_editions' => 'Year-on-year comparison chart',
        'source' => 'Source',
    ];
}
function gstat_updated_label($post, $lang) {
    $months = $lang === 'id'
        ? ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
        : ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    $ts = get_post_modified_time('U', false, $post);
    return date('j', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}
function gstat_hero_number($post, $lang) {
    $value = get_post_meta($post->ID, '_gstat_hero_big_value', true);
    if ($value === '') return '';
    $decimals = (int) get_post_meta($post->ID, '_gstat_hero_big_decimals', true);
    return number_format((float) $value, $decimals, $lang === 'id' ? ',' : '.', '')
        . get_post_meta($post->ID, '_gstat_hero_big_suffix', true);
}
/** Teks kutipan siap tempel dari data post (dipakai tombol kutip + menu •••). */
function gstat_cite_text($post) {
    $lang = gstat_post_lang($post);
    $title = get_post_meta($post->ID, '_gstat_hero_title', true) ?: get_the_title($post);
    $site = get_theme_mod('gstat_cite_name', '') ?: get_bloginfo('name');
    $date = gstat_updated_label($post, $lang);
    return $lang === 'id'
        ? $title . ' — ' . $site . ', diperbarui ' . $date . '. ' . get_permalink($post)
        : $title . ' — ' . $site . ', updated ' . $date . '. ' . get_permalink($post);
}
/** Paragraf metodologi dari isi post: seksi Metodologi/Methodology,
 *  tiga paragraf pertama. Kosong bila seksi tidak ada. */
function gstat_methodology_paras($post) {
    if (!preg_match('/<h[23][^>]*>\s*(?:Metodologi|Methodology)\s*<\/h[23]>(.*?)(?=<h[23]|\z)/s', $post->post_content, $m)) return [];
    if (!preg_match_all('/<p[^>]*>(.*?)<\/p>/s', $m[1], $ps)) return [];
    $out = [];
    foreach ($ps[1] as $p) {
        $t = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($p)));
        if ($t) $out[] = $t;
        if (count($out) >= 3) break;
    }
    return $out;
}
function gstat_embed_url($post, $kind = '', $theme = 'auto') {
    $args = ['gstat_embed' => '1'];
    if ($kind) $args['gstat_kind'] = $kind;
    if (in_array($theme, ['auto', 'dark', 'light'], true)) $args['gstat_theme'] = $theme;
    return add_query_arg($args, get_permalink($post));
}
function gstat_embed_height($kind = '') { return $kind === 'hero' ? 520 : ($kind === 'table' ? 980 : 800); }
/* Pilot embed 2026-12-31: baris kredit DI LUAR iframe dalam kode salin
   hanya untuk slug ini (kluster Instagram, dipilih karena News
   pendukungnya terbukti peringkat halaman 1 Google untuk kata kunci
   relevan, bukan asal populer), supaya tautannya jadi backlink halaman penyemat
   (tautan di dalam iframe tidak dihitung). Sapuan menunggu vonis pilot
   28 hari; perluas lewat filter ini, bukan sunting daftar di tempat lain. */
function gstat_embed_credit_slugs() {
    return (array) apply_filters('gstat_embed_credit_slugs', ['statistik-instagram']);
}
function gstat_embed_has_credit($post) {
    return in_array($post->post_name, gstat_embed_credit_slugs(), true);
}
function gstat_embed_credit_html($post, $title) {
    return '<p style="margin:6px 0 0;font:12px/1.5 -apple-system,\'Segoe UI\',Roboto,sans-serif;color:#5b6b7a">Data: <a href="'
        . esc_url(get_permalink($post)) . '" style="color:#0e7490;text-decoration:underline">'
        . esc_html($title) . '</a> by <a href="' . esc_url(home_url('/'))
        . '" style="color:#0e7490;text-decoration:underline">GARUDA /stat</a></p>';
}
/* Tinggi embed menyesuaikan isi (pemilik, 2026-12-31): widget mengirim
   tinggi aslinya ke halaman penyemat, skrip kecil ini memasangnya ke
   iframe, jadi tidak ada ruang kosong sisa di bawah grafik. */
function gstat_embed_resize_script() {
    return '<script>(function(){if(window.__gstatEmbedResize)return;window.__gstatEmbedResize=1;'
        . 'window.addEventListener("message",function(e){if(!e.data||!e.data.gstatEmbedHeight)return;'
        . 'document.querySelectorAll("iframe[data-gstat-embed]").forEach(function(f){'
        . 'if(f.contentWindow===e.source){f.style.height=e.data.gstatEmbedHeight+"px";f.height=e.data.gstatEmbedHeight;}});});})();</script>';
}
function gstat_embed_code($post, $kind = '') {
    $title = get_post_meta($post->ID, '_gstat_hero_title', true) ?: get_the_title($post);
    $h = gstat_embed_height($kind);
    /* data-no-lazy="1": tanpa itu LiteSpeed di situs penyemat mengubah src
       jadi about:blank dan grafik kosong (pelajaran Garuda Blog). */
    $code = '<iframe src="' . esc_url(gstat_embed_url($post, $kind)) . '" data-no-lazy="1" data-gstat-embed="1" width="100%" height="' . $h
        . '" style="display:block;border:0;width:100%;max-width:100%;height:' . $h . 'px" title="' . esc_attr($title)
        . '" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>' . gstat_embed_resize_script();
    if (gstat_embed_has_credit($post)) $code .= gstat_embed_credit_html($post, $title);
    return $code;
}
/* Panel penjelajah sebagian halaman statistik tersimpan sebagai HTML jadi
   di konten pos, toolbar-nya ikut membeku dari tema lama. Filter akhir ini
   menyelaraskan kode salin tersimpan itu dengan gstat_embed_code():
   data-no-lazy di semua halaman, kredit + flag modal hanya slug pilot.
   Idempoten: toolbar runtime yang sudah benar tidak disentuh. */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular() || strpos($content, 'gstat_embed=1') === false) return $content;
    $post = get_post();
    if (!$post || !gstat_is_stat_page($post)) return $content;
    $credit = gstat_embed_has_credit($post);
    if ($credit) {
        $content = preg_replace_callback('/<div class="gstat-tools"[^>]*>/', function ($m) {
            return strpos($m[0], 'data-embed-credit') === false
                ? substr($m[0], 0, -1) . ' data-embed-credit="1">'
                : $m[0];
        }, $content);
    }
    $title = get_post_meta($post->ID, '_gstat_hero_title', true) ?: get_the_title($post);
    return preg_replace_callback('/(<textarea[^>]*>)(.*?)(<\/textarea>)/s', function ($m) use ($post, $credit, $title) {
        $code = $m[2];
        if (strpos($code, 'gstat_embed=1') === false) return $m[0];
        /* Isi textarea ter-encode entitas (&lt;iframe src=&quot;...). */
        if (strpos($code, 'data-no-lazy') === false) {
            $code = preg_replace('/(&lt;iframe src=&quot;[^&]*(?:&amp;#038;[^&]*)*&quot;)/', '$1 data-no-lazy=&quot;1&quot;', $code, 1);
            $code = preg_replace('/(<iframe src="[^"]*")(?![^>]*data-no-lazy)/', '$1 data-no-lazy="1"', $code, 1);
        }
        if (strpos($code, 'data-gstat-embed') === false) {
            $code = str_replace('data-no-lazy=&quot;1&quot;', 'data-no-lazy=&quot;1&quot; data-gstat-embed=&quot;1&quot;', $code);
            $code = str_replace('data-no-lazy="1"', 'data-no-lazy="1" data-gstat-embed="1"', $code);
        }
        if (strpos($code, 'gstatEmbedHeight') === false) {
            $code .= esc_textarea(gstat_embed_resize_script());
        }
        if ($credit) {
            /* Kredit tersimpan lama hanya menaut judul; GARUDA /stat-nya
               teks polos. Selaraskan ke konsep dua tautan pulang. */
            $home = esc_url(home_url('/'));
            $code = str_replace(' — GARUDA /stat&lt;/p&gt;',
                ' by &lt;a href=&quot;' . $home . '&quot; style=&quot;color:#0e7490;text-decoration:underline&quot;&gt;GARUDA /stat&lt;/a&gt;&lt;/p&gt;', $code);
            $code = str_replace(' — GARUDA /stat</p>',
                ' by <a href="' . $home . '" style="color:#0e7490;text-decoration:underline">GARUDA /stat</a></p>', $code);
            if (strpos($code, 'Data: &lt;a href=') === false && strpos($code, 'Data: <a href=') === false) {
                $code .= esc_textarea(gstat_embed_credit_html($post, $title));
            }
        }
        return $m[1] . $code . $m[3];
    }, $content);
}, 99);
function gstat_icon($name) {
    $paths = [
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><circle cx="12" cy="8" r=".6" fill="currentColor"/>',
        'expand' => '<path d="M9 4H4v5M15 4h5v5M9 20H4v-5M15 20h5v-5"/>',
        'dots' => '<circle cx="5" cy="12" r="1.4" fill="currentColor" stroke="none"/><circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none"/><circle cx="19" cy="12" r="1.4" fill="currentColor" stroke="none"/>',
        'code' => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4"/>',
    ];
    return '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">' . $paths[$name] . '</svg>';
}
/** Toolbar ikon kendali satu blok data (penjelajah/tabel angka kunci). */
function gstat_toolbar_html($post, $kind, $note = '') {
    if (!get_theme_mod('gstat_tools', 1)) return '';
    $lang = gstat_post_lang($post);
    $L = gstat_labels($lang);
    $title = get_post_meta($post->ID, '_gstat_hero_title', true) ?: get_the_title($post);
    $number = gstat_hero_number($post, $lang);
    $caption = get_post_meta($post->ID, '_gstat_hero_caption', true);
    $info = '<div class="gstat-pop gstat-info" data-gstat-pop="info" hidden>'
        . '<div class="gstat-pop-title">' . esc_html($L['info_title']) . '</div>';
    if ($number || $caption) {
        $info .= '<p><strong>' . esc_html(trim($L['key_figure'] . ': ' . $number)) . '</strong>'
            . ($caption ? ' — ' . esc_html($caption) : '') . '</p>';
    }
    foreach (gstat_methodology_paras($post) as $p) $info .= '<p>' . esc_html($p) . '</p>';
    if ($note) $info .= '<p>' . esc_html($note) . '</p>';
    $info .= '<p class="gstat-pop-meta">' . esc_html($L['updated'] . ' ' . gstat_updated_label($post, $lang)) . '</p></div>';
    $code = gstat_embed_code($post, $kind);
    $show_expand = !in_array($kind, ['editions', 'table', 'explorer'], true);
    $kind_label = $L['kind_' . $kind] ?? $L['embed_title'];
    $embed_labels = [
        'title' => $L['embed_title'], 'subtitle' => $L['embed_subtitle'],
        'preview' => $L['embed_preview'], 'site' => $L['embed_site'],
        'width' => $L['embed_width'], 'height' => $L['embed_height'], 'theme' => $L['embed_theme'],
        'responsive' => $L['embed_responsive'], 'compact' => $L['embed_compact'], 'wide' => $L['embed_wide'],
        'standard' => $L['embed_standard'], 'tall' => $L['embed_tall'],
        'auto' => $L['embed_auto'], 'dark' => $L['embed_dark'], 'light' => $L['embed_light'],
        'note' => $L['embed_note'], 'kind' => $kind_label,
    ];
    return '<div class="gstat-tools" data-gstat-tools data-kind="' . esc_attr($kind) . '"'
        . ' data-title="' . esc_attr($title) . '" data-slug="' . esc_attr($post->post_name) . '"'
        . ' data-url="' . esc_attr(get_permalink($post)) . '"'
        . ' data-cite="' . esc_attr(gstat_cite_text($post)) . '"'
        . ' data-copied="' . esc_attr($L['copied']) . '" data-close="' . esc_attr($L['close']) . '"'
        . ' data-embed-title="' . esc_attr($L['embed_title']) . '"'
        . ' data-embed-labels="' . esc_attr(wp_json_encode($embed_labels)) . '"'
        . (gstat_embed_has_credit($post) ? ' data-embed-credit="1"' : '')
        . ' data-copy-embed="' . esc_attr($L['copy_embed']) . '">'
        . '<button type="button" class="gstat-tool" data-gstat-btn="info" aria-label="' . esc_attr($L['info'])
        . '" title="' . esc_attr($L['info']) . '" aria-expanded="false">' . gstat_icon('info') . '</button>'
        . ($show_expand
            ? '<button type="button" class="gstat-tool" data-gstat-btn="expand" aria-label="' . esc_attr($L['expand'])
                . '" title="' . esc_attr($L['expand']) . '">' . gstat_icon('expand') . '</button>'
            : '')
        . '<button type="button" class="gstat-tool gstat-embed-btn" data-gstat-act="embed" aria-label="'
        . esc_attr($L['embed_title'] . ': ' . $kind_label) . '" title="' . esc_attr($L['embed_title']) . '">'
        . gstat_icon('code') . '<span>' . esc_html($L['embed']) . '</span></button>'
        . '<button type="button" class="gstat-tool" data-gstat-btn="menu" aria-label="' . esc_attr($L['menu'])
        . '" title="' . esc_attr($L['menu']) . '" aria-haspopup="menu" aria-expanded="false">' . gstat_icon('dots') . '</button>'
        . '<div class="gstat-pop gstat-menu" data-gstat-pop="menu" role="menu" hidden>'
        . '<button type="button" role="menuitem" data-gstat-act="csv">' . esc_html($L['csv']) . '</button>'
        . '<button type="button" role="menuitem" data-gstat-act="cite">' . esc_html($L['cite']) . '</button>'
        . '<button type="button" role="menuitem" data-gstat-act="link">' . esc_html($L['link']) . '</button>'
        . '</div>'
        . $info
        . '<div class="gstat-embed-data" hidden data-embed-src="' . esc_attr(gstat_embed_url($post, $kind)) . '"'
        . ' data-embed-height="' . esc_attr(gstat_embed_height($kind)) . '">'
        . '<textarea readonly rows="1" wrap="off" aria-label="' . esc_attr($L['copy_embed']) . '">'
        . esc_textarea($code) . '</textarea></div>'
        . '<span class="gstat-toast" role="status" aria-live="polite"></span>'
        . '</div>';
}
/** Tabel angka kunci = tabel pertama isi halaman statistik/pilar:
 *  toolbar ikon kendali tepat di atasnya, otomatis dari tema. */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular()) return $content;
    $post = get_post();
    if (!gstat_is_stat_page($post)) return $content;
    if (strpos($content, 'data-kind="table"') !== false) return $content;
    $tools = gstat_toolbar_html($post, 'table');
    if (!$tools) return $content;
    $lang = gstat_post_lang($post);
    $table_group = $lang === 'id' ? 'Angka kunci' : 'Key figures';
    $table_title = get_post_meta($post->ID, '_gstat_hero_title', true) ?: get_the_title($post);
    $caption = trim((string) get_post_meta($post->ID, '_gstat_hero_caption', true));
    $table_subtitle = $caption;
    if ($caption !== '') {
        $parts = preg_split('/\s+—\s+/u', $caption, 2);
        $table_subtitle = trim($parts[0]);
        if (isset($parts[1]) && preg_match('/\b(?:19|20)\d{2}\b/u', $parts[1], $ym)
            && strpos($table_subtitle, $ym[0]) === false) {
            $table_subtitle .= ' · ' . $ym[0];
        }
        $table_subtitle = function_exists('mb_strtoupper') && function_exists('mb_substr')
            ? mb_strtoupper(mb_substr($table_subtitle, 0, 1)) . mb_substr($table_subtitle, 1)
            : ucfirst($table_subtitle);
    }
    $wrap = '<div class="gstat-table-tools gstat-table-head"><div class="gstat-table-titlewrap">'
        . '<span class="gstat-table-eyebrow">' . esc_html($table_group) . '</span>'
        . '<h3 class="gstat-table-title">' . esc_html($table_title) . '</h3>'
        . ($table_subtitle !== ''
            ? '<span class="gstat-table-subtitle" title="' . esc_attr($table_subtitle) . '">'
                . esc_html($table_subtitle) . '</span>'
            : '')
        . '</div>' . $tools . '</div>';
    if (preg_match('/<figure[^>]*class="[^"]*wp-block-table[^"]*"[^>]*>/', $content, $m, PREG_OFFSET_CAPTURE)) {
        return substr($content, 0, $m[0][1]) . $wrap . substr($content, $m[0][1]);
    }
    if (preg_match('/<table\b/', $content, $m, PREG_OFFSET_CAPTURE)) {
        return substr($content, 0, $m[0][1]) . $wrap . substr($content, $m[0][1]);
    }
    return $content;
}, 15);

/** Endpoint semat ?gstat_embed=1 pada halaman statistik/pilar: widget
 *  ringkas mandiri (tanpa header/footer situs, tanpa script), noindex,
 *  canonical ke artikel. Tanpa baris sumber di dalam widget; atribusi
 *  di bawah dua tautan pulang (konsep terkunci, pemilik 2026-12-31):
 *  judul hero utuh menaut artikel asalnya, GARUDA /stat menaut beranda.
 *  Bekerja di situs lain sebagai iframe biasa. */
add_action('template_redirect', function () {
    if (!isset($_GET['gstat_embed'])) return;
    if (!is_singular()) return;
    $post = get_queried_object();
    if (!gstat_is_stat_page($post)) return;
    $lang = gstat_post_lang($post);
    $hero_title = get_post_meta($post->ID, '_gstat_hero_title', true) ?: get_the_title($post);
    $number = gstat_hero_number($post, $lang);
    $suffix = get_post_meta($post->ID, '_gstat_hero_big_suffix', true);
    $number_main = $suffix && substr($number, -strlen($suffix)) === $suffix
        ? substr($number, 0, -strlen($suffix)) : $number;
    $caption = get_post_meta($post->ID, '_gstat_hero_caption', true);
    $big_label = get_post_meta($post->ID, '_gstat_hero_big_label', true);
    $explorer = json_decode(get_post_meta($post->ID, '_gstat_explorer', true), true);
    $embed_kind = isset($_GET['gstat_kind']) ? sanitize_key(wp_unslash($_GET['gstat_kind'])) : '';
    $embed_group = $big_label;
    if ($embed_kind === 'table') {
        $embed_group = $lang === 'id' ? 'Angka kunci' : 'Key figures';
    } elseif ($embed_kind === 'explorer' && $explorer) {
        /* Satu label saja (pemilik, 2026-12-31): eyebrow "Penjelajah data"
           + judul "Penjelajah pangsa pencarian" berulang kata pertamanya,
           jadi yang tampil judulnya saja. */
        $eyebrow = trim($explorer['eyebrow'] ?? '');
        $extitle = trim($explorer['title'] ?? '');
        $first = function ($t) { $w = preg_split('/\s+/u', mb_strtolower($t)); return $w[0] ?? ''; };
        $embed_group = ($eyebrow && $extitle && $first($eyebrow) !== $first($extitle)
            && mb_stripos($extitle, $eyebrow) === false)
            ? $eyebrow . ' · ' . $extitle : ($extitle ?: $eyebrow);
    } elseif ($embed_kind === 'editions') {
        $embed_group = $lang === 'id' ? 'Perbandingan antar tahun' : 'Year-on-year comparison';
    } elseif ($embed_kind === 'hero' && !$embed_group) {
        $embed_group = $lang === 'id' ? 'Angka utama' : 'Key figure';
    }
    $embed_theme = isset($_GET['gstat_theme']) ? sanitize_key(wp_unslash($_GET['gstat_theme'])) : 'auto';
    if (!in_array($embed_theme, ['auto', 'dark', 'light'], true)) $embed_theme = 'auto';
    $labels = gstat_labels($lang);
    $definition = trim((string) $caption);
    $source_name = '';
    $source_date = '';
    if ($definition !== '') {
        $parts = preg_split('/\s+—\s+/u', $definition, 2);
        $definition = trim($parts[0]);
        if (isset($parts[1])) {
            $source_name = trim(preg_split('/\.\s+/u', trim($parts[1]), 2)[0]);
        }
        $months = $lang === 'id'
            ? 'Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember'
            : 'January|February|March|April|May|June|July|August|September|October|November|December';
        if (preg_match('/\b(?:' . $months . ')\s+(?:19|20)\d{2}\b/u', $caption, $dm)) {
            $source_date = $dm[0];
        } elseif (preg_match('/\b(?:19|20)\d{2}\b/u', $caption, $dm)) {
            $source_date = $dm[0];
        }
    }
    if ($definition !== '') {
        $definition = function_exists('mb_strtoupper') && function_exists('mb_substr')
            ? mb_strtoupper(mb_substr($definition, 0, 1)) . mb_substr($definition, 1)
            : ucfirst($definition);
        if (!preg_match('/[.!?]$/u', $definition)) $definition .= '.';
    }
    $known_sources = 'DataReportal|Similarweb|StatCounter|OpenAI|Meta|Alphabet|Google|'
        . 'TikTok|Instagram|Facebook|YouTube|WhatsApp|Reddit|Microsoft|Nielsen|'
        . 'Semrush|APJII|Jakpat|Ookla|Pew Research|Sensor Tower|Tokopedia';
    $caption_tail = preg_split('/\s+—\s+/u', $caption, 2)[1] ?? '';
    if (preg_match('/\b(' . $known_sources . ')\b/u', $caption_tail, $sm)
        || preg_match('/\b(' . $known_sources . ')\b/u', $caption, $sm)) {
        $source_name = $sm[1];
    } elseif (strlen($source_name) > 42 || preg_match('/\d/', $source_name)) {
        $source_name = '';
    }
    if ($source_date && $source_name) {
        $source_name = trim(str_replace($source_date, '', $source_name), " \t\n\r\0\x0B,·—-");
    }
    $source_line = trim(($source_name ? $labels['source'] . ': ' . $source_name : '')
        . ($source_date ? ' · ' . $source_date : '')
        . ' · ' . $labels['updated'] . ' ' . gstat_updated_label($post, $lang), ' ·');
    $edition_groups = [];
    if ($embed_kind === 'editions' && function_exists('gstat_pdf_editions_list')) {
        foreach (gstat_pdf_editions_list($post->ID) as $item) {
            if ($item['value'] === null) continue;
            $edition_groups[$item['metric'] ?: $embed_group][] = $item;
        }
        foreach ($edition_groups as &$rows) {
            usort($rows, function ($a, $b) { return $a['year'] <=> $b['year']; });
        }
        unset($rows);
    }
    /* Widget embed = tampilan halaman yang sama, bukan ringkasan data
       lain: baris peringkat beraksen berputar seperti tabel Top 10 di
       halaman, sel angka kunci seperti panel penjelajah. Cabang data
       eksklusif per jenis embed — bug lama menempelkan sel penjelajah
       sesudah baris tabel sehingga teks bertumpuk. */
    $accents = ['#FFD400', '#22D3EE', '#F472B6', '#A78BFA', '#FB923C', '#28C840'];
    $cells = [];
    $row_groups = [];
    $t10 = json_decode(get_post_meta($post->ID, '_gstat_top10_data', true), true);
    if ($embed_kind === 'table' && $t10 && !empty($t10['groups'])) {
        $budget = 6;
        foreach ($t10['groups'] as $g) {
            if ($budget <= 0 || empty($g['rows'])) break;
            $rows = $g['rows'];
            usort($rows, function ($a, $b) { return (float) $b['value'] <=> (float) $a['value']; });
            $take = min($budget, count($rows), $row_groups ? 3 : 5);
            $out_rows = [];
            foreach (array_slice($rows, 0, $take) as $i => $r) {
                $meta = trim(($r['source'] ?? '') . (!empty($r['date']) ? ' · ' . $r['date'] : ''), ' ·');
                $rname = $r['name']; $rnote = $r['note'] ?? '';
                if (preg_match('/^(.+?) \(([^)]+)\)$/', $rname, $nm)) {
                    $rname = $nm[1];
                }
                $rnote = preg_replace('/\bup ([0-9.]+)% year on year/', '+$1% YoY', $rnote);
                $rnote = preg_replace('/\bdown ([0-9.]+)% year on year/', '-$1% YoY', $rnote);
                $out_rows[] = ['rank' => $i + 1, 'name' => $rname,
                    'note' => $rnote, 'fig' => $r['display'], 'meta' => $meta];
            }
            $row_groups[] = ['label' => $g['label'] ?? $embed_group,
                'note' => preg_split('/(?<=[.!?])\s+/', $g['note'] ?? '')[0], 'rows' => $out_rows];
            $budget -= $take;
        }
    } elseif ($embed_kind !== 'hero' && $embed_kind !== 'editions'
        && $explorer && ($explorer['kind'] ?? '') === 'pilar' && !empty($explorer['rows'])) {
        $out_rows = [];
        foreach (array_slice($explorer['rows'], 0, 5) as $r) {
            $out_rows[] = ['rank' => $r['rank'], 'name' => $r['name'],
                'note' => trim(($r['domain'] ?? '') . (!empty($r['cat']) ? ' · ' . $r['cat'] : ''), ' ·'),
                'fig' => number_format((float) $r['visits'], 1) . 'B',
                'meta' => sprintf('%+.2f%%', (float) $r['change'])];
        }
        $row_groups[] = ['label' => $explorer['title'] ?? $embed_group,
            'note' => mb_strlen($explorer['notes'][0] ?? '') > 150 ? '' : ($explorer['notes'][0] ?? ''), 'rows' => $out_rows];
    } elseif ($embed_kind !== 'hero' && $embed_kind !== 'editions'
        && $explorer && !empty($explorer['cells'])) {
        foreach (array_slice($explorer['cells'], 0, 4) as $c) {
            $cells[] = [$c[0], $c[1], $c[2] ?? ''];
        }
    } elseif ($embed_kind === 'table'
        && preg_match_all('/<tr[^>]*>(.*?)<\/tr>/s', $post->post_content, $trs)) {
        foreach (array_slice($trs[1], 1, 5) as $tr) {
            if (!preg_match_all('/<t[dh][^>]*>(.*?)<\/t[dh]>/s', $tr, $tds)) continue;
            $vals = array_map(function ($v) {
                return trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($v)));
            }, $tds[1]);
            if (count($vals) >= 2) {
                $cells[] = [$vals[0], $vals[1], implode(' · ', array_slice($vals, 2))];
            }
        }
    }
    status_header(200);
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-transform');
    header('X-Robots-Tag: noindex, nofollow');
    ?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr($lang); ?>" data-gstat-theme="<?php echo esc_attr($embed_theme); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<link rel="canonical" href="<?php echo esc_url(get_permalink($post)); ?>">
<title><?php echo esc_html($hero_title); ?> — GARUDA /stat</title>
<style>
*{box-sizing:border-box}
:root{color-scheme:dark;--bg:#07111f;--text:#eef4fb;--body:#c4d2e0;--muted:#a9bccd;--faint:#8fa6bc;--line:rgba(148,184,220,.2);--hair:rgba(217,217,217,.14);--link:#67e8f9;--teal:#6FD3CC;--orange:#FB923C;--track:rgba(255,255,255,.07);--dot:rgba(148,184,255,.15)}
html[data-gstat-theme="light"]{color-scheme:light;--bg:#f7fafc;--text:#102033;--body:#33475e;--muted:#526579;--faint:#6b7d8f;--line:rgba(16,32,51,.16);--hair:rgba(16,32,51,.12);--link:#087f8c;--teal:#087f8c;--orange:#e66a00;--track:rgba(16,32,51,.08);--dot:rgba(16,32,51,.10)}
@media(prefers-color-scheme:light){html[data-gstat-theme="auto"]{color-scheme:light;--bg:#f7fafc;--text:#102033;--body:#33475e;--muted:#526579;--faint:#6b7d8f;--line:rgba(16,32,51,.16);--hair:rgba(16,32,51,.12);--link:#087f8c;--teal:#087f8c;--orange:#e66a00;--track:rgba(16,32,51,.08);--dot:rgba(16,32,51,.10)}}
body{margin:0;background:var(--bg);color:var(--text);font:16px/1.8 -apple-system,'Segoe UI',Roboto,sans-serif}
.gstat-widget{display:flex;flex-direction:column;max-width:760px;margin:0 auto;padding:24px 30px 18px;border:1px solid var(--line);background-image:radial-gradient(var(--dot) 1px,transparent 1.4px),radial-gradient(72% 46% at 50% 0%,rgba(56,96,180,.18),rgba(56,96,180,0) 70%);background-size:15px 15px,100% 100%}
html[data-gstat-theme="light"] .gstat-widget{background-image:radial-gradient(var(--dot) 1px,transparent 1.4px);background-size:15px 15px}
@media(prefers-color-scheme:light){html[data-gstat-theme="auto"] .gstat-widget{background-image:radial-gradient(var(--dot) 1px,transparent 1.4px);background-size:15px 15px}}
.gstat-widget .brand{font-size:15px;font-weight:800;letter-spacing:.14em;color:var(--text);text-decoration:none}
.gstat-widget .brand em{color:var(--teal);font-style:normal;font-weight:500;letter-spacing:0}
.gstat-widget .kicker{letter-spacing:.18em;font-size:11px;color:var(--link);margin-top:18px;text-transform:uppercase;font-weight:700}
.gstat-widget h1{font-size:clamp(24px,5.4vw,32px);line-height:1.12;margin:8px 0 4px;font-weight:800;letter-spacing:-.01em}
.gstat-widget h1 a{color:var(--text);text-decoration:none}.gstat-widget h1 a:hover{color:var(--link)}
.gstat-widget .big{font-size:clamp(48px,12vw,72px);font-weight:800;color:var(--orange);line-height:1;margin:16px 0 5px;font-variant-numeric:tabular-nums;letter-spacing:-.01em}
.gstat-widget .big small{font-size:.42em}
.gstat-widget .cap{color:var(--body);font-size:15px;line-height:1.65;margin:0;max-width:52ch}
.gstat-widget .credit{margin:22px 0 0;border-top:1px solid var(--line);padding-top:12px;font-size:13px;line-height:1.55;color:var(--muted)}
.gstat-widget .credit a{color:var(--link);text-decoration:underline;text-decoration-style:dotted;text-underline-offset:3px}
.gstat-widget .credit .credit-title{font-weight:600}
.gstat-widget .credit .credit-home{font-weight:700;letter-spacing:.08em}
.gstat-widget .credit .credit-home em{color:var(--teal);font-style:normal;font-weight:500;letter-spacing:0}
.gstat-widget .group{margin-top:22px;border-top:1px solid var(--line);padding-top:16px}
.gstat-widget .group h2{font-size:20px;line-height:1.3;margin:0 0 4px;font-weight:800}
.gstat-widget .group .gnote{color:var(--muted);font-size:13.5px;line-height:1.6;margin:0 0 8px}
.gstat-widget .rows{margin-top:6px}
.gstat-widget .row{display:grid;grid-template-columns:28px minmax(0,1fr) auto;column-gap:14px;align-items:baseline;padding:11px 2px 11px 14px;border-bottom:1px solid var(--hair);border-left:2px solid var(--acc,#FB923C)}
.gstat-widget .row .rank{color:var(--faint);font-size:14px;font-variant-numeric:tabular-nums}
.gstat-widget .row .name{font-weight:700;font-size:15.5px;line-height:1.45;overflow-wrap:break-word;min-width:0}
.gstat-widget .row .name small{display:block;color:var(--faint);font-size:12px;font-weight:400;line-height:1.55;margin-top:2px}
.gstat-widget .row .fig{font-size:21px;font-weight:800;color:var(--acc,#FB923C);white-space:nowrap;font-variant-numeric:tabular-nums;text-align:right}
.gstat-widget .row .fig small{display:block;color:var(--faint);font-size:11.5px;font-weight:400;letter-spacing:.04em;margin-top:2px}
html[data-gstat-theme="light"] .gstat-widget .row .fig{color:var(--text)}
@media(prefers-color-scheme:light){html[data-gstat-theme="auto"] .gstat-widget .row .fig{color:var(--text)}}
.gstat-widget .cells{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 28px;margin-top:22px}
.gstat-widget .cell{border-top:2px solid var(--acc,#FB923C);padding:18px 2px 14px;min-width:0}
.gstat-widget .cell .tag{display:block;font-size:11px;letter-spacing:.16em;line-height:1.5;text-transform:uppercase;color:var(--link);overflow-wrap:break-word}
.gstat-widget .cell .v{display:block;font-size:clamp(28px,7vw,38px);font-weight:800;line-height:1.15;margin:5px 0 3px;letter-spacing:-.01em;overflow-wrap:break-word;font-variant-numeric:tabular-nums}
.gstat-widget .cell .sub{display:block;color:var(--muted);font-size:12.5px;letter-spacing:.06em;line-height:1.55;text-transform:uppercase;overflow-wrap:break-word}
.gstat-widget .editions{margin-top:22px;border-top:1px solid var(--line);padding-top:6px}
.gstat-widget .ed-group{margin-top:22px}.gstat-widget .ed-group:first-child{margin-top:14px}
.gstat-widget .ed-label{font-size:15px;font-weight:800;line-height:1.4;color:var(--text);margin:0 0 12px}
.gstat-widget .ed-row{display:grid;grid-template-columns:44px minmax(0,1fr) 104px;align-items:center;column-gap:14px;margin:11px 0;font-variant-numeric:tabular-nums}
.gstat-widget .ed-year{font-size:13px;font-weight:700;color:var(--faint)}
.gstat-widget .ed-track{display:block;height:16px;background:var(--track)}.gstat-widget .ed-bar{display:block;height:100%}
.gstat-widget .ed-val{font-size:15px;font-weight:800;color:var(--text);text-align:right;white-space:nowrap}
@media(max-width:560px){.gstat-widget{padding:20px 20px 14px}.gstat-widget h1{font-size:23px}.gstat-widget .big{font-size:50px;margin-top:12px}.gstat-widget .group{margin-top:18px;padding-top:14px}.gstat-widget .group h2{font-size:18px}.gstat-widget .group .gnote{font-size:13px;line-height:1.55}.gstat-widget .row{grid-template-columns:24px minmax(0,1fr) auto;grid-template-areas:'rank name fig' '. meta meta';column-gap:11px;row-gap:1px;padding:9px 2px 9px 12px}.gstat-widget .row .rank{grid-area:rank}.gstat-widget .row .name{grid-area:name;overflow-wrap:normal}.gstat-widget .row .fig{grid-area:fig;font-size:19px}.gstat-widget .row .fig{display:contents}.gstat-widget .row .fig .val{grid-area:fig;font-size:19px;font-weight:800;color:var(--acc,#FB923C);white-space:nowrap;text-align:right}.gstat-widget .row .fig small{grid-area:meta;text-align:left;margin-top:0}.gstat-widget .cells{gap:0 20px}.gstat-widget .ed-row{grid-template-columns:40px minmax(0,1fr) 96px;column-gap:11px}}
</style>
</head>
<body>
<div class="gstat-widget">
<a class="brand" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">GARUDA <em>/stat</em></a>
<?php if ($embed_group) : ?><div class="kicker"><?php echo esc_html($embed_group); ?></div><?php endif; ?>
<h1><a href="<?php echo esc_url(get_permalink($post)); ?>" target="_blank" rel="noopener"><?php echo esc_html($hero_title); ?></a></h1>
<?php if ($number) : ?><div class="big"><?php echo esc_html($number_main); ?><?php if ($suffix) : ?><small><?php echo esc_html($suffix); ?></small><?php endif; ?></div><?php endif; ?>
<?php if ($definition) : ?><p class="cap"><?php echo esc_html($definition); ?></p><?php endif; ?>
<?php if ($edition_groups) : ?>
<div class="editions">
<?php foreach ($edition_groups as $metric => $rows) : ?>
<?php $max = max(array_map(function ($r) { return abs($r['value']); }, $rows)) ?: 1; ?>
<section class="ed-group"><h2 class="ed-label"><?php echo esc_html(ucfirst($metric)); ?></h2>
<?php foreach ($rows as $i => $r) : ?>
<div class="ed-row"><span class="ed-year"><?php echo esc_html($r['year']); ?></span><span class="ed-track"><span class="ed-bar" style="width:<?php echo esc_attr(round(max(4, abs($r['value']) / $max * 100), 1)); ?>%;background:<?php echo esc_attr($accents[$i % count($accents)]); ?>"></span></span><span class="ed-val"><?php echo esc_html($r['display'] !== '' ? $r['display'] : $r['value']); ?></span></div>
<?php endforeach; ?></section>
<?php endforeach; ?>
</div>
<?php elseif ($row_groups) : ?>
<?php foreach ($row_groups as $g) : ?>
<section class="group"><h2><?php echo esc_html($g['label']); ?></h2>
<?php if ($g['note']) : ?><p class="gnote"><?php echo esc_html($g['note']); ?></p><?php endif; ?>
<div class="rows">
<?php foreach ($g['rows'] as $i => $r) : ?>
<div class="row" style="--acc:<?php echo esc_attr($accents[$i % count($accents)]); ?>"><span class="rank"><?php echo esc_html($r['rank']); ?></span><span class="name"><?php echo esc_html($r['name']); ?><?php if ($r['note']) : ?><small><?php echo esc_html($r['note']); ?></small><?php endif; ?></span><span class="fig"><span class="val"><?php echo esc_html($r['fig']); ?></span><?php if ($r['meta']) : ?><small><?php echo esc_html($r['meta']); ?></small><?php endif; ?></span></div>
<?php endforeach; ?>
</div></section>
<?php endforeach; ?>
<?php elseif ($cells) : ?>
<div class="cells">
<?php foreach ($cells as $i => $c) : ?><div class="cell" style="--acc:<?php echo esc_attr($accents[$i % count($accents)]); ?>"><span class="tag"><?php echo esc_html($c[0]); ?></span><span class="v"><?php echo esc_html($c[1]); ?></span><?php if ($c[2]) : ?><span class="sub"><?php echo esc_html($c[2]); ?></span><?php endif; ?></div>
<?php endforeach; ?></div>
<?php endif; ?>
<p class="credit"><a class="credit-title" href="<?php echo esc_url(get_permalink($post)); ?>" target="_blank" rel="noopener"><?php echo esc_html($hero_title); ?></a> by <a class="credit-home" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">GARUDA <em>/stat</em></a></p>
</div>
<script>(function(){function send(){var w=document.querySelector('.gstat-widget');if(w&&window.parent!==window){window.parent.postMessage({gstatEmbedHeight:Math.ceil(w.getBoundingClientRect().height)+2},'*');}}window.addEventListener('load',send);window.addEventListener('resize',send);if(document.fonts&&document.fonts.ready)document.fonts.ready.then(send);send();setTimeout(send,300);})();</script>
</body>
</html>
    <?php
    exit;
});

/** [gstat_explorer] — data explorer interaktif dirender tema dari meta _gstat_explorer (JSON). */
add_shortcode('gstat_explorer', function () {
    $data = json_decode(get_post_meta(get_the_ID(), '_gstat_explorer', true), true);
    if (!$data) return '';
    ob_start();
    if (($data['kind'] ?? '') === 'pilar') {
        $rows = $data['rows']; $d0 = $rows[0];
        ?>
<div class="panel explorer" data-pilar-explorer>
<div class="gstat-panel-head"><div class="tag"><?php echo esc_html($data['eyebrow']); ?></div><?php echo gstat_toolbar_html(get_post(), 'explorer', implode(' ', $data['notes'] ?? [])); ?></div>
<h3><?php echo esc_html($data['title']); ?></h3>
<?php $d0post = gstat_stat_post_by_slug(gstat_stat_slug_for_domain($d0['domain'] ?? '')); ?>
<div class="exbig"><a class="gstat-numlink" data-ex-vallink href="<?php echo esc_url($d0post ? get_permalink($d0post) : '#'); ?>" aria-label="<?php echo esc_attr($d0['name'] . ' Statistics'); ?>"><span data-ex-val><?php echo esc_html(number_format($d0['visits'], 1)); ?>B</span></a><span class="chg up" data-ex-chg><?php echo esc_html(sprintf('%+.2f%% year change', $d0['change'])); ?></span></div>
<p class="body" data-ex-label>#<?php echo esc_html($d0['rank'] . ' ' . $d0['name'] . ' · ' . $d0['domain']); ?> · November 2026</p>
<p class="body note" data-ex-sub><?php echo esc_html($d0['cat']); ?> · estimated web visits in one month · Similarweb</p>
<div class="extabs">
<button type="button" class="extab on" data-sort="visits">Most visits</button>
<button type="button" class="extab" data-sort="growth">Fastest growth</button>
<button type="button" class="extab" data-sort="rank">Original rank</button>
</div>
<svg class="exchart" data-ex-chart viewBox="0 0 1000 400" role="img" aria-label="Line chart of monthly visits for the top 10 websites, square-root scale"></svg>
<div class="metrics" data-ex-cells>
<?php foreach ($rows as $d) : $dpost = gstat_stat_post_by_slug(gstat_stat_slug_for_domain($d['domain'] ?? '')); ?>
<button type="button" class="metric" data-stat-url="<?php echo esc_url($dpost ? get_permalink($dpost) : ''); ?>" data-stat-name="<?php echo esc_attr($dpost ? (get_post_meta($dpost->ID, '_gstat_hero_title', true) ?: $d['name'] . ' Statistics') : ''); ?>"  data-rank="<?php echo esc_attr($d['rank']); ?>" data-name="<?php echo esc_attr($d['name']); ?>" data-domain="<?php echo esc_attr($d['domain']); ?>" data-visits="<?php echo esc_attr($d['visits']); ?>" data-change="<?php echo esc_attr($d['change']); ?>" data-cat="<?php echo esc_attr($d['cat']); ?>" data-why="<?php echo esc_attr($d['why']); ?>" data-money="<?php echo esc_attr($d['money']); ?>" data-lesson="<?php echo esc_attr($d['lesson']); ?>"><span class="tag">#<?php echo esc_html($d['rank'] . ' ' . $d['name']); ?>, November 2026</span><span class="v"><?php echo esc_html(number_format($d['visits'], 1)); ?>B</span><span class="<?php echo $d['change'] >= 0 ? 'up' : 'down'; ?>"><?php echo esc_html(sprintf('%+.2f%%', $d['change'])); ?></span></button>
<?php endforeach; ?>
</div>
<div class="body note gstat-tip" data-ex-tip><p><b>#<?php echo esc_html($d0['rank'] . ' ' . $d0['name']); ?> — <?php echo esc_html(number_format($d0['visits'], 1)); ?>B visits/month</b> (<?php echo esc_html(sprintf('%+.2f%%', $d0['change'])); ?> year change)</p><p><b>Why people return:</b> <?php echo esc_html($d0['why']); ?></p><p><b>Where the money comes from:</b> <?php echo esc_html($d0['money']); ?></p><p><b>Lesson:</b> <?php echo esc_html($d0['lesson']); ?></p></div>
<?php foreach ($data['notes'] as $note) : ?><p class="body note"><?php echo esc_html($note); ?></p><?php endforeach; ?>
</div>
        <?php
    } else {
        $first = $data['modes'][0]['points'];
        $last = end($first);
        ?>
<div class="panel explorer" data-explorer>
<div class="gstat-panel-head"><div class="tag"><?php echo esc_html($data['eyebrow']); ?></div><?php echo gstat_toolbar_html(get_post(), 'explorer', $data['notes'][0] ?? ''); ?></div>
<h3><?php echo esc_html($data['title']); ?></h3>
<div class="exbig"><span data-ex-val><?php echo esc_html($last['display']); ?></span><span class="chg" data-ex-chg><?php echo esc_html($last['chg']); ?></span></div>
<p class="body" data-ex-sub><?php echo esc_html($last['sub']); ?></p>
<div class="extabs">
<?php foreach ($data['modes'] as $i => $mode) : ?>
<button type="button" class="extab<?php echo $i === 0 ? ' on' : ''; ?>" data-mode="<?php echo esc_attr($mode['mode']); ?>"><?php echo esc_html($mode['label']); ?></button>
<?php endforeach; ?>
</div>
<svg class="exchart" data-ex-chart viewBox="0 0 960 340" role="img" aria-label="<?php echo esc_attr($data['aria']); ?>"></svg>
<input type="range" data-ex-range min="0" max="<?php echo esc_attr(count($first) - 1); ?>" step="1" value="<?php echo esc_attr(count($first) - 1); ?>" aria-label="<?php echo esc_attr($data['range_label']); ?>">
<?php foreach ($data['modes'] as $mode) : ?>
<div class="exmode" data-mode="<?php echo esc_attr($mode['mode']); ?>" hidden>
<?php foreach ($mode['points'] as $p) : ?><span data-label="<?php echo esc_attr($p['label']); ?>" data-value="<?php echo esc_attr($p['value']); ?>" data-display="<?php echo esc_attr($p['display']); ?>" data-chg="<?php echo esc_attr($p['chg']); ?>" data-sub="<?php echo esc_attr($p['sub']); ?>"></span><?php endforeach; ?>
</div>
<?php endforeach; ?>
<?php if (!empty($data['notes'][0])) : ?><p class="body note"><?php echo esc_html($data['notes'][0]); ?></p><?php endif; ?>
<div class="metrics">
<?php foreach ($data['cells'] as $c) : ?><div class="metric"><span class="tag"><?php echo esc_html($c[0]); ?></span><span class="v"><?php echo esc_html($c[1]); ?></span><p><?php echo esc_html($c[2]); ?></p></div><?php endforeach; ?>
</div>
<?php if (!empty($data['notes'][1])) : ?><p class="body note"><?php echo esc_html($data['notes'][1]); ?></p><?php endif; ?>
</div>
        <?php
    }
    return ob_get_clean();
});

/** Tombol kecil "Kutip angka ini" / "Cite this figure": otomatis di posting
 *  statistik + halaman pilar, penulis tidak menulis apa pun. Klik menyalin
 *  kutipan siap tempel (judul, nama situs, tanggal pembaruan, URL canonical)
 *  dari data post. Posisi konsisten: tepat sebelum References, atau di akhir
 *  artikel bila tidak ada References. Bisa dimatikan di Customizer. */
function gstat_cite_button_html($post) {
    if (!get_theme_mod('gstat_cite_button', 1)) return '';
    $lang = gstat_post_lang($post);
    $cite = gstat_cite_text($post);
    $label = $lang === 'id' ? 'Kutipan siap tempel' : 'Ready-to-paste citation';
    $copied = $lang === 'id' ? 'Tersalin' : 'Copied';
    return '<p class="gstat-cite"><button type="button" class="gstat-cite-btn" data-gstat-cite="'
        . esc_attr($cite) . '" data-copied-label="' . esc_attr($copied) . '">'
        . esc_html($label) . '</button></p>';
}
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular()) return $content;
    $post = get_post();
    if (!$post) return $content;
    if (!gstat_is_stat_page($post)) return $content;
    $btn = gstat_cite_button_html($post);
    if (!$btn || strpos($content, 'data-gstat-cite') !== false) return $content;
    if (preg_match('/<h2[^>]*>[^<]*(?:References|Referensi)[^<]*<\/h2>/i', $content, $m, PREG_OFFSET_CAPTURE)) {
        return substr($content, 0, $m[0][1]) . $btn . substr($content, $m[0][1]);
    }
    return $content . $btn;
}, 20);


/** Blok unduh CSV + salin sitasi (pilot TikTok EN+ID, pemilik 2026-12-25):
 *  hanya tampil bila meta _gstat_dataset_csv diisi URL berkas CSV tabel
 *  angka kunci (kolom metric,value,unit,date,source,type,source_url).
 *  Kompilasi Garuda /stat berlisensi CC BY 4.0 dengan atribusi ke halaman
 *  ini; angka asli tetap milik sumbernya dan disebut per baris di CSV.
 *  Schema Dataset di bawah dari meta yang sama. */
function gstat_dataset_csv_url($post) {
    return esc_url_raw((string) get_post_meta($post->ID, '_gstat_dataset_csv', true));
}
/** Halaman ber-dataset: statistik, pilar/explorer, dan Top 10 (dataset
 *  peringkat di meta _gstat_top10_data) — blok CSV + schema Dataset. */
function gstat_is_dataset_page($post) {
    if (!$post) return false;
    return gstat_is_stat_page($post)
        || ($post->post_type === 'page' && get_post_meta($post->ID, '_gstat_top10_data', true));
}
function gstat_dataset_block_html($post) {
    $csv = gstat_dataset_csv_url($post);
    if (!$csv) return '';
    $lang = gstat_post_lang($post);
    $L = gstat_labels($lang);
    $copy_label = $lang === 'id' ? 'Salin sitasi' : 'Copy citation';
    $copied = $lang === 'id' ? 'Tersalin' : 'Copied';
    $license_url = $lang === 'id'
        ? 'https://creativecommons.org/licenses/by/4.0/deed.id'
        : 'https://creativecommons.org/licenses/by/4.0/';
    $is_ranking = (bool) get_post_meta($post->ID, '_gstat_top10_data', true);
    if ($is_ranking) {
        $note = $lang === 'id'
            ? 'CSV berisi tabel peringkat di atas — satu peringkat satu metrik, sumber dan tanggal disebut per baris. Kompilasi Garuda /stat berlisensi <a href="' . esc_url($license_url) . '">CC BY 4.0</a> — atribusi ke halaman ini. Angka asli tetap milik sumbernya.'
            : 'The CSV holds the ranking table above — one ranking, one metric, source and date named per row. The Garuda /stat compilation is <a href="' . esc_url($license_url) . '">CC BY 4.0</a>: attribute this page. Figures remain their sources\' own.';
    } else {
        $note = $lang === 'id'
            ? 'CSV berisi tabel angka kunci di atas, sumber dan jenis angka disebut per baris. Kompilasi Garuda /stat berlisensi <a href="' . esc_url($license_url) . '">CC BY 4.0</a> — atribusi ke halaman ini. Angka asli tetap milik sumbernya.'
            : 'The CSV holds the key-figures table above, source and figure type named per row. The Garuda /stat compilation is <a href="' . esc_url($license_url) . '">CC BY 4.0</a>: attribute this page. Figures remain their sources\' own.';
    }
    return '<div class="gstat-dataset"><div class="gstat-dataset-actions">'
        . '<a class="gstat-dataset-btn" href="' . esc_url($csv) . '" download>' . esc_html($L['csv']) . '</a>'
        . '<button type="button" class="gstat-dataset-btn" data-gstat-cite="' . esc_attr(gstat_cite_text($post))
        . '" data-copied-label="' . esc_attr($copied) . '">' . esc_html($copy_label) . '</button>'
        . '</div><p class="gstat-dataset-note">' . $note . '</p></div>';
}
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular()) return $content;
    $post = get_post();
    if (!$post || !gstat_is_dataset_page($post)) return $content;
    if (strpos($content, 'class="gstat-dataset"') !== false) return $content;
    $block = gstat_dataset_block_html($post);
    // Titik sisip Top 10/pilar: penanda di akhir shortcode tabel peringkat,
    // sesudah semua kelompok metrik — bukan di tengah peringkat.
    if (strpos($content, '<!--gstat-dataset-->') !== false) {
        return str_replace('<!--gstat-dataset-->', $block, $content);
    }
    if (!$block) return $content;
    // Tepat sesudah tabel angka kunci (tabel pertama isi halaman).
    if (preg_match('/<figure[^>]*class="[^"]*wp-block-table[^"]*"[^>]*>.*?<\/figure>/s', $content, $m, PREG_OFFSET_CAPTURE)) {
        $end = $m[0][1] + strlen($m[0][0]);
        return substr($content, 0, $end) . $block . substr($content, $end);
    }
    if (preg_match('/<table\b.*?<\/table>/s', $content, $m, PREG_OFFSET_CAPTURE)) {
        $end = $m[0][1] + strlen($m[0][0]);
        return substr($content, 0, $end) . $block . substr($content, $end);
    }
    return $content;
}, 16);
/** Schema Dataset untuk halaman ber-CSV (Google Dataset Search). */
add_action('wp_head', function () {
    if (!is_singular(['page', 'statistik'])) return;
    $post = get_queried_object();
    if (!$post || !gstat_is_dataset_page($post)) return;
    $csv = gstat_dataset_csv_url($post);
    if (!$csv) return;
    $lang = gstat_post_lang($post);
    $dataset = [
        '@context' => 'https://schema.org',
        '@type' => 'Dataset',
        '@id' => get_permalink($post) . '#dataset',
        'name' => get_the_title($post),
        'description' => get_the_excerpt($post),
        'url' => get_permalink($post),
        'inLanguage' => $lang === 'id' ? 'id-ID' : 'en',
        'datePublished' => get_the_date('c', $post),
        'dateModified' => get_the_modified_date('c', $post),
        'license' => 'https://creativecommons.org/licenses/by/4.0/',
        'isAccessibleForFree' => true,
        'creator' => gstat_schema_publisher(),
        'publisher' => gstat_schema_publisher(),
        'distribution' => [[
            '@type' => 'DataDownload',
            'contentUrl' => $csv,
            'encodingFormat' => 'text/csv',
        ]],
    ];
    echo '<script type="application/ld+json">'
        . wp_json_encode($dataset, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        . '</script>' . "\n";
});


/** Tombol share artikel (pemilik, 2026-12-26): sesudah judul/meta sebelum
 *  badan dan di akhir artikel — statistik, News, Top 10, pilar. Garis halus
 *  minimalis, garis bawah titik-titik teal ciri khas, tanpa blok warna.
 *  Web Share API bila tersedia, fallback salin tautan canonical dengan
 *  umpan balik kecil. JS inline ringan di footer, tanpa library/animasi. */
function gstat_is_article_page($post) {
    if (!$post) return false;
    if (in_array($post->post_type, ['statistik', 'news'], true)) return true;
    return $post->post_type === 'page'
        && (get_page_template_slug($post) === 'page-pilar.php'
            || get_post_meta($post->ID, '_gstat_top10_data', true)
            || get_post_meta($post->ID, '_gstat_explorer', true));
}
function gstat_share_html($position = 'top') {
    $post = get_post();
    if (!$post || !gstat_is_article_page($post)) return '';
    $lang = gstat_post_lang($post);
    $label = $lang === 'id' ? 'Bagikan' : 'Share';
    $copied = $lang === 'id' ? 'Tautan tersalin' : 'Link copied';
    $title = get_the_title($post);
    $url = wp_get_canonical_url($post) ?: get_permalink($post);
    $icon = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"'
        . ' stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . '<circle cx="6" cy="12" r="2.5"/><circle cx="17.5" cy="5.5" r="2.5"/><circle cx="17.5" cy="18.5" r="2.5"/>'
        . '<path d="M8.2 10.8 15.3 6.7M8.2 13.2l7.1 4.1"/></svg>';
    return '<div class="gstat-share gstat-share-' . esc_attr($position) . '">'
        . '<button type="button" class="gstat-share-btn" data-gstat-share'
        . ' data-share-url="' . esc_url($url) . '" data-share-title="' . esc_attr($title) . '"'
        . ' data-copied-label="' . esc_attr($copied) . '"'
        . ' aria-label="' . esc_attr($label . ': ' . $title) . '">'
        . $icon . '<span>' . esc_html($label) . '</span></button>'
        . '<span class="gstat-share-status" role="status" aria-live="polite"></span></div>';
}
add_action('wp_footer', function () {
    if (!is_singular()) return;
    $post = get_queried_object();
    if (!$post || !gstat_is_article_page($post)) return;
    ?>
<script>
(function(){
  function copyLink(btn){
    var url=btn.getAttribute('data-share-url');
    var status=btn.parentNode.querySelector('.gstat-share-status');
    function done(ok){
      if(status){status.textContent=ok?btn.getAttribute('data-copied-label'):'';
        if(ok){setTimeout(function(){status.textContent='';},2600);}}
    }
    function fallback(){
      var ta=document.createElement('textarea');
      ta.value=url;ta.setAttribute('readonly','');
      ta.style.position='fixed';ta.style.opacity='0';
      document.body.appendChild(ta);ta.select();
      var ok=false;try{ok=document.execCommand('copy');}catch(e){}
      document.body.removeChild(ta);done(ok);
    }
    if(navigator.clipboard&&navigator.clipboard.writeText){
      navigator.clipboard.writeText(url).then(function(){done(true);},fallback);
    }else{fallback();}
  }
  document.querySelectorAll('[data-gstat-share]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var url=btn.getAttribute('data-share-url');
      var title=btn.getAttribute('data-share-title');
      if(navigator.share){
        navigator.share({title:title,url:url}).catch(function(err){
          if(err&&err.name==='AbortError')return;
          copyLink(btn);
        });
      }else{copyLink(btn);}
    });
  });
})();
</script>
    <?php
});

/** Sistem Top 10 per metrik (pemilik, 2026-12-21): satu dataset JSON di
 *  meta _gstat_top10_data halaman Top 10 — kelompok per jenis metrik,
 *  peringkat dihitung tema hanya di dalam metrik yang sama, metrik
 *  berbeda dikelompokkan berlabel, bukan satu urutan paksa. Tiap angka
 *  disimpan sekali: nilai, tampilan, tanggal, sumber + tautannya, dan
 *  slug halaman statistik tujuan; angka menaut dari angkanya sendiri
 *  dengan anchor frasa relevan. Cluster yang masuk dataset otomatis
 *  mendapat tautan balik kontekstual ke halaman Top 10 ini. */
function gstat_top10_groups($id) {
    $data = json_decode(get_post_meta($id, '_gstat_top10_data', true), true);
    if (!$data || empty($data['groups'])) return [];
    foreach ($data['groups'] as &$g) {
        usort($g['rows'], function ($a, $b) { return (float) $b['value'] <=> (float) $a['value']; });
    }
    return $data['groups'];
}
add_shortcode('gstat_top10_table', function () {
    $post = get_post(); if (!$post) return '';
    $lang = gstat_post_lang($post);
    $groups = gstat_top10_groups($post->ID);
    if (!$groups) return '';
    $colors = ['#FFD400', '#22D3EE', '#F472B6', '#A78BFA', '#FB923C', '#28C840'];
    $out = '';
    foreach ($groups as $g) {
        $out .= '<h3 class="gstat-t10-metric">' . esc_html($g['label']) . '</h3>';
        if (!empty($g['note'])) $out .= '<p class="body note">' . esc_html($g['note']) . '</p>';
        $out .= '<figure class="wp-block-table"><table class="gtable gstat-t10"><thead><tr><th>#</th><th>'
            . ($lang === 'id' ? 'Platform' : 'Platform') . '</th><th>'
            . ($lang === 'id' ? 'Angka' : 'Figure') . '</th><th>'
            . ($lang === 'id' ? 'Sumber · tanggal' : 'Source · date') . '</th></tr></thead><tbody>';
        foreach ($g['rows'] as $i => $r) {
            $target = !empty($r['slug']) ? gstat_stat_post_by_slug($r['slug']) : null;
            $figure = $target
                ? gstat_numlink(get_permalink($target), $r['display'],
                    $r['name'] . ': ' . $r['display'] . ' — ' . $g['label'])
                : esc_html($r['display']);
            /* Rantai tautan: pilar/cluster -> News -> sumber luar.
               Kolom sumber menaut internal ke News terkait (slug di
               baris dataset: "news"); tautan langsung keluar hanya
               ada di News dan daftar Referensi. Tanpa News terkait,
               nama sumber tampil polos, tetap dengan tanggalnya. */
            $src = esc_html($r['source'] ?? '');
            if (!empty($r['news'])) {
                $news_post = get_posts(['post_type' => 'news', 'name' => $r['news'],
                    'post_status' => 'publish', 'posts_per_page' => 1]);
                if ($news_post) {
                    $src = '<a href="' . esc_url(get_permalink($news_post[0])) . '">' . $src . '</a>';
                }
            }
            $out .= '<tr style="--acc:' . $colors[$i % count($colors)] . '"><td>' . ($i + 1) . '</td>'
                . '<td><b>' . esc_html($r['name']) . '</b>'
                . (!empty($r['note']) ? '<small>' . esc_html($r['note']) . '</small>' : '') . '</td>'
                . '<td class="v">' . $figure . '</td>'
                . '<td>' . $src . (!empty($r['date']) ? '<small>' . esc_html($r['date']) . '</small>' : '') . '</td></tr>';
        }
        $out .= '</tbody></table></figure>';
    }
    // Titik sisip blok CSV + salin sitasi: diisi filter dataset di bawah.
    $out .= '<!--gstat-dataset-->';
    return $out;
});
/** Tautan balik cluster -> Top 10: halaman statistik yang slug-nya masuk
 *  dataset Top 10 bahasa yang sama otomatis menaut kontekstual ke sana,
 *  tanpa edit manual cluster. Satu tautan per halaman tujuan. */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular('statistik')) return $content;
    $post = get_post(); if (!$post) return $content;
    $lang = gstat_post_lang($post);
    $pages = get_posts(['post_type' => 'page', 'post_status' => 'publish',
        'posts_per_page' => 24, 'meta_query' => [['key' => '_gstat_top10_data', 'compare' => 'EXISTS']]]);
    $links = [];
    foreach ($pages as $pg) {
        if (gstat_post_lang($pg) !== $lang) continue;
        if (strpos($content, get_permalink($pg)) !== false) continue;
        foreach (gstat_top10_groups($pg->ID) as $g) {
            foreach ($g['rows'] as $r) {
                if (($r['slug'] ?? '') === $post->post_name) {
                    $title = get_post_meta($pg->ID, '_gstat_hero_title', true) ?: get_the_title($pg);
                    $links[] = ['title' => $title,
                        'html' => '<a href="' . esc_url(get_permalink($pg)) . '">' . esc_html($title) . '</a>'];
                    break 2;
                }
            }
        }
    }
    if (!$links) return $content;
    /* Paragraf <=35 kata (standar /stat): judul peringkat panjang dipecah
       menjadi beberapa paragraf, tautan dan makna tidak berubah. Anggaran
       kata judul+penghubung 23, bingkai kalimat 9-10 kata. */
    $chunks = []; $cur = []; $cur_words = 0;
    foreach ($links as $link) {
        $w = count(preg_split('/\s+/', trim($link['title'])));
        if ($cur && $cur_words + 1 + $w > 23) { $chunks[] = $cur; $cur = []; $cur_words = 0; }
        $cur_words += ($cur ? 1 : 0) + $w;
        $cur[] = $link['html'];
    }
    if ($cur) $chunks[] = $cur;
    $sentence = '';
    foreach ($chunks as $i => $chunk) {
        $joined = implode($lang === 'id' ? ' dan ' : ' and ', $chunk);
        if ($lang === 'id') {
            $sentence .= $i === 0
                ? '<p>Angka ini juga masuk peringkat ' . $joined . ', di kelompok metriknya sendiri.</p>'
                : '<p>Juga masuk peringkat ' . $joined . ', di kelompok metriknya sendiri.</p>';
        } else {
            $sentence .= $i === 0
                ? '<p>This figure also ranks in ' . $joined . ', inside its own metric group.</p>'
                : '<p>It also ranks in ' . $joined . ', inside its own metric group.</p>';
        }
    }
    if (preg_match('/<h2[^>]*>[^<]*(?:Methodology|Metodologi)[^<]*<\/h2>/i', $content, $m, PREG_OFFSET_CAPTURE)) {
        return substr($content, 0, $m[0][1]) . $sentence . substr($content, $m[0][1]);
    }
    return $content . $sentence;
}, 18);

/** [gstat_checklist] — checklist interaktif pilar dari meta _gstat_checklist (JSON). */
add_shortcode('gstat_checklist', function () {
    $items = json_decode(get_post_meta(get_the_ID(), '_gstat_checklist', true), true);
    if (!$items) return '';
    ob_start();
    ?>
<div class="check" data-checklist>
<?php foreach ($items as $item) : ?><label class="checkrow"><input type="checkbox"><span><?php echo esc_html($item); ?></span></label><?php endforeach; ?>
</div>
<div class="checkbar"><i data-checkbar></i></div>
<p class="body note" data-checkscore></p>
<button type="button" class="btn" data-copy-audit>Copy my audit</button>
    <?php
    return ob_get_clean();
});

/** Dasbor + schema otomatis Garuda /stat (tema, bukan plugin). */


/** Schema otomatis Garuda /stat: NewsArticle / Article / FAQPage / ItemList
 *  dikeluarkan tema dari data post. Penulis tidak menulis JSON.
 *  Meta _gstat_schema_override hanya override langka (menggantikan generator). */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    foreach (['_gstat_source_name', '_gstat_source_url', '_gstat_related_statistik',
              '_gstat_number_day', '_gstat_number_value', '_gstat_number_suffix',
              '_gstat_number_caption', '_gstat_date_label', '_gstat_rising', '_gstat_rising_direction',
              '_gstat_rising_direction_label', '_gstat_rising_order', '_gstat_rising_title',
              '_gstat_rising_source_label', '_gstat_recent_hide', '_gstat_meta_description', '_gstat_pair_id'] as $key) {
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
    if (gstat_yoast_active() && is_singular('news')) return; // NewsArticle milik Yoast
    if (!is_singular(['page', 'statistik', 'news']) || is_front_page()) return; // homepage: schema WebSite+Organization milik hook schema dasar
    if (get_post_meta(get_queried_object_id(), '_gstat_schema_override', true)) return; // override ditangani hook lain
    $post = get_queried_object();
    if ($post->post_name === 'id') return; // homepage ID: schema milik hook schema dasar
    if ($post->post_type === 'page' && !get_post_meta($post->ID, '_gstat_explorer', true) && !get_post_meta($post->ID, '_gstat_top10_data', true)) {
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
        $graph = gstat_yoast_active() ? [] : [$page];
        $faq = gstat_schema_faq($post->post_content);
        if ($faq) $graph[] = $faq;
        if (!$graph) return;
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
        'description' => gstat_meta_description($id),
        'datePublished' => get_the_date('c', $id),
        'dateModified' => get_the_modified_date('c', $id),
        'author' => gstat_schema_publisher(),
        'publisher' => gstat_schema_publisher(),
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => get_permalink($id)],
        'inLanguage' => $lang === 'id' ? 'id-ID' : 'en',
    ];
    if ($img) {
        $thumb_id = get_post_thumbnail_id($id);
        $meta = $thumb_id ? wp_get_attachment_metadata($thumb_id) : null;
        $image = ['@type' => 'ImageObject', 'url' => $img];
        if (!empty($meta['width'])) $image['width'] = (int) $meta['width'];
        if (!empty($meta['height'])) $image['height'] = (int) $meta['height'];
        $base['image'] = [$image];
    }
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
        if (!gstat_yoast_active()) $graph[] = array_merge(['@type' => 'Article'], $base);
        $explorer = json_decode(get_post_meta($id, '_gstat_explorer', true), true);
        if ($explorer && ($explorer['kind'] ?? '') === 'pilar' && !empty($explorer['rows'])) {
            $items = [];
            foreach ($explorer['rows'] as $row) {
                $item = ['@type' => 'ListItem', 'position' => (int) $row['rank'],
                    'name' => $row['name'] . ' (' . $row['domain'] . ')'];
                if (!empty($row['slug'])) {
                    $target = get_page_by_path($row['slug'], OBJECT, 'statistik');
                    if ($target) $item['url'] = get_permalink($target);
                }
                $items[] = $item;
            }
            $graph[] = ['@type' => 'ItemList', 'name' => get_the_title($id),
                'numberOfItems' => count($items), 'itemListElement' => $items];
        }
        $t10 = json_decode(get_post_meta($id, '_gstat_top10_data', true), true);
        if ($t10 && !empty($t10['groups'][0]['rows'])) {
            $rows = $t10['groups'][0]['rows'];
            usort($rows, function ($a, $b) { return (float) $b['value'] <=> (float) $a['value']; });
            $items = [];
            foreach ($rows as $i => $row) {
                $item = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $row['name']];
                if (!empty($row['slug'])) {
                    $target = get_page_by_path($row['slug'], OBJECT, 'statistik');
                    if ($target) $item['url'] = get_permalink($target);
                }
                $items[] = $item;
            }
            $graph[] = ['@type' => 'ItemList', 'name' => get_the_title($id),
                'numberOfItems' => count($items), 'itemListElement' => $items];
        }
        $faq = gstat_schema_faq($post->post_content);
        if ($faq) $graph[] = $faq;
    }
    if (!$graph) return;
    echo '<script type="application/ld+json">' .
        wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
        '</script>' . "\n";
});

/** UX dasbor Garuda /stat: meta box hero/news, block patterns, editor style,
 *  kolom admin + filter bahasa, widget dasbor, Customizer sederhana.
 *  Pola posting: penulis mengisi field berlabel + blok standar, tanpa kode. */
if (!defined('ABSPATH')) exit;

function gstat_checklist_html() {
    return '<div style="border-left:3px solid #f48120;padding:8px 0 8px 14px;margin:14px 0">'
        . '<strong>Checklist standar Garuda /stat</strong><ul style="margin:8px 0 0 18px;list-style:disc">'
        . '<li>Setiap angka ada sumber + tanggalnya.</li>'
        . '<li>Label metrik: company claim / reported / estimate. Ad reach bukan pengguna aktif.</li>'
        . '<li>References resmi bertanggal di bawah. Tanpa baris "Source:" di bawah tabel.</li>'
        . '<li>Angka yang tidak diterbitkan perusahaan ditulis apa adanya: tidak diterbitkan.</li>'
        . '</ul></div>';
}

/* ---------- Meta box Hero Statistik ---------- */
add_action('add_meta_boxes', function () {
    add_meta_box('gstat-hero', 'Hero Statistik', 'gstat_hero_box', ['statistik', 'page'], 'normal', 'high');
    add_meta_box('gstat-news', 'Sumber & Statistik Terkait', 'gstat_news_box', ['news'], 'normal', 'high');
});

function gstat_field($id, $key, $label, $help, $type = 'text') {
    $v = get_post_meta($id, $key, true);
    echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($label) . '</strong></label><br>';
    if ($type === 'textarea') {
        echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="2" style="width:100%">' . esc_textarea($v) . '</textarea>';
    } else {
        echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($v) . '" style="width:100%">';
    }
    echo '<span class="description">' . esc_html($help) . '</span></p>';
}

function gstat_seo_fields($post) {
    gstat_field($post->ID, '_gstat_meta_description', 'Meta description (opsional)',
        'Kosong = otomatis dari excerpt (statistik: verdict hero bila excerpt kosong), dipangkas rapi ±160 karakter. Isi hanya bila ingin kalimat khusus untuk hasil pencarian dan share.', 'textarea');
    $pair = (int) get_post_meta($post->ID, '_gstat_pair_id', true);
    $cands = get_posts(['post_type' => $post->post_type, 'posts_per_page' => -1,
        'post_status' => 'publish', 'post__not_in' => [$post->ID]]);
    echo '<p><label for="_gstat_pair_id"><strong>Pasangan bahasa (hreflang)</strong></label><br>'
        . '<select id="_gstat_pair_id" name="_gstat_pair_id"><option value="">— tidak ada pasangan —</option>';
    foreach ($cands as $c) {
        $cl = strtoupper(get_post_meta($c->ID, '_gstat_lang', true) ?: 'en');
        echo '<option value="' . esc_attr($c->ID) . '"' . selected($pair, $c->ID, false) . '>'
            . esc_html($c->post_title . ' (' . $cl . ')') . '</option>';
    }
    echo '</select> <span class="description">Pilih versi bahasa lain dari halaman ini. Tema mengeluarkan hreflang EN/ID + x-default dua arah; isi juga di pasangan sebaliknya. Tanpa pasangan, tidak ada hreflang.</span></p>';
}

function gstat_hero_box($post) {
    wp_nonce_field('gstat_hero_save', 'gstat_hero_nonce');
    $lang = get_post_meta($post->ID, '_gstat_lang', true) ?: 'en';
    echo '<p>Hero halaman dirender tema dari field ini. Isi badan halaman dengan blok biasa (heading, paragraf, tabel, list) — gaya standar Garuda /stat otomatis dari tema.</p>';
    echo '<p><label for="_gstat_lang"><strong>Bahasa</strong></label><br><select id="_gstat_lang" name="_gstat_lang">'
        . '<option value="en"' . selected($lang, 'en', false) . '>English (EN)</option>'
        . '<option value="id"' . selected($lang, 'id', false) . '>Indonesia (ID)</option></select> '
        . '<span class="description">Menentukan menu, arsip, dan bahasa schema.</span></p>';
    gstat_field($post->ID, '_gstat_hero_title', 'Judul hero', 'Judul pendek di hero. Contoh: ChatGPT Statistics. Isi field ini untuk mengaktifkan hero template; kosong = tampilan judul biasa (angka besar tetap dipakai kartu homepage).');
    gstat_field($post->ID, '_gstat_hero_verdict', 'Verdict (satu kalimat pemukul)', 'Contoh: A billion people a week. One in twelve of them pays. Kosong = memakai excerpt post.', 'textarea');
    gstat_field($post->ID, '_gstat_hero_big_label', 'Kicker di atas angka besar (opsional)', 'Contoh: GOOGLE · NOVEMBER 2026. Boleh dikosongkan.');
    gstat_field($post->ID, '_gstat_hero_big_value', 'Angka besar', 'Angka saja, contoh: 1.2 atau 86.0. Ini angka utama halaman.');
    gstat_field($post->ID, '_gstat_hero_big_decimals', 'Jumlah desimal angka besar', 'Contoh: 1 untuk 1.2, 2 untuk 2.33, 0 untuk 3.');
    gstat_field($post->ID, '_gstat_hero_big_suffix', 'Satuan / aksen angka besar', 'Contoh: B, M, jt, %. Ditampilkan berwarna aksen.');
    gstat_field($post->ID, '_gstat_hero_caption', 'Caption angka + sumber + tanggal', 'Contoh: weekly users — OpenAI company claim, 29 September 2026. Wajib menyebut sumber dan tanggal.');
    if ($post->post_type === 'statistik') {
        $show = get_post_meta($post->ID, '_gstat_homepage', true) === '1';
        echo '<p><label for="_gstat_homepage"><strong>Tampil di homepage</strong></label><br><select id="_gstat_homepage" name="_gstat_homepage">'
            . '<option value="1"' . selected($show, true, false) . '>Ya, tampilkan sebagai kartu</option>'
            . '<option value=""' . selected($show, false, false) . '>Tidak</option></select> '
            . '<span class="description">Kartu homepage dibuat otomatis dari angka besar, judul, dan deskripsi post ini. Hanya post terbit yang muncul.</span></p>';
        gstat_field($post->ID, '_gstat_homepage_order', 'Urutan kartu homepage', 'Angka urut kartu di homepage bahasa yang sama. Contoh: 1 tampil pertama, 2 kedua.');
        gstat_field($post->ID, '_gstat_card_desc', 'Deskripsi kartu homepage (opsional)', 'Satu baris pendek di bawah judul kartu. Contoh: Weekly users · OpenAI, 29 Sep 2026. Kosong = memakai excerpt post.');
        gstat_field($post->ID, '_gstat_card_accent', 'Warna aksen kartu homepage (opsional)', 'Kode warna garis kiri kartu. Contoh: #FFD400, #22D3EE, #F472B6, #A78BFA. Kosong = warna urutan bawaan tema.');
        $unp = get_post_meta($post->ID, '_gstat_unpublished', true) === '1';
        echo '<p><label for="_gstat_unpublished"><strong>Tampil di What companies don\'t publish</strong></label><br><select id="_gstat_unpublished" name="_gstat_unpublished">'
            . '<option value="1"' . selected($unp, true, false) . '>Ya, tampilkan di homepage</option>'
            . '<option value=""' . selected($unp, false, false) . '>Tidak</option></select> '
            . '<span class="description">Seksi "What companies don\'t publish" / "Yang tidak diterbitkan perusahaan" di homepage bahasa yang sama. Barisnya menaut ke halaman statistik ini. Hanya post terbit yang muncul.</span></p>';
        gstat_field($post->ID, '_gstat_unpublished_title', 'Judul baris What companies don\'t publish (opsional)', 'Kosong = judul hero. Contoh: TikTok monthly users, Pengguna harian ChatGPT.');
        gstat_field($post->ID, '_gstat_unpublished_text', 'Teks yang tidak diterbitkan (keterangan baris)', 'Angka terakhir yang diterbitkan + tanggalnya, atau apa adanya bila tidak diterbitkan. Contoh: Last published: 1 billion, Sep 2021 · ad reach is a different figure.');
        gstat_field($post->ID, '_gstat_unpublished_order', 'Urutan What companies don\'t publish', 'Angka urut baris di homepage bahasa yang sama. Contoh: 1 tampil pertama, 2 kedua.');
        gstat_pdf_editions_field($post);
    }
    $top10 = get_post_meta($post->ID, '_gstat_top10', true) === '1';
    echo '<p><label for="_gstat_top10"><strong>Top 10</strong></label><br><select id="_gstat_top10" name="_gstat_top10">'
        . '<option value="1"' . selected($top10, true, false) . '>Ya, masuk seksi Top 10</option>'
        . '<option value=""' . selected($top10, false, false) . '>Tidak</option></select> '
        . '<span class="description">Halaman terbit yang ditandai ini otomatis tampil sebagai baris bernomor di seksi Top 10 homepage dan halaman arsip Top 10. Angka barisnya dari angka besar + caption di atas.</span></p>';
    gstat_field($post->ID, '_gstat_top10_order', 'Urutan Top 10', 'Angka urut baris di seksi dan arsip Top 10. Contoh: 1 tampil pertama, 2 kedua.');
    $top10_stat = (int) get_post_meta($post->ID, '_gstat_top10_statistik', true);
    $all_stats = get_posts(['post_type' => 'statistik', 'posts_per_page' => -1, 'post_status' => 'publish']);
    echo '<p><label for="_gstat_top10_statistik"><strong>Statistik terkait (tautan angka Top 10)</strong></label><br>'
        . '<select id="_gstat_top10_statistik" name="_gstat_top10_statistik"><option value="">— halaman ini sendiri —</option>';
    foreach ($all_stats as $s) {
        echo '<option value="' . esc_attr($s->ID) . '"' . selected($top10_stat, $s->ID, false) . '>' . esc_html($s->post_title) . '</option>';
    }
    echo '</select> <span class="description">Angka pada baris Top 10 menaut langsung ke halaman statistik ini. Kosong = angka menaut ke halaman barisnya sendiri. Untuk tabel pilar, tautan angka otomatis dari domain barisnya.</span></p>';
    if ($post->post_type === 'page') {
        gstat_pdf_editions_field($post);
    }
    echo '<p><label for="_gstat_top10_data"><strong>Data Top 10 (JSON, satu sumber angka)</strong></label><br>'
        . '<textarea id="_gstat_top10_data" name="_gstat_top10_data" rows="8" style="width:100%;font-family:monospace;font-size:12px">'
        . esc_textarea(get_post_meta($post->ID, '_gstat_top10_data', true)) . '</textarea>'
        . '<span class="description">Kelompok per metrik: peringkat hanya di dalam metrik yang sama, urutan dihitung tema dari value. Tiap baris: name, value, display, slug statistik tujuan (angka menaut dari angkanya), date, source, news (slug News terkait: kolom sumber menaut ke News itu, News yang menaut keluar ke sumber asli), source_url (untuk Referensi), note. Isi halaman cukup shortcode [gstat_top10_table].</span></p>';
    gstat_seo_fields($post);
    $missing = [];
    foreach (['_gstat_hero_big_value' => 'angka besar', '_gstat_hero_caption' => 'caption sumber+tanggal'] as $k => $label) {
        if (!get_post_meta($post->ID, $k, true)) $missing[] = $label;
    }
    if ($missing) echo '<p style="color:#b45309">Pengingat lembut: ' . esc_html(implode(' dan ', $missing)) . ' masih kosong. Halaman tetap bisa terbit, tetapi hero belum lengkap.</p>';
    echo gstat_checklist_html();
}

/** Field dasbor daftar edisi PDF tahunan (statistik + pilar/Top 10). */
function gstat_pdf_editions_field($post) {
    $value = get_post_meta($post->ID, '_gstat_pdf_editions', true);
    if (!$value) {
        $items = gstat_pdf_editions_list($post->ID);
        if ($items) $value = wp_json_encode($items, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
    echo '<p><label for="_gstat_pdf_editions"><strong>Dataset edisi tahunan (kartu angka otomatis di bawah hero)</strong></label><br>'
        . '<textarea id="_gstat_pdf_editions" name="_gstat_pdf_editions" rows="5" style="width:100%;font-family:monospace;font-size:12px">'
        . esc_textarea($value) . '</textarea>'
        . '<span class="description">Dataset edisi: satu baris per edisi, tema merender kartu angka mini otomatis di awal halaman. JSON: [{"year":2026,"label":"Desember 2026","value":240,"display":"240 jt","metric":"jangkauan iklan dewasa","page":"https://.../halaman-edisi/","url":"https://.../slug-edisi-2026-12.pdf"}] — value angka utama untuk arah naik/turun vs edisi sebelumnya (dihitung tema), display teks angkanya, metric label metriknya, page URL halaman arsip online edisi itu (tautan Arsip online tampil tepat di dekat tautan Edisi PDF di kaki kartu; PDF edisi komprehensif seperti artikelnya, bukan ringkasan). Halaman edisi masa lalu adalah halaman penuh terindeks canonical sendiri menarget kata kunci tahunnya, bukan duplikat halaman hidup. Atau baris teks: 2026 | Desember 2026 | https://...pdf | 240 | 240 jt | jangkauan iklan dewasa. Tambahkan baris tahun baru di daftar ini, jangan menimpa edisi lama: daftar tampil di awal halaman tepat di bawah hero, terbaru dulu, dan tautan edisi masa lalu tetap hidup di halaman yang sama. Unggah PDF ke Media dulu, nama file konsisten slug-edisi-YYYY-MM.pdf.</span></p>';
    gstat_field($post->ID, '_gstat_pdf_url', 'URL PDF edisi terakhir (cadangan lama)', 'Hanya dipakai bila daftar edisi tahunan di atas kosong.');
    gstat_field($post->ID, '_gstat_pdf_edition', 'Label edisi terakhir (cadangan lama)', 'Contoh: Desember 2026 (ID) atau December 2026 (EN).');
    gstat_field($post->ID, '_gstat_dataset_csv', 'URL CSV dataset (unduh + sitasi)', 'Unggah CSV ke Media, tempel URL-nya. Blok Unduh CSV · Salin sitasi tampil di bawah tabel angka kunci (statistik) atau sesudah tabel peringkat (Top 10/pilar), dan schema Dataset menunjuk berkas ini. Kolom statistik: metric,value,unit,date,source,type,source_url,note. Kolom peringkat: rank,metric,name,value,unit,display,date,source,type,source_url,note. Dibangkitkan dari tabel/dataset yang sama, bangkitkan ulang setiap tabel berubah. Kompilasi berlisensi CC BY 4.0, angka asli milik sumbernya per baris. Kosong = tidak tampil.');
}

function gstat_news_box($post) {
    wp_nonce_field('gstat_news_save', 'gstat_news_nonce');
    $lang = get_post_meta($post->ID, '_gstat_lang', true) ?: 'en';
    echo '<p>News adalah sumber angka bertanggal. Schema NewsArticle dibuat otomatis tema dari judul, excerpt, gambar unggulan, tanggal, dan field sumber ini — tidak perlu menulis JSON.</p>';
    echo '<p><label for="_gstat_lang"><strong>Bahasa</strong></label><br><select id="_gstat_lang" name="_gstat_lang">'
        . '<option value="en"' . selected($lang, 'en', false) . '>English (EN)</option>'
        . '<option value="id"' . selected($lang, 'id', false) . '>Indonesia (ID)</option></select></p>';
    $nd = get_post_meta($post->ID, '_gstat_number_day', true) === '1';
    echo '<p><label for="_gstat_number_day"><strong>Jadikan Number of the day</strong></label><br><select id="_gstat_number_day" name="_gstat_number_day">'
        . '<option value="1"' . selected($nd, true, false) . '>Ya, tampilkan di homepage</option>'
        . '<option value=""' . selected($nd, false, false) . '>Tidak</option></select> '
        . '<span class="description">Angka hari ini di homepage bahasa yang sama diambil dari News terbit terbaru yang ditandai ini. Draft tidak pernah tampil.</span></p>';
    gstat_field($post->ID, '_gstat_number_value', 'Angka besar News', 'Angka saja, contoh: 100 atau 240 atau 1.2. Dipakai Number of the day homepage.');
    gstat_field($post->ID, '_gstat_number_suffix', 'Satuan angka besar News', 'Contoh: M+, jt, B, %. Ditulis persis sesudah angka, contoh hasil: 100M+ atau 240 jt (sertakan spasi bila perlu).');
    gstat_field($post->ID, '_gstat_number_caption', 'Caption Number of the day', 'Satu kalimat: apa angkanya + sumber + tanggal. Contoh: paying ChatGPT subscribers, announced 2 Dec 2026. One in twelve weekly users now pays.', 'textarea');
    gstat_field($post->ID, '_gstat_date_label', 'Label tanggal (opsional)', 'Kosong = tanggal terbit otomatis. Isi hanya bila sumber hanya memberi bulan, contoh: Okt 2026.');
    $rf = get_post_meta($post->ID, '_gstat_rising', true) === '1';
    echo '<p><label for="_gstat_rising"><strong>Tampil di Rising/falling</strong></label><br><select id="_gstat_rising" name="_gstat_rising">'
        . '<option value="1"' . selected($rf, true, false) . '>Ya, tampilkan di homepage</option>'
        . '<option value=""' . selected($rf, false, false) . '>Tidak</option></select> '
        . '<span class="description">Seksi "Rising, falling" / "Yang naik, yang turun" di homepage bahasa yang sama. Hanya News terbit yang muncul.</span></p>';
    $dir = get_post_meta($post->ID, '_gstat_rising_direction', true) ?: 'naik';
    echo '<p><label for="_gstat_rising_direction"><strong>Arah Rising/falling</strong></label><br><select id="_gstat_rising_direction" name="_gstat_rising_direction">'
        . '<option value="naik"' . selected($dir, 'naik', false) . '>Naik (rising)</option>'
        . '<option value="turun"' . selected($dir, 'turun', false) . '>Turun (falling)</option>'
        . '<option value="diam"' . selected($dir, 'diam', false) . '>Diam — berhenti diterbitkan (falling silent)</option></select> '
        . '<span class="description">Label arah di ujung baris homepage, mengikuti bahasa News ini.</span></p>';
    gstat_field($post->ID, '_gstat_rising_direction_label', 'Label arah khusus (opsional)', 'Kosong = label baku dari pilihan arah. Isi bila perlu nuansa, contoh: naik pelan, turun tipis, falling silent.');
    gstat_field($post->ID, '_gstat_rising_order', 'Urutan Rising/falling', 'Angka urut baris di homepage bahasa yang sama. Contoh: 1 tampil pertama, 2 kedua.');
    gstat_field($post->ID, '_gstat_rising_title', 'Judul baris Rising/falling (opsional)', 'Kosong = judul News. Isi bila judul News terlalu panjang untuk baris homepage.');
    gstat_field($post->ID, '_gstat_rising_source_label', 'Label sumber baris Rising/falling (opsional)', 'Kosong = nama sumber utama. Contoh: DataReportal ad reach, jangkauan iklan DataReportal, last figure Meta published.');
    $rh = get_post_meta($post->ID, '_gstat_recent_hide', true) === '1';
    echo '<p><label for="_gstat_recent_hide"><strong>Sembunyikan dari Recent news</strong></label><br><select id="_gstat_recent_hide" name="_gstat_recent_hide">'
        . '<option value=""' . selected($rh, false, false) . '>Tidak, tampil seperti biasa</option>'
        . '<option value="1"' . selected($rh, true, false) . '>Ya, sembunyikan</option></select> '
        . '<span class="description">Untuk News mundur yang dibuat belakangan agar tidak menggeser News terbaru di homepage. News-nya tetap terbit dan tampil di arsip.</span></p>';
    gstat_field($post->ID, '_gstat_source_name', 'Nama sumber utama', 'Contoh: OpenAI, Meta, DataReportal. Masuk schema sebagai isBasedOn/citation dan tampil di baris News terbaru homepage.');
    gstat_field($post->ID, '_gstat_source_url', 'URL sumber utama', 'Tautan pengumuman/laporan resmi sumbernya.');
    $related = (int) get_post_meta($post->ID, '_gstat_related_statistik', true);
    $stats = get_posts(['post_type' => 'statistik', 'posts_per_page' => -1, 'post_status' => 'publish']);
    echo '<p><label for="_gstat_related_statistik"><strong>Statistik terkait</strong></label><br>'
        . '<select id="_gstat_related_statistik" name="_gstat_related_statistik"><option value="">— tidak ada —</option>';
    foreach ($stats as $s) {
        echo '<option value="' . esc_attr($s->ID) . '"' . selected($related, $s->ID, false) . '>' . esc_html($s->post_title) . '</option>';
    }
    echo '</select> <span class="description">Halaman statistik yang angkanya bersumber dari News ini.</span></p>';
    gstat_seo_fields($post);
    echo gstat_checklist_html();
}

add_action('save_post', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $hero_keys = ['_gstat_lang', '_gstat_hero_title', '_gstat_hero_verdict', '_gstat_hero_big_label',
        '_gstat_hero_big_value', '_gstat_hero_big_decimals', '_gstat_hero_big_suffix', '_gstat_hero_caption',
        '_gstat_homepage', '_gstat_homepage_order', '_gstat_card_desc', '_gstat_card_accent', '_gstat_top10', '_gstat_top10_order', '_gstat_top10_statistik',
        '_gstat_unpublished', '_gstat_unpublished_title', '_gstat_unpublished_text', '_gstat_unpublished_order',
        '_gstat_pdf_edition', '_gstat_meta_description', '_gstat_pair_id'];
    if (isset($_POST['gstat_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gstat_hero_nonce'])), 'gstat_hero_save')) {
        foreach ($hero_keys as $key) {
            if (isset($_POST[$key])) update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
        if (isset($_POST['_gstat_pdf_url'])) update_post_meta($post_id, '_gstat_pdf_url', esc_url_raw(wp_unslash($_POST['_gstat_pdf_url'])));
        if (isset($_POST['_gstat_dataset_csv'])) update_post_meta($post_id, '_gstat_dataset_csv', esc_url_raw(wp_unslash($_POST['_gstat_dataset_csv'])));
        if (isset($_POST['_gstat_pdf_editions'])) {
            $raw_editions = trim(wp_unslash($_POST['_gstat_pdf_editions']));
            // Normalisasi ke JSON bersih; baris teks tahun|label|url juga diterima.
            $parsed = [];
            $decoded = json_decode($raw_editions, true);
            if (is_array($decoded)) {
                foreach ($decoded as $row) {
                    if (is_array($row) && !empty($row['url'])) $parsed[] = ['year' => (int) ($row['year'] ?? 0), 'label' => sanitize_text_field($row['label'] ?? ''), 'value' => isset($row['value']) && is_numeric($row['value']) ? (float) $row['value'] : null, 'display' => sanitize_text_field($row['display'] ?? ''), 'metric' => sanitize_text_field($row['metric'] ?? ''), 'page' => esc_url_raw($row['page'] ?? ''), 'url' => esc_url_raw($row['url'])];
                }
            } else {
                foreach (preg_split('/\r\n|\r|\n/', $raw_editions) as $line) {
                    $parts = array_map('trim', explode('|', $line));
                    if (count($parts) >= 3 && $parts[2]) $parsed[] = ['year' => (int) $parts[0], 'label' => sanitize_text_field($parts[1]), 'value' => isset($parts[3]) && is_numeric(str_replace(',', '.', $parts[3])) ? (float) str_replace(',', '.', $parts[3]) : null, 'display' => sanitize_text_field($parts[4] ?? ''), 'metric' => sanitize_text_field($parts[5] ?? ''), 'page' => esc_url_raw($parts[6] ?? ''), 'url' => esc_url_raw($parts[2])];
                }
            }
            usort($parsed, function ($a, $b) { return $b['year'] <=> $a['year']; });
            update_post_meta($post_id, '_gstat_pdf_editions', $parsed ? wp_json_encode($parsed, JSON_UNESCAPED_SLASHES) : '');
            if ($parsed) { // field lama mengikuti edisi terbaru
                update_post_meta($post_id, '_gstat_pdf_url', $parsed[0]['url']);
                update_post_meta($post_id, '_gstat_pdf_edition', $parsed[0]['label']);
            }
        }
        if (isset($_POST['_gstat_top10_data'])) update_post_meta($post_id, '_gstat_top10_data', wp_unslash($_POST['_gstat_top10_data']));
    }
    if (isset($_POST['gstat_news_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gstat_news_nonce'])), 'gstat_news_save')) {
        foreach (['_gstat_lang', '_gstat_source_name', '_gstat_related_statistik', '_gstat_number_day', '_gstat_number_value', '_gstat_number_suffix', '_gstat_number_caption', '_gstat_date_label', '_gstat_rising', '_gstat_rising_direction',
              '_gstat_rising_direction_label', '_gstat_rising_order', '_gstat_rising_title',
              '_gstat_rising_source_label', '_gstat_recent_hide', '_gstat_meta_description', '_gstat_pair_id'] as $key) {
            if (isset($_POST[$key])) update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
        if (isset($_POST['_gstat_source_url'])) update_post_meta($post_id, '_gstat_source_url', esc_url_raw(wp_unslash($_POST['_gstat_source_url'])));
    }
});

/* ---------- Block patterns siap sisip (blok standar) ---------- */
add_action('init', function () {
    register_block_pattern_category('garuda-stat', ['label' => 'Garuda /stat']);
    $table = "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><thead><tr><th>#</th><th>Statistic</th><th>Value</th></tr></thead><tbody>"
        . "<tr><td>01</td><td><strong>Angka kunci pertama</strong> (company claim)<br>Sumber, tanggal</td><td><strong>0</strong></td></tr>"
        . "<tr><td>02</td><td><strong>Angka kunci kedua</strong> (reported)<br>Sumber, tanggal</td><td><strong>0</strong></td></tr>"
        . "</tbody></table></figure>\n<!-- /wp:table -->";
    register_block_pattern('garuda-stat/angka-kunci', [
        'title' => 'Angka kunci (tabel)', 'categories' => ['garuda-stat'],
        'description' => 'Tabel angka kunci berlabel claim/reported/estimate + sumber dan tanggal.',
        'content' => "<!-- wp:heading -->\n<h2>Key numbers</h2>\n<!-- /wp:heading -->\n" . $table,
    ]);
    register_block_pattern('garuda-stat/faq', [
        'title' => 'FAQ', 'categories' => ['garuda-stat'],
        'description' => 'FAQ polos: heading FAQ, pertanyaan H3, jawaban paragraf. Schema FAQPage otomatis.',
        'content' => "<!-- wp:heading -->\n<h2>FAQ</h2>\n<!-- /wp:heading -->\n"
            . "<!-- wp:heading {\"level\":3} -->\n<h3>Pertanyaan pertama?</h3>\n<!-- /wp:heading -->\n"
            . "<!-- wp:paragraph -->\n<p>Jawaban singkat dengan angka, sumber, dan tanggal.</p>\n<!-- /wp:paragraph -->\n"
            . "<!-- wp:heading {\"level\":3} -->\n<h3>Pertanyaan kedua?</h3>\n<!-- /wp:heading -->\n"
            . "<!-- wp:paragraph -->\n<p>Jawaban singkat. Bila perusahaan tidak menerbitkan angkanya, tulis apa adanya.</p>\n<!-- /wp:paragraph -->",
    ]);
    register_block_pattern('garuda-stat/metodologi', [
        'title' => 'Metodologi', 'categories' => ['garuda-stat'],
        'content' => "<!-- wp:heading -->\n<h2>Methodology</h2>\n<!-- /wp:heading -->\n"
            . "<!-- wp:paragraph -->\n<p>Satu sumber per tabel. Label dipakai konsisten: <b>company claim</b> angka yang dinyatakan perusahaan, <b>reported</b> diukur dan diterbitkan lembaga riset, <b>estimate</b> perkiraan pihak ketiga. Ad reach bukan pengguna aktif, kunjungan web bukan pengguna aplikasi.</p>\n<!-- /wp:paragraph -->",
    ]);
    register_block_pattern('garuda-stat/references', [
        'title' => 'References', 'categories' => ['garuda-stat'],
        'content' => "<!-- wp:heading -->\n<h2>References</h2>\n<!-- /wp:heading -->\n"
            . "<!-- wp:list {\"ordered\":true} -->\n<ol>\n<!-- wp:list-item -->\n<li><b>Nama sumber, judul laporan</b> — angka utama, tanggal terbit. <a href=\"https://example.com/\">example.com</a></li>\n<!-- /wp:list-item -->\n</ol>\n<!-- /wp:list -->",
    ]);
    register_block_pattern('garuda-stat/kerangka-statistik', [
        'title' => 'Kerangka halaman statistik utuh', 'categories' => ['garuda-stat'],
        'description' => 'Ringkasan, Key numbers, bab, FAQ, References. Tinggal mengisi.',
        'content' => "<!-- wp:paragraph -->\n<p><b>Summary.</b> Jawab intent pembaca dalam 150 kata pertama: angka utama, sumber, tanggal, labelnya.</p>\n<!-- /wp:paragraph -->\n"
            . "<!-- wp:heading -->\n<h2>Key numbers</h2>\n<!-- /wp:heading -->\n" . $table . "\n"
            . "<!-- wp:heading -->\n<h2>Pertanyaan bab pertama?</h2>\n<!-- /wp:heading -->\n"
            . "<!-- wp:paragraph -->\n<p>Penjelasan bab pertama. Satu H2 menjawab satu pertanyaan.</p>\n<!-- /wp:paragraph -->\n"
            . "<!-- wp:heading -->\n<h2>FAQ</h2>\n<!-- /wp:heading -->\n"
            . "<!-- wp:heading {\"level\":3} -->\n<h3>Pertanyaan yang paling sering dicari?</h3>\n<!-- /wp:heading -->\n"
            . "<!-- wp:paragraph -->\n<p>Jawaban singkat berangka, bersumber, bertanggal.</p>\n<!-- /wp:paragraph -->\n"
            . "<!-- wp:heading -->\n<h2>References</h2>\n<!-- /wp:heading -->\n"
            . "<!-- wp:list {\"ordered\":true} -->\n<ol>\n<!-- wp:list-item -->\n<li><b>Sumber resmi</b> — angka utama, tanggal. </li>\n<!-- /wp:list-item -->\n</ol>\n<!-- /wp:list -->",
    ]);
});

/* ---------- Editor style mendekati frontend ---------- */
add_action('after_setup_theme', function () {
    add_theme_support('editor-styles');
    add_editor_style('editor-style.css');
});

/* ---------- Kolom admin + filter bahasa ---------- */
foreach (['statistik', 'news'] as $type) {
    add_filter("manage_{$type}_posts_columns", function ($cols) {
        $cols['gstat_lang'] = 'Bahasa';
        $cols['gstat_big'] = 'Angka besar / Sumber';
        $cols['gstat_updated'] = 'Terakhir diperbarui';
        return $cols;
    });
    add_action("manage_{$type}_posts_custom_column", function ($col, $post_id) {
        if ($col === 'gstat_lang') echo esc_html(strtoupper(get_post_meta($post_id, '_gstat_lang', true) ?: 'en'));
        if ($col === 'gstat_big') {
            $v = get_post_meta($post_id, '_gstat_hero_big_value', true);
            if ($v !== '') {
                echo esc_html(number_format((float) $v, (int) get_post_meta($post_id, '_gstat_hero_big_decimals', true))
                    . get_post_meta($post_id, '_gstat_hero_big_suffix', true));
            } else {
                echo esc_html(get_post_meta($post_id, '_gstat_source_name', true) ?: get_post_meta($post_id, '_gstat_source', true) ?: '—');
            }
        }
        if ($col === 'gstat_updated') echo esc_html(get_the_modified_date('j M Y H:i', $post_id));
    }, 10, 2);
}
add_action('restrict_manage_posts', function ($post_type) {
    if (!in_array($post_type, ['statistik', 'news'], true)) return;
    $cur = isset($_GET['gstat_lang']) ? sanitize_text_field(wp_unslash($_GET['gstat_lang'])) : '';
    echo '<select name="gstat_lang"><option value="">Semua bahasa</option>'
        . '<option value="en"' . selected($cur, 'en', false) . '>English (EN)</option>'
        . '<option value="id"' . selected($cur, 'id', false) . '>Indonesia (ID)</option></select>';
});
add_action('pre_get_posts', function ($q) {
    if (!is_admin() || !$q->is_main_query()) return;
    if (!in_array($q->get('post_type'), ['statistik', 'news'], true)) return;
    $lang = isset($_GET['gstat_lang']) ? sanitize_text_field(wp_unslash($_GET['gstat_lang'])) : '';
    if ($lang) $q->set('meta_query', [['key' => '_gstat_lang', 'value' => $lang]]);
});

/* ---------- Widget dasbor ---------- */
add_action('wp_dashboard_setup', function () {
    wp_add_dashboard_widget('gstat_widget', 'Garuda /stat', function () {
        $stats = wp_count_posts('statistik'); $news = wp_count_posts('news');
        echo '<p><strong>' . esc_html($stats->publish) . '</strong> halaman statistik · <strong>' . esc_html($news->publish) . '</strong> News terbit.</p>';
        echo '<p><a class="button button-primary" href="' . esc_url(admin_url('post-new.php?post_type=statistik')) . '">Statistik baru</a> '
            . '<a class="button" href="' . esc_url(admin_url('post-new.php?post_type=news')) . '">News baru</a> '
            . '<a class="button" href="' . esc_url(home_url('/')) . '" target="_blank" rel="noopener">Lihat situs</a></p>';
        echo '<p>Cara posting: isi meta box <strong>Hero Statistik</strong>, lalu badan halaman dengan blok biasa. Pola siap sisip ada di penyisip blok kategori <strong>Garuda /stat</strong> (Angka kunci, FAQ, Metodologi, References, kerangka utuh). Penjelajah data dan tabel angka kunci otomatis punya ikon Info/Perbesar/Menu (CSV, kutipan siap tempel, salin tautan, sematkan dengan atribusi dua tautan). Halaman peringkat ditandai <strong>Top 10</strong> di meta box Hero Statistik agar otomatis tampil di seksi Top 10 homepage dan arsipnya.</p>';
        echo gstat_checklist_html();
    });
});

/* ---------- Customizer sederhana: merek + warna aksen (menu EN/ID di menu bawaan) ---------- */
add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('gstat', ['title' => 'Garuda /stat', 'priority' => 30]);
    $wp_customize->add_setting('gstat_brand', ['default' => 'GARUDA', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('gstat_brand', ['label' => 'Nama merek (logo teks)', 'section' => 'gstat', 'type' => 'text',
        'description' => 'Ditampilkan sebagai "NAMA /stat" di header.']);
    $wp_customize->add_setting('gstat_hero_brand', ['default' => 'DATA', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('gstat_hero_brand', ['label' => 'Brand kecil hero statistik', 'section' => 'gstat', 'type' => 'text',
        'description' => 'Teks tebal di atas judul hero halaman statistik dan pilar.']);
    $wp_customize->add_setting('gstat_hero_brand_suffix', ['default' => '/report', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('gstat_hero_brand_suffix', ['label' => 'Akhiran brand hero (aksen)', 'section' => 'gstat', 'type' => 'text',
        'description' => 'Ditampilkan berwarna aksen sesudah brand kecil hero, misalnya "/report".']);
    $wp_customize->add_setting('gstat_cite_button', ['default' => 1, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control('gstat_cite_button', ['label' => 'Tombol "Kutipan siap tempel" di statistik', 'section' => 'gstat', 'type' => 'checkbox',
        'description' => 'Tombol kecil otomatis sebelum References; klik menyalin kutipan berisi judul, nama situs, tanggal pembaruan, dan URL.']);
    $wp_customize->add_setting('gstat_cite_name', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('gstat_cite_name', ['label' => 'Nama situs untuk kutipan', 'section' => 'gstat', 'type' => 'text',
        'description' => 'Kosong = nama situs dari Pengaturan Umum.']);
    $wp_customize->add_setting('gstat_tools', ['default' => 1, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control('gstat_tools', ['label' => 'Ikon kendali + sematkan di statistik', 'section' => 'gstat', 'type' => 'checkbox',
        'description' => 'Ikon Info/Perbesar/Menu (Unduh CSV, Kutipan siap tempel, Salin tautan, Sematkan) otomatis di penjelajah data dan tabel angka kunci halaman statistik/pilar. Widget semat berisi baris atribusi dua tautan ke artikel dan homepage.']);
    $wp_customize->add_setting('gstat_accent', ['default' => '#f48120', 'sanitize_callback' => 'sanitize_hex_color']);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'gstat_accent',
        ['label' => 'Warna aksen', 'section' => 'gstat']));
});
add_action('wp_head', function () {
    $accent = get_theme_mod('gstat_accent', '#f48120');
    if ($accent && $accent !== '#f48120') {
        echo '<style>.gstat-hero-brand em,.gstat-hero-big small,.gstat-hero-spark path{color:' . esc_attr($accent) . '}'
            . '.gstat-hero-spark path{stroke:' . esc_attr($accent) . '}'
            . '.extab.on{border-bottom-color:' . esc_attr($accent) . '}.exbig .chg{color:' . esc_attr($accent) . '}</style>' . "\n";
    }
});

/** Referensi bernomor (pemilik, 2026-12-21): daftar Referensi/References di
 *  News, statistik, dan pilar tampil sebagai daftar bernomor hanging indent
 *  yang sama dengan daftar bernomor lain — nomor di kolom tetap, teks
 *  sejajar. Penulis tetap menulis paragraf atau list biasa sesudah heading
 *  References; tema yang menomori saat render, konsisten untuk semua
 *  posting lama dan baru. */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular()) return $content;
    if (strpos($content, 'gstat-refs') !== false) return $content;
    if (!preg_match('/<h([23])[^>]*>[^<]*(?:References|Referensi)[^<]*<\/h\1>/i', $content, $m, PREG_OFFSET_CAPTURE)) return $content;
    $start = $m[0][1] + strlen($m[0][0]);
    $rest = substr($content, $start);
    $end = strlen($rest);
    if (preg_match('/<h[23][\s>]|<hr[\s>]/i', $rest, $em, PREG_OFFSET_CAPTURE)) $end = $em[0][1];
    $sec = substr($rest, 0, $end);
    $items = [];
    if (preg_match_all('/<p[^>]*>(.*?)<\/p>|<li[^>]*>(.*?)<\/li>/is', $sec, $mm, PREG_SET_ORDER)) {
        foreach ($mm as $it) {
            $inner = trim($it[1] !== '' ? $it[1] : $it[2]);
            if ($inner !== '') $items[] = preg_replace('/^\s*\d+[\.)]\s*/', '', $inner);
        }
    }
    if (count($items) < 1) return $content;
    $ol = "\n<ol class=\"gstat-refs\">\n";
    foreach ($items as $inner) $ol .= '<li>' . $inner . "</li>\n";
    $ol .= "</ol>\n";
    return substr($content, 0, $start) . $ol . substr($rest, $end);
}, 25);

/** Perbaikan audit sistem 2026-12-21: heading Referensi per bahasa,
 *  dimensi gambar badan (CLS), arsip/author SEO, schema homepage dan
 *  arsip, sitemap arsip, header sticky dari tema sendiri. */

/** Gambar OG cadangan: gambar unggulan homepage EN, supaya halaman
 *  tanpa gambar unggulan (arsip Statistik/Top 10) tetap punya og:image. */
function gstat_og_fallback_image() {
    $front = (int) get_option('page_on_front');
    return $front ? get_the_post_thumbnail_url($front, 'full') : '';
}

/** Judul daftar sumber mengikuti bahasa halaman saat render:
 *  halaman ID selalu "Referensi", EN selalu "References", walau isi
 *  post lama menulis sebaliknya. Penulis tidak perlu mengedit posting. */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular()) return $content;
    $post = get_post();
    if (!$post) return $content;
    $lang = gstat_post_lang($post);
    $from = $lang === 'id' ? 'References' : 'Referensi';
    $to = $lang === 'id' ? 'Referensi' : 'References';
    return preg_replace('/(<h[23][^>]*>)\s*' . $from . '\s*(<\/h[23]>)/i', '$1' . $to . '$2', $content);
}, 5);

/** Dimensi gambar badan dari attachment: <img> isi post yang belum punya
 *  width/height (gambar data News) dilengkapi dari metadata attachment
 *  supaya browser memesan ruangnya dan CLS aman. */
add_filter('the_content', function ($content) {
    if (is_admin() || strpos($content, '<img') === false) return $content;
    static $cache = [];
    return preg_replace_callback('/<img\b[^>]*>/i', function ($m) use (&$cache) {
        $tag = $m[0];
        if (preg_match('/\bwidth\s*=/i', $tag) && preg_match('/\bheight\s*=/i', $tag)) return $tag;
        if (!preg_match('/\bsrc="([^"]+)"/i', $tag, $sm)) return $tag;
        $src = html_entity_decode($sm[1], ENT_QUOTES);
        if (array_key_exists($src, $cache)) {
            $dims = $cache[$src];
        } else {
            $dims = null;
            $clean = strtok($src, '?');
            $att = attachment_url_to_postid($clean);
            if (!$att && preg_match('/-\d+x\d+(\.[a-z]+)$/i', $clean)) {
                $att = attachment_url_to_postid(preg_replace('/-\d+x\d+(\.[a-z]+)$/i', '$1', $clean));
            }
            if ($att) {
                $meta = wp_get_attachment_metadata($att);
                if (!empty($meta['width']) && !empty($meta['height'])) {
                    $w = (int) $meta['width']; $h = (int) $meta['height'];
                    /* Src turunan -WxH: pakai dimensi turunan itu sendiri. */
                    if (preg_match('/-(\d+)x(\d+)\.[a-z]+$/i', $clean, $dm)
                        && basename($clean) !== basename(get_attached_file($att) ?: '')) {
                        $w = (int) $dm[1]; $h = (int) $dm[2];
                    }
                    $dims = [$w, $h];
                }
            }
            $cache[$src] = $dims;
        }
        if (!$dims) return $tag;
        $add = '';
        if (!preg_match('/\bwidth\s*=/i', $tag)) $add .= ' width="' . $dims[0] . '"';
        if (!preg_match('/\bheight\s*=/i', $tag)) $add .= ' height="' . $dims[1] . '"';
        return preg_replace('/<img\b/i', '<img' . $add, $tag, 1);
    }, $content);
}, 30);

/** Arsip author bukan halaman publik: keluar dari sitemap + noindex. */
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return $name === 'users' ? false : $provider;
}, 10, 2);
add_filter('wp_robots', function ($robots) {
    if (is_author()) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
        unset($robots['index'], $robots['follow']);
    }
    return $robots;
});

/** Data arsip CPT per bahasa: judul, deskripsi, URL pasangan. */
function gstat_archive_info() {
    if (is_post_type_archive('statistik')) {
        return ['kind' => 'statistik', 'lang' => 'en',
            'title' => 'Statistics',
            'desc' => 'Living statistics pages on the platforms the world uses: dated figures, metric definitions, primary sources named.',
            'urls' => ['en' => home_url('/statistics/'), 'id' => home_url('/statistik/')]];
    }
    if (is_post_type_archive('news')) {
        $lang = (get_query_var('gstat_news_lang') === 'id' || (isset($_GET['lang']) && $_GET['lang'] === 'id')) ? 'id' : 'en';
        return ['kind' => 'news', 'lang' => $lang,
            'title' => 'News',
            'desc' => $lang === 'id'
                ? 'News bertanggal: angka baru dari sumber utama, ditangkap saat diterbitkan, dengan tautan ke sumber aslinya.'
                : 'Dated News: new figures from primary sources, captured when published, linked to the original source.',
            'urls' => ['en' => home_url('/news/'), 'id' => home_url('/berita/')]];
    }
    return null;
}

/** Canonical + meta description + hreflang + OG/Twitter untuk arsip CPT
 *  (/statistics/, /news/, /news/?lang=id), yang sebelumnya kosong. */
add_action('wp_head', function () {
    $info = gstat_archive_info();
    if (!$info) return;
    $lang = $info['lang'];
    $url = $info['urls'][$lang];
    $img = gstat_og_fallback_image();
    if (!gstat_yoast_active()) {
        echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
        echo '<meta name="description" content="' . esc_attr($info['desc']) . '">' . "\n";
    }
    foreach (['en', 'id'] as $l) {
        echo '<link rel="alternate" hreflang="' . $l . '" href="' . esc_url($info['urls'][$l]) . '">' . "\n";
    }
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($info['urls']['en']) . '">' . "\n";
    if (gstat_yoast_active()) return;
    echo '<meta property="og:title" content="' . esc_attr($info['title']) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($info['desc']) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:locale" content="' . ($lang === 'id' ? 'id_ID' : 'en_US') . '">' . "\n";
    echo '<meta property="og:site_name" content="GARUDA /stat">' . "\n";
    if ($img) echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($info['title']) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($info['desc']) . '">' . "\n";
    if ($img) echo '<meta name="twitter:image" content="' . esc_url($img) . '">' . "\n";
});

/** Schema dasar homepage (WebSite + Organization), halaman arsip
 *  Statistik/Top 10, dan arsip CPT (CollectionPage). Halaman yang sudah
 *  punya schema Article/ItemList dari generator utama tidak disentuh. */
add_action('wp_head', function () {
    if (gstat_yoast_active()) return; // WebSite/Organization/WebPage milik Yoast
    $org = ['@type' => 'Organization', '@id' => home_url('/#organization'),
        'name' => 'Garuda Website', 'url' => 'https://garuda.website/',
        'logo' => ['@type' => 'ImageObject', 'url' => home_url('/assets/favicon-teal-192.png'),
            'width' => 192, 'height' => 192]];
    $graph = null;
    $info = gstat_archive_info();
    if ($info) {
        $lang = $info['lang'];
        $graph = [['@type' => 'CollectionPage', 'name' => $info['title'],
            'description' => $info['desc'], 'url' => $info['urls'][$lang],
            'inLanguage' => $lang === 'id' ? 'id-ID' : 'en',
            'isPartOf' => ['@type' => 'WebSite', '@id' => home_url('/#website'),
                'name' => 'GARUDA /stat', 'url' => home_url('/')],
            'publisher' => $org]];
    } elseif (is_front_page() || (is_page() && get_post_field('post_name', get_queried_object_id()) === 'id')) {
        $lang = gstat_lang();
        $home = $lang === 'id' ? home_url('/id/') : home_url('/');
        $id = get_queried_object_id();
        $graph = [
            ['@type' => 'WebSite', '@id' => home_url('/#website'),
                'name' => 'GARUDA /stat',
                'alternateName' => $lang === 'id' ? 'Statistik Digital Indonesia & Dunia' : 'Digital Statistics: Indonesia & the World',
                'url' => $home,
                'description' => gstat_meta_description($id),
                'inLanguage' => $lang === 'id' ? 'id-ID' : 'en',
                'publisher' => ['@id' => home_url('/#organization')]],
            $org,
        ];
    } elseif (is_page() && in_array(get_post_field('post_name', get_queried_object_id()), ['statistik', 'top-10', '10-teratas'], true)) {
        $id = get_queried_object_id();
        if (get_post_meta($id, '_gstat_schema_override', true)
            || get_post_meta($id, '_gstat_explorer', true)
            || get_post_meta($id, '_gstat_top10_data', true)) return;
        $lang = gstat_lang();
        $graph = [['@type' => 'CollectionPage', 'name' => get_the_title($id),
            'description' => gstat_meta_description($id), 'url' => get_permalink($id),
            'inLanguage' => $lang === 'id' ? 'id-ID' : 'en',
            'isPartOf' => ['@type' => 'WebSite', '@id' => home_url('/#website'),
                'name' => 'GARUDA /stat', 'url' => home_url('/')],
            'publisher' => $org]];
    }
    if (!$graph) return;
    echo '<script type="application/ld+json">' .
        wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
});

/** Arsip CPT masuk sitemap: /statistics/, /news/, /news/?lang=id
 *  (/statistik/ sudah masuk lewat sitemap page). lastmod dari posting
 *  terbaru bahasa yang sama. */
add_action('init', function () {
    if (gstat_yoast_active()) return;
    if (!class_exists('WP_Sitemaps_Provider')
        && file_exists(ABSPATH . WPINC . '/sitemaps/class-wp-sitemaps-provider.php')) {
        require_once ABSPATH . WPINC . '/sitemaps/class-wp-sitemaps-provider.php';
    }
    if (!function_exists('wp_register_sitemap_provider')
        || !class_exists('WP_Sitemaps_Provider')) return;
    $provider = new class extends WP_Sitemaps_Provider {
        public function __construct() {
            $this->name = 'archives';
            $this->object_type = 'archive';
        }
        public function get_url_list($page_num, $object_subtype = '') {
            $lastmod = function ($type, $lang) {
                $found = get_posts(['post_type' => $type, 'post_status' => 'publish',
                    'posts_per_page' => 1, 'orderby' => 'modified', 'order' => 'DESC',
                    'meta_query' => [['key' => '_gstat_lang', 'value' => $lang]]]);
                return $found ? get_post_modified_time('c', false, $found[0]) : null;
            };
            $urls = [
                ['loc' => home_url('/statistics/'), 'lastmod' => $lastmod('statistik', 'en')],
                ['loc' => home_url('/news/'), 'lastmod' => $lastmod('news', 'en')],
                ['loc' => home_url('/berita/'), 'lastmod' => $lastmod('news', 'id')],
            ];
            return array_map(function ($u) {
                return $u['lastmod'] ? $u : ['loc' => $u['loc']];
            }, $urls);
        }
        public function get_max_num_pages($object_subtype = '') { return 1; }
    };
    wp_register_sitemap_provider('archives', $provider);
});



/** Recheck SEO tema (pemilik, 2026-12-21): pencarian noindex, judul arsip
 *  News ID tidak duplikat EN, breadcrumb schema, buang RSD/generator/
 *  shortlink (xmlrpc RSD menjawab 410), deskripsi arsip tanpa kata
 *  pengakuan. Credit footer terkunci ada di footer.php, tanpa setting. */
add_filter('wp_robots', function ($robots) {
    if (is_search()) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
        unset($robots['index']);
    }
    return $robots;
});
add_filter('document_title_parts', function ($parts) {
    // Identitas situs terkunci (pemilik, 2026-12-29): tagline Pengaturan
    // berbahasa Indonesia, homepage Inggris memakai padanannya sendiri.
    if (is_front_page()) {
        $parts['title'] = 'GARUDA /stat';
        $parts['tagline'] = 'Digital Statistics: Indonesia & the World';
        unset($parts['site']);
    } elseif (is_page() && get_post_field('post_name', get_queried_object_id()) === 'id') {
        $parts['title'] = 'Statistik Digital Indonesia & Dunia';
        $parts['site'] = 'GARUDA /stat';
        unset($parts['tagline']);
    }
    if (is_post_type_archive('news') && (get_query_var('gstat_news_lang') === 'id' || (isset($_GET['lang']) && $_GET['lang'] === 'id'))) {
        $parts['title'] = 'News Indonesia';
    }
    if (is_search()) {
        $parts['title'] = (gstat_lang() === 'id' ? 'Hasil pencarian' : 'Search results')
            . ': ' . get_search_query();
    }
    return $parts;
});
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_action('wp_head', function () {
    /* Schema BreadcrumbList hanya News, sama dengan breadcrumb tampil;
       statistik, pilar, dan Top 10 tidak menampilkan jalur apa pun.
       Bila Yoast aktif, BreadcrumbList milik Yoast agar tidak ganda. */
    if (gstat_yoast_active()) return;
    if (!is_singular('news')) return;
    $id = get_queried_object_id();
    $post = get_post($id);
    if (!$post) return;
    $lang = gstat_lang();
    $crumbs = [[
        '@type' => 'ListItem', 'position' => 1,
        'name' => $lang === 'id' ? 'Beranda' : 'Home',
        'item' => $lang === 'id' ? home_url('/id/') : home_url('/'),
    ]];
    $crumbs[] = ['@type' => 'ListItem', 'position' => 2,
        'name' => 'News', 'item' => $lang === 'id' ? home_url('/berita/') : home_url('/news/')];
    $crumbs[] = ['@type' => 'ListItem', 'position' => count($crumbs) + 1,
        'name' => get_the_title($id), 'item' => get_permalink($id)];
    echo '<script type="application/ld+json">' .
        wp_json_encode(['@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList', 'itemListElement' => $crumbs],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
});


/** Gerbang Core Web Vitals: buang beban bawaan yang tidak dipakai tema —
 *  script/style emoji WordPress dan tautan discovery oEmbed/REST di head.
 *  LCP halaman teks ditentukan TTFB + CSS tema; request lebih sedikit,
 *  byte lebih kecil, tampilan tidak berubah. */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'rest_output_link_wp_head');
add_filter('emoji_svg_url', '__return_false');


/** Gerbang CWV: LCP ditentukan TTFB origin (HTML DYNAMIC tanpa cache).
 *  Halaman publik anonim diberi header cache LiteSpeed/Cloudflare supaya
 *  HTML bisa disajikan dari cache server; admin, pencarian, 404, dan
 *  pengguna login tidak pernah di-cache. Konten berubah lewat posting,
 *  cache publik berumur pendek dan stale-while-revalidate. */
add_action('send_headers', function () {
    if (is_admin() || is_user_logged_in() || is_search() || is_404()) return;
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') return;
    header('X-LiteSpeed-Cache-Control: public, max-age=3600');
    /* no-transform (pemilik, 2026-12-28): Cloudflare menyuntik skrip
       Web Analytics (static.cloudflareinsights.com/beacon.min.js) ke
       HTML di edge; skrip pihak ketiga itu tercatat gagal dimuat di
       render Search Console. Direktif ini melarang Cloudflare mengubah
       badan HTML, jadi suntikan berhenti tanpa plugin dan tanpa
       mengubah umur cache. Konsekuensi: data RUM Cloudflare berhenti. */
    header('Cache-Control: public, max-age=0, s-maxage=3600, stale-while-revalidate=86400, no-transform');
});


/** Cache halaman penuh tema untuk pengunjung anonim (gerbang CWV):
 *  TTFB origin tanpa cache 0,7-3,3 dtk dan LCP Top 10 mobile gagal
 *  median; HTML publik yang sama disajikan dari file cache 1 jam.
 *  Login/admin/pencarian/404/query lain tidak pernah di-cache.
 *  Cache dibersihkan setiap posting disimpan/dihapus. */
function gstat_page_cache_dir() {
    return WP_CONTENT_DIR . '/cache/garuda-stat';
}
function gstat_page_cache_purge() {
    $dir = gstat_page_cache_dir();
    if (!is_dir($dir)) return;
    foreach (glob($dir . '/*.html') ?: [] as $file) @unlink($file);
}
add_action('save_post', 'gstat_page_cache_purge');
add_action('deleted_post', 'gstat_page_cache_purge');
add_action('customize_save_after', 'gstat_page_cache_purge');
add_action('template_redirect', function () {
    if (is_admin() || is_user_logged_in() || is_search() || is_404() || is_feed()) return;
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') return;
    $query = $_GET;
    unset($query['lang']);
    if ($query) return;
    if (!is_front_page() && !is_singular() && !is_post_type_archive()) return;
    $key = md5(($_SERVER['REQUEST_URI'] ?? '/'));
    $file = gstat_page_cache_dir() . '/' . $key . '.html';
    if (is_file($file) && (time() - filemtime($file)) < 3600) {
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: public, max-age=0, s-maxage=3600, stale-while-revalidate=86400, no-transform');
        header('X-GStat-Cache: HIT');
        readfile($file);
        exit;
    }
    ob_start(function ($html) use ($file) {
        if (strlen($html) > 1000 && strpos($html, '</html>') !== false) {
            $dir = dirname($file);
            if (!is_dir($dir)) wp_mkdir_p($dir);
            @file_put_contents($file, $html, LOCK_EX);
        }
        return $html;
    });
}, 0);


/** Pasang drop-in advanced-cache tema (sekali, bila belum ada/berbeda).
 *  Drop-in hanya aktif bila WP_CACHE true di wp-config.php. */
add_action('init', function () {
    $src = get_template_directory() . '/inc/advanced-cache.php';
    $dst = WP_CONTENT_DIR . '/advanced-cache.php';
    if (is_file($src) && (!is_file($dst) || md5_file($src) !== md5_file($dst))) {
        @copy($src, $dst);
    }
    /* Versi tema baru = HTML cache lama dibuang sekali, supaya markup
       dan header baru (mis. preload hero, no-transform) langsung
       berlaku, tidak menunggu cache halaman kedaluwarsa 1 jam. */
    if (get_option('gstat_page_cache_ver') !== wp_get_theme()->get('Version')) {
        gstat_page_cache_purge();
        update_option('gstat_page_cache_ver', wp_get_theme()->get('Version'));
    }
});

/** Arsip News ID URL bersih /berita/ (perbaikan desktop 1.0.50):
 *  menu/tautan lama /news/?lang=id dinormalkan, rewrite terdaftar
 *  dan di-flush sekali per versi tema. */
add_filter('query_vars', function ($vars) { $vars[] = 'gstat_news_lang'; return $vars; });
add_action('init', function () {
    add_rewrite_rule('^berita/?$', 'index.php?post_type=news&gstat_news_lang=id', 'top');
    if (get_option('gstat_rewrite_ver') !== wp_get_theme()->get('Version')) {
        flush_rewrite_rules(false);
        update_option('gstat_rewrite_ver', wp_get_theme()->get('Version'));
    }
});
add_filter('wp_nav_menu_objects', function ($items) {
    foreach ($items as $it) {
        if (strpos($it->url, '/news/?lang=id') !== false) $it->url = home_url('/berita/');
    }
    return $items;
});
add_filter('the_content', function ($content) {
    return str_replace([home_url('/news/?lang=id'), '/news/?lang=id'], home_url('/berita/'), $content);
}, 30);

/** Pondasi SEO 1.0.53 (audit 2026-12-23): paksa https + redirect jalur
 *  lama yang 404 ke rumah barunya. Skema asli dibaca dari CF-Visitor /
 *  X-Forwarded-Proto karena origin di belakang Cloudflare. */
add_action('init', function () {
    if (is_admin()) return;
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method !== 'GET' && $method !== 'HEAD') return;
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    $legacy = [
        '/id/news/' => '/berita/',
        '/id/berita/' => '/berita/',
        '/id/statistics/' => '/statistik/',
        '/en/' => '/',
        '/en' => '/',
    ];
    if (isset($legacy[$path])) {
        wp_redirect(home_url($legacy[$path]), 301);
        exit;
    }
    $scheme = '';
    if (!empty($_SERVER['HTTP_CF_VISITOR'])) {
        $cf = json_decode(wp_unslash($_SERVER['HTTP_CF_VISITOR']), true);
        $scheme = $cf['scheme'] ?? '';
    }
    if ($scheme === '' && !empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        $scheme = trim(explode(',', wp_unslash($_SERVER['HTTP_X_FORWARDED_PROTO']))[0]);
    }
    if ($scheme === 'http') {
        wp_redirect('https://stat.garuda.website' . $uri, 301);
        exit;
    }
}, 1);

/** Indeks lengkap statistik Indonesia di halaman /statistik/: semua
 *  halaman statistik ID tertaut dari arsipnya, tidak ada yang yatim.
 *  Baris hairline bernomor, kelas sama dengan arsip News. */
add_filter('the_content', function ($content) {
    if (!is_page('statistik') || !in_the_loop() || !is_main_query()) return $content;
    $posts = get_posts([
        'post_type' => 'statistik', 'post_status' => 'publish',
        'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC',
        'meta_query' => [['key' => '_gstat_lang', 'value' => 'id']],
    ]);
    if (!$posts) return $content;
    $html = '<h2>Semua Statistik Indonesia</h2>';
    $n = 0;
    foreach ($posts as $p) {
        $n++;
        $html .= '<section class="chap"><a class="chaphead" href="' . esc_url(get_permalink($p)) . '">'
            . '<span class="num">' . esc_html(sprintf('%02d', $n)) . '</span>'
            . '<span class="tt"><strong>' . esc_html(get_the_title($p)) . '</strong></span>'
            . '<span class="arr">↗</span></a></section>';
    }
    return $content . $html;
}, 40);

/** Sitemap News khusus Google News 1.0.54: /news-sitemap.xml otomatis
 *  berisi News terbit 48 jam terakhir saja (syarat Google News: artikel
 *  lebih tua dari dua hari keluar dari sitemap News, tetap ada di
 *  sitemap utama). Namespace news, nama publikasi GARUDA /stat, bahasa
 *  dari meta _gstat_lang, tanggal terbit dan judul apa adanya. Bila
 *  tidak ada News 48 jam terakhir, urlset kosong tetap valid. */
add_filter('query_vars', function ($vars) { $vars[] = 'gstat_news_sitemap'; return $vars; });
add_action('init', function () {
    add_rewrite_rule('^news-sitemap\.xml$', 'index.php?gstat_news_sitemap=1', 'top');
    if (get_option('gstat_news_sitemap_ver') !== wp_get_theme()->get('Version')) {
        flush_rewrite_rules(false);
        update_option('gstat_news_sitemap_ver', wp_get_theme()->get('Version'));
    }
});
add_action('template_redirect', function () {
    if (!get_query_var('gstat_news_sitemap')) return;
    $posts = get_posts([
        'post_type' => 'news', 'post_status' => 'publish',
        'posts_per_page' => 1000, 'orderby' => 'date', 'order' => 'DESC',
        'no_found_rows' => true, 'ignore_sticky_posts' => true,
        'date_query' => [[
            'column' => 'post_date_gmt',
            'after' => gmdate('Y-m-d H:i:s', time() - 48 * HOUR_IN_SECONDS),
            'before' => gmdate('Y-m-d H:i:s', time()),
            'inclusive' => true,
        ]],
    ]);
    if (!headers_sent()) {
        header('Content-Type: application/xml; charset=UTF-8');
        header('X-Robots-Tag: noindex, follow');
        header('Cache-Control: public, max-age=300, s-maxage=300');
        header('X-LiteSpeed-Cache-Control: public, max-age=300');
    }
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'
        . ' xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">' . "\n";
    foreach ($posts as $post) {
        $lang = get_post_meta($post->ID, '_gstat_lang', true);
        if ($lang !== 'id' && $lang !== 'en') $lang = 'en';
        $title = html_entity_decode(wp_strip_all_tags(get_the_title($post)), ENT_QUOTES, 'UTF-8');
        echo '<url>' . "\n";
        echo '<loc>' . esc_url(get_permalink($post)) . '</loc>' . "\n";
        echo '<news:news>' . "\n";
        echo '<news:publication>' . "\n";
        echo '<news:name>GARUDA /stat</news:name>' . "\n";
        echo '<news:language>' . esc_html($lang) . '</news:language>' . "\n";
        echo '</news:publication>' . "\n";
        echo '<news:publication_date>' . esc_html(get_post_time('c', false, $post)) . '</news:publication_date>' . "\n";
        echo '<news:title>' . esc_html($title) . '</news:title>' . "\n";
        echo '</news:news>' . "\n";
        echo '</url>' . "\n";
    }
    echo '</urlset>' . "\n";
    exit;
}, 0);

/** Sitemap News didaftarkan di robots.txt hanya saat terisi (ada News
 *  <48 jam, jendela yang sama dengan endpoint di atas); saat kosong
 *  tidak didaftarkan agar tidak memicu peringatan sitemap kosong di
 *  Search Console, endpoint /news-sitemap.xml tetap ada. 1.0.71 */
add_filter('robots_txt', function ($output) {
    $fresh = get_posts([
        'post_type' => 'news', 'post_status' => 'publish',
        'posts_per_page' => 1, 'fields' => 'ids',
        'no_found_rows' => true, 'ignore_sticky_posts' => true,
        'date_query' => [[
            'column' => 'post_date_gmt',
            'after' => gmdate('Y-m-d H:i:s', time() - 48 * HOUR_IN_SECONDS),
            'before' => gmdate('Y-m-d H:i:s', time()),
            'inclusive' => true,
        ]],
    ]);
    if ($fresh) {
        $output .= 'Sitemap: ' . home_url('/news-sitemap.xml') . "\n";
    }
    return $output;
});

/** Sitemap utama di jalur standar /sitemap.xml 1.0.96: sebelumnya jalur
 *  itu 301 ke /wp-sitemap.xml dan robots menunjuk wp-sitemap; Search
 *  Console melaporkan sitemap tidak dapat diambil. Indeks ini dilayani
 *  langsung 200 dari tema, isinya anak sitemap yang sama dengan
 *  wp-sitemap (page, statistik, news, arsip CPT) plus lastmod per anak
 *  dari posting termodifikasi terakhir. wp-sitemap tetap hidup.
 *  robots.txt menunjuk /sitemap.xml. */
add_filter('query_vars', function ($vars) { $vars[] = 'gstat_sitemap_index'; return $vars; });
add_action('init', function () {
    if (gstat_yoast_active()) return; // sitemap.xml milik Yoast
    add_rewrite_rule('^sitemap\.xml$', 'index.php?gstat_sitemap_index=1', 'top');
    if (get_option('gstat_sitemap_index_ver') !== wp_get_theme()->get('Version')) {
        flush_rewrite_rules(false);
        update_option('gstat_sitemap_index_ver', wp_get_theme()->get('Version'));
    }
});
add_action('template_redirect', function () {
    if (gstat_yoast_active()) return;
    if (!get_query_var('gstat_sitemap_index')) return;
    $children = [];
    foreach (['page', 'statistik', 'news'] as $type) {
        $count = (int) wp_count_posts($type)->publish;
        if (!$count) continue;
        $latest = get_posts([
            'post_type' => $type, 'post_status' => 'publish',
            'posts_per_page' => 1, 'orderby' => 'modified', 'order' => 'DESC',
            'no_found_rows' => true, 'ignore_sticky_posts' => true,
        ]);
        $lastmod = $latest ? get_post_modified_time('c', true, $latest[0]) : null;
        $pages = max(1, (int) ceil($count / 2000));
        for ($i = 1; $i <= $pages; $i++) {
            $children[] = [home_url('/wp-sitemap-posts-' . $type . '-' . $i . '.xml'), $lastmod];
        }
    }
    $latest_any = get_posts([
        'post_type' => ['page', 'statistik', 'news'], 'post_status' => 'publish',
        'posts_per_page' => 1, 'orderby' => 'modified', 'order' => 'DESC',
        'no_found_rows' => true, 'ignore_sticky_posts' => true,
    ]);
    $children[] = [home_url('/wp-sitemap-archives-1.xml'),
        $latest_any ? get_post_modified_time('c', true, $latest_any[0]) : null];
    if (!headers_sent()) {
        header('Content-Type: application/xml; charset=UTF-8');
        header('X-Robots-Tag: noindex, follow');
        header('Cache-Control: public, max-age=300, s-maxage=300');
        header('X-LiteSpeed-Cache-Control: public, max-age=300');
    }
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($children as [$loc, $lastmod]) {
        echo '<sitemap><loc>' . esc_url($loc) . '</loc>';
        if ($lastmod) echo '<lastmod>' . esc_html($lastmod) . '</lastmod>';
        echo '</sitemap>' . "\n";
    }
    echo '</sitemapindex>' . "\n";
    exit;
}, 0);
add_filter('robots_txt', function ($output) {
    if (gstat_yoast_active()) return $output;
    return str_replace(
        'Sitemap: ' . home_url('/wp-sitemap.xml'),
        'Sitemap: ' . home_url('/sitemap.xml'),
        $output
    );
}, 20);

/** Favicon standar Garuda 1.0.55, pola Themes 1.0.94: berkas yang sama
 *  persis dengan Garuda Themes (favicon-teal-32/192 + apple-touch-icon-teal
 *  180) dipasang tema ke jalur akar bersih /assets/ dan dideklarasikan
 *  relatif, persis pola Themes yang faviconnya terbukti tampil di hasil
 *  pencarian. Sebelumnya deklarasi absolut ke wp-content/themes/.../assets/
 *  dan favicon /stat belum diproses Google. favicon.ico di akar tetap.
 *  Bila Site Icon diatur di dashboard, WordPress yang mengeluarkan ikonnya
 *  dan blok ini diam agar tidak dobel. */
add_action('init', function () {
    $icons = ['favicon-teal-32.png', 'favicon-teal-192.png', 'apple-touch-icon-teal.png'];
    $src_dir = get_template_directory() . '/assets/';
    $dst_dir = ABSPATH . 'assets/';
    $version = wp_get_theme()->get('Version');
    if (get_option('gstat_favicon_root_ver') === $version) {
        $complete = true;
        foreach ($icons as $icon) {
            if (!is_readable($dst_dir . $icon)
                || md5_file($dst_dir . $icon) !== md5_file($src_dir . $icon)) {
                $complete = false;
                break;
            }
        }
        if ($complete) return;
    }
    if (!is_dir($dst_dir)) wp_mkdir_p($dst_dir);
    $ok = is_dir($dst_dir) && is_writable($dst_dir);
    if ($ok) {
        foreach ($icons as $icon) {
            $ok = copy($src_dir . $icon, $dst_dir . $icon) && $ok;
        }
    }
    if ($ok) update_option('gstat_favicon_root_ver', $version, false);
});
add_action('wp_head', function () {
    if (has_site_icon()) return;
    echo '<link rel="icon" href="/assets/favicon-teal-32.png" type="image/png" sizes="32x32">' . "\n";
    echo '<link rel="icon" href="/assets/favicon-teal-192.png" type="image/png" sizes="192x192">' . "\n";
    echo '<link rel="apple-touch-icon" href="/assets/apple-touch-icon-teal.png" sizes="180x180">' . "\n";
}, 1);

/** Canonical PDF edisi ke artikelnya (pemilik, 2026-12-28): PDF
 *  komprehensif isinya sama dengan artikel edisinya, jadi Google
 *  mengindeksnya sebagai duplikat (label PDF di SERP). Tanpa plugin:
 *  tema mengintersep permintaan PDF di uploads, mencari artikel
 *  pemiliknya dari meta edisi (_gstat_pdf_editions / _gstat_pdf_url),
 *  lalu menyajikan berkas yang sama dengan header
 *  Link: <artikel>; rel="canonical" supaya sinyal duplikat
 *  terkonsolidasi ke artikel HTML-nya. Berkas PDF tidak berubah,
 *  URL PDF tidak berubah, unduhan tetap jalan. */
add_filter('query_vars', function ($vars) { $vars[] = 'gstat_pdf_file'; return $vars; });
add_action('init', function () {
    add_rewrite_rule('^wp-content/uploads/(.+\.pdf)$', 'index.php?gstat_pdf_file=$matches[1]', 'top');
    $htaccess_now = is_readable(ABSPATH . '.htaccess') ? (string) file_get_contents(ABSPATH . '.htaccess') : '';
    if (get_option('gstat_pdf_canonical_ver') !== wp_get_theme()->get('Version')
        || strpos($htaccess_now, 'gstat_pdf_file') === false) {
        flush_rewrite_rules(false);
        /* Aturan intersep harus masuk .htaccess karena berkas PDF yang
           ada di disk dilayani server langsung dan WordPress tidak
           pernah jalan untuk permintaan itu. flush_rewrite_rules(true)
           tidak menulis .htaccess di LiteSpeed (got_url_rewrite()
           hanya mengenali Apache/IIS), jadi tema menulis bloknya
           sendiri di luar penanda WordPress, sekali per versi. */
        $htaccess = ABSPATH . '.htaccess';
        $block = "# BEGIN Garuda Stat PDF canonical\n"
            . "<IfModule mod_rewrite.c>\n"
            . "RewriteEngine On\n"
            . "RewriteRule ^wp-content/uploads/(.+\\.pdf)$ /index.php?gstat_pdf_file=$1 [L,QSA,NC]\n"
            . "</IfModule>\n"
            . "# END Garuda Stat PDF canonical\n\n";
        if (is_writable($htaccess)) {
            $current = (string) file_get_contents($htaccess);
            $stripped = preg_replace('/# BEGIN Garuda Stat PDF canonical.*?# END Garuda Stat PDF canonical\n\n/s', '', $current);
            if ($stripped !== null && strpos($current, 'gstat_pdf_file') === false) {
                @file_put_contents($htaccess, $block . $stripped, LOCK_EX);
            } elseif ($stripped !== null && $block . $stripped !== $current) {
                @file_put_contents($htaccess, $block . $stripped, LOCK_EX);
            }
        }
        update_option('gstat_pdf_canonical_ver', wp_get_theme()->get('Version'));
    }
});
add_filter('mod_rewrite_rules', function ($rules) {
    $rule = "RewriteRule ^wp-content/uploads/(.+\\.pdf)$ /index.php?gstat_pdf_file=$1 [L,QSA,NC]\n";
    if (strpos($rules, 'gstat_pdf_file') !== false) return $rules;
    if (preg_match('/^RewriteBase .*$/m', $rules)) {
        return preg_replace('/^(RewriteBase .*)$/m', "$1\n" . trim($rule), $rules, 1);
    }
    return preg_replace('/^(RewriteEngine On)$/m', "$1\n" . trim($rule), $rules, 1);
});

/** Artikel pemilik sebuah berkas PDF edisi: halaman arsip online edisi
 *  itu (field page di dataset edisi) adalah artikel yang isinya sama
 *  persis dengan PDF-nya; bila tidak ada, halaman pemilik meta PDF. */
function gstat_pdf_canonical_url($filename) {
    global $wpdb;
    $like = '%' . $wpdb->esc_like($filename) . '%';
    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT p.ID, pm.meta_key, pm.meta_value FROM {$wpdb->postmeta} pm
         JOIN {$wpdb->posts} p ON p.ID = pm.post_id
         WHERE pm.meta_key IN ('_gstat_pdf_editions', '_gstat_pdf_url')
           AND pm.meta_value LIKE %s
           AND p.post_status = 'publish'
           AND p.post_type IN ('statistik', 'page')",
        $like
    ));
    if (!$rows) return '';
    $owner = '';
    foreach ($rows as $row) {
        if ($row->meta_key === '_gstat_pdf_editions') {
            $decoded = json_decode((string) $row->meta_value, true);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (!is_array($item) || empty($item['url'])) continue;
                    if (basename((string) parse_url($item['url'], PHP_URL_PATH)) !== $filename) continue;
                    if (!empty($item['page'])) return esc_url_raw($item['page']);
                    $owner = $owner ?: get_permalink((int) $row->ID);
                }
            }
        } elseif (basename((string) parse_url((string) $row->meta_value, PHP_URL_PATH)) === $filename) {
            $owner = $owner ?: get_permalink((int) $row->ID);
        }
    }
    return $owner ?: '';
}

add_action('template_redirect', function () {
    $rel = get_query_var('gstat_pdf_file');
    if (!$rel) return;
    $rel = ltrim(str_replace('\\', '/', urldecode((string) $rel)), '/');
    if (strpos($rel, '..') !== false || !preg_match('/\.pdf$/i', $rel)) return;
    $uploads = wp_upload_dir();
    $base = realpath($uploads['basedir']);
    $file = $base ? realpath($base . '/' . $rel) : false;
    if (!$base || !$file || strpos($file, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) {
        status_header(404);
        exit;
    }
    $size = filesize($file);
    $mtime = filemtime($file);
    $etag = '"' . md5($file . '|' . $size . '|' . $mtime) . '"';
    $canonical = gstat_pdf_canonical_url(basename($file));
    if (!headers_sent()) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($file) . '"');
        header('Accept-Ranges: bytes');
        header('ETag: ' . $etag);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
        /* Umur cache moderat: header canonical harus bisa diperbarui
           bila artikel pemilik berubah, tidak dikunci setahun. */
        header('Cache-Control: public, max-age=86400, s-maxage=86400, stale-while-revalidate=604800');
        header('X-LiteSpeed-Cache-Control: public, max-age=86400');
        if ($canonical) {
            header('Link: <' . $canonical . '>; rel="canonical"');
        }
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
        status_header(304);
        exit;
    }
    $start = 0;
    $end = $size - 1;
    if ($method === 'GET' && !empty($_SERVER['HTTP_RANGE'])
        && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
        if ($m[1] !== '') $start = (int) $m[1];
        if ($m[2] !== '') $end = min((int) $m[2], $size - 1);
        if ($m[1] === '' && $m[2] !== '') $start = max(0, $size - (int) $m[2]);
        if ($start > $end || $start >= $size) {
            status_header(416);
            header('Content-Range: bytes */' . $size);
            exit;
        }
        status_header(206);
        header('Content-Range: bytes ' . $start . '-' . $end . '/' . $size);
    }
    header('Content-Length: ' . ($end - $start + 1));
    if ($method === 'HEAD') exit;
    $fh = fopen($file, 'rb');
    if ($fh) {
        fseek($fh, $start);
        $remaining = $end - $start + 1;
        while ($remaining > 0 && !feof($fh)) {
            $chunk = fread($fh, min(65536, $remaining));
            if ($chunk === false || $chunk === '') break;
            echo $chunk;
            $remaining -= strlen($chunk);
        }
        fclose($fh);
    }
    exit;
}, 0);

/* Daftar bab manual ("01 Judul — keterangan", tautan jangkar) ditampilkan
   sebagai penomoran grid: nomor di kolom sendiri di luar tautan, judul bab
   tetap tautan, keterangan rata dalam kolom teks (pemilik, 2026-12-29). */
add_filter('the_content', function ($content) {
    if (strpos($content, '<li><a href="#') === false) return $content;
    return preg_replace_callback('/<ul([^>]*)>(.*?)<\/ul>/s', function ($m) {
        $items = $m[2];
        $total = preg_match_all('/<li>/', $items);
        $chap = preg_match_all('/<li><a href="#[^"]+">\d{2} /', $items);
        if ($total < 2 || $chap < $total) return $m[0];
        $items = preg_replace(
            '/<li><a href="(#[^"]+)">(\d{2}) ([^<]+)<\/a>/',
            '<li><span class="gstat-chap-num" aria-hidden="true">$2</span><span class="gstat-chap-text"><a href="$1">$3</a>',
            $items
        );
        $items = str_replace('</li>', '</span></li>', $items);
        $attrs = $m[1];
        if (preg_match('/class="([^"]*)"/', $attrs)) {
            $attrs = preg_replace('/class="([^"]*)"/', 'class="$1 gstat-chapters"', $attrs, 1);
        } else {
            $attrs .= ' class="gstat-chapters"';
        }
        return '<ul' . $attrs . '>' . $items . '</ul>';
    }, $content);
}, 20);


/* IndexNow (pemilik, 2027-01-02): Yoast gratis tidak memuat kode IndexNow,
   jadi tema yang mengirim ping ke Bing/Yandex saat News, statistik, dan
   page terbit atau berubah. Key memakai key yang sudah dibuat Yoast
   (opsi wpseo index_now_key); bila kosong dibuatkan dan disimpan di sana.
   Anti-spam: ping hanya bila hash isi berubah sejak ping terakhir dan
   berjeda minimal 5 menit per pos. */
function gstat_indexnow_key() {
    $wpseo = get_option('wpseo', []);
    $key = is_array($wpseo) ? ($wpseo['index_now_key'] ?? '') : '';
    if (!is_string($key) || !preg_match('/^[A-Za-z0-9-]{8,128}$/', $key)) {
        $key = get_option('gstat_indexnow_key', '');
        if (!is_string($key) || !preg_match('/^[A-Za-z0-9-]{8,128}$/', $key)) {
            $key = bin2hex(random_bytes(16));
            update_option('gstat_indexnow_key', $key, false);
        }
        if (is_array($wpseo)) {
            $wpseo['index_now_key'] = $key;
            update_option('wpseo', $wpseo);
        }
    }
    return $key;
}
function gstat_indexnow_key_url() {
    return home_url('/' . gstat_indexnow_key() . '.txt');
}
/* Berkas key fisik di root; bila root tidak bisa ditulis, disajikan
   dinamis oleh template_redirect di bawah. */
add_action('init', function () {
    $key = gstat_indexnow_key();
    $file = ABSPATH . $key . '.txt';
    if (!file_exists($file) || trim((string) @file_get_contents($file)) !== $key) {
        @file_put_contents($file, $key);
    }
});
add_action('template_redirect', function () {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $key = gstat_indexnow_key();
    if ($path === $key . '.txt') {
        header('Content-Type: text/plain; charset=utf-8');
        echo $key;
        exit;
    }
}, 0);
function gstat_indexnow_ping($urls) {
    $urls = array_values(array_unique(array_filter((array) $urls)));
    if (!$urls) return 0;
    $host = parse_url(home_url('/'), PHP_URL_HOST);
    $res = wp_remote_post('https://api.indexnow.org/indexnow', [
        'timeout' => 15,
        'headers' => ['Content-Type' => 'application/json; charset=utf-8'],
        'body' => wp_json_encode([
            'host' => $host,
            'key' => gstat_indexnow_key(),
            'keyLocation' => gstat_indexnow_key_url(),
            'urlList' => $urls,
        ]),
    ]);
    if (is_wp_error($res)) return 0;
    return (int) wp_remote_retrieve_response_code($res);
}
function gstat_indexnow_maybe_ping($post) {
    if (!$post || !in_array($post->post_type, ['news', 'statistik', 'page'], true)) return;
    if ($post->post_status !== 'publish') return;
    if (wp_is_post_revision($post->ID) || wp_is_post_autosave($post->ID)) return;
    $hash = md5($post->post_title . '|' . $post->post_content . '|' . $post->post_excerpt);
    $last_hash = get_post_meta($post->ID, '_gstat_indexnow_hash', true);
    $last_time = (int) get_post_meta($post->ID, '_gstat_indexnow_time', true);
    if ($hash === $last_hash) return;
    if ($last_time && (time() - $last_time) < 300) return;
    $code = gstat_indexnow_ping([get_permalink($post)]);
    if ($code === 200 || $code === 202) {
        update_post_meta($post->ID, '_gstat_indexnow_hash', $hash);
        update_post_meta($post->ID, '_gstat_indexnow_time', time());
        update_post_meta($post->ID, '_gstat_indexnow_code', $code);
    }
}
add_action('transition_post_status', function ($new, $old, $post) {
    if ($new === 'publish' && $old !== 'publish') gstat_indexnow_maybe_ping($post);
}, 20, 3);
add_action('save_post', function ($post_id, $post) {
    gstat_indexnow_maybe_ping($post);
}, 30, 2);

/* GA4 gstat muat tertunda, tingkat tema tanpa plugin (2027-01-02) */
add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
<script>
(function(){var id='G-426RXQWCX0',loaded=false;
function load(){if(loaded)return;loaded=true;
var s=document.createElement('script');s.async=true;
s.src='https://www.googletagmanager.com/gtag/js?id='+id;
document.head.appendChild(s);
window.dataLayer=window.dataLayer||[];
window.gtag=function(){dataLayer.push(arguments)};
gtag('js',new Date());gtag('config',id);}
['pointerdown','keydown','scroll','touchstart'].forEach(function(e){
window.addEventListener(e,load,{once:true,passive:true});});
setTimeout(load,3500);
document.addEventListener('click',function(ev){
var a=ev.target.closest&&ev.target.closest('a');if(!a||!a.href)return;
var h=a.href,name=null;
if(h.indexOf('wa.me')>-1||h.indexOf('api.whatsapp.com')>-1)name='klik_whatsapp';
else if(h.indexOf('tel:')===0)name='klik_telepon';
else if(/\/(jasa-seo|jasa-backlink|jasa-web|jasa-iklan|backlink|content-writer)\//.test(h))name='klik_layanan';
if(name){load();gtag('event',name,{link_url:h,page_location:location.href});}});
document.addEventListener('submit',function(ev){
load();gtag('event','kirim_formulir',{form_id:ev.target.id||'',page_location:location.href});},true);
})();
</script>
    <?php
}, 99);


/* Schema entitas Garuda (2027-01-02): satu ProfessionalService, nama tampil Garuda Stat,
   alternateName lengkap, @id sama dengan root. Tanpa geo/rating karangan. */
add_filter('wpseo_schema_graph', function ($graph) {
    $all = ['Garuda Website','Garuda SEO','Garuda Backlink','Garuda Blog','Garuda Stat','Garuda Themes'];
    $name = 'Garuda Stat';
    $alt = array_values(array_diff($all, [$name]));
    $entity = [
        '@type' => 'ProfessionalService',
        '@id' => 'https://www.garuda.website/#organization',
        'name' => $name,
        'alternateName' => $alt,
        'url' => 'https://www.garuda.website/',
        'logo' => 'https://www.garuda.website/assets/logo-garuda-website.webp?v=20261213',
        'image' => 'https://www.garuda.website/assets/logo-garuda-website.webp?v=20261213',
        'description' => 'Garuda Website adalah digital marketing agency Jakarta yang melayani jasa SEO, pembuatan website, backlink, konten, dan iklan Google serta Facebook.',
        'telephone' => '+6281213918679',
        'email' => 'admin@garuda.website',
        'address' => ['@type'=>'PostalAddress','streetAddress'=>'Jl. H. Montong, Komp. Haji Nawi No. 72A RT.03/RW.02, Ciganjur, Jagakarsa','addressLocality'=>'Jakarta Selatan','addressRegion'=>'DKI Jakarta','postalCode'=>'12630','addressCountry'=>'ID'],
        'openingHoursSpecification' => ['@type'=>'OpeningHoursSpecification','dayOfWeek'=>['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],'opens'=>'09:00','closes'=>'17:00'],
        'areaServed' => [['@type'=>'City','name'=>'Jakarta'],['@type'=>'Country','name'=>'Indonesia']],
        'sameAs' => ['https://www.facebook.com/garudawebdevelopment','https://twitter.com/garuda_web','https://www.linkedin.com/in/dedi-ariko/','https://www.instagram.com/dedi_ariko/'],
        'contactPoint' => ['@type'=>'ContactPoint','telephone'=>'+6281213918679','contactType'=>'customer service','areaServed'=>'ID','availableLanguage'=>['id','en']],
        'founder' => ['@type'=>'Person','@id'=>'https://stat.garuda.website/author/dedi-ariko/#person','name'=>'Dedi Ariko','url'=>'https://stat.garuda.website/author/dedi-ariko/','sameAs'=>['https://www.garuda.website/blog/author/seo-expert/','https://www.linkedin.com/in/dedi-ariko/','https://www.instagram.com/dedi_ariko/','https://twitter.com/garuda_web']],
    ];
    $seen = false;
    foreach ($graph as $i => $node) {
        if (!is_array($node) || empty($node['@type'])) continue;
        $types = (array) $node['@type'];
        if (array_intersect($types, ['Organization','ProfessionalService','LocalBusiness'])) {
            if ($seen) { unset($graph[$i]); continue; }
            $seen = true; $graph[$i] = $entity; continue;
        }
        if (in_array('WebSite', $types, true)) {
            $graph[$i]['name'] = $name;
            $graph[$i]['alternateName'] = $alt;
            $graph[$i]['publisher'] = ['@id'=>'https://www.garuda.website/#organization'];
            $base = $graph[$i]['url'] ?? home_url('/');
            $graph[$i]['potentialAction'] = ['@type'=>'SearchAction','target'=>['@type'=>'EntryPoint','urlTemplate'=>rtrim($base,'/').'/?s={search_term_string}'],'query-input'=>'required name=search_term_string'];
        }
        if (array_intersect($types, ['Article','BlogPosting','NewsArticle'])) {
            $graph[$i]['publisher'] = ['@id'=>'https://www.garuda.website/#organization'];
        }
        if (in_array('Person', $types, true) && !empty($node['name']) && stripos($node['name'],'Dedi')!==false) {
            $graph[$i]['name'] = 'Dedi Ariko';
            $graph[$i]['worksFor'] = ['@id'=>'https://www.garuda.website/#organization'];
        }
    }
    if (!$seen) array_unshift($graph, $entity);
    $graph = array_values($graph);
    $json = wp_json_encode($graph);
    $json = str_replace(['https://www.garuda.website/blog/#organization','https://stat.garuda.website/#organization'], 'https://www.garuda.website/#organization', $json);
    return json_decode($json, true);
}, 20);



/* Schema Person Dedi Ariko + jenis khusus (2027-01-02).
   Entitas Person berlabuh di halaman penulis /stat; halaman penulis Blog
   masuk sameAs agar satu entitas yang sama terbaca di dua situs. */
add_filter('wpseo_schema_graph', function ($graph) {
    $person_id = 'https://stat.garuda.website/author/dedi-ariko/#person';
    $person = ['@type'=>'Person','@id'=>$person_id,'name'=>'Dedi Ariko','jobTitle'=>'SEO Specialist',
      'description'=>'SEO specialist dan ahli strategi link building, pendiri Garuda Website sejak 2011. Dedi Ariko is an SEO specialist and link building strategist, founder of Garuda Website.',
      'url'=>'https://stat.garuda.website/author/dedi-ariko/',
      'email'=>'dediariko@gmail.com',
      'image'=>['@type'=>'ImageObject','url'=>'https://stat.garuda.website/wp-content/uploads/2027/01/avatar-dedi-ariko-foto.webp','caption'=>'Dedi Ariko'],
      'worksFor'=>['@id'=>'https://www.garuda.website/#organization'],
      'knowsAbout'=>['SEO','Link Building','Technical SEO','Digital Marketing'],
      'sameAs'=>['https://www.garuda.website/','https://www.garuda.website/blog/author/seo-expert/','https://www.linkedin.com/in/dedi-ariko/','https://www.instagram.com/dedi_ariko/','https://twitter.com/garuda_web','https://www.facebook.com/garudawebdevelopment']];
    $has_person = false; $old_ids = [];
    foreach ($graph as $i=>$node) {
        if (!is_array($node) || empty($node['@type'])) continue;
        $types=(array)$node['@type'];
        if (in_array('Person',$types,true)) {
            if (!empty($node['@id']) && $node['@id'] !== $person_id) $old_ids[] = $node['@id'];
            $graph[$i]=array_merge($node,$person); $has_person=true;
        }
    }
    
    foreach ($graph as $i=>$node) {
        if (!is_array($node) || empty($node['@type'])) continue;
        $types=(array)$node['@type'];
        if (array_intersect($types,['WebPage','Article','BlogPosting','NewsArticle'])) $graph[$i]['author']=['@id'=>$person_id];
        if (in_array('ProfilePage',$types,true) && ($node['url'] ?? '') === 'https://stat.garuda.website/author/dedi-ariko/') $graph[$i]['mainEntity']=['@id'=>$person_id];
    }

    if (!$has_person && true) $graph[] = $person;
    $graph = array_values($graph);
    if ($old_ids) { /* mainEntity ProfilePage + rujukan lama ikut pindah @id */
        $json = str_replace($old_ids, $person_id, wp_json_encode($graph));
        $graph = json_decode($json, true);
    }
    return $graph;
}, 21);



/* Halaman penulis (2027-01-02): arsip penulis menampilkan News + Statistik,
   hreflang mandiri EN + x-default. Canonical/meta/schema tetap Yoast. */
add_action('pre_get_posts', function ($q) {
    if (is_admin() || !$q->is_main_query() || !$q->is_author()) return;
    $q->set('post_type', ['news', 'statistik']);
    $q->set('posts_per_page', 24);
});
add_action('wp_head', function () {
    if (!is_author()) return;
    $url = get_author_posts_url(get_queried_object_id());
    echo '<link rel="alternate" hreflang="en" href="' . esc_url($url) . '">' . "\n";
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($url) . '">' . "\n";
}, 5);

/* Sapuan 404/redirect 2027-01-02 (dipulihkan 2027-01-02 malam; blok hilang tertimpa update tema 1.0.105): arsip edisi terjadwal, jalur gambar
   schema lama, sitemap arsip inti, dan awalan bahasa lama. Yoast tetap
   pemilik canonical/meta/sitemap utama; blok ini hanya redirect jalur
   yang terbukti 404. Arsip terjadwal memakai 302 (bukan 301) karena
   URL-nya sendiri terbit 200 pada tanggal jadwalnya; redirect berhenti
   otomatis begitu statusnya publish. */
add_action('init', function () {
    if (is_admin()) return;
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method !== 'GET' && $method !== 'HEAD') return;
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

    $exact301 = [
        '/statistics/chatgpt-statistics/chatgpt-statistics-share.webp' => '/wp-content/uploads/2026/12/chatgpt-statistics-share.webp',
        '/statistics/facebook-statistics/facebook-statistics-share.webp' => '/wp-content/uploads/2026/12/facebook-statistics-share.webp',
        '/statistics/instagram-statistics/instagram-statistics-share.webp' => '/wp-content/uploads/2026/12/instagram-statistics-share.webp',
        '/statistics/tiktok-statistics/tiktok-statistics-share.webp' => '/wp-content/uploads/2026/12/tiktok-statistics-share.webp',
        '/statistics/wp-content/uploads/2024/12/What-Makes-a-Website-the-Best-1024x585.webp' => '/wp-content/uploads/2026/12/og-best-websites-in-the-world.webp',
        '/wp-sitemap-archives-1.xml' => '/sitemap_index.xml',
        '/en/news/' => '/news/',
        '/en/statistics/' => '/statistics/',
        '/id/news/' => '/berita/',
    ];
    if (isset($exact301[$path])) {
        wp_redirect(home_url($exact301[$path]), 301);
        exit;
    }
    if (preg_match('#^/(?:en|id)/(news|statistics)/(.+)$#', $path, $m)) {
        wp_redirect(home_url('/' . $m[1] . '/' . $m[2]), 301);
        exit;
    }
    if (preg_match('#^/statistics/([^/]+)/?$#', $path, $m)) {
        $slug = $m[1];
        $special = [
            'data-pengguna-ai-indonesia-2026' => 'data-pengguna-ai-indonesia',
            'digital-indonesia-2026' => 'digital-indonesia-2027',
        ];
        $parent_slug = $special[$slug] ?? null;
        if ($parent_slug === null && preg_match('/-(?:december|desember)-2026$/', $slug)) {
            $parent_slug = preg_replace('/-(?:december|desember)-2026$/', '', $slug);
        }
        if ($parent_slug !== null) {
            $post = get_page_by_path($slug, OBJECT, 'statistik');
            if ($post && $post->post_status === 'future') {
                $parent = get_page_by_path($parent_slug, OBJECT, 'statistik');
                if ($parent && $parent->post_status === 'publish') {
                    wp_redirect(home_url('/statistics/' . $parent_slug . '/'), 302);
                    exit;
                }
            }
        }
    }
}, 1);
