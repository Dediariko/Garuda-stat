<?php get_header(); while (have_posts()) : the_post(); ?>
<main class="screen on">
<?php if (gstat_render_hero()) : ?>
<div class="wrap"><?php echo gstat_pdf_edition_html(); ?></div>
<div class="wrap entry-content" id="chapters"><?php the_content(); ?><?php echo gstat_share_html('bottom'); ?></div>
<?php else : ?>
<div class="wrap gstat-page">
<div><span class="tag"><?php echo gstat_lang() === 'id' ? 'STATISTIK' : 'STATISTICS'; ?></span></div>
<h1><?php the_title(); ?></h1>
<?php if (has_excerpt()) : ?><p class="lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
<?php echo gstat_share_html('top'); ?>
<?php echo gstat_pdf_edition_html(); ?>
<div class="entry-content"><?php the_content(); ?><?php echo gstat_share_html('bottom'); ?></div>
</div>
<?php endif; ?>
</main>
<?php endwhile; get_footer(); ?>
