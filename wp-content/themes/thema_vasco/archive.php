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

<!---▼記事一覧▼--->
<section class="news_archive">

    <div class="wrap">
        <div class="flex_content">
            <div class="works_list_content">
                <div class="list_sec">
                    <?php
  $args = array(
    'post_type' => 'post',
    'posts_per_page' => 9,
      'paged' => $paged
  );
  $the_query = new WP_Query($args);
?>
                        <?php if ($the_query->have_posts()): ?>
                        <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
                        <div>
                            <a href="<?php the_permalink(); ?>">
                                <div class="text_content">
                                    <p class="data">
                                        <?php the_time('Y.m.d');?>
                                    </p>
                                    <h3>
                                        <?php the_title(); ?>
                                    </h3>
                                </div>
                            </a>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <!-- ここに投稿がない場合の記述 -->
                        <p>記事がありません。</p>
                        <?php endif; wp_reset_postdata(); ?>

                </div>
                <div class="pagination">
                    <?php
  the_posts_pagination(
    array(
      'end_size' => 2,
      'mid_size' => 1,
      'prev_text' => '<span>‹</span>',
      'next_text' => '<span>›</span>'
    )
  );
?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_template_part("footer-global");?>
<?php get_footer(); ?>
