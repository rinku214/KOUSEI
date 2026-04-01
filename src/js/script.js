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

// 商品一覧ページの絞り込み
document.addEventListener("DOMContentLoaded", () => {
  const kindButtons = document.querySelectorAll(
    ".p-products__filter-kinds-button",
  );
  const materialButtons = document.querySelectorAll(
    ".p-products__filter-CopperMaterial-button",
  );
  const items = document.querySelectorAll(".js-filter-item");
  const countDisplay = document.querySelector(".p-products__NumberOfProducts");

  let activeKindTitle = "all"; // タイトルフィルターの状態
  let activeMaterial = "all";

  updateCount(items.length);

  function applyFilter() {
    let count = 0;

    items.forEach((item) => {
      // タイトルで部分一致チェック
      const itemTitle =
        item.querySelector(".p-products__card-title")?.textContent.trim() ?? "";
      const matchKind =
        activeKindTitle === "all" || itemTitle.includes(activeKindTitle);

      const matchMaterial =
        activeMaterial === "all" ||
        item.classList.contains(activeMaterial.replace(".", ""));

      const visible = matchKind && matchMaterial;
      item.style.display = visible ? "block" : "none";
      if (visible) count++;
    });

    updateCount(count);
  }

  function updateCount(count) {
    countDisplay.textContent = `${count}件の商品が見つかりました`;
  }

  kindButtons.forEach((button) => {
    button.addEventListener("click", () => {
      kindButtons.forEach((btn) => btn.classList.remove("is-active"));
      button.classList.add("is-active");
      // data-filter-title がなければ "all"（すべてボタン）
      activeKindTitle = button.dataset.filterTitle ?? "all";
      applyFilter();
    });
  });

  materialButtons.forEach((button) => {
    button.addEventListener("click", () => {
      materialButtons.forEach((btn) => btn.classList.remove("is-active"));
      button.classList.add("is-active");
      activeMaterial = button.getAttribute("data-filter");
      applyFilter();
    });
  });
});
// -----------

// 店舗・アクセスページ カレンダー
document.addEventListener("DOMContentLoaded", function () {
  const calendarEl = document.getElementById("calendar");
  const extraOffDaysCache = {};

  const getExtraOffDays = (year, month) => {
    const key = `${year}-${month}`;
    if (extraOffDaysCache[key]) return extraOffDaysCache[key];

    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const candidates = [];
    for (let i = 1; i <= daysInMonth; i++) {
      const date = new Date(year, month, i);
      if (date.getDay() !== 3) candidates.push(i);
    }

    for (let i = candidates.length - 1; i > 0; i--) {
      const r = Math.floor(Math.random() * (i + 1));
      [candidates[i], candidates[r]] = [candidates[r], candidates[i]];
    }

    extraOffDaysCache[key] = candidates.slice(0, 4);
    return extraOffDaysCache[key];
  };

  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: "dayGridMonth",
    locale: "ja",
    headerToolbar: { left: "", center: "title", right: "prev,next" },

    // --- 縦5行に近づけるための設定 ---
    fixedWeekCount: false, // 6行固定を解除（月の日数に合わせる）
    showNonCurrentDates: true, // 前後の月の日付を表示する
    contentHeight: "auto", // コンテンツの高さに合わせて自動調整
    handleWindowResize: true,

    dayCellDidMount: function (info) {
      // ※ info.isOther (前後月) でも表示させるため、returnを削除しました

      const date = info.date;
      const dayNumber = date.getDate();
      const dayOfWeek = date.getDay();
      // そのセルの「年月」に基づいた休みを取得するように修正
      const extraOffDays = getExtraOffDays(date.getFullYear(), date.getMonth());

      const container = info.el.querySelector(".fc-daygrid-day-frame");
      let statusHtml = "";

      if (dayOfWeek === 3) {
        info.el.classList.add("is-regular-holiday");
        statusHtml = '<span class="status-label label-holiday">定休日</span>';
      } else if (extraOffDays.includes(dayNumber)) {
        info.el.classList.add("is-absent");
        statusHtml = '<span class="status-label label-absent">対応不可</span>';
      } else {
        const rand = Math.random();
        let crowdText =
          rand > 0.6 ? "空いています" : rand > 0.3 ? "やや混雑" : "混雑";
        let crowdClass =
          rand > 0.6
            ? "status-green"
            : rand > 0.3
              ? "status-yellow"
              : "status-red";

        statusHtml = `
          <div class="status-available">対応可</div>
          <span class="status-text ${crowdClass}">${crowdText}</span>
        `;
      }

      // 前後の月のセルの見た目を少し薄くする場合
      if (info.isOther) {
        info.el.style.opacity = "0.6";
      }

      const div = document.createElement("div");
      div.className = "calendar-status-wrapper";
      div.innerHTML = statusHtml;
      container.appendChild(div);
    },

    dateClick: function (info) {
      const date = info.date;
      const extraOffDays = getExtraOffDays(date.getFullYear(), date.getMonth());

      if (date.getDay() === 3) {
        alert("毎週水曜日は定休日です。");
        return;
      }
      if (extraOffDays.includes(date.getDate())) {
        alert("この日は対応不可となっております。");
        return;
      }

      const selectedDate = info.dateStr;
      if (confirm(selectedDate + " で予約を進めますか？")) {
        window.location.href = "contact.html?date=" + selectedDate;
      }
    },
  });

  calendar.render();
});
// -----------
