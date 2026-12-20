<aside class="th-sidebar">
<section class="th-widget th-banner-widget"><a href="#" data-open="#downloadModal" aria-label="TownHall - Member Governance and Online Voting Software"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/townhall-banner-ad.jpg'); ?>" alt="TownHall - Download TownHall" width="780" height="900" style="display:block;width:100%;height:auto;border-radius:12px"></a></section>
<?php if(is_active_sidebar('blog-sidebar')){ dynamic_sidebar('blog-sidebar'); } else { ?>
<section class="th-widget"><h2 class="th-widget-title"><?php esc_html_e('Blog Posts','townhall-blog'); ?></h2><ul>
<?php foreach(get_posts(['numberposts'=>5]) as $p): ?><li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?></a></li><?php endforeach; ?></ul></section>
<section class="th-widget"><h2 class="th-widget-title"><?php esc_html_e('Categories','townhall-blog'); ?></h2><ul>
<?php $th_cats=get_categories(['hide_empty'=>false]);
if($th_cats){ wp_list_categories(['title_li'=>'','show_count'=>true]); }
else { foreach(['Announcements','Community News','Governance','Meetings','Petitions & Voting','Technology','TownHall Updates'] as $th_cat): ?><li><a href="<?php echo esc_url(home_url('/?category_name='.sanitize_title($th_cat))); ?>"><?php echo esc_html($th_cat); ?></a></li><?php endforeach; } ?></ul></section>
<section class="th-widget th-recent-comments"><h2 class="th-widget-title"><?php esc_html_e('Recent Comments','townhall-blog'); ?></h2><ul>
<?php $th_comments=get_comments(['number'=>5,'status'=>'approve']);
if($th_comments){ foreach($th_comments as $th_comment): ?><li><a href="<?php echo esc_url(get_comment_link($th_comment)); ?>"><?php echo esc_html(wp_trim_words($th_comment->comment_content,12)); ?></a></li><?php endforeach; }
else { ?><li><?php esc_html_e('No comments yet.','townhall-blog'); ?></li><?php } ?></ul></section>
<?php } ?></aside>
