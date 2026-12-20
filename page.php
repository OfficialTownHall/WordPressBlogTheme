<?php get_header(); ?><main id="main" class="th-main"><div class="th-grid"><div class="th-content">
<?php while(have_posts()):the_post(); ?><article <?php post_class('th-article'); ?>><div class="th-article-inner">
<h1><?php the_title(); ?></h1><?php if(has_post_thumbnail()) the_post_thumbnail('townhall-featured'); ?>
<div class="th-entry"><?php the_content(); ?></div></div></article>
<?php if(comments_open()||get_comments_number()) comments_template(); endwhile; ?>
</div><?php get_sidebar(); ?></div></main><?php get_footer(); ?>
