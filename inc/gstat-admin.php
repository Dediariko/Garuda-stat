<?php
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
        gstat_field($post->ID, '_gstat_card_accent', 'Warna aksen kartu homepage (opsional)', 'Kode warna garis kiri kartu. Contoh: #FFD400, #22D3EE, #F472B6, #8B5CF6. Kosong = warna urutan bawaan tema.');
        $unp = get_post_meta($post->ID, '_gstat_unpublished', true) === '1';
        echo '<p><label for="_gstat_unpublished"><strong>Tampil di What companies don\'t publish</strong></label><br><select id="_gstat_unpublished" name="_gstat_unpublished">'
            . '<option value="1"' . selected($unp, true, false) . '>Ya, tampilkan di homepage</option>'
            . '<option value=""' . selected($unp, false, false) . '>Tidak</option></select> '
            . '<span class="description">Seksi "What companies don\'t publish" / "Yang tidak diterbitkan perusahaan" di homepage bahasa yang sama. Barisnya menaut ke halaman statistik ini. Hanya post terbit yang muncul.</span></p>';
        gstat_field($post->ID, '_gstat_unpublished_title', 'Judul baris What companies don\'t publish (opsional)', 'Kosong = judul hero. Contoh: TikTok monthly users, Pengguna harian ChatGPT.');
        gstat_field($post->ID, '_gstat_unpublished_text', 'Teks yang tidak diterbitkan (keterangan baris)', 'Angka terakhir yang diterbitkan + tanggalnya, atau apa adanya bila tidak diterbitkan. Contoh: Last published: 1 billion, Sep 2021 · ad reach is a different figure.');
        gstat_field($post->ID, '_gstat_unpublished_order', 'Urutan What companies don\'t publish', 'Angka urut baris di homepage bahasa yang sama. Contoh: 1 tampil pertama, 2 kedua.');
        gstat_field($post->ID, '_gstat_pdf_url', 'URL PDF arsip edisi', 'Unggah PDF edisi ke Media, tempel URL-nya di sini. Tautan kecil Edisi PDF / PDF edition tampil otomatis di bawah hero halaman ini. Kosong = tidak tampil. Nama file konsisten: slug-edisi-2026-12.pdf.');
        gstat_field($post->ID, '_gstat_pdf_edition', 'Label edisi PDF', 'Contoh: Desember 2026 (ID) atau December 2026 (EN). Tampil sesudah label Edisi PDF / PDF edition.');
    }
    gstat_seo_fields($post);
    $missing = [];
    foreach (['_gstat_hero_big_value' => 'angka besar', '_gstat_hero_caption' => 'caption sumber+tanggal'] as $k => $label) {
        if (!get_post_meta($post->ID, $k, true)) $missing[] = $label;
    }
    if ($missing) echo '<p style="color:#b45309">Pengingat lembut: ' . esc_html(implode(' dan ', $missing)) . ' masih kosong. Halaman tetap bisa terbit, tetapi hero belum lengkap.</p>';
    echo gstat_checklist_html();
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
    $rh = get_post_meta($post->ID, '_gstat_recent_hide', true) === '1';
    echo '<p><label for="_gstat_recent_hide"><strong>Sembunyikan dari Recent news</strong></label><br><select id="_gstat_recent_hide" name="_gstat_recent_hide">'
        . '<option value=""' . selected($rh, false, false) . '>Tidak, tampil seperti biasa</option>'
        . '<option value="1"' . selected($rh, true, false) . '>Ya, sembunyikan</option></select> '
        . '<span class="description">Untuk News mundur yang dibuat belakangan agar tidak menggeser News terbaru di homepage. News-nya tetap terbit dan tampil di arsip.</span></p>';
    gstat_field($post->ID, '_gstat_rising_source_label', 'Label sumber baris Rising/falling (opsional)', 'Kosong = nama sumber utama. Contoh: DataReportal ad reach, jangkauan iklan DataReportal, last figure Meta published.');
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
        '_gstat_homepage', '_gstat_homepage_order', '_gstat_card_desc', '_gstat_card_accent',
        '_gstat_unpublished', '_gstat_unpublished_title', '_gstat_unpublished_text', '_gstat_unpublished_order',
        '_gstat_pdf_edition', '_gstat_meta_description', '_gstat_pair_id'];
    if (isset($_POST['gstat_hero_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gstat_hero_nonce'])), 'gstat_hero_save')) {
        foreach ($hero_keys as $key) {
            if (isset($_POST[$key])) update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
        if (isset($_POST['_gstat_pdf_url'])) update_post_meta($post_id, '_gstat_pdf_url', esc_url_raw(wp_unslash($_POST['_gstat_pdf_url'])));
    }
    if (isset($_POST['gstat_news_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gstat_news_nonce'])), 'gstat_news_save')) {
        foreach (['_gstat_lang', '_gstat_source_name', '_gstat_related_statistik', '_gstat_number_day', '_gstat_number_value', '_gstat_number_suffix', '_gstat_number_caption', '_gstat_date_label', '_gstat_rising', '_gstat_rising_direction', '_gstat_rising_direction_label', '_gstat_rising_order', '_gstat_rising_title', '_gstat_rising_source_label', '_gstat_recent_hide', '_gstat_meta_description', '_gstat_pair_id'] as $key) {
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
            . "<!-- wp:list -->\n<ul>\n<!-- wp:list-item -->\n<li><b>Nama sumber, judul laporan</b> — angka utama, tanggal terbit. <a href=\"https://example.com/\">example.com</a></li>\n<!-- /wp:list-item -->\n</ul>\n<!-- /wp:list -->",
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
            . "<!-- wp:list -->\n<ul>\n<!-- wp:list-item -->\n<li><b>Sumber resmi</b> — angka utama, tanggal. </li>\n<!-- /wp:list-item -->\n</ul>\n<!-- /wp:list -->",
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
        echo '<p>Cara posting: isi meta box <strong>Hero Statistik</strong>, lalu badan halaman dengan blok biasa. Pola siap sisip ada di penyisip blok kategori <strong>Garuda /stat</strong> (Angka kunci, FAQ, Metodologi, References, kerangka utuh).</p>';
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
