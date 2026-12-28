<?php
if (!defined('ABSPATH')) exit;
function townhall_blog_setup(){
 load_theme_textdomain('townhall-blog', get_template_directory().'/languages');
 add_theme_support('title-tag'); add_theme_support('post-thumbnails');
 add_theme_support('automatic-feed-links'); add_theme_support('html5',['search-form','comment-form','comment-list','gallery','caption','style','script']);
 add_theme_support('custom-logo',['height'=>54,'width'=>260,'flex-height'=>true,'flex-width'=>true]);
 add_theme_support('customize-selective-refresh-widgets');
 register_nav_menus(['primary'=>__('Primary Menu','townhall-blog'),'footer-explore'=>__('Footer Explore','townhall-blog'),'footer-help'=>__('Footer Help','townhall-blog'),'footer-start'=>__('Footer Get Started','townhall-blog')]);
 add_image_size('townhall-featured',1160,620,true); add_image_size('townhall-card',800,450,true);
 add_image_size('townhall-og',1200,630,true); /* Facebook/X share image */
}
add_action('after_setup_theme','townhall_blog_setup');
function townhall_blog_assets(){
 wp_enqueue_style('townhall-fonts','https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap',[],null);
 wp_enqueue_style('townhall-promo',get_template_directory_uri().'/assets/css/promo.css',[],'1.0.4');
 wp_enqueue_style('townhall-blog',get_template_directory_uri().'/assets/css/blog.css',['townhall-promo'],'1.2.8');
 wp_enqueue_style('townhall-style',get_stylesheet_uri(),['townhall-blog'],'1.0.1');
 wp_enqueue_script('townhall-blog',get_template_directory_uri().'/assets/js/theme.js',[],'1.2.8',true);
 if(is_singular()&&comments_open()&&get_option('thread_comments')) wp_enqueue_script('comment-reply');
}
add_action('wp_enqueue_scripts','townhall_blog_assets');
function townhall_blog_widgets(){
 register_sidebar(['name'=>__('Blog Sidebar','townhall-blog'),'id'=>'blog-sidebar','before_widget'=>'<section id="%1$s" class="th-widget %2$s">','after_widget'=>'</section>','before_title'=>'<h2 class="th-widget-title">','after_title'=>'</h2>']);
 register_sidebar(['name'=>__('Footer Newsletter','townhall-blog'),'id'=>'footer-newsletter','before_widget'=>'<div class="th-footer-widget">','after_widget'=>'</div>','before_title'=>'<h3>','after_title'=>'</h3>']);
}
add_action('widgets_init','townhall_blog_widgets');
function townhall_blog_remove_footer_documentation($items,$args){
 if(empty($args->theme_location)||strpos($args->theme_location,'footer-')!==0) return $items;
 return array_values(array_filter($items,function($item){
  $title=trim(wp_strip_all_tags($item->title));
  $path=trim((string)parse_url($item->url,PHP_URL_PATH),'/');
  return strcasecmp($title,'Documentation')!==0 && $path!=='docs';
 }));
}
add_filter('wp_nav_menu_objects','townhall_blog_remove_footer_documentation',10,2);
function townhall_blog_excerpt_length(){return 32;} add_filter('excerpt_length','townhall_blog_excerpt_length');
function townhall_blog_meta(){ ?>
 <p class="th-meta"><span class="th-meta-label"><?php esc_html_e('Author:','townhall-blog'); ?></span> <?php the_author_posts_link(); ?>
 <span class="th-meta-sep">|</span> <span class="th-meta-label"><?php esc_html_e('Published:','townhall-blog'); ?></span>
 <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date().' - '.get_the_time()); ?></time>
 <?php if(has_category()): ?><span class="th-meta-sep">|</span> <?php the_category(', '); endif; ?></p>
<?php }
function townhall_blog_fallback_menu(){ $base='https://townhall.software/'; ?>
 <a href="<?php echo esc_url($base); ?>"><?php esc_html_e('Home','townhall-blog'); ?></a>
 <a href="<?php echo esc_url($base.'features'); ?>"><?php esc_html_e('Features','townhall-blog'); ?></a>
 <a href="<?php echo esc_url($base.'how-it-works'); ?>"><?php esc_html_e('How It Works','townhall-blog'); ?></a>
 <a href="<?php echo esc_url($base.'support'); ?>"><?php esc_html_e('Support','townhall-blog'); ?></a>
 <a href="<?php echo esc_url($base.'about'); ?>"><?php esc_html_e('About','townhall-blog'); ?></a>
 <a href="<?php echo esc_url(home_url('/')); ?>" class="active" aria-current="page"><?php esc_html_e('Blog','townhall-blog'); ?></a>
 <a class="btn" href="#" data-open="#downloadModal"><?php esc_html_e('Download','townhall-blog'); ?></a>
<?php }


/* Download menu items open the same Download ZIP / Visit GitHub modal as
   townhall.software, instead of linking away to a #download anchor. Applies
   to any assigned menu item titled "Download"/"Download TownHall" or whose
   URL ends in #download, in the primary and footer menus. */
function townhall_blog_download_menu_link($atts,$item,$args){
 $title=trim(wp_strip_all_tags($item->title));
 $url=isset($atts['href'])?$atts['href']:'';
 $is_download = in_array(strtolower($title),['download','download townhall'],true)
  || substr(rtrim($url,'/'),-9)==='#download';
 if(!$is_download) return $atts;
 $atts['href']='#';
 $atts['data-open']='#downloadModal';
 unset($atts['target']);
 if(!empty($args->theme_location) && 'primary'===$args->theme_location){
  $classes=isset($atts['class'])?preg_split('/\s+/',$atts['class']):[];
  if(!in_array('btn',$classes,true)) $classes[]='btn';
  $atts['class']=implode(' ',array_filter($classes));
 }
 return $atts;
}
add_filter('nav_menu_link_attributes','townhall_blog_download_menu_link',10,3);

/* Featured blog post: checkbox in the right-hand options on the Edit Post
   screen. Checked posts appear in the blog index primary slider. */
function townhall_blog_register_featured_meta(){
 register_post_meta('post','_townhall_featured_post',[
  'type'=>'boolean','single'=>true,'default'=>false,'show_in_rest'=>true,
  'auth_callback'=>function($allowed,$meta_key,$object_id){ return current_user_can('edit_post',$object_id); },
 ]);
}
add_action('init','townhall_blog_register_featured_meta');
function townhall_blog_featured_meta_box(){
 add_meta_box('townhall-featured-post',__('Featured Blog Post','townhall-blog'),
  'townhall_blog_featured_meta_box_html','post','side','high');
}
add_action('add_meta_boxes','townhall_blog_featured_meta_box');
function townhall_blog_featured_meta_box_html($post){
 wp_nonce_field('townhall_featured_post_save','townhall_featured_post_nonce');
 $checked=get_post_meta($post->ID,'_townhall_featured_post',true); ?>
 <p><label for="townhall-featured-post-checkbox">
 <input type="checkbox" id="townhall-featured-post-checkbox"
  name="townhall_featured_post" value="1" <?php checked($checked,'1'); ?>>
 <?php esc_html_e('Make this a featured blog post','townhall-blog'); ?></label></p>
 <p class="description"><?php esc_html_e('Featured posts appear in the primary slider at the top of the blog index page, with their featured image, title, author, and post information.','townhall-blog'); ?></p>
<?php }
function townhall_blog_save_featured_meta($post_id){
 if(!isset($_POST['townhall_featured_post_nonce']) ||
    !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['townhall_featured_post_nonce'])),'townhall_featured_post_save')) return;
 if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
 if(wp_is_post_revision($post_id)) return;
 if(!current_user_can('edit_post',$post_id)) return;
 if(isset($_POST['townhall_featured_post'])){
  update_post_meta($post_id,'_townhall_featured_post','1');
 } else {
  delete_post_meta($post_id,'_townhall_featured_post');
 }
}
add_action('save_post_post','townhall_blog_save_featured_meta');
function townhall_blog_is_featured($post_id=null){
 return (bool) get_post_meta($post_id ? $post_id : get_the_ID(),'_townhall_featured_post',true);
}

/* Blog index: 10 posts per page; pagination appears when there are more. */
function townhall_blog_posts_per_page($query){
 if(!is_admin() && $query->is_main_query() && $query->is_home()) $query->set('posts_per_page',10);
}
add_action('pre_get_posts','townhall_blog_posts_per_page');

function townhall_blog_comment($comment,$args,$depth){
 $GLOBALS['comment']=$comment; ?>
 <li <?php comment_class(empty($args['has_children'])?'':'parent'); ?> id="comment-<?php comment_ID(); ?>">
 <article class="comment-body">
 <?php echo get_avatar($comment,52,'',get_comment_author().' '.__('profile picture','townhall-blog'),['class'=>'avatar']); ?>
 <div class="th-comment-main">
 <p class="comment-author"><?php echo get_comment_author_link(); ?>
 <span class="comment-meta"><a href="<?php echo esc_url(get_comment_link($comment)); ?>"><time datetime="<?php comment_time('c'); ?>"><?php echo esc_html(get_comment_date().' '.get_comment_time()); ?></time></a></span></p>
 <?php if('0'==$comment->comment_approved): ?><p class="comment-awaiting-moderation"><?php esc_html_e('Your comment is awaiting moderation.','townhall-blog'); ?></p><?php endif; ?>
 <div class="comment-content"><?php comment_text(); ?></div>
 <p class="reply"><?php comment_reply_link(array_merge($args,['depth'=>$depth,'max_depth'=>$args['max_depth'],'reply_text'=>__('Reply','townhall-blog')])); ?></p>
 </div></article>
<?php }
add_filter('widget_title',function($title,$instance=null,$id_base=''){
 if(''===trim((string)$title)&&'categories'===$id_base) return __('Categories','townhall-blog');
 return $title;
},10,3);

/* -------------------------------------------------------------------------
   Open Graph / X (Twitter) sharing + JSON-LD, built into the theme so a
   shared link shows the featured image, title, and description on Facebook
   and X.com without a plugin.
   - Singular posts/pages: that post's featured image, title, and excerpt
     (or trimmed content) are used, with article dates/author/tags.
   - Blog index, archives, search, 404: site/archive title and description
     with the theme's default 1200x630 share image.
   - Duplicate guard: if a major SEO plugin is active (Yoast SEO, Rank Math,
     All in One SEO, SEOPress, The SEO Framework) it already prints these
     tags, so the theme stays silent. Force either way with the
     'townhall_blog_social_meta' filter (return true/false).
   ------------------------------------------------------------------------- */
function townhall_blog_social_meta_enabled(){
 $plugin_active = defined('WPSEO_VERSION')            /* Yoast SEO */
  || class_exists('RankMath')                          /* Rank Math */
  || defined('AIOSEO_VERSION')                         /* All in One SEO */
  || defined('SEOPRESS_VERSION')                       /* SEOPress */
  || function_exists('the_seo_framework');             /* The SEO Framework */
 return (bool) apply_filters('townhall_blog_social_meta', !$plugin_active);
}
function townhall_blog_social_data(){
 $site_name = get_bloginfo('name');
 $data = [
  'title' => wp_get_document_title(),
  'description' => get_bloginfo('description'),
  'url' => home_url('/'),
  'type' => 'website',
  'image' => '', 'image_width' => 0, 'image_height' => 0,
  'image_type' => '', 'image_alt' => '',
  'published' => '', 'modified' => '', 'author' => '', 'author_url' => '',
  'section' => '', 'tags' => [],
 ];
 if (is_singular()) {
  $post = get_queried_object();
  if ($post) {
   $data['title'] = get_the_title($post);
   $data['url'] = get_permalink($post);
   $data['type'] = ('post' === $post->post_type) ? 'article' : 'website';
   $excerpt = has_excerpt($post) ? get_the_excerpt($post)
    : wp_trim_words(wp_strip_all_tags(strip_shortcodes($post->post_content)), 40, '…');
   if ($excerpt) $data['description'] = $excerpt;
   if (has_post_thumbnail($post)) {
    $thumb_id = get_post_thumbnail_id($post);
    $src = wp_get_attachment_image_src($thumb_id, 'townhall-og');
    if (!$src) $src = wp_get_attachment_image_src($thumb_id, 'full');
    if ($src) {
     $data['image'] = $src[0];
     $data['image_width'] = (int) $src[1];
     $data['image_height'] = (int) $src[2];
     $data['image_type'] = get_post_mime_type($thumb_id);
     $data['image_alt'] = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
     if (!$data['image_alt']) $data['image_alt'] = $data['title'];
    }
   }
   if ('article' === $data['type']) {
    $data['published'] = get_the_date('c', $post);
    $data['modified'] = get_the_modified_date('c', $post);
    $data['author'] = get_the_author_meta('display_name', $post->post_author);
    $data['author_url'] = get_author_posts_url($post->post_author);
    $cats = get_the_category($post->ID);
    if ($cats) $data['section'] = $cats[0]->name;
    $tags = get_the_tags($post->ID);
    if ($tags) $data['tags'] = wp_list_pluck($tags, 'name');
   }
  }
 } elseif (is_home() || is_front_page()) {
  $posts_page = (int) get_option('page_for_posts');
  $data['url'] = $posts_page ? get_permalink($posts_page) : home_url('/');
  if (!$data['description']) $data['description'] = sprintf(__('Latest posts from %s.', 'townhall-blog'), $site_name);
 } elseif (is_archive() || is_search()) {
  $data['title'] = wp_strip_all_tags(get_the_archive_title());
  if (is_search()) $data['title'] = sprintf(__('Search results for “%s”', 'townhall-blog'), get_search_query());
  $desc = wp_strip_all_tags(get_the_archive_description());
  if ($desc) $data['description'] = $desc;
  global $wp;
  $data['url'] = home_url(add_query_arg([], $wp->request ? $wp->request : '/'));
  if (is_author()) {
   $author = get_queried_object();
   if ($author && !empty($author->ID)) {
    $data['type'] = 'profile';
    $avatar = get_avatar_url($author->ID, ['size' => 1200]);
    if ($avatar) { $data['image'] = $avatar; $data['image_alt'] = $author->display_name; }
   }
  }
 }
 if (!$data['image']) {
  $data['image'] = get_template_directory_uri() . '/assets/images/og-default.jpg';
  $data['image_width'] = 1200;
  $data['image_height'] = 630;
  $data['image_type'] = 'image/jpeg';
  $data['image_alt'] = $site_name;
 }
 $data['description'] = wp_trim_words(wp_strip_all_tags($data['description']), 45, '…');
 return apply_filters('townhall_blog_social_data', $data);
}
function townhall_blog_social_meta(){
 if (!townhall_blog_social_meta_enabled()) return;
 $d = townhall_blog_social_data();
 $site_name = get_bloginfo('name');
 $locale = str_replace('-', '_', get_locale());
 $meta = [
  ['name', 'description', $d['description']],
  ['property', 'og:type', $d['type']],
  ['property', 'og:site_name', $site_name],
  ['property', 'og:locale', $locale],
  ['property', 'og:title', $d['title']],
  ['property', 'og:description', $d['description']],
  ['property', 'og:url', $d['url']],
  ['property', 'og:image', $d['image']],
  ['property', 'og:image:secure_url', set_url_scheme($d['image'], 'https')],
 ];
 if ($d['image_type']) $meta[] = ['property', 'og:image:type', $d['image_type']];
 if ($d['image_width']) $meta[] = ['property', 'og:image:width', (string) $d['image_width']];
 if ($d['image_height']) $meta[] = ['property', 'og:image:height', (string) $d['image_height']];
 if ($d['image_alt']) $meta[] = ['property', 'og:image:alt', $d['image_alt']];
 if ('article' === $d['type']) {
  if ($d['published']) $meta[] = ['property', 'article:published_time', $d['published']];
  if ($d['modified']) $meta[] = ['property', 'article:modified_time', $d['modified']];
  if ($d['author_url']) $meta[] = ['property', 'article:author', $d['author_url']];
  if ($d['section']) $meta[] = ['property', 'article:section', $d['section']];
  foreach ($d['tags'] as $tag) $meta[] = ['property', 'article:tag', $tag];
 }
 $meta[] = ['name', 'twitter:card', $d['image'] ? 'summary_large_image' : 'summary'];
 $twitter_site = apply_filters('townhall_blog_twitter_site', '');
 if ($twitter_site) $meta[] = ['name', 'twitter:site', $twitter_site];
 $meta[] = ['name', 'twitter:title', $d['title']];
 $meta[] = ['name', 'twitter:description', $d['description']];
 $meta[] = ['name', 'twitter:image', $d['image']];
 if ($d['image_alt']) $meta[] = ['name', 'twitter:image:alt', $d['image_alt']];
 echo "\n<!-- TownHall Blog Open Graph / X sharing -->\n";
 foreach ($meta as $m) {
  if ('' === (string) $m[2]) continue;
  printf('<meta %s="%s" content="%s">' . "\n", esc_attr($m[0]), esc_attr($m[1]), esc_attr($m[2]));
 }
 /* JSON-LD structured data matching the share tags. */
 $logo_id = get_theme_mod('custom_logo');
 $logo = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : get_template_directory_uri() . '/assets/images/app-logo.svg';
 $schema = [
  '@context' => 'https://schema.org',
  '@type' => ('article' === $d['type']) ? 'BlogPosting' : (is_home() || is_front_page() ? 'Blog' : 'WebPage'),
  'headline' => $d['title'],
  'name' => $d['title'],
  'description' => $d['description'],
  'url' => $d['url'],
  'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $d['url']],
  'image' => array_filter([
   '@type' => 'ImageObject',
   'url' => $d['image'],
   'width' => $d['image_width'] ? $d['image_width'] : null,
   'height' => $d['image_height'] ? $d['image_height'] : null,
  ]),
  'publisher' => [
   '@type' => 'Organization',
   'name' => $site_name,
   'logo' => ['@type' => 'ImageObject', 'url' => $logo],
  ],
 ];
 if ('article' === $d['type']) {
  if ($d['published']) $schema['datePublished'] = $d['published'];
  if ($d['modified']) $schema['dateModified'] = $d['modified'];
  if ($d['author']) $schema['author'] = ['@type' => 'Person', 'name' => $d['author'], 'url' => $d['author_url']];
  if ($d['section']) $schema['articleSection'] = $d['section'];
  if ($d['tags']) $schema['keywords'] = implode(', ', $d['tags']);
 }
 printf('<script type="application/ld+json">%s</script>' . "\n",
  wp_json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}
add_action('wp_head', 'townhall_blog_social_meta', 5);
function townhall_blog_og_prefix($output){
 if (townhall_blog_social_meta_enabled() && false === strpos($output, 'prefix=')) {
  $output .= ' prefix="og: https://ogp.me/ns#"';
 }
 return $output;
}
add_filter('language_attributes', 'townhall_blog_og_prefix');
