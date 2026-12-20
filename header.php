<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php if(!has_site_icon()): ?><link rel="icon" href="<?php echo esc_url(get_template_directory_uri().'/assets/images/favicon.svg'); ?>" type="image/svg+xml"><?php endif; ?>
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content','townhall-blog'); ?></a>
<div class="topbar"><div class="wrap"><span class="topbar-tagline"><?php esc_html_e('Democratic governance for member organizations','townhall-blog'); ?></span>
<span class="topbar-links"><a href="tel:+15615382403">&#9742; (561) 538-2403</a><span class="topbar-divider" aria-hidden="true"></span>
<a href="https://github.com/OfficialTownHall/TownHall" target="_blank" rel="noreferrer">GitHub</a></span></div></div>
<header><div class="wrap nav">
<?php if(has_custom_logo()): the_custom_logo(); else: ?><a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/app-logo.svg'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"></a><?php endif; ?>
<button class="burger" id="burger" aria-label="<?php esc_attr_e('Menu','townhall-blog'); ?>" aria-expanded="false">&#9776;</button>
<nav class="menu" id="menu" aria-label="<?php esc_attr_e('Primary','townhall-blog'); ?>">
<?php if(has_nav_menu('primary')){ wp_nav_menu(['theme_location'=>'primary','container'=>false,'items_wrap'=>'%3$s','fallback_cb'=>false]); } else { townhall_blog_fallback_menu(); } ?>
</nav></div></header>
