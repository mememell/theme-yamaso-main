document.addEventListener("DOMContentLoaded", function () {
  const FAVORITE_STORAGE_KEY = "recruitFavorites";
  const FAVORITE_CLASS_NAME = "is-favorited";
  const FAVORITE_TEXT_DEFAULT = "キープする";
  const FAVORITE_TEXT_ACTIVE = "キープ解除";

  /** @type {Array<{ button: string, text: string | null }>} */
  const FAVORITE_BUTTON_TYPES = [
    {
      button: ".job-offer__slider-item-favorite-btn[data-post-id]",
      text: null,
    },
    {
      button: ".job-card__item-favorite-btn[data-post-id]",
      text: ".job-card__item-favorite-btn-text",
    },
    {
      button: ".jobs-keep-btn[data-post-id]",
      text: ".jobs-keep-btn__text",
    },
  ];

  const FAVORITE_BUTTON_SELECTOR = FAVORITE_BUTTON_TYPES.map(function (type) {
    return type.button;
  }).join(", ");

  const keepConfig =
    typeof technoJobsKeep === "object" && technoJobsKeep !== null
      ? technoJobsKeep
      : null;

  function loadFavoriteIds() {
    const saved = localStorage.getItem(FAVORITE_STORAGE_KEY);
    if (!saved) {
      return [];
    }

    try {
      const parsed = JSON.parse(saved);
      if (!Array.isArray(parsed)) {
        return [];
      }
      return parsed.map(String).filter(Boolean);
    } catch (error) {
      return [];
    }
  }

  function saveFavoriteIds(ids) {
    localStorage.setItem(FAVORITE_STORAGE_KEY, JSON.stringify(ids));
  }

  function buildKeepListUrl(ids) {
    if (!keepConfig?.baseUrl) {
      return null;
    }

    const url = new URL(keepConfig.baseUrl, window.location.origin);
    const listParam = keepConfig.listParam || "job-keep";
    const idParam = keepConfig.idParam || "keep_id";

    const idArrayParam = idParam + "[]";

    url.searchParams.set(listParam, "1");
    url.searchParams.delete(idParam);
    url.searchParams.delete(idArrayParam);

    ids.forEach(function (id) {
      url.searchParams.append(idArrayParam, String(id));
    });

    return url.toString();
  }

  function initKeepLinks() {
    const links = document.querySelectorAll("[data-jobs-keep-link]");
    if (!links.length || !keepConfig?.baseUrl) {
      return;
    }

    links.forEach(function (link) {
      link.addEventListener("click", function (event) {
        const favoriteIds = loadFavoriteIds();
        const targetUrl = buildKeepListUrl(favoriteIds);
        if (!targetUrl) {
          return;
        }

        event.preventDefault();
        window.location.href = targetUrl;
      });
    });
  }

  function syncKeepListFromStorage() {
    if (!keepConfig?.baseUrl) {
      return;
    }

    const currentUrl = new URL(window.location.href);
    const listParam = keepConfig.listParam || "job-keep";
    const idParam = keepConfig.idParam || "keep_id";

    if (currentUrl.searchParams.get(listParam) !== "1") {
      return;
    }

    const idArrayParam = idParam + "[]";
    if (
      currentUrl.searchParams.getAll(idArrayParam).length > 0 ||
      currentUrl.searchParams.getAll(idParam).length > 0
    ) {
      return;
    }

    const favoriteIds = loadFavoriteIds();
    const targetUrl = buildKeepListUrl(favoriteIds);
    if (!targetUrl) {
      return;
    }

    window.location.replace(targetUrl);
  }

  function getButtonType(button) {
    return FAVORITE_BUTTON_TYPES.find(function (type) {
      return button.matches(type.button);
    });
  }

  function updateButtonView(button, isFavorited) {
    const buttonType = getButtonType(button);
    button.classList.toggle(FAVORITE_CLASS_NAME, isFavorited);
    button.setAttribute("aria-pressed", isFavorited ? "true" : "false");
    button.setAttribute(
      "aria-label",
      isFavorited ? "お気に入り登録済み" : "お気に入り登録",
    );

    if (buttonType?.text) {
      const textNode = button.querySelector(buttonType.text);
      if (textNode) {
        textNode.textContent = isFavorited
          ? FAVORITE_TEXT_ACTIVE
          : FAVORITE_TEXT_DEFAULT;
      }
    }
  }

  function updateButtonsByPostId(postId, isFavorited) {
    document.querySelectorAll(FAVORITE_BUTTON_SELECTOR).forEach(function (btn) {
      if (String(btn.dataset.postId || "").trim() === postId) {
        updateButtonView(btn, isFavorited);
      }
    });
  }

  function initFavoriteButtons() {
    const favoriteButtons = document.querySelectorAll(FAVORITE_BUTTON_SELECTOR);
    if (!favoriteButtons.length) {
      return;
    }

    let favoriteIds = loadFavoriteIds();

    favoriteButtons.forEach(function (button) {
      const postId = String(button.dataset.postId || "").trim();
      if (!postId) {
        return;
      }

      updateButtonView(button, favoriteIds.includes(postId));

      button.addEventListener("click", function (event) {
        event.preventDefault();
        event.stopPropagation();

        const currentIndex = favoriteIds.indexOf(postId);
        const isAlreadyFavorited = currentIndex !== -1;

        if (isAlreadyFavorited) {
          favoriteIds.splice(currentIndex, 1);
        } else {
          favoriteIds.push(postId);
        }

        saveFavoriteIds(favoriteIds);
        updateButtonsByPostId(postId, !isAlreadyFavorited);
      });
    });
  }

  syncKeepListFromStorage();
  initKeepLinks();
  initFavoriteButtons();
});
