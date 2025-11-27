<?php get_header(); ?>
<?php
get_template_part("header-global"); ?>
<!---▼ファーストビュー▼--->
<section class="fv_top">
    <div class="fv_inner">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/fv-img.webp" class="bk_img" alt="バスコクリエイション">
        <div class="wrap">
            <div class="txt_sec">
                <h1>バスコクリエイションは、<br>人と人との繋がりを創造する会社です。</h1>
                <h2>次々に変わっていくWEBの世界。<br>
                    一生懸命ホームページを作ってもなかなかお客様に見ていただけないことも。<br>
                    お客様を増やすためには、まずは存在を認知してもらい、来て（買って）いただくための戦略を立てないといけません。<br>
                    バスコクリエイションでは、お客様とのコミュニケーションの中でお客様のことを理解し、<br>
                    同じ問題に取り組み、共に成長することを目指します。</h2>
                <div class="tar"><a href="<?php echo esc_url(home_url('company')); ?>" class="btn">
                        会社概要について
                    </a></div>
            </div>
        </div>
    </div>
</section>
<!---▲ /.ファーストビュー▲--->

<!---▼事業内容▼--->
<section class="service_top">
    <div class="wrap">
        <h2>事業内容</h2>
        <p class="sub">医療・介護・飲食など専門業種に特化したデザイン制作、集客増客支援を行っています。</p>
        <div class="flex_box">
            <div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/service_1.svg" alt="サイト作成">
                <p>サイト制作</p>
            </div>
            <div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/service_2.svg" alt="印刷物制作">
                <p>印刷物制作</p>
            </div>
            <div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/service_3.svg" alt="看板・サイン制作">
                <p>看板・サイン制作</p>
            </div>
            <div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/service_4.svg" alt="集客・集患支援">
                <p>集客・集患支援</p>
            </div>
        </div>
        <div class="tac_btn"><a href="<?php echo esc_url(home_url('service')); ?>" class="btn">
                事業内容について
            </a>
        </div>
    </div>
</section>
<!---▲ /.事業内容▲--->

<!---▼事業内容▼--->
<section class="branding_top">
    <div class="wrap">
        <h2>ブランディング</h2>
        <p class="sub">バスコクリエイションでは、地域密着型の<br class="pc-dn">ブランディングを行なっております。<br>理念や強みを言語化・視覚化し、<br class="pc-dn">ロゴ・カラー・ツールまで一貫性を持たせた<br class="pc-dn">世界観をクライアント様と一緒に創造します。</p>
        <div class="flex_box">
            <div class="branding_1">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/branding_1.svg" alt="医療・介護全般のブランディング">
                <h3>医療・介護全般</h3>
                <p>医療広告ガイドラインに配慮しつつ、理念・雰囲気・強みを可視化した<br>安心感のあるブランディングを行います。</p>
            </div>
            <div class="branding_2">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/branding_2.svg" alt="飲食・個人事業主のブランディング">
                <h3>飲食・個人事業主</h3>
                <p>想いや世界観を言語化・デザイン化し、<br class="pc-dn">ロゴやツール、<br>空間づくりまで一貫した<br class="pc-dn">ブランディングを行います。</p>
            </div>
        </div>
        <div class="tac_btn">
            <a href="<?php echo esc_url(home_url('service')); ?>" class="btn">
                ブランディングについて
            </a>
        </div>
    </div>
</section>
<!---▲ /.事業内容▲--->

<!---▼お知らせ・ブログ▼--->
<section class="news_sec">
    <div class="wrap">
        <div class="news_content">
            <div>
                <h2>お知らせ</h2>
                <div class="tac_btn sp-dn"><a href="<?php echo esc_url(home_url('news')); ?>" class="btn">
                        お知らせ一覧を見る</a></div>
            </div>
            <ul>
                <?php
                $args = array(
                    'post_type' => 'post',
                    'posts_per_page' => 4,
                );
                $the_query = new WP_Query($args);
                ?>
                <?php if ($the_query->have_posts()): ?>
                    <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
                        <li>
                            <a href="<?php the_permalink(); ?>">
                                <span class="data">
                                    <?php the_time('Y.m.d'); ?>
                                </span>
                                <h3>
                                    <?php the_title(); ?>
                                </h3>
                            </a>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <!-- ここに投稿がない場合の記述 -->
                    <p>記事がありません。</p>
                <?php endif;
                wp_reset_postdata(); ?>
            </ul>
            <div class="tac_btn pc-dn"><a href="<?php echo esc_url(home_url('news')); ?>" class="btn">
                    お知らせ一覧を見る</a></div>
        </div>

    </div>
</section>
<!---▲ /.お知らせ・ブログ▲--->

<!---▼採用情報▼--->
<section class="recruit_sec">
    <div class="wrap">
        <h2>採用情報</h2>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/top/recruit.svg" alt="バスコクリエイションの採用情報">
        <p>テキストテキストテキストテキストテキストテキストテキスト<br>テキストテキストテキストテキストテキストテキスト</p>
        <div class="tac_btn"><a href="<?php echo esc_url(home_url('recruit')); ?>" class="btn">
                採用情報について</a></div>
    </div>
</section>
<!---▲ /.　採用情報▲--->


<?php get_template_part("footer-global"); ?>
<?php get_footer(); ?>