<?php
/**
 * Template Name: Arsip Top 10
 * Daftar halaman/posting yang ditandai "Top 10" di meta box,
 * baris bernomor kecil minimalis seperti Recent news.
 */
get_header(); ?>
<main class="screen on">
<div class="wrap gstat-page">
<?php while (have_posts()) : the_post(); ?>
<h1><?php the_title(); ?></h1>
<div class="entry-content"><?php the_content(); ?></div>
<?php echo do_shortcode('[gstat_top10 limit="10"]'); ?>
<?php endwhile; ?>
</div>
</main>
<?php get_footer(); ?>
