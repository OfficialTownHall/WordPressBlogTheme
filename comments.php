<?php if(post_password_required()) return; ?>
<section id="comments" class="th-comments">
<div class="th-comments-head">
<h2><?php echo esc_html(sprintf(_n('%s Comment','%s Comments',get_comments_number(),'townhall-blog'),number_format_i18n(get_comments_number()))); ?></h2>
<?php if(comments_open()): ?><a class="th-comments-join" href="#respond"><?php esc_html_e('Leave a Reply','townhall-blog'); ?></a><?php endif; ?>
</div>
<?php if(have_comments()): ?>
<ol class="comment-list"><?php wp_list_comments(['style'=>'ol','short_ping'=>true,'avatar_size'=>52,'reply_text'=>__('Reply','townhall-blog'),'callback'=>'townhall_blog_comment']); ?></ol>
<?php the_comments_navigation(); else: ?>
<p class="th-no-comments"><?php esc_html_e('No comments yet. Be the first to join the discussion.','townhall-blog'); ?></p>
<?php endif; ?>
<?php comment_form(['title_reply'=>__('Leave a Reply','townhall-blog'),'label_submit'=>__('Post Comment','townhall-blog')]); ?>
</section>
