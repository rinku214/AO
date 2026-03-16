jQuery("#js-drawer-icon").on("click", function (e) {
  e.preventDefault();
  jQuery("#js-drawer-icon").toggleClass("is-checked");
  jQuery("#js-drawer-content").toggleClass("is-checked");
});

window.addEventListener("scroll", function () {
  const header = document.querySelector("#js-header-background-color");
  if (window.scrollY > 50) {
    header.classList.add("is-active");
  } else {
    header.classList.remove("is-active");
  }
});

window.addEventListener("scroll", function () {
  const header = document.querySelector(".top-arrow");
  if (window.scrollY > 100) {
    header.classList.add("is-active");
  } else {
    header.classList.remove("is-active");
  }
});

jQuery(function ($) {
  $(document).on("click", 'a[href^="#"]', function () {
    $("#js-drawer-content").removeClass("is-checked");
    $("#js-drawer-icon").removeClass("is-checked");

    $("body").removeClass("is-fixed");
  });
});

document.addEventListener("DOMContentLoaded", function () {
  // 1. 要素の取得
  const body = document.body;
  const modal = document.getElementById("reservation-modal");
  const openBtns = document.querySelectorAll(
    "#js-open-modal, #js-open-modal-sp",
  );
  const closeBtn = document.getElementById("js-close-modal");

  const tabCal = document.getElementById("js-tab-cal");
  const tabForm = document.getElementById("js-tab-form");
  const viewCal = document.getElementById("js-view-calendar");
  const viewForm = document.getElementById("js-view-form");

  const hiddenDateInput = document.getElementById("js-hidden-date");
  const selectedDateText = document.getElementById("js-selected-date-text");
  const formDateDisplay = document.getElementById("js-form-date-display");

  // 2. 画面切り替え（カレンダー ↔ フォーム）
  const switchView = (target) => {
    if (target === "form") {
      tabCal.classList.remove("is-active");
      tabForm.classList.add("is-active");
      viewCal.classList.add("is-hidden");
      viewForm.classList.remove("is-hidden");
    } else {
      tabCal.classList.add("is-active");
      tabForm.classList.remove("is-active");
      viewCal.classList.remove("is-hidden");
      viewForm.classList.add("is-hidden");
    }
  };

  // 3. モーダル開閉
  const toggleModal = (isOpen) => {
    if (isOpen) {
      modal.classList.add("is-open");
      body.style.overflow = "hidden";
      switchView("calendar"); // 開く時は常にカレンダーから

      // ドロワーが開いていれば閉じる
      const drawer = document.getElementById("js-drawer-content");
      const drawerIcon = document.getElementById("js-drawer-icon");
      if (drawer?.classList.contains("is-checked")) {
        drawer.classList.remove("is-checked");
        drawerIcon.classList.remove("is-checked");
      }
    } else {
      modal.classList.remove("is-open");
      body.style.overflow = "";
    }
  };

  // 4. イベント登録
  openBtns.forEach((btn) =>
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      toggleModal(true);
    }),
  );

  closeBtn?.addEventListener("click", () => toggleModal(false));
  modal?.addEventListener(
    "click",
    (e) => e.target === modal && toggleModal(false),
  );

  tabCal?.addEventListener("click", () => switchView("calendar"));
  tabForm?.addEventListener("click", () => switchView("form"));

  // 5. Flatpickrの初期化
  if (document.getElementById("js-calendar-inline")) {
    flatpickr("#js-calendar-inline", {
      inline: true,
      locale: "ja",
      minDate: "today",
      disable: [(date) => date.getDay() === 3], // 水曜定休
      onChange: (selectedDates, dateStr) => {
        const formattedDate = selectedDates[0].toLocaleDateString("ja-JP", {
          year: "numeric",
          month: "long",
          day: "numeric",
          weekday: "long",
        });

        // 値の反映
        if (hiddenDateInput) hiddenDateInput.value = dateStr;
        if (selectedDateText) selectedDateText.textContent = formattedDate;
        if (formDateDisplay) {
          formDateDisplay.textContent = formattedDate;
          formDateDisplay.style.color = "#b8a07e";
        }

        // 0.4秒後にフォームへ
        setTimeout(() => switchView("form"), 300);
      },
    });
  }
});

window.addEventListener("DOMContentLoaded", () => {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
        }
      });
    },
    {
      threshold: 0.1, // 10%見えたら実行
      rootMargin: "0px 0px -50px 0px", // 画面の底から50px手前で発動（少し余裕を持たせる）
    },
  );

  // .fade-in クラスがついた要素をすべて監視
  const targetElements = document.querySelectorAll(".fade-in");
  targetElements.forEach((el) => observer.observe(el));
});
