<?php
/* Footer multi-kolom ringkas (pemilik, 2026-12-21): logo kiri, grup tautan
   kecil, garis tipis, bar bawah kredit kecil. Pola dark multi-column
   diadaptasi ke karakter Garuda /stat. Hanya tautan yang halamannya
   benar-benar terbit yang tampil. */
/* Versi tema berubah = cache halaman lama dibuang sekali, supaya
   perubahan tema (mis. footer) langsung tampil ke pengunjung. */
if (function_exists('gstat_page_cache_purge')
    && get_transient('gstat_cache_theme_ver') !== wp_get_theme()->get('Version')) {
    gstat_page_cache_purge();
    set_transient('gstat_cache_theme_ver', wp_get_theme()->get('Version'), DAY_IN_SECONDS);
}
$gstat_foot_lang = gstat_lang();
$gstat_foot_id = $gstat_foot_lang === 'id';
$gstat_foot_page = function ($slug, $label) {
    $p = get_page_by_path($slug);
    if ($p && $p->post_status === 'publish') {
        return '<a href="' . esc_url(get_permalink($p)) . '">' . esc_html($label) . '</a>';
    }
    return '';
};
$gstat_foot_explore = $gstat_foot_id
    ? [['/statistik/', 'Statistik'], ['/berita/', 'News'], ['/10-teratas/', '10 Teratas']]
    : [['/statistics/', 'Statistics'], ['/news/', 'News'], ['/top-10/', 'Top 10']];
$gstat_foot_about = $gstat_foot_id
    ? [['tentang', 'Tentang'], ['kontak', 'Kontak'], ['kutip-dan-sematkan', 'Dikutip & Disematkan']]
    : [['about', 'About'], ['contact', 'Contact'], ['cite-and-embed', 'Cited & Embedded']];
$gstat_foot_legal = $gstat_foot_id
    ? [['kebijakan-privasi', 'Privasi'], ['syarat-dan-ketentuan', 'Syarat'],
       ['kebijakan-cookie', 'Cookie'], ['penafian', 'Penafian']]
    : [['privacy-policy', 'Privacy'], ['terms-of-use', 'Terms'],
       ['cookie-policy', 'Cookies'], ['disclaimer', 'Disclaimer']];
?>
<footer>
<div class="foot-in">
<div class="foot-brand">
<a class="logo foot-logo" href="<?php echo esc_url($gstat_foot_id ? home_url('/id/') : home_url('/')); ?>"><?php echo esc_html(get_theme_mod('gstat_brand', 'GARUDA')); ?> <b>/stat</b></a>
<p class="foot-tag"><?php echo $gstat_foot_id
    ? 'Opini itu ramai. Angka itu diam. Data pengguna platform, demografi, dan peringkat dalam angka.'
    : 'Opinions are loud. Numbers are quiet. Platform users, demographics, and rankings in numbers.'; ?></p>
</div>
<div class="foot-col">
<div class="foot-h"><?php echo $gstat_foot_id ? 'Jelajahi' : 'Explore'; ?></div>
<?php foreach ($gstat_foot_explore as $gstat_l) {
    echo '<a href="' . esc_url(home_url($gstat_l[0])) . '">' . esc_html($gstat_l[1]) . '</a>';
} ?>
</div>
<div class="foot-col">
<div class="foot-h"><?php echo $gstat_foot_id ? 'Ekosistem' : 'Ecosystem'; ?></div>
<a href="https://www.garuda.website/">Garuda Website</a>
<a href="https://www.garuda.website/blog/">Garuda Blog</a>
<a href="https://themes.garuda.website/">Garuda Themes</a>
<a href="<?php echo esc_url($gstat_foot_id ? home_url('/id/') : home_url('/')); ?>">Garuda /stat</a>
</div>
<div class="foot-col">
<div class="foot-h">Garuda</div>
<?php foreach ($gstat_foot_about as $gstat_l) { echo $gstat_foot_page($gstat_l[0], $gstat_l[1]); } ?>
<a href="<?php echo esc_url(home_url('/author/dedi-ariko/')); ?>"><?php echo $gstat_foot_id ? 'Penulis' : 'Author'; ?></a>
</div>
<div class="foot-col">
<div class="foot-h">Legal</div>
<?php foreach ($gstat_foot_legal as $gstat_l) { echo $gstat_foot_page($gstat_l[0], $gstat_l[1]); } ?>
</div>
</div>
<div class="foot-bar">
<?php /* Credit terkunci di tema (pemilik, 2026-12-21): menaut ke Garuda Root,
         tanpa setting Customizer untuk menghapus atau mengubahnya. */ ?>
<span>© <?php echo esc_html(wp_date('Y')); ?> GARUDA /stat by <a href="https://garuda.website/">Garuda Website</a></span>
<span class="foot-domain">stat.garuda.website</span>
</div>
</footer>
<button type="button" class="gstat-gotop" data-gstat-gotop aria-label="<?php echo $gstat_foot_id ? 'Kembali ke atas' : 'Back to top'; ?>" title="<?php echo $gstat_foot_id ? 'Kembali ke atas' : 'Back to top'; ?>">&#8593;</button>
<?php wp_footer(); ?>
</body>
</html>
