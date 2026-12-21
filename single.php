<?php get_header(); while (have_posts()) : the_post(); ?>
<main class="screen on">
<div class="wrap gstat-page">
<h1><?php the_title(); ?></h1>
<p class="meta" style="color:#8fa6bc;font-size:13.5px"><?php echo esc_html(get_the_date()); ?></p>
<div class="entry-content"><?php the_content(); ?></div>
</div>
</main>
<?php endwhile; get_footer(); ?>
