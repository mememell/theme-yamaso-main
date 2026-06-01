document.addEventListener("DOMContentLoaded", function () {
  const root = document.querySelector("[data-privacy-popup]");
  if (!root) {
    return;
  }

  const dialog = root.querySelector("#privacy-popup-dialog");
  const overlay = root.querySelector(".privacy-popup__overlay");
  const closeBtn = root.querySelector("[data-privacy-popup-close]");

  if (!dialog || !overlay) {
    return;
  }

  let lastFocused = null;

  function openPrivacyPopup(trigger) {
    lastFocused = trigger instanceof HTMLElement ? trigger : document.activeElement;
    root.classList.add("is-open");
    dialog.classList.add("is-open");
    overlay.classList.add("is-open");
    overlay.setAttribute("aria-hidden", "false");
    dialog.setAttribute("aria-hidden", "false");
    document.body.classList.add("privacy-popup-open");
    closeBtn?.focus();
  }

  function closePrivacyPopup() {
    root.classList.remove("is-open");
    dialog.classList.remove("is-open");
    overlay.classList.remove("is-open");
    overlay.setAttribute("aria-hidden", "true");
    dialog.setAttribute("aria-hidden", "true");
    document.body.classList.remove("privacy-popup-open");
    if (lastFocused instanceof HTMLElement) {
      lastFocused.focus();
    }
  }

  function isPrivacyPolicyAnchor(anchor) {
    if (!(anchor instanceof HTMLAnchorElement)) {
      return false;
    }
    const href = anchor.getAttribute("href");
    if (!href || href === "#") {
      return false;
    }
    try {
      const path = new URL(href, window.location.origin).pathname.replace(/\/$/, "");
      return /\/privacy-policy$/.test(path) || /\/privacy$/.test(path);
    } catch {
      return false;
    }
  }

  document.addEventListener("click", function (event) {
    const trigger = event.target.closest(
      "[data-privacy-popup-trigger], .js-privacy-popup-trigger"
    );
    if (!trigger) {
      const anchor = event.target.closest(".wpcf7-form a[href], .page-contact a[href]");
      if (!isPrivacyPolicyAnchor(anchor)) {
        return;
      }
      event.preventDefault();
      event.stopPropagation();
      openPrivacyPopup(anchor);
      return;
    }
    event.preventDefault();
    event.stopPropagation();
    openPrivacyPopup(trigger);
  });

  overlay.addEventListener("click", function () {
    closePrivacyPopup();
  });

  if (closeBtn) {
    closeBtn.addEventListener("click", function () {
      closePrivacyPopup();
    });
  }

  document.addEventListener("keydown", function (event) {
    if (event.key !== "Escape") {
      return;
    }
    if (!dialog.classList.contains("is-open")) {
      return;
    }
    closePrivacyPopup();
  });
});
