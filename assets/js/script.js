//フローティングCTA
document.addEventListener("DOMContentLoaded", function () {
  const floating = document.querySelector(".fixed");
  const footer = document.querySelector(".footer");

  // floating要素が存在しない場合は処理をスキップ
  if (!floating) {
    return;
  }

  function toggleCTAButton() {
    if (footer) {
      const footerTop = footer.getBoundingClientRect().top;
      // フッター上端がビューポートに入ったら（近づいたら）非表示
      if (footerTop < window.innerHeight) {
        floating.classList.add("hidden");
      } else {
        floating.classList.remove("hidden");
      }
    } else {
      floating.classList.remove("hidden");
    }
  }

  window.addEventListener("scroll", toggleCTAButton);
  window.addEventListener("resize", toggleCTAButton);
  toggleCTAButton(); // 初期実行
});

// ヘッダー：50rem スクロールで is-scrolled
document.addEventListener("DOMContentLoaded", function () {
  const header = document.querySelector(".header");
  if (!header) {
    return;
  }

  const SCROLL_THRESHOLD_REM = 50;

  function getScrollThresholdPx() {
    const rootFontSize = parseFloat(
      getComputedStyle(document.documentElement).fontSize,
    );
    return rootFontSize * SCROLL_THRESHOLD_REM;
  }

  function updateHeaderScrolled() {
    header.classList.toggle(
      "is-scrolled",
      window.scrollY >= getScrollThresholdPx(),
    );
  }

  window.addEventListener("scroll", updateHeaderScrolled, { passive: true });
  window.addEventListener("resize", updateHeaderScrolled);
  updateHeaderScrolled();
});

function closeSubmenu() {
  const items = document.querySelectorAll(
    ".header__nav-sp .header__nav-item--has-submenu",
  );
  items.forEach(function (item) {
    item.classList.remove("is-expanded");
    const label = item.querySelector(".header__nav-item-label");
    const submenu = item.querySelector(".header__nav-submenu");
    if (label) {
      label.setAttribute("aria-expanded", "false");
    }
    if (submenu) {
      submenu.setAttribute("aria-hidden", "true");
    }
  });
}

function toggleSpSubmenuFromLabel(label) {
  const item = label.closest("li.header__nav-item--has-submenu");
  if (!item) {
    return;
  }
  const submenu = item.querySelector(".header__nav-submenu");
  const willOpen = !item.classList.contains("is-expanded");
  item.classList.toggle("is-expanded", willOpen);
  label.setAttribute("aria-expanded", willOpen ? "true" : "false");
  if (submenu) {
    submenu.setAttribute("aria-hidden", willOpen ? "false" : "true");
  }
}

function initSpSubmenuToggle() {
  const labels = document.querySelectorAll(
    ".header__nav-sp .header__nav-item-label[aria-controls]",
  );
  labels.forEach(function (label) {
    label.addEventListener("click", function (e) {
      e.preventDefault();
      toggleSpSubmenuFromLabel(label);
    });
    label.addEventListener("keydown", function (e) {
      if (e.key !== "Enter" && e.key !== " ") {
        return;
      }
      e.preventDefault();
      toggleSpSubmenuFromLabel(label);
    });
  });
}

// メニューを閉じる共通処理
function closeMenu() {
  const menuButton = document.querySelector(".menu-button");
  const spNav = document.querySelector(".header__nav-sp");
  const spNavClose = document.querySelector(".header__nav-sp-close");
  if (menuButton) {
    menuButton.classList.remove("is-active");
    menuButton.setAttribute("aria-expanded", "false");
    menuButton.setAttribute("aria-label", "メニューを開く");
  }
  if (spNav) spNav.setAttribute("aria-hidden", "true");
  if (spNavClose) spNavClose.setAttribute("aria-hidden", "true");
  document.body.classList.remove("menu-open");
  closeSubmenu();
}

// メニューボタンのクリック処理（ハンバーガー ⇔ SPメニュー連携）
function menuButtonClick() {
  const menuButton = document.querySelector(".menu-button");
  const spNav = document.querySelector(".header__nav-sp");
  const overlay = document.querySelector(".overlay");
  const menuLinks = document.querySelectorAll(
    ".header__nav-item a, .header__nav-sp .header__nav-item a",
  );
  const spNavClose = document.querySelector(".header__nav-sp-close");

  if (!menuButton) return;

  // ハンバーガークリックで開閉
  menuButton.addEventListener("click", function () {
    const isActive = this.classList.toggle("is-active");
    if (spNav) spNav.setAttribute("aria-hidden", isActive ? "false" : "true");
    if (isActive) {
      document.body.classList.add("menu-open");
    } else {
      document.body.classList.remove("menu-open");
      closeSubmenu();
    }
    this.setAttribute("aria-expanded", isActive);
    this.setAttribute(
      "aria-label",
      isActive ? "メニューを閉じる" : "メニューを開く",
    );
  });

  // メニュー内リンククリックで閉じる
  menuLinks.forEach(function (link) {
    if (!link.classList.contains("sp-menu__link--toggle")) {
      link.addEventListener("click", closeMenu);
    }
  });

  // オーバーレイクリックで閉じる
  if (overlay) {
    overlay.addEventListener("click", closeMenu);
  }

  if (spNavClose) {
    spNavClose.addEventListener("click", closeMenu);
  }

  // ESCキーで閉じる
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && menuButton.classList.contains("is-active")) {
      closeMenu();
    }
  });
}

document.addEventListener("DOMContentLoaded", function () {
  menuButtonClick();
  // initSubmenuLinkPreventDefault();
  initSpSubmenuToggle();
});

// フェードインアニメーション
document.addEventListener("DOMContentLoaded", function () {
  gsap.registerPlugin(ScrollTrigger);

  // フェードイン機能
  let triggerEffects = document.querySelectorAll(".fadein");
  gsap.set(".fadein", { y: 50, autoAlpha: 0 });

  const fadeIn = () => {
    triggerEffects.forEach((trigger) => {
      let tl = gsap.timeline({
        scrollTrigger: {
          trigger: trigger,
          start: "top 80%",
          delay: 1.2,
          // markers: true,
        },
      });
      tl.fromTo(
        trigger,
        { y: 20, autoAlpha: 0 },
        {
          y: 0,
          autoAlpha: 1,
          duration: 0.6,
          delay: 0,
        },
      );
    });
  };
  fadeIn();

  // 画像などの読み込み完了後に ScrollTrigger.refresh() を実行
  window.addEventListener("load", function () {
    ScrollTrigger.refresh();
  });
});

//ページ内リンク
document.addEventListener("DOMContentLoaded", function () {
  gsap.registerPlugin(ScrollToPlugin);

  const anchors = document.querySelectorAll(
    ".header__link, .footer__link, .link",
  );

  anchors.forEach((anchor) => {
    anchor.addEventListener("click", (e) => {
      const href = anchor.getAttribute("href");
      const hashIndex = href.indexOf("#");
      if (hashIndex === -1) return;

      const hash = href.slice(hashIndex + 1);
      const targetElement = document.getElementById(hash);

      const currentUrl = new URL(window.location.href);
      const linkUrl = new URL(href, window.location.href);

      if (currentUrl.pathname === linkUrl.pathname && targetElement) {
        e.preventDefault();

        const offset = window.innerWidth <= 768 ? 80 : 100;

        gsap.to(window, {
          duration: 0.5,
          ease: "power2.out",
          scrollTo: {
            y: targetElement,
            offsetY: offset,
            autokill: true,
          },
        });
      }
    });
  });

  // 外部からのハッシュリンク対応
  window.addEventListener("load", function () {
    const hash = window.location.hash;
    if (hash) {
      const targetElement = document.querySelector(hash);
      if (targetElement) {
        const offset = window.innerWidth <= 768 ? 80 : 100;

        setTimeout(() => {
          gsap.to(window, {
            duration: 1,
            ease: "power2.out",
            scrollTo: {
              y: targetElement,
              offsetY: offset,
              autokill: true,
            },
          });
        }, 200);
      }
    }
  });
});

//タブ切り替え
document.addEventListener("DOMContentLoaded", function () {
  const tabs = document.querySelectorAll(".tab");
  const panels = document.querySelectorAll(".panel");

  tabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      // data-tab属性から#を除去
      const tabId = tab.getAttribute("data-tab");
      const targetPanel = document.getElementById(tabId);

      if (targetPanel) {
        // すべてのパネルとタブからactiveクラスを削除
        panels.forEach((panel) => panel.classList.remove("active"));
        tabs.forEach((tab) => tab.classList.remove("active"));

        // クリックされたタブと対応するパネルにactiveクラスを追加
        tab.classList.add("active");
        targetPanel.classList.add("active");
      } else {
        console.error("対応するパネルが見つかりません: ", tabId);
      }
    });
  });
});

//求人スライダー（ルート id: *-slider → pagination / arrows は *-pagination / *-arrows）＋タブ切替
document.addEventListener("DOMContentLoaded", function () {
  const jobOfferSplides = new WeakMap();

  document.querySelectorAll(".job-offer__slider").forEach(function (root) {
    const sliderId = root.id;
    if (!sliderId || !sliderId.endsWith("-slider")) {
      return;
    }

    const prefix = sliderId.replace(/-slider$/, "");
    const pagination = document.getElementById(`${prefix}-pagination`);
    const arrows = document.getElementById(`${prefix}-arrows`);

    if (!pagination || !arrows) {
      return;
    }

    const splide = new Splide(root, {
      type: "loop",
      perPage: 3,
      gap: "4rem",
      pagination,
      arrows,
      breakpoints: {
        1024: {
          perPage: 2,
        },
        768: {
          perPage: 1,
        },
      },
    });

    // CSS カスタムプロパティとして渡す（var(--current-index) / var(--slider-length) で参照）
    function updateCounters(currentIndex) {
      pagination.style.setProperty("--current-index", currentIndex);
      pagination.style.setProperty("--slider-length", splide.length);
    }

    splide.on("mounted", function () {
      updateCounters(splide.index + 1); // 1始まり
    });

    splide.on("move", function (newIndex) {
      updateCounters(newIndex + 1);
    });

    splide.mount();
    jobOfferSplides.set(root, splide);
  });

  const tablist = document.querySelector(".job-offer__side");
  const jobOfferContent = document.querySelector(".job-offer__content");
  const panels = jobOfferContent
    ? jobOfferContent.querySelectorAll(".job-offer__slider")
    : [];

  if (!tablist || !panels.length) {
    return;
  }

  const tabs = tablist.querySelectorAll(".job-offer__side-item");

  function activateJobOfferTab(targetKey) {
    const panelId = `${targetKey}-slider`;
    const panel = document.getElementById(panelId);
    if (!panel) {
      return;
    }

    tabs.forEach(function (tab) {
      const isActive = tab.getAttribute("data-target") === targetKey;
      tab.classList.toggle("is-active", isActive);
      tab.setAttribute("aria-selected", isActive ? "true" : "false");
    });

    panels.forEach(function (p) {
      const show = p.id === panelId;
      p.hidden = !show;
      if (show) {
        const sp = jobOfferSplides.get(p);
        if (sp) {
          requestAnimationFrame(function () {
            sp.refresh();
          });
        }
      }
    });
  }

  tabs.forEach(function (tab) {
    tab.addEventListener("click", function () {
      const targetKey = tab.getAttribute("data-target");
      if (targetKey) {
        activateJobOfferTab(targetKey);
      }
    });
  });
});

// 求人アーカイブ：ヒーローバナー（ページネーションをコントロール内に配置）
document.addEventListener("DOMContentLoaded", function () {
  const root = document.getElementById("archive-recruit-hero-slider");
  if (!root || typeof Splide === "undefined") {
    return;
  }

  const pagination = document.getElementById("archive-recruit-hero-pagination");
  const prevBtn = document.getElementById("archive-recruit-hero-prev");
  const nextBtn = document.getElementById("archive-recruit-hero-next");
  const controls = document.querySelector(".archive-recruit__hero-controls");

  if (!pagination || !prevBtn || !nextBtn || !controls) {
    return;
  }

  const splide = new Splide(root, {
    autoWidth: true,
    arrows: false,
    autoplay: true, // 自動再生
    focus: "center", // アクティブなスライドを中央にする
    interval: 5000, // 自動再生の間隔
    padding: { left: "8%", right: "8%" },
    pagination: true,
    pauseOnHover: false, // カーソルが乗ってもスクロールを停止させない
    rewind: false, // スライダーの終わりまで行ったら先頭に巻き戻す
    speed: 1000, // スライダーの移動時間
    start: 1, // 初期表示で左側にもスライドを見せる
    trimSpace: false,
    type: "loop", // ループ
    waitForTransition: false,
    updateOnMove: true, // is-activeクラスを移動前に更新する
  });

  splide.mount();

  // Splide が track 内に生成したページネーションを controls 内へ移動
  const generatedPagination = root.querySelector(".splide__pagination");
  if (generatedPagination) {
    generatedPagination.id = "archive-recruit-hero-pagination";
    generatedPagination.classList.add("archive-recruit__hero-pagination");
    if (pagination !== generatedPagination) {
      pagination.replaceWith(generatedPagination);
    } else {
      controls.insertBefore(generatedPagination, nextBtn);
    }
  }

  prevBtn.addEventListener("click", function () {
    splide.go("<");
  });

  nextBtn.addEventListener("click", function () {
    splide.go(">");
  });
});
