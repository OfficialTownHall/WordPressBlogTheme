<?php get_header(); ?><main id="main" class="th-main"><section class="th-card th-404"><div class="th-card-body">
<h1><?php esc_html_e('Page Not Found','townhall-blog'); ?></h1>
<p><?php esc_html_e('The page you are looking for could not be found. Search the blog or return home.','townhall-blog'); ?></p>
<?php get_search_form(); ?><p><a class="th-read" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to Blog','townhall-blog'); ?></a></p>
</div></section></main><?php get_footer(); ?>
