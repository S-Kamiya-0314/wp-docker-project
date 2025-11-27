<?php get_header(); ?>
<?php
get_template_part("header-global"); ?>
<!---▼ファーストビュー▼--->
<section class="fv_top_page">
    <div class="wrap">
        <h1>お問い合わせを<br class="pc-dn">受け付けました。</h1>
    </div>
</section>
<!---▲ /.ファーストビュー▲--->

<!---▼フォーム▼--->
<section class=" thanks_sec">
    <div class="wrap">
        <p>ご記入頂いたメールアドレスへ、自動返信の確認メールをお送りしております。<br>
            しばらく経ってもメールが届かない場合は、入力頂いたメールアドレスが間違っているか、迷惑メールフォルダに振り分けられている可能性がございます。<br>
            また、ドメイン指定をされている場合は、「@vasco-creation.jp」からのメールが受信できるようあらかじめ設定をお願いいたします。<br>
            以上の内容をご確認の上、お手数ですがもう一度フォームよりお申し込み頂きますようお願い申し上げます。</p>
    </div>
</section>
<!---▲ /.　フォーム▲--->
<div class="contact_footer">
    <?php get_template_part("footer-global"); ?>
</div>
<?php get_footer(); ?>