<?php get_header(); ?>
<?php
get_template_part("header-global"); ?>
<!---▼ファーストビュー▼--->
<section class="fv_top_page">
    <div class="wrap">
        <h1>お問合せ</h1>
    </div>
</section>
<!---▲ /.ファーストビュー▲--->

<!---▼フォーム▼--->
<section class="contact_sec">
    <div class="wrap">
        <h2>お問合せフォーム</h2>
        <div class="form_sec">
            <?php
            if (function_exists('do_shortcode')) {
                echo do_shortcode('[contact-form-7 id="e5408a4" title="問い合わせ"]');
            }
            ?>
        </div>
    </div>
</section>
<!---▲ /.　フォーム▲--->
<div class="contact_footer">
    <?php get_template_part("footer-global"); ?>
</div>
<?php get_footer(); ?>