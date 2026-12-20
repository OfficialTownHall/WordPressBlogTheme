<form role="search" method="get" class="th-search" action="<?php echo esc_url(home_url('/')); ?>">
<label class="screen-reader-text" for="th-s"><?php esc_html_e('Search for:','townhall-blog'); ?></label>
<input id="th-s" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('Search posts by title','townhall-blog'); ?>">
<button type="submit"><?php esc_html_e('Search','townhall-blog'); ?></button></form>
