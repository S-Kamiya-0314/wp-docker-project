<!--▼メインヘッダー▼-->
<header id="header" class="">
    <div id="menu" class="header_inner">
        <div class="wrap">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo_link"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/common/logo.svg" class="logo" alt="バスコクリエイションのロゴ"></a>
            <div class="navi_inner">
                <!-- ハンバーガーメニュー ボタン -->
                <div id="nav_toggle">
                    <div>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <!-- ハンバーガーメニュー ボタン ここまで -->
                <div class="navi_sec">
                    <ul class="navi_list">
                        <li class="header-item"><a href="<?php echo esc_url(home_url('branding')); ?>">ブランディング</a>
                            <div class="megaMenu-list">
                                <ul>
                                    <li>
                                        <a href="<?php echo esc_url(home_url('branding_1')); ?>">医療・看護全般</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo esc_url(home_url('branding_2')); ?>">飲食・個人事業主</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li><a href="<?php echo esc_url(home_url('service')); ?>">事業内容</a></li>
                        <li><a href="<?php echo esc_url(home_url('company')); ?>">会社概要</a></li>
                        <li><a href="<?php echo esc_url(home_url('recruit')); ?>">採用情報</a></li>
                        <li class="contact"><a href="<?php echo esc_url(home_url('contact')); ?>">お問合せ</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
<!--▲ /.メインヘッダー▲-->