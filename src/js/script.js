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
