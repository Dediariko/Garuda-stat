<?php get_header(); ?>
<main class="screen on">
<div class="wrap gstat-page">
<h1><?php post_type_archive_title(); ?></h1>
<?php if (is_post_type_archive('statistik')) : ?>
<?php if (have_posts()) : ?><div class="grid"><?php while (have_posts()) : the_post(); echo gstat_card_html(get_the_ID()); endwhile; ?></div><?php endif; ?>
<?php elseif (have_posts()) : $n = 0; while (have_posts()) : the_post(); $n++; ?>
<section class="chap"><a class="chaphead" href="<?php the_permalink(); ?>"><span class="num"><?php echo esc_html(sprintf('%02d', $n)); ?></span><span class="tt"><strong><?php the_title(); ?></strong><small><?php echo esc_html(is_post_type_archive('news') ? gstat_news_date_label(get_the_ID()) : get_the_date()); ?><?php $ex = get_the_excerpt(); if ($ex) echo ' · ' . esc_html(wp_trim_words($ex, 14)); ?></small></span><span class="arr">↗</span></a></section>
<?php endwhile; endif; ?>
</div>
</main>
<?php get_footer(); ?>
