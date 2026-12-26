<?php
/* Template Name: Garuda Stat Pilar */
get_header(); while (have_posts()) : the_post(); ?>
<main class="screen on">
<?php if (gstat_render_hero()) : ?>
<div class="wrap"><?php echo gstat_pdf_edition_html(); ?></div>
<?php else : ?>
<div class="wrap"><?php echo gstat_share_html('top'); ?></div>
<?php endif; ?>
<div class="wrap entry-content" id="chapters"><?php the_content(); ?><?php echo gstat_share_html('bottom'); ?></div>
</main>
<?php endwhile; get_footer(); ?>
