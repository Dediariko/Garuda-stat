<?php
/* Halaman penulis GARUDA /stat (2027-01-02). Canonical, meta, dan schema
   Person/ProfilePage milik Yoast; template ini hanya tampilan profil. */
get_header();
$author = get_queried_object();
$avatar_id = (int) get_user_meta($author->ID, '_gstat_avatar_id', true);
$avatar_url = $avatar_id ? wp_get_attachment_url($avatar_id) : get_avatar_url($author->ID, ['size' => 240]);
$news_n = (int) $GLOBALS['wpdb']->get_var($GLOBALS['wpdb']->prepare(
    "SELECT COUNT(*) FROM {$GLOBALS['wpdb']->posts} WHERE post_author=%d AND post_type='news' AND post_status='publish'", $author->ID));
$stat_n = (int) $GLOBALS['wpdb']->get_var($GLOBALS['wpdb']->prepare(
    "SELECT COUNT(*) FROM {$GLOBALS['wpdb']->posts} WHERE post_author=%d AND post_type='statistik' AND post_status='publish'", $author->ID));
?>
<main class="screen on">
<div class="wrap gstat-page gstat-author">
  <div class="gstat-author-head">
    <?php if ($avatar_url) : ?><img class="gstat-author-photo" src="<?php echo esc_url($avatar_url); ?>" alt="<?php echo esc_attr($author->display_name); ?>" width="120" height="120"><?php endif; ?>
    <div>
      <p class="gstat-author-kicker">Author · Penulis</p>
      <h1><?php echo esc_html($author->display_name); ?></h1>
      <p class="gstat-author-role">SEO Specialist &amp; Link Building Strategist — Founder, Garuda Website</p>
    </div>
  </div>
  <div class="gstat-author-bio">
    <p>Dedi Ariko is an SEO specialist and link building strategist, founder of Garuda Website since 2011. He leads the research behind GARUDA /stat, tracking digital statistics for Indonesia and the world from official sources — every figure named, dated, and linked to its source.</p>
    <p>Dedi Ariko adalah SEO specialist dan ahli strategi link building, pendiri Garuda Website sejak 2011. Ia memimpin riset GARUDA /stat, mencatat statistik digital Indonesia dan dunia dari sumber resmi — setiap angka disebut sumber dan tanggalnya.</p>
  </div>
  <ul class="gstat-author-links">
    <li><a href="mailto:dediariko@gmail.com">dediariko@gmail.com</a></li>
    <li><a href="https://www.garuda.website/">www.garuda.website</a></li>
    <li><a href="https://www.linkedin.com/in/dedi-ariko/" rel="me">LinkedIn</a></li>
    <li><a href="https://www.garuda.website/blog/author/seo-expert/" rel="me">Garuda Blog author page</a></li>
  </ul>
  <p class="gstat-author-counts"><?php echo esc_html(number_format_i18n($stat_n)); ?> statistics pages · <?php echo esc_html(number_format_i18n($news_n)); ?> news articles</p>
  <h2 class="gstat-author-latest">Latest by <?php echo esc_html($author->display_name); ?></h2>
  <?php if (have_posts()) : $n = 0; while (have_posts()) : the_post(); $n++; ?>
  <section class="chap"><a class="chaphead" href="<?php the_permalink(); ?>"><span class="num"><?php echo esc_html(sprintf('%02d', $n)); ?></span><span class="tt"><strong><?php the_title(); ?></strong><small><?php echo esc_html(get_post_type() === 'news' ? 'News' : 'Statistics'); ?> · <?php echo esc_html(get_the_date('j M Y')); ?></small></span><span class="arr">↗</span></a></section>
  <?php endwhile; endif; ?>
  <?php the_posts_pagination(['mid_size' => 2, 'prev_text' => '← Newer', 'next_text' => 'Older →']); ?>
</div>
</main>
<?php get_footer(); ?>
