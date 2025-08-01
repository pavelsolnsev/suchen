$(".notifications__backdrop, .block__header-rightside-btn").on("click", function () {
  $(".notifications").removeClass("show");
  $("body").removeClass("notifications-active");
});

$(".header-user-notice__mess").on("click", function () {
  $(".notifications").addClass("show");
  $("body").addClass("notifications-active");
});
