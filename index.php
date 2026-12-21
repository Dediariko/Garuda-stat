<?php get_header(); ?>
<main class="screen on">
<div class="wrap gstat-page">
<?php if (is_search()) : ?>
<h1><?php echo gstat_lang() === 'id' ? 'Hasil pencarian' : 'Search results'; ?>: <?php echo esc_html(get_search_query()); ?></h1>
<?php elseif (is_404()) : ?>
<h1><?php echo gstat_lang() === 'id' ? 'Halaman tidak ditemukan' : 'Page not found'; ?></h1>
<p class="lead"><?php echo gstat_lang() === 'id'
    ? 'Angka yang Anda cari mungkin sudah pindah. Mulai dari <a href="' . esc_url(home_url('/id/')) . '">beranda</a> atau <a href="' . esc_url(home_url('/statistik/')) . '">statistik</a>.'
    : 'The figure you are looking for may have moved. Start from the <a href="' . esc_url(home_url('/')) . '">homepage</a> or <a href="' . esc_url(home_url('/statistics/')) . '">statistics</a>.'; ?></p>
<?php endif; ?>
<?php if (!is_404() && have_posts()) : $n = 0; while (have_posts()) : the_post(); $n++; ?>
<section class="chap"><a class="chaphead" href="<?php the_permalink(); ?>"><span class="num"><?php echo esc_html(sprintf('%02d', $n)); ?></span><span class="tt"><strong><?php the_title(); ?></strong><small><?php echo esc_html(get_the_date()); ?></small></span><span class="arr">↗</span></a></section>
<?php endwhile; elseif (!is_404()) : ?>
<p class="lead"><?php echo gstat_lang() === 'id' ? 'Belum ada isi.' : 'Nothing here yet.'; ?></p>
<?php endif; ?>
</div>
</main>
<?php get_footer(); ?>
