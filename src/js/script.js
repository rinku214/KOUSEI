/**
 * script.js - 各ページ個別機能
 */

document.addEventListener("DOMContentLoaded", () => {
  // ==========================================
  // 1. 名入れシミュレーション (FrontPage)
  // ==========================================
  const engravingInput = document.querySelector(".js-engraving-input");
  if (engravingInput) {
    engravingInput.addEventListener("input", function () {
      let val = this.value;
      const maxLen = 5;
      if (val.length > maxLen) {
        val = val.substring(0, maxLen);
        this.value = val;
      }

      const targetContainer = document.querySelector(".p-front-service__image");
      if (!targetContainer) return;

      let preview = targetContainer.querySelector(".js-engraving-preview");

      if (val.length > 0) {
        if (!preview) {
          preview = document.createElement("span");
          preview.className =
            "p-front-service__image-text js-engraving-preview";
          targetContainer.appendChild(preview);
        }
        preview.textContent = val;
      } else if (preview) {
        preview.remove();
      }
    });
  }

  // ==========================================
  // 2. 商品一覧ページの絞り込み
  // ==========================================
  const countDisplay = document.querySelector(".p-products__NumberOfProducts");
  const filterContainer = document.querySelector(".js-filter-container");

  // コンテナと件数表示がある場合のみ実行
  if (filterContainer && countDisplay) {
    const kindButtons = document.querySelectorAll(
      ".p-products__filter-kinds-button",
    );
    const materialButtons = document.querySelectorAll(
      ".p-products__filter-CopperMaterial-button",
    );
    const items = document.querySelectorAll(".js-filter-item");

    let activeKindTitle = "all";
    let activeMaterial = "all";

    const updateCount = (count) => {
      countDisplay.textContent = `${count}件の商品が見つかりました`;
    };

    const applyFilter = () => {
      let count = 0;
      items.forEach((item) => {
        const itemTitle =
          item.querySelector(".p-products__card-title")?.textContent.trim() ??
          "";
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
    };

    kindButtons.forEach((button) => {
      button.addEventListener("click", () => {
        kindButtons.forEach((btn) => btn.classList.remove("is-active"));
        button.classList.add("is-active");
        activeKindTitle = button.dataset.filterTitle ?? "all";
        applyFilter();
      });
    });

    materialButtons.forEach((button) => {
      button.addEventListener("click", () => {
        materialButtons.forEach((btn) => btn.classList.remove("is-active"));
        button.classList.add("is-active");
        activeMaterial = button.getAttribute("data-filter") || "all";
        applyFilter();
      });
    });

    // 初期カウント
    updateCount(items.length);
  }

  // ==========================================
  // 3. 店舗カレンダー (FullCalendar)
  // ==========================================
  const calendarEl = document.getElementById("calendar");
  if (calendarEl && typeof FullCalendar !== "undefined") {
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
      fixedWeekCount: false,
      dayCellDidMount: function (info) {
        const date = info.date;
        const dayNumber = date.getDate();
        const dayOfWeek = date.getDay();
        const extraOffDays = getExtraOffDays(
          date.getFullYear(),
          date.getMonth(),
        );
        const container = info.el.querySelector(".fc-daygrid-day-frame");
        let statusHtml = "";

        if (dayOfWeek === 3) {
          info.el.classList.add("is-regular-holiday");
          statusHtml = '<span class="status-label label-holiday">定休日</span>';
        } else if (extraOffDays.includes(dayNumber)) {
          info.el.classList.add("is-absent");
          statusHtml =
            '<span class="status-label label-absent">対応不可</span>';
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
          statusHtml = `<div class="status-available">対応可</div><span class="status-text ${crowdClass}">${crowdText}</span>`;
        }
        if (info.isOther) info.el.style.opacity = "0.6";
        const div = document.createElement("div");
        div.className = "calendar-status-wrapper";
        div.innerHTML = statusHtml;
        container.appendChild(div);
      },
    });
    calendar.render();
  }

  // ==========================================
  // 4. コンタクトフォーム関連 (flatpickr & tel)
  // ==========================================

  // 日付選択
  const visitDateInput = document.querySelector('input[name="visit-date"]');
  if (visitDateInput && typeof flatpickr !== "undefined") {
    flatpickr(visitDateInput, {
      locale: "ja",
      dateFormat: "Y-m-d",
      minDate: "today",
      disableMobile: true, // スマホでもブラウザ標準ではなくflatpickrを出す設定
      allowInput: false, // 手入力ではなくカレンダーからの選択を強制する（任意）
    });
  }

  // 電話番号ハイフン
  const telInput = document.querySelector('input[name="your-tel"]');
  if (telInput) {
    telInput.addEventListener("input", (e) => {
      let digits = e.target.value.replace(/\D/g, "");
      if (digits.length <= 3) {
        e.target.value = digits;
      } else if (digits.length <= 7) {
        e.target.value = `${digits.slice(0, 3)}-${digits.slice(3)}`;
      } else {
        e.target.value = `${digits.slice(0, 3)}-${digits.slice(3, 7)}-${digits.slice(7, 11)}`;
      }
    });
  }
});
