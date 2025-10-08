jQuery(document).ready(function ($) {
  let btn = $("#scrollTopBtn");

  // Exit if button not found (rare edge case)
  if (btn.length === 0) {
    return;
  }

  // Show button after scrolling 300px
  $(window).on("scroll", function () {
    if ($(this).scrollTop() > 300) {
      btn.fadeIn();
    } else {
      btn.fadeOut();
    }
  });

  btn.on("click", function () {
    $("html, body").animate({ scrollTop: 0 }, 1000, "linear", "easeInOutQuad");
  });
});
