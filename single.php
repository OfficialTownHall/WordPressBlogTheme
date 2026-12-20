<?php get_header(); ?>
<main id="main" class="th-main"><div class="th-grid"><div class="th-content">
<?php while(have_posts()): the_post(); ?>
<?php if(has_post_thumbnail()): ?><figure class="th-featured"><?php the_post_thumbnail('townhall-featured'); ?></figure><?php endif; ?>
<article <?php post_class('th-article'); ?>>
<div class="th-article-inner"><h1><?php the_title(); ?></h1><?php townhall_blog_meta(); ?>
<div class="th-entry"><?php the_content(); ?></div>
<?php wp_link_pages(); ?>
<?php if(has_tag()): ?><p class="th-tags"><?php the_tags(__('Tagged: ','townhall-blog'),', '); ?></p><?php endif; ?>
</div></article>
<nav class="th-post-nav"><?php previous_post_link('<div>%link</div>','&larr; %title'); next_post_link('<div>%link</div>','%title &rarr;'); ?></nav>
<?php $rel=get_posts(['numberposts'=>3,'post__not_in'=>[get_the_ID()],'category__in'=>wp_get_post_categories(get_the_ID())]);
if($rel): ?><section class="th-related"><h2><?php esc_html_e('Related Blog Posts','townhall-blog'); ?></h2><ul>
<?php foreach($rel as $p): ?><li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?></a></li><?php endforeach; ?>
</ul></section><?php endif; ?>
<?php if(comments_open()||get_comments_number()) comments_template(); ?>
<?php endwhile; ?></div><?php get_sidebar(); ?></div></main>
<?php get_footer(); ?>
