<!DOCTYPE html>
<html lang="ja">

<head>
<meta name="google-site-verification" content="-fXxuHIYUQsEfBDf-RRTk6x9eP-EJJ5S6XR9qPHQGMU" />
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-J0GHK07JDQ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-J0GHK07JDQ');

    </script>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, user-scalable=yes">
    <title>
        <?php if ( is_home() || is_front_page() ) : ?>
        <?php bloginfo('name'); ?>
        <?php else: ?>
        <?php the_title(); ?> |
        <?php bloginfo('name'); ?>
        <?php endif; ?>
    </title>
    <meta name="description" content="">
    <link rel="stylesheet" href="<?php echo get_theme_file_uri('/style.css'); ?>" type="text/css" />
    <?php wp_head();?>
</head>

<body>
    <div class="all_container">
