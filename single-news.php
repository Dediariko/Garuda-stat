<?php
/* Single News: hero gambar unggulan objek saja (tanpa angka/teks raksasa),
   judul janji angka, verdict, angka besar, tautan kontekstual di badan teks. */
get_header();
while (have_posts()) : the_post();
$lang = gstat_lang();
?>
<main class="screen on news-single">
<div class="wrap">
<a class="back" href="<?php echo esc_url(home_url($lang === 'id' ? '/berita/' : '/news/')); ?>">← News</a>
<div><span class="tag">NEWS</span></div>
<h1><?php the_title(); ?></h1>
<p class="meta"><?php
if ($lang === 'id') { $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; echo esc_html(get_the_date('j') . ' ' . $bulan[(int) get_the_date('n')] . ' ' . get_the_date('Y')); }
else echo esc_html(get_the_date('j M Y'));
?><?php $src = get_post_meta(get_the_ID(), '_gstat_source', true); if ($src) echo ' · ' . esc_html($src); ?></p>
<?php if (has_excerpt()) : ?><p class="lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
<?php echo gstat_share_html('top'); ?>
<?php if (has_post_thumbnail()) : ?>
<figure class="news-hero"><?php the_post_thumbnail('full'); ?>
<?php $cap = get_the_post_thumbnail_caption(); if ($cap) : ?><figcaption><?php echo esc_html($cap); ?></figcaption><?php endif; ?>
</figure>
<?php endif; ?>
<div class="entry-content"><?php the_content(); ?></div>
<?php echo gstat_share_html('bottom'); ?>
<?php
$others = get_posts(['post_type' => 'news', 'posts_per_page' => 3, 'post__not_in' => [get_the_ID()], 'meta_key' => '_gstat_lang', 'meta_value' => $lang]);
if ($others) : ?>
<section class="sec" style="padding-bottom:96px"><h2><?php echo $lang === 'id' ? 'News lain' : 'More news'; ?></h2>
<div style="margin-top:18px">
<?php $n = 0; foreach ($others as $o) : $n++; ?>
<section class="chap"><a class="chaphead" href="<?php echo esc_url(get_permalink($o)); ?>"><span class="num"><?php echo esc_html(sprintf('%02d', $n)); ?></span><span class="tt"><strong><?php echo esc_html(get_the_title($o)); ?></strong><small><?php echo esc_html(get_the_date($lang === 'id' ? 'j M Y' : 'j M Y', $o)); ?></small></span><span class="arr">↗</span></a></section>
<?php endforeach; ?>
</div></section>
<?php endif; ?>
</div>
</main>
<?php endwhile; get_footer(); ?>
