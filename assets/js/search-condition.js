document.addEventListener("DOMContentLoaded", function () {
  const root = document.querySelector(".search-condition");
  if (!root) {
    return;
  }

  const form = root.querySelector(".search-condition__form");

  function enableSearchConditionInputs() {
    if (!form) {
      return;
    }

    form.querySelectorAll("input, select, textarea").forEach(function (field) {
      field.disabled = false;
    });
  }

  function pruneSearchConditionSubmitFields() {
    if (!form) {
      return;
    }

    enableSearchConditionInputs();

    form.querySelectorAll('input[type="search"]').forEach(function (input) {
      if (input.value.trim() === "") {
        input.disabled = true;
      }
    });

    form.querySelectorAll('input[type="radio"][value="all"]').forEach(function (radio) {
      if (radio.checked) {
        radio.disabled = true;
      }
    });

    form.querySelectorAll(".search-condition__facet-all").forEach(function (checkbox) {
      checkbox.disabled = true;
    });

    form.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
      if (!checkbox.checked) {
        checkbox.disabled = true;
      }
    });
  }

  function clearSearchConditionForm() {
    if (!form) {
      return;
    }

    enableSearchConditionInputs();

    form.querySelectorAll('input[type="search"]').forEach(function (input) {
      input.value = "";
    });

    form.querySelectorAll('input[type="checkbox"]').forEach(function (input) {
      input.checked = false;
    });

    form.querySelectorAll("[data-search-condition-facet]").forEach(function (group) {
      const allCheckbox = group.querySelector(".search-condition__facet-all");
      if (allCheckbox) {
        allCheckbox.checked = true;
      }
    });

    const radioNames = new Set();
    form.querySelectorAll('input[type="radio"]').forEach(function (radio) {
      if (radio.name) {
        radioNames.add(radio.name);
      }
    });

    radioNames.forEach(function (name) {
      const allRadio = form.querySelector(
        'input[type="radio"][name="' + CSS.escape(name) + '"][value="all"]'
      );
      if (allRadio) {
        allRadio.checked = true;
      }
    });

    setActiveSearchConditionRegion(getDefaultSearchConditionRegion());
    updateSearchConditionAreaButton();
  }

  function getDefaultSearchConditionRegion() {
    const firstBtn = root.querySelector(".search-condition__region-btn");
    return firstBtn ? firstBtn.dataset.region || "" : "";
  }

  function setActiveSearchConditionRegion(region) {
    if (!region) {
      return;
    }

    const prefPanel = root.querySelector(".search-condition__pref-list");
    root.querySelectorAll(".search-condition__region-btn").forEach(function (btn) {
      const isActive = btn.dataset.region === region;
      btn.classList.toggle("is-active", isActive);
      btn.setAttribute("aria-selected", isActive ? "true" : "false");
    });

    root.querySelectorAll(".search-condition__pref-item").forEach(function (item) {
      const isVisible = item.dataset.region === region;
      item.classList.toggle("is-hidden", !isVisible);
    });

    if (prefPanel) {
      prefPanel.setAttribute("aria-label", region + "の都道府県");
    }
  }

  root.querySelectorAll(".search-condition__region-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      setActiveSearchConditionRegion(btn.dataset.region || "");
    });
  });

  const trigger = root.querySelector(".search-condition__select-btn");
  const popup = root.querySelector(".search-condition__area-popup");
  const overlay = root.querySelector(".search-condition__overlay");
  const closeBtn = root.querySelector(".search-condition__area-popup-close");
  const areaField = trigger ? trigger.closest(".search-condition__field") : null;
  const areaLabelBase = "エリアから探す";

  function collectSearchConditionAreaLabels() {
    if (!form) {
      return [];
    }

    if (form.querySelector('input[name="all_area"]:checked')) {
      return ["すべての勤務地"];
    }

    const labels = [];

    form.querySelectorAll('input[name="prefecture[]"]:checked').forEach(function (input) {
      const label = input.closest("label");
      const textEl = label ? label.querySelector("span:not(.screen-reader-text)") : null;
      const text = textEl ? textEl.textContent.trim() : "";
      if (text !== "") {
        labels.push(text);
      }
    });

    form.querySelectorAll('input[name="work_area[]"]:checked').forEach(function (input) {
      const text = input.dataset.areaLabel || "";
      if (text !== "") {
        labels.push(text);
      }
    });

    return labels;
  }

  function setSearchConditionAreaButtonText(text) {
    if (!trigger) {
      return;
    }

    const textEl = trigger.querySelector(".search-condition__select-btn-text");
    if (textEl) {
      textEl.textContent = text;
      return;
    }

    trigger.textContent = text;
  }

  function updateSearchConditionAreaButton() {
    if (!trigger || !areaField) {
      return;
    }

    const labels = collectSearchConditionAreaLabels();
    const hasSelection = labels.length > 0;

    if (!hasSelection) {
      setSearchConditionAreaButtonText("選択する");
      trigger.classList.remove("search-condition__select-btn--active");
      trigger.setAttribute("aria-label", areaLabelBase);
      trigger.removeAttribute("title");
      areaField.classList.remove("search-condition__field--area-active");
      return;
    }

    const summary = labels.join("、");
    setSearchConditionAreaButtonText(summary);
    trigger.classList.add("search-condition__select-btn--active");
    trigger.setAttribute("aria-label", areaLabelBase + "：" + summary);
    trigger.setAttribute("title", summary);
    areaField.classList.add("search-condition__field--area-active");
  }

  let closeAreaPopup = function () {};

  if (trigger && popup && overlay) {
    closeAreaPopup = function () {
      popup.classList.remove("is-open");
      overlay.classList.remove("is-open");
      overlay.setAttribute("aria-hidden", "true");
      popup.setAttribute("aria-hidden", "true");
      trigger.setAttribute("aria-expanded", "false");
      document.body.classList.remove("search-condition-popup-open");
      updateSearchConditionAreaButton();
    };

    function openAreaPopup() {
      popup.classList.add("is-open");
      overlay.classList.add("is-open");
      overlay.setAttribute("aria-hidden", "false");
      popup.setAttribute("aria-hidden", "false");
      trigger.setAttribute("aria-expanded", "true");
      document.body.classList.add("search-condition-popup-open");
    }

    function toggleAreaPopup() {
      if (popup.classList.contains("is-open")) {
        closeAreaPopup();
      } else {
        openAreaPopup();
      }
    }

    trigger.addEventListener("click", function (event) {
      event.preventDefault();
      toggleAreaPopup();
    });

    overlay.addEventListener("click", function () {
      closeAreaPopup();
    });

    if (closeBtn) {
      closeBtn.addEventListener("click", function () {
        closeAreaPopup();
      });
    }

    document.addEventListener("keydown", function (event) {
      if (event.key !== "Escape") {
        return;
      }
      if (!popup.classList.contains("is-open")) {
        return;
      }
      closeAreaPopup();
    });
  }

  root.querySelectorAll("[data-search-condition-reset]").forEach(function (resetBtn) {
    resetBtn.addEventListener("click", function (event) {
      event.preventDefault();
      clearSearchConditionForm();
      closeAreaPopup();
    });
  });

  function syncSearchConditionFacetGroup(group) {
    if (!(group instanceof HTMLElement)) {
      return;
    }

    const allCheckbox = group.querySelector(".search-condition__facet-all");
    const termCheckboxes = group.querySelectorAll(".search-condition__facet-term");
    if (!allCheckbox || termCheckboxes.length === 0) {
      return;
    }

    const checkedTerms = group.querySelectorAll(".search-condition__facet-term:checked");

    if (allCheckbox.checked) {
      termCheckboxes.forEach(function (term) {
        term.checked = false;
      });
      return;
    }

    if (checkedTerms.length === 0) {
      allCheckbox.checked = true;
    }
  }

  if (form) {
    form.querySelectorAll("[data-search-condition-facet]").forEach(function (group) {
      syncSearchConditionFacetGroup(group);
    });

    form.addEventListener("change", function (event) {
      const target = event.target;
      if (!(target instanceof HTMLInputElement)) {
        return;
      }

      const facetGroup = target.closest("[data-search-condition-facet]");
      if (facetGroup) {
        if (target.classList.contains("search-condition__facet-all")) {
          target.checked = true;
        } else if (target.classList.contains("search-condition__facet-term") && target.checked) {
          const allCheckbox = facetGroup.querySelector(".search-condition__facet-all");
          if (allCheckbox) {
            allCheckbox.checked = false;
          }
        }
        syncSearchConditionFacetGroup(facetGroup);
      }

      if (
        target.matches('input[name="all_area"]') ||
        target.matches('input[name="prefecture[]"]') ||
        target.matches('input[name="work_area[]"]')
      ) {
        updateSearchConditionAreaButton();
      }
    });

    form.addEventListener("submit", function () {
      pruneSearchConditionSubmitFields();
    });
  }
});
