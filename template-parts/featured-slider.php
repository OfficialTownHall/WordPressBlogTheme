<?php
/* Primary blog index slider: posts checked "Make this a featured blog post"
   in the right-hand options on the Edit Post screen. If no post is checked
   yet, fall back to the latest posts so the slider is never empty. */
$q=new WP_Query([
 'posts_per_page'=>7,
 'ignore_sticky_posts'=>true,
 'meta_key'=>'_townhall_featured_post',
 'meta_value'=>'1',
]);
if(!$q->have_posts()){
 $q=new WP_Query(['posts_per_page'=>7,'ignore_sticky_posts'=>true]);
}
if($q->have_posts()): ?><section class="th-slider" aria-label="<?php esc_attr_e('Featured blog posts','townhall-blog'); ?>">
<div class="th-slider-viewport"><div class="th-slider-track">
<?php while($q->have_posts()):$q->the_post(); ?><article class="th-slide">
<?php if(has_post_thumbnail()): ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('townhall-featured',['class'=>'th-slide-img']); ?></a><?php endif; ?>
<div class="th-slide-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<?php townhall_blog_meta(); ?><div><?php the_excerpt(); ?></div>
<?php if(has_tag()): ?><p class="th-tags"><?php the_tags(__('Tagged: ','townhall-blog'),', '); ?></p><?php endif; ?>
<a class="th-read" href="<?php the_permalink(); ?>"><?php esc_html_e('Read Post','townhall-blog'); ?></a></div></article>
<?php endwhile; ?></div></div>
<div class="th-slider-dots" role="tablist" aria-label="<?php esc_attr_e('Featured post navigation','townhall-blog'); ?>"></div>
</section><?php wp_reset_postdata(); endif; ?>
