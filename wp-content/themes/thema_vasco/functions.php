<?php
/*画像の自動生成させない*/
function remove_default_img_sizes($sizes)
{
  unset($sizes['thumbnail']);
  unset($sizes['medium']);
  unset($sizes['medium_large']);
  unset($sizes['large']);
  unset($sizes['1536x1536']); // 1536pxの画像を停止
  unset($sizes['2048x2048']); // 2048pxの画像を停止
  return $sizes;
}
add_filter('intermediate_image_sizes_advanced', 'remove_default_img_sizes');
add_theme_support('post-thumbnails');

/*---投稿のarchiveを変更---*/
function post_has_archive($args, $post_type)
{
  if ('post' == $post_type) {
    $args['rewrite'] = true;
    $args['has_archive'] = 'news'; //任意のスラッグ名
  }
  return $args;
}
add_filter('register_post_type_args', 'post_has_archive', 10, 2);

/* 投稿記事のスラッグをID番号で採番 */
function custom_auto_post_slug($slug, $post_ID, $post_status, $post_type)
{
  if ($post_type == 'post') {
    $slug = $post_ID;
  }
  return $slug;
}
add_filter('wp_unique_post_slug', 'custom_auto_post_slug', 10, 4);

/* ログイン画面のロゴ変更 */
function login_logo()
{
  echo '<style type="text/css">
    #login h1 a {
      background: url(' . get_template_directory_uri() . '/assets/img/common/logo.svg) no-repeat center;
      background-size: contain;
      width: 300px;
    }
  </style>';
}
add_action('login_head', 'login_logo');


/* webpをアップロード可能にする */
function allow_webp_uploads($mime_types)
{
  $mime_types['webp'] = 'image/webp';
  return $mime_types;
}
add_filter('upload_mimes', 'allow_webp_uploads');

/**
 * Ensure FancyBox always shows titles by default.
 */
function thema_secretfort_force_fancybox_title_options($value)
{
  return ! empty($value) ? $value : '1';
}
add_filter('option_fancybox_titleShow', 'thema_secretfort_force_fancybox_title_options', 10, 1);
add_filter('option_fancybox_titleFromAlt', 'thema_secretfort_force_fancybox_title_options', 10, 1);
function thema_secretfort_force_fancybox_title_position($value)
{
  return 'outside';
}
add_filter('option_fancybox_titlePosition', 'thema_secretfort_force_fancybox_title_position', 10, 1);
add_filter('option_fancybox_titlePosition2', 'thema_secretfort_force_fancybox_title_position', 10, 1);
/* -----------------------------------------------------
    cssとJavaScriptの読み込み
----------------------------------------------------- */
function add_files()
{
  // WordPress提供のjquery.jsを読み込まない
  wp_deregister_script('jquery');

  // cssの読み込み
  if (is_page('photo')) {
    wp_enqueue_style('photo-style', get_template_directory_uri() . '/assets/css/photo.css');
  }
  if (is_page('service')) {
    wp_enqueue_style('service-style', get_template_directory_uri() . '/assets/css/service.css');
  }
  if (is_page(array('contact', 'reservation', 'thanks', 'thanks2'))) {
    wp_enqueue_style('contact-style', get_template_directory_uri() . '/assets/css/contact.css');
  }
  if (is_page(array('branding', 'branding_1', 'branding_2'))) {
    wp_enqueue_style('branding-style', get_template_directory_uri() . '/assets/css/branding.css');
  }
  if (is_page(array('company', 'recruit'))) {
    wp_enqueue_style('company_recruit-style', get_template_directory_uri() . '/assets/css/company_recruit.css');
  }
  if (is_single()) {
    wp_enqueue_style('news-style', get_template_directory_uri() . '/assets/css/news.css');
  }

  if (is_archive() || is_single()) {
    wp_enqueue_style('news-style', get_template_directory_uri() . '/assets/css/news.css');
  }
  if (is_front_page()) {
    wp_enqueue_style('front_style', get_template_directory_uri() . '/assets/css/top.css');
  }

  wp_enqueue_style('common-style', get_template_directory_uri() . '/assets/css/common.css');
  wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/style.css', array('common-style'));

  // jQueryの読み込み

  if (is_front_page()) {
    wp_enqueue_script('top_js', get_template_directory_uri() . '/assets/js/top.js', array('jquery'), '1.00', true);
  }
  wp_enqueue_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js', "array()", "3.7.1", true);
  wp_enqueue_script('script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), '1.00', true);
}
add_action('wp_enqueue_scripts', 'add_files');

// Google Fonts を読み込む
function mytheme_enqueue_google_fonts()
{
  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Zen+Maru+Gothic&display=swap',
    array(),
    null
  );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_google_fonts');
