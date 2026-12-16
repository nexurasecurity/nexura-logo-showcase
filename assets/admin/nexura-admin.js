/* Nexura Logo Showcase - shortcode generator and live preview. */
jQuery(function ($) {
  var i18n = window.nexura_ls_ajax || {};
  var request = null;

  // Base fields: attribute => [input id, default value]. Attributes equal to their default are left out of the shortcode.
  var baseFields = {
    group: ["nexura_gen_group", ""],
    style: ["nexura_gen_style", null],
    box_shadow: ["nexura_gen_box_shadow", "none"],
    border_type: ["nexura_gen_border_type", "none"],
    layout: ["nexura_gen_layout", null],
    columns: ["nexura_gen_columns", null],
    tablet_columns: ["nexura_gen_tablet_columns", null],
    mobile_columns: ["nexura_gen_mobile_columns", null],
    limit: ["nexura_gen_limit", null],
    orderby: ["nexura_gen_orderby", "menu_order"],
    order: ["nexura_gen_order", "ASC"],
    logo_height: ["nexura_gen_logo_height", "auto"]
  };

  function val(id) {
    var v = $("#" + id).val();
    return v === undefined || v === null ? "" : String(v);
  }

  function cleanAttr(value) {
    // Shortcode attribute values cannot contain quotes or brackets.
    return String(value).replace(/["'\[\]<>]/g, "");
  }

  function collect() {
    var layout = val("nexura_gen_layout") || "grid";
    var data = {};
    var shortcode = [];

    $.each(baseFields, function (attr, def) {
      var v = val(def[0]);
      data[attr] = v;
      if (def[1] === null || v !== def[1]) {
        if (v !== "") {
          shortcode.push(attr + '="' + cleanAttr(v) + '"');
        }
      }
    });

    var borderType = data.border_type;
    data.border_width = val("nexura_gen_border_width") || "1";
    data.border_color = val("nexura_gen_border_color") || "#e3e8ee";
    if (borderType && borderType !== "none") {
      shortcode.push('border_width="' + cleanAttr(data.border_width) + '"');
      shortcode.push('border_color="' + cleanAttr(data.border_color) + '"');
    }

    if (layout !== "grid") {
      data.direction = val("nexura_gen_direction") || "left";
      if (data.direction !== "left") {
        shortcode.push('direction="' + cleanAttr(data.direction) + '"');
      }
    }

    if (layout === "slider") {
      data.arrows = val("nexura_gen_arrows") || "true";
      data.arrow_position = val("nexura_gen_arrow_position") || "outside";
      data.dots = val("nexura_gen_dots") || "true";
      data.autoplay = val("nexura_gen_autoplay") || "true";
      data.autoplay_speed = val("nexura_gen_autoplay_speed") || "3000";
      shortcode.push('arrows="' + cleanAttr(data.arrows) + '"');
      if (data.arrows === "true") {
        shortcode.push('arrow_position="' + cleanAttr(data.arrow_position) + '"');
      }
      shortcode.push('dots="' + cleanAttr(data.dots) + '"');
      shortcode.push('autoplay="' + cleanAttr(data.autoplay) + '"');
      if (data.autoplay === "true") {
        shortcode.push('autoplay_speed="' + cleanAttr(data.autoplay_speed) + '"');
      }
    }

    // Add-on (Pro) fields.
    $("[data-nexura-attr]").each(function () {
      var $f = $(this);
      var row = $f.closest(".nexura-extra-field");
      var layouts = String(row.data("layouts") || "").split(" ").filter(Boolean);
      if (layouts.length && layouts.indexOf(layout) === -1) {
        return;
      }
      var attr = $f.data("nexura-attr");
      var v = String($f.val() === null ? "" : $f.val());
      data[attr] = v;
      if (v !== "" && v !== String($f.data("default"))) {
        shortcode.push(attr + '="' + cleanAttr(v) + '"');
      }
    });

    return {
      data: data,
      shortcode: "[nexura_logo_showcase " + shortcode.join(" ") + "]"
    };
  }

  function currentScreen() {
    var wrapper = $("#nexura_live_preview_wrapper");
    if (wrapper.hasClass("nexura-frame-mobile")) {
      return $("#nexura_phone_screen");
    }
    if (wrapper.hasClass("nexura-frame-tablet")) {
      return $("#nexura_tablet_screen");
    }
    return null;
  }

  function updatePreview() {
    var result = collect();
    $("#nexura_generated_shortcode").val(result.shortcode);

    var container = $("#nexura_live_preview_container");
    container.css("opacity", "0.5");

    if (request && request.abort) {
      request.abort();
    }

    var payload = $.extend({}, result.data, {
      action: "nexura_live_preview",
      nonce: i18n.nonce
    });

    request = $.post(i18n.ajax_url, payload, function (response) {
      container.html(response).css("opacity", "1");
      var screen = currentScreen();
      if (screen) {
        screen.html(response);
      }
      $(document).trigger("nexura_preview_updated");
    }).fail(function (xhr, status) {
      if (status === "abort") {
        return;
      }
      container
        .css("opacity", "1")
        .empty()
        .append($("<p>", { css: { textAlign: "center", color: "#d63638", padding: "20px" }, text: i18n.preview_err || "Preview failed." }));
    });
  }

  function toggleLayoutSettings() {
    var layout = val("nexura_gen_layout");
    $(".nexura-slider-setting").toggle(layout === "slider");
    $(".nexura-direction-setting").toggle(layout !== "grid");
    $(".nexura-extra-field").each(function () {
      var layouts = String($(this).data("layouts") || "").split(" ").filter(Boolean);
      $(this).toggle(!layouts.length || layouts.indexOf(layout) !== -1);
    });
  }

  function toggleBorderSettings() {
    $(".nexura-border-setting").toggle(val("nexura_gen_border_type") !== "none");
  }

  // Range slider labels.
  $('input[type="range"].nexura-gen-input').on("input", function () {
    $("#val_" + $(this).attr("id")).text($(this).val());
  });

  // Debounced preview update on any change.
  var timer;
  $(".nexura-gen-input").on("change input", function () {
    var id = $(this).attr("id");
    if (id === "nexura_gen_layout") {
      toggleLayoutSettings();
    }
    if (id === "nexura_gen_border_type") {
      toggleBorderSettings();
    }
    clearTimeout(timer);
    timer = setTimeout(updatePreview, 300);
  });

  // Accordion (mouse and keyboard).
  function toggleAccordion($header) {
    var target = $("#" + $header.data("target"));
    var open = !$header.hasClass("open");
    $header.toggleClass("open", open).attr("aria-expanded", open ? "true" : "false");
    target.toggleClass("open", open);
    if (open) {
      target.slideDown(200);
    } else {
      target.slideUp(200);
    }
  }
  $(document).on("click", ".nexura-accordion-header", function () {
    toggleAccordion($(this));
  });
  $(document).on("keydown", ".nexura-accordion-header", function (e) {
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      toggleAccordion($(this));
    }
  });

  // Copy to clipboard.
  $("#nexura_copy_shortcode").on("click", function (e) {
    e.preventDefault();
    var btn = $(this);
    var input = document.getElementById("nexura_generated_shortcode");
    var originalHtml = btn.html();
    var done = function () {
      btn.text(i18n.copied || "Copied!");
      setTimeout(function () {
        btn.html(originalHtml);
      }, 2000);
    };
    var fail = function () {
      input.select();
      window.alert(i18n.copy_failed || "Could not copy the shortcode. Please copy it manually.");
    };

    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(input.value).then(done, fail);
      return;
    }
    try {
      input.select();
      input.setSelectionRange(0, 99999);
      if (document.execCommand("copy")) {
        done();
      } else {
        fail();
      }
    } catch (err) {
      fail();
    }
  });

  // Responsive preview.
  $(".nexura-device-btn").on("click", function (e) {
    e.preventDefault();
    $(".nexura-device-btn").removeClass("button-primary active").attr("aria-pressed", "false");
    $(this).addClass("button-primary active").attr("aria-pressed", "true");

    var device = $(this).data("device");
    var container = $("#nexura_live_preview_container");
    var wrapper = $("#nexura_live_preview_wrapper");
    var content = container.html();

    container.removeClass("nexura-device-mobile nexura-device-tablet nexura-device-desktop");
    wrapper.removeClass("nexura-frame-mobile nexura-frame-tablet nexura-frame-desktop");
    $("#nexura_phone_screen, #nexura_tablet_screen").empty();

    if (device === "mobile") {
      container.addClass("nexura-device-mobile").hide();
      wrapper.addClass("nexura-frame-mobile").css("background", "#1a1a2e");
      $("#nexura_phone_screen").html(content).addClass("nexura-device-mobile");
    } else if (device === "tablet") {
      container.addClass("nexura-device-tablet").hide();
      wrapper.addClass("nexura-frame-tablet").css("background", "#1a1a2e");
      $("#nexura_tablet_screen").html(content).addClass("nexura-device-tablet");
    } else {
      container.addClass("nexura-device-desktop").show();
      wrapper.css("background", "#fff");
    }

    setTimeout(function () {
      $(document).trigger("nexura_preview_updated");
    }, 400);
  });

  $("#nexura_refresh_preview").on("click", function (e) {
    e.preventDefault();
    updatePreview();
  });

  // Focus mode.
  $("#nexura_focus_mode").on("click", function (e) {
    e.preventDefault();
    var panel = $("#nexura_preview_panel");
    var btn = $(this);
    var icon = $("<span>", { "class": "dashicons", css: { marginTop: "4px" } });

    if (panel.hasClass("nexura-focus-active")) {
      panel.removeClass("nexura-focus-active").attr("style", "flex: 2; min-width: 400px; transition: all 0.3s ease;");
      $("#nexura_live_preview_wrapper").css("height", "auto");
      btn.empty().append(icon.addClass("dashicons-fullscreen-alt"), document.createTextNode(" " + (i18n.focus_mode || "Focus Mode")));
    } else {
      var top = $("#wpadminbar").outerHeight() || 0;
      panel.addClass("nexura-focus-active").css({
        position: "fixed",
        top: top + "px",
        left: "0",
        right: "0",
        bottom: "0",
        width: "100%",
        height: "calc(100vh - " + top + "px)",
        "z-index": "99999",
        background: "#fff",
        display: "flex",
        "flex-direction": "column"
      });
      $("#nexura_live_preview_wrapper").css("height", "100%");
      btn.empty().append(icon.addClass("dashicons-dismiss"), document.createTextNode(" " + (i18n.exit_focus || "Exit Focus")));
    }

    setTimeout(function () {
      $(document).trigger("nexura_preview_updated");
    }, 350);
  });

  $(document).on("keydown", function (e) {
    if (e.key === "Escape" && $("#nexura_preview_panel").hasClass("nexura-focus-active")) {
      $("#nexura_focus_mode").trigger("click");
    }
  });

  toggleLayoutSettings();
  toggleBorderSettings();
  updatePreview();
});
