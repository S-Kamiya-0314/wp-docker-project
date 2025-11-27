<?php get_header(); ?>
<?php
get_template_part("header-global"); ?>
<!---▼ファーストビュー▼--->
<section class="fv_top_page">
    <div class="wrap">
        <h1>採用情報</h1>
    </div>
</section>
<!---▲ /.ファーストビュー▲--->

<!---▼求人情報▼--->
<section class="recruit_title_sec">
    <div class="wrap">
        <h2 class="page_title">単にモノを作るのではなく、<br>課題をクリエイティブで解決する。</h2>
        <div class="recruit_bk">
            <p>バスコクリエイションでは、こんな方を求めています！</p>
            <ul>
                <li>お客様とじっくり向き合い、想いをカタチにする仕事がしたい方</li>
                <li>デザインやWEB制作、印刷などのスキルを地域のために活かしたい方</li>
                <li>地元に根ざして働きたい方（Uターン・Iターン歓迎）</li>
                <li>常に改善策を提案し、能動的に行動できる方</li>
                <li>主体的に新しい知識や多様な分野を学び、吸収する意欲のある方</li>
            </ul>
        </div>
        <div class="recruit_img">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/recruit/recruit_img.webp" alt="採用情報のイメージ画像">
        </div>
    </div>
</section>
<!---▲ /.　求人情報▲--->

<!---▼働く環境▼--->
<section class="recruit_sec">
    <div class="wrap">
        <h2>働く環境</h2>
        <div class="flex_box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/recruit/recruit_1.webp" alt="働く環境のイメージ画像">
            <div>
                <h3><span>POINT<span>01</span></span>リモートOK＆柔軟な働き方</h3>
                <p>スキルによって、出社・在宅を柔軟に組み合わせながら、自分のライフスタイルに合わせた働き方が可能です。<br>
                    子育て中のスタッフや遠方在住のメンバーも活躍中。<br>
                    時間や場所に縛られず、「成果重視」で信頼し合えるチーム体制を大切にしています。</p>
            </div>
        </div>
        <div class="flex_box reverse">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/recruit/recruit_2.webp" alt="働く環境のイメージ画像2">
            <div>
                <h3><span>POINT<span>02</span></span>自分のスキルやキャリアアップに繋がる</h3>
                <p>少数精鋭だからこそ、手を挙げれば新しい領域にもどんどんチャレンジできます。<br>
                    「仕事が評価されている」と実感できるやりがいがあります。<br>
                    プロジェクトごとの成果やクライアントからの評価が、直接実感できます。</p>
            </div>
        </div>
        <div class="flex_box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/recruit/recruit_3.webp" alt="働く環境のイメージ画像3">
            <div>
                <h3><span>POINT<span>03</span></span>「ものづくり」に集中できる環境</h3>
                <p>「デザインに集中したいのに、営業やスケジュール調整ばかり…」<br>
                    そんな悩みを個人に抱えさせることはしません。<br>
                    制作、進行管理、クライアント対応まで、しっかり体制が整っています。</p>
            </div>
        </div>
        <div class="flex_box reverse">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/recruit/recruit_4.webp" alt="働く環境のイメージ画像4">
            <div>
                <h3><span>POINT<span>04</span></span>一体感を持ってプロジェクトに参加できる</h3>
                <p>アイディア出しから納品まで一貫して関われます。<br>
                    立場や年齢に関係なく意見を出し合えるフラットな雰囲気があり、<br>
                    「自分がつくっている」という実感と達成感をみんなで共有できます。</p>
            </div>
        </div>
    </div>
    </div>
</section>
<!---▲ /.　働く環境▲--->
<?php get_template_part("footer-global"); ?>
<?php get_footer(); ?>