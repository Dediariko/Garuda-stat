<?php
/* Template Name: Garuda Stat Homepage */
get_header(); ?>
<main class="screen on" id="home">
<?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
</main>
<?php get_footer(); ?>
