<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php echo esc_attr(get_bloginfo('charset')); ?>"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php if(!has_site_icon()): ?><link rel="icon" href="<?php echo esc_url(get_template_directory_uri().'/assets/images/favicon.svg'); ?>" type="image/svg+xml"><?php endif; ?>
<?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content','townhall-blog'); ?></a>
<div class="topbar"><div class="wrap"><span class="topbar-tagline"><?php esc_html_e('Democratic governance for member organizations','townhall-blog'); ?></span>
<span class="topbar-links"><a href="https://townhall.software/contact"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:5px" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg><?php esc_html_e('Contact Us','townhall-blog'); ?></a><span class="topbar-divider" aria-hidden="true"></span><a href="https://townhall.software/support"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:5px" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg><?php esc_html_e('Docs','townhall-blog'); ?></a><span class="topbar-divider" aria-hidden="true"></span>
<a href="https://github.com/OfficialTownHall/TownHall" target="_blank" rel="noreferrer">GitHub</a></span></div></div>
<header><div class="wrap nav">
<?php $th_logo_id=get_theme_mod('custom_logo'); $th_logo_url=$th_logo_id?wp_get_attachment_image_url($th_logo_id,'full'):get_template_directory_uri().'/assets/images/app-logo.svg'; ?><a class="logo" href="https://townhall.software"><img src="<?php echo esc_url($th_logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"></a>
<button class="burger" id="burger" aria-label="<?php esc_attr_e('Menu','townhall-blog'); ?>" aria-expanded="false">&#9776;</button>
<nav class="menu" id="menu" aria-label="<?php esc_attr_e('Primary','townhall-blog'); ?>">
<?php if(has_nav_menu('primary')){ wp_nav_menu(['theme_location'=>'primary','container'=>false,'items_wrap'=>'%3$s','fallback_cb'=>false]); } else { townhall_blog_fallback_menu(); } ?>
</nav></div></header>
