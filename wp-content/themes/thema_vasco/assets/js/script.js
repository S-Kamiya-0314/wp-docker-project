//ハンバーガーメニュー
$(document).ready(function () {
  if ($(window).width() <= 1024) {
    // スマホの場合の処理

    $(document).ready(function () {
      if ($(window).width() <= 1000) {
        //hamburger menu click
        $('#nav_toggle').click(function () {
          $('html').toggleClass('is-fixed');
          $('header').toggleClass('open');
          $('.navi_sec').slideToggle(400);
        });
        //menu link click
        $('.navi_list li a').click(function () {
          $('html').removeClass('is-fixed');
          $('header').removeClass('open');
          $('.navi_sec').slideUp(400);
        });
      }
    });
  }
});

// ページ内のスムーススクロール
jQuery(function () {
  jQuery('a[href*="#"]').click(function (e) {
    var target = jQuery(this.hash === '' ? 'html' : this.hash);
    if (target.length) {
      e.preventDefault();
      var headerHeight = jQuery('header').outerHeight();
      var position = target.offset().top - headerHeight - 0;
      jQuery('html, body').animate(
        {
          scrollTop: position,
        },
        500,
        'swing'
      );

      if (!target.is('html')) {
        // URLにハッシュを含める
        history.pushState(null, '', this.hash);
      }
    }
  });
});

// 別ページ遷移後のスムーススクロール
// ハッシュを取得
var urlHash = location.hash;
// ハッシュが存在する時
if (urlHash) {
  // スクロール先を取得
  var target = jQuery(urlHash);
  // スクロール先が存在する時
  if (target.length) {
    // ページトップから開始（ブラウザ差異を考慮して併用）
    history.replaceState(null, '', window.location.pathname); // ハッシュを削除
    jQuery('html,body').stop().scrollTop(0); // ページトップへジャンプ

    // ページを読み込んで処理
    jQuery(window).on('load', function () {
      // ヘッダーの高さを取得
      var headerHeight = jQuery('header').outerHeight();
      // スクロール先の位置を計算（ヘッダーと任意の高さを引く）
      var position = target.offset().top - headerHeight - 0;
      // スクロール実行（500ミリ秒、swing指定）
      jQuery('html, body').animate(
        {
          scrollTop: position,
        },
        500,
        'swing'
      );

      // ハッシュを再設定
      history.replaceState(null, '', window.location.pathname + urlHash);
    });
  }
}

// フッターのコンタクトボックスを小さなスクロール後に表示
$(function () {
  var $contactBox = $('#footer .contact_box');
  if (!$contactBox.length) {
    return;
  }

  var mediaQuery = window.matchMedia('(max-width: 430px)');
  var threshold = 80;

  var updateVisibility = function () {
    if (!mediaQuery.matches) {
      $contactBox.addClass('is-visible');
      return;
    }

    if ($(window).scrollTop() > threshold) {
      $contactBox.addClass('is-visible');
    } else {
      $contactBox.removeClass('is-visible');
    }
  };

  updateVisibility();
  $(window).on('scroll.contactBox resize.contactBox', updateVisibility);
  mediaQuery.addEventListener
    ? mediaQuery.addEventListener('change', updateVisibility)
    : mediaQuery.addListener(updateVisibility);
});
