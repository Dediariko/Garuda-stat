<?php get_header(); ?>
<main class="screen on">
<div class="wrap gstat-page">
<?php while (have_posts()) : the_post(); ?>
<h1><?php the_title(); ?></h1>
<div class="entry-content"><?php the_content(); ?></div>
<?php endwhile; ?>
</div>
</main>
<?php get_footer(); ?>
