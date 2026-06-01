(function () {
  const config =
    typeof technoContactInquiry === "object" && technoContactInquiry !== null
      ? technoContactInquiry
      : null;

  function getTargetValues() {
    if (!config) {
      return [];
    }

    if (Array.isArray(config.values) && config.values.length > 0) {
      return config.values.filter(Boolean);
    }

    const param = config.param || "job-inquiry";
    const map = config.map || {};
    const key = new URLSearchParams(window.location.search).get(param);
    if (!key || !map[key]) {
      return [];
    }

    return [map[key]];
  }

  function getJobPrefill() {
    if (!config) {
      return { jobId: "", jobTitle: "" };
    }

    const params = new URLSearchParams(window.location.search);
    const idParam = config.jobIdParam || "job_id";
    const titleParam = config.jobTitleParam || "job_title";
    const jobId =
      typeof config.jobId === "string" && config.jobId !== ""
        ? config.jobId
        : params.get(idParam) || "";
    const jobTitle =
      typeof config.jobTitle === "string" && config.jobTitle !== ""
        ? config.jobTitle
        : params.get(titleParam) || "";

    return { jobId, jobTitle };
  }

  function applyInquiryCheckboxes() {
    const values = getTargetValues();
    if (values.length === 0) {
      return;
    }

    const forms = document.querySelectorAll(".wpcf7-form");
    forms.forEach(function (form) {
      values.forEach(function (value) {
        form.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
          if (checkbox.value === value) {
            checkbox.checked = true;
          }
        });
      });
    });
  }

  function applyJobHiddenFields() {
    const { jobId, jobTitle } = getJobPrefill();
    if (jobId === "" && jobTitle === "") {
      return;
    }

    document.querySelectorAll(".wpcf7-form").forEach(function (form) {
      if (jobId !== "") {
        const idInput = form.querySelector('input[name="job_id"]');
        if (idInput) {
          idInput.value = jobId;
        }
      }

      if (jobTitle !== "") {
        const titleInput = form.querySelector('input[name="job_title"]');
        if (titleInput) {
          titleInput.value = jobTitle;
        }
      }
    });
  }

  function applyContactPrefill() {
    applyInquiryCheckboxes();
    applyJobHiddenFields();
  }

  function isApplyInquiryChecked(form) {
    if (!config || !form) {
      return false;
    }

    const applyValue = config.applyCheckboxValue || "応募する";
    let isChecked = false;

    form.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
      if (checkbox.value === applyValue && checkbox.checked) {
        isChecked = true;
      }
    });

    return isChecked;
  }

  function getThanksRedirectUrl(form) {
    const baseUrl = config && config.thanksUrl ? config.thanksUrl : "";
    if (baseUrl === "") {
      return "";
    }

    if (!isApplyInquiryChecked(form)) {
      return baseUrl;
    }

    const param = config.param || "job-inquiry";
    const applyKey = config.applyInquiryKey || "apply";
    const separator = baseUrl.indexOf("?") === -1 ? "?" : "&";

    return baseUrl + separator + encodeURIComponent(param) + "=" + encodeURIComponent(applyKey);
  }

  document.addEventListener("wpcf7mailsent", function (event) {
    const form = event.target;
    const redirectUrl = getThanksRedirectUrl(form);

    if (redirectUrl !== "") {
      window.location.href = redirectUrl;
    }
  });

  document.addEventListener("DOMContentLoaded", applyContactPrefill);
  document.addEventListener("wpcf7init", applyContactPrefill);
})();
