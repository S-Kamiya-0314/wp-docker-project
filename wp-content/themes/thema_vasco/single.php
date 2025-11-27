<?php get_header(); ?>
<?php 
    get_template_part("header-global");?>
<!---▼ファーストビュー▼--->
<section class="fv_top_page">
    <div class="wrap">
        <h1>お知らせ</h1>
    </div>
</section>
<!---▲ /.ファーストビュー▲--->
<!---▼記事詳細▼--->
<section class="single">

    <div class="wrap">
        <div class="content">
            <div>
                <div class="text_content">
                    <div class="data_content">

                        <p class="data">
                            <?php echo get_the_date( 'Y.m.d' ); ?>
                        </p>
                    </div>
                    <h2>
                        <?php the_title(); ?>
                    </h2>
                    <div class="single_content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
            <div class="link_sec">
                <div>
                    <?php previous_post_link('%link', '前の記事'); ?>
                </div>
                <div><a href="<?php echo esc_url( home_url('category/news') ); ?>">記事一覧</a></div>
                <div>
                    <?php next_post_link('%link', '次の記事'); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_template_part("footer-global");?>
<?php get_footer(); ?>
