<?php get_header(); ?>
<main id="main" class="th-main"><div class="th-grid"><div class="th-content">
<?php if(is_home()&&!is_paged()) get_template_part('template-parts/featured-slider'); ?>
<h1 class="th-page-title"><?php if(is_search()){ printf(esc_html__('Search Results for: %s','townhall-blog'),'<span>'.esc_html(get_search_query()).'</span>'); }
elseif(is_archive()){ the_archive_title(); } else { esc_html_e('TownHall Blog','townhall-blog'); } ?></h1>
<p class="th-intro"><?php esc_html_e('News, guides, and updates from TownHall. Use the search box to find a post by title.','townhall-blog'); ?></p>
<?php if(have_posts()): while(have_posts()): the_post(); get_template_part('template-parts/content-card'); endwhile;
the_posts_pagination(['mid_size'=>2,'prev_text'=>__('Previous','townhall-blog'),'next_text'=>__('Next','townhall-blog')]);
else: ?><section class="th-card"><div class="th-card-body"><h2><?php esc_html_e('No posts found','townhall-blog'); ?></h2>
<p><?php esc_html_e('Try a different search, or browse the latest posts.','townhall-blog'); ?></p><?php get_search_form(); ?></div></section><?php endif; ?>
</div><?php get_sidebar(); ?></div></main>
<?php get_footer(); ?>
