<article <?php post_class('th-card th-list-card'); ?>>
<?php if(has_post_thumbnail()): ?><a class="th-list-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('townhall-card',['class'=>'th-card-img']); ?></a><?php endif; ?>
<div class="th-card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<?php townhall_blog_meta(); ?><div class="th-excerpt"><?php the_excerpt(); ?></div>
<a class="th-read-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Read Full Article','townhall-blog'); ?></a></div></article>
