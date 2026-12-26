<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<?php echo '<' . 'head>'; ?>
<?php echo '<' . 'meta charset="' . esc_attr(get_bloginfo('charset')) . '">'; ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php $gstat_lang = gstat_lang(); ?>
<?php echo '<' . 'header class="top">'; ?>
<a class="logo" href="<?php echo esc_url($gstat_lang === 'id' ? home_url('/id/') : home_url('/')); ?>"><?php echo esc_html(get_theme_mod('gstat_brand', 'GARUDA')); ?> <b>/stat</b></a>
<button class="burger" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span></button>
<nav id="menu" aria-label="<?php echo $gstat_lang === 'id' ? 'Menu utama' : 'Main menu'; ?>">
<?php
if (has_nav_menu($gstat_lang === 'id' ? 'primary_id' : 'primary')) {
    wp_nav_menu(['theme_location' => $gstat_lang === 'id' ? 'primary_id' : 'primary', 'container' => false, 'items_wrap' => '<ul class="menu">%3$s</ul>', 'fallback_cb' => false]);
} elseif ($gstat_lang === 'id') {
    echo '<a href="' . esc_url(home_url('/id/')) . '">Beranda</a>';
    echo '<a href="' . esc_url(home_url('/statistik/')) . '">Statistik</a>';
    echo '<a href="' . esc_url(home_url('/berita/')) . '">News</a>';
} else {
    echo '<a href="' . esc_url(home_url('/')) . '">Home</a>';
    echo '<a href="' . esc_url(home_url('/statistics/')) . '">Statistics</a>';
    echo '<a href="' . esc_url(home_url('/news/')) . '">News</a>';
}
?>
<?php $gstat_en_url = gstat_lang_switch_url('en'); $gstat_id_url = gstat_lang_switch_url('id'); ?>
<span class="langsw"><?php if ($gstat_en_url) : ?><a href="<?php echo esc_url($gstat_en_url); ?>"<?php echo $gstat_lang === 'en' ? ' class="on"' : ''; ?>>EN</a><?php endif; ?><?php if ($gstat_id_url) : ?><a href="<?php echo esc_url($gstat_id_url); ?>"<?php echo $gstat_lang === 'id' ? ' class="on"' : ''; ?>>ID</a><?php endif; ?></span>
</nav>
</header>
