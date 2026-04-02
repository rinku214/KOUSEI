// ===========================================
// cart.js - カート機能
// ===========================================

// ==================
// 定数
// ==================
const CART_KEY = "knife_cart";

// オーダーメイド固定サムネイル
// window.themeUri は header.php の <head> 内で以下のように定義しておく
// <script>window.themeUri = "<?php echo esc_js(get_template_directory_uri()); ?>";</script>
const CUSTOM_THUMBNAIL =
  (window.themeUri || "") + "/public/assets/img/no-image.png";

// ==================
// ストレージ操作
// ==================
function getCart() {
  try {
    return JSON.parse(localStorage.getItem(CART_KEY)) || [];
  } catch {
    return [];
  }
}

function saveCart(cart) {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

// ==================
// カート操作
// ==================

/**
 * カートに商品を追加する
 * @param {Object} item
 * @param {string} item.id        - 通常商品はWP投稿ID、オーダーメイドは "custom_<timestamp>"
 * @param {string} item.type      - "product" | "custom"
 * @param {string} item.name      - 商品名
 * @param {number} item.price     - 価格（数値）
 * @param {string} item.thumbnail - 画像URL
 * @param {string} [item.copper]  - 銅材名（任意）
 * @param {Object} [item.spec]    - オーダーメイド仕様（任意）
 */
function addToCart(item) {
  const cart = getCart();

  if (item.type === "custom") {
    // オーダーメイドは仕様が毎回異なるので常に新規追加
    cart.push({ ...item, qty: 1 });
  } else {
    // 通常商品は同じIDがあれば数量+1
    const existing = cart.find((c) => c.id === item.id && c.type === "product");
    if (existing) {
      existing.qty += 1;
    } else {
      cart.push({ ...item, qty: 1 });
    }
  }

  saveCart(cart);
  updateCartBadge();
  renderCartItems();
}

function removeFromCart(index) {
  const cart = getCart();
  cart.splice(index, 1);
  saveCart(cart);
  updateCartBadge();
  renderCartItems();
}

function clearCart() {
  saveCart([]);
  updateCartBadge();
  renderCartItems();
}

function changeQty(index, delta) {
  const cart = getCart();
  if (!cart[index]) return;
  cart[index].qty += delta;
  if (cart[index].qty <= 0) {
    cart.splice(index, 1);
  }
  saveCart(cart);
  updateCartBadge();
  renderCartItems();
}

// ==================
// バッジ更新
// ==================
function updateCartBadge() {
  const cart = getCart();
  const total = cart.reduce((sum, item) => sum + item.qty, 0);
  // js-cart-badge はPC・SP用の2つあるのでquerySelectorAllで両方更新
  document.querySelectorAll(".js-cart-badge").forEach((el) => {
    el.textContent = total;
    el.style.display = total > 0 ? "flex" : "none";
  });
}

// ==================
// ドロワー描画
// ==================
function renderCartItems() {
  const cart = getCart();

  const listEl = document.querySelector(".c-header__cart-lists");
  const emptyEl = document.querySelector(".c-header__cart-empty");
  const totalEl = document.querySelector(".c-header__cart-total");
  const actionsEl = document.querySelector(".c-header__cart-actions");

  if (!listEl) return;

  if (cart.length === 0) {
    listEl.innerHTML = "<li class='c-header__cart-list'></li>";
    if (emptyEl) emptyEl.style.display = "flex";
    if (listEl) listEl.style.display = "none";
    if (actionsEl) actionsEl.style.display = "none";
    if (totalEl) totalEl.textContent = "¥0";
    return;
  }

  if (emptyEl) emptyEl.style.display = "none";
  if (listEl) listEl.style.display = "flex";
  if (actionsEl) actionsEl.style.display = "flex";

  listEl.innerHTML = cart
    .map((item, i) => {
      const specHtml =
        item.type === "custom" && item.spec ? buildSpecHtml(item.spec) : "";

      // 銅材：値があるときだけ表示。<p>の外に独立した要素として出す
      const copperHtml = item.copper
        ? `<span class="c-header__cart-item-copper">${escapeHtml(item.copper)}</span>`
        : "";

      return `
        <li class="c-header__cart-list">
          <div class="c-header__cart-item">
            <div class="c-header__cart-item-wrap">
              <div class="c-header__cart-item-img">
                <img src="${escapeHtml(item.thumbnail)}" alt="${escapeHtml(item.name)}" loading="lazy">
              </div>
              <div class="c-header__cart-item-body">
                <div class="c-header__cart-item-mainText">
                  <div class="c-header__cart-item-name-row">
                    <p class="c-header__cart-item-name">${escapeHtml(item.name)}</p>
                    ${copperHtml}
                  </div>
                  <p class="c-header__cart-item-price">¥${item.price.toLocaleString()}</p>
                </div>
                <button class="c-header__cart-item-remove" data-index="${i}" aria-label="削除"></button>
              </div>
            </div>

            ${specHtml}

            <div class="c-header__cart-item-qty">
              <button class="c-header__cart-item-qty-btn" data-index="${i}" data-delta="-1" aria-label="個数を減らす">－</button>
              <span class="c-header__cart-item-qty-num">${item.qty}</span>
              <button class="c-header__cart-item-qty-btn" data-index="${i}" data-delta="1" aria-label="個数を増やす">＋</button>
            </div>
          </div>
        </li>
      `;
    })
    .join("");

  // 合計金額
  const totalPrice = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
  if (totalEl) totalEl.textContent = `¥${totalPrice.toLocaleString()}`;

  // 数量ボタン
  listEl.querySelectorAll(".c-header__cart-item-qty-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      changeQty(Number(btn.dataset.index), Number(btn.dataset.delta));
    });
  });

  // 個別削除ボタン
  listEl.querySelectorAll(".c-header__cart-item-remove").forEach((btn) => {
    btn.addEventListener("click", () => {
      removeFromCart(Number(btn.dataset.index));
    });
  });
}

// ==================
// オーダーメイド仕様HTML
// ==================
const SPEC_LABEL_MAP = {
  bladeFinish: "刀身仕上げ",
  handleMaterial: "柄の色",
  engraving: "刻印",
  engravingColor: "刻印色",
  font: "フォント",
  engravingPosition: "刻印位置",
};

const SPEC_DISPLAY_MAP = {
  bladeFinish: { Kurouti: "黒打ち", Nashiji: "梨地", Kyoumen: "鏡面" },
  handleMaterial: {
    Ebony: "黒檀",
    Rosewood: "紫檀",
    Pacherwood: "パッカウッド",
    Walnut: "ウォールナット",
    Maple: "メープル",
    Cherry: "チェリー",
  },
  engravingColor: {
    silver: "シルバー",
    gold: "ゴールド",
    black: "ブラック",
    white: "ホワイト",
  },
  font: { mincho: "和文書体", georgia: "欧文書体" },
  engravingPosition: { blade: "刀身", handle: "柄" },
};

function buildSpecHtml(spec) {
  const lines = Object.entries(SPEC_LABEL_MAP)
    .filter(([key]) => spec[key])
    .map(([key, label]) => {
      const raw = spec[key];
      const display = SPEC_DISPLAY_MAP[key]?.[raw] ?? raw;
      return `<span class="c-header__cart-item-spec-row"><b>${label}：</b>${escapeHtml(display)}</span>`;
    });
  return lines.length
    ? `<div class="c-header__cart-item-spec">${lines.join("")}</div>`
    : "";
}

function escapeHtml(str) {
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

// ==================
// ドロワー開閉（直接呼びたい場合用）
// ==================
function openCartDrawer() {
  const drawer = document.querySelector("#js-header-cart");
  if (!drawer) return;
  renderCartItems();
  drawer.classList.add("is-open");
  jQuery("#js-overlay-cart").addClass("is-open");
  jQuery("body").addClass("is-cart-open");
}

function closeCartDrawer() {
  const drawer = document.querySelector("#js-header-cart");
  if (!drawer) return;
  drawer.classList.remove("is-open");
  jQuery("#js-overlay-cart").removeClass("is-open");
  jQuery("body").removeClass("is-cart-open");
}

// ==================
// イベント登録
// ==================
document.addEventListener("DOMContentLoaded", () => {
  // バッジ初期化
  updateCartBadge();

  // 全削除ボタン
  document
    .querySelector(".c-header__cart-clear")
    ?.addEventListener("click", () => {
      if (confirm("カートを空にしますか？")) clearCart();
    });

  // 注文ボタン
  document
    .querySelector(".c-header__cart-checkout")
    ?.addEventListener("click", () => {
      const cart = getCart();
      if (cart.length === 0) return;
      alert(
        "ご注文ができました！\nご注文内容を確認のうえ、改めてご連絡いたします。",
      );
      clearCart();
      closeCartDrawer();
    });

  // ==================
  // 通常商品カード対応
  // ==================
  // PHP側のボタン例:
  // <button class="js-add-to-cart"
  //   data-cart-id="<?php echo esc_attr($post_id); ?>"
  //   data-cart-name="<?php echo esc_attr($name); ?>"
  //   data-cart-price="<?php echo esc_attr($price); ?>"
  //   data-cart-thumbnail="<?php echo esc_attr($thumbnail); ?>"
  //   data-cart-copper="<?php echo esc_attr($copper_name); ?>">
  //   カートに追加
  // </button>
  document.querySelectorAll(".js-add-to-cart").forEach((btn) => {
    btn.addEventListener("click", () => {
      addToCart({
        id: btn.dataset.cartId,
        type: "product",
        name: btn.dataset.cartName,
        price: Number(btn.dataset.cartPrice),
        thumbnail: btn.dataset.cartThumbnail,
        copper: btn.dataset.cartCopper || "",
      });
    });
  });

  // ==================
  // オーダーメイドページ対応
  // ==================
  // ==================
  // オーダーメイドページ対応
  // ==================
  const madeToOrderCartBtn = document.querySelector(
    ".p-MadeToOrder__specification-cartBtn",
  );

  if (madeToOrderCartBtn) {
    madeToOrderCartBtn.addEventListener("click", (e) => {
      // aタグ等の場合はデフォルト動作を抑制
      e.preventDefault();

      const state = window.orderState;
      if (!state) {
        console.warn("orderState が見つかりません。");
        return;
      }

      // ボタンのdata属性から基本情報を取得
      const btn = madeToOrderCartBtn;

      addToCart({
        id: "custom_" + Date.now(),
        type: "custom",
        name: btn.dataset.cartName || "オーダーメイド包丁",
        price: Number(btn.dataset.cartPrice) || 50000,
        thumbnail: btn.dataset.cartThumbnail || CUSTOM_THUMBNAIL,
        spec: { ...state },
      });
    });
  }
});

// ==================
// 外部公開
// ==================
window.Cart = {
  addToCart,
  removeFromCart,
  clearCart,
  changeQty,
  openCartDrawer,
  closeCartDrawer,
  renderCartItems,
};

// ==================
// ドロワー開閉 - jQuery
// ※ header.js など別ファイルに同じコードがある場合は必ずそちらを削除すること
//   （重複登録するとクリック1回でopen→closeが即走り、is-openがつかない）
// ==================
jQuery(document).ready(function ($) {
  // ========== カートドロワー ==========
  $(document).on("click", ".l-header__cart", function (e) {
    e.preventDefault();
    e.stopPropagation();
    $("#js-header-cart").toggleClass("is-open");
    $("#js-overlay-cart").toggleClass("is-open");
    $("body").toggleClass("is-cart-open");

    if ($("#js-header-cart").hasClass("is-open")) {
      window.Cart.renderCartItems();
    }
  });

  // 閉じるボタン（✕）
  $(document).on("click", "#js-cart-close-icon", function (e) {
    e.preventDefault();
    e.stopPropagation();
    $("#js-header-cart").removeClass("is-open");
    $("#js-overlay-cart").removeClass("is-open");
    $("body").removeClass("is-cart-open");
  });

  // カートオーバーレイクリックで閉じる
  $(document).on("click", "#js-overlay-cart", function () {
    $("#js-header-cart").removeClass("is-open");
    $("#js-overlay-cart").removeClass("is-open");
    $("body").removeClass("is-cart-open");
  });

  // ========== ナビドロワー ==========
  $("#js-drawer-icon").on("click", function (e) {
    e.preventDefault();
    $(this).toggleClass("is-open");
    $("#js-overlay-drawer").toggleClass("is-open");
    $("#js-drawer-target").toggleClass("is-open");
    $("body").toggleClass("is-drawer-open");
  });

  $("#js-overlay-drawer").on("click", function () {
    $("#js-drawer-icon").removeClass("is-open");
    $("#js-overlay-drawer").removeClass("is-open");
    $("#js-drawer-target").removeClass("is-open");
    $("body").removeClass("is-drawer-open");
  });
});
