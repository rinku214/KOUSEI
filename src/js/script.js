// drawerJS
jQuery("#js-drawer-icon").on("click", function (e) {
  e.preventDefault();

  jQuery("#js-drawer-icon").toggleClass("is-open");
  jQuery("#js-overlay").toggleClass("is-open");
  jQuery("#js-drawer-target").toggleClass("is-open");
  jQuery("body").toggleClass("is-open");
});

jQuery("#js-overlay").on("click", function (e) {
  e.preventDefault();

  jQuery("#js-drawer-icon").removeClass("is-open");
  jQuery("#js-overlay").removeClass("is-open");
  jQuery("#js-drawer-target").removeClass("is-open");
  jQuery("#js-header-cart").removeClass("is-open");
  jQuery("body").removeClass("is-open");
});
// -----------

// cartJS
jQuery(".l-header__cart").on("click", function (e) {
  e.preventDefault();

  jQuery("#js-header-cart").toggleClass("is-open");
  jQuery("#js-overlay").toggleClass("is-open");
  jQuery("body").toggleClass("is-open");
});

jQuery("#js-cart-close-icon").on("click", function (e) {
  e.preventDefault();

  jQuery("#js-header-cart").removeClass("is-open");
  jQuery("#js-overlay").removeClass("is-open");
  jQuery("body").removeClass("is-open");
});
// -----------

// 名入れシュミレーションFrontPage
jQuery(function ($) {
  $(".js-engraving-input").on("input", function () {
    let val = $(this).val();
    const maxLen = 5; // 最大文字数

    // 5文字を超えていたらカット（念のためのバリデーション）
    if (val.length > maxLen) {
      val = val.substring(0, maxLen);
      $(this).val(val);
    }

    const $targetContainer = $(".p-front-service__image");
    let $preview = $targetContainer.find(".js-engraving-preview");

    // 文字が入力されたとき
    if (val.length > 0) {
      // 要素がなければ生成
      if ($preview.length === 0) {
        $preview = $(
          '<span class="p-front-service__image-text js-engraving-preview"></span>',
        );
        $targetContainer.append($preview);
      }
      // 文字を反映
      $preview.text(val);
    } else {
      // 空になったら要素を削除
      $preview.remove();
    }
  });
});
// -----------
