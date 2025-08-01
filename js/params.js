const urlParams = new URLSearchParams(window.location.search);
const myParam = urlParams.get("template");

if (myParam === "1") {
  $(".chat-info").addClass("show");
} else if (myParam === "2") {
  $(".messages-container").addClass("show");
  $(".messages-header__block").removeClass("bordered");
  $(".messanger").removeClass("bg");
  $(".messanger__empty").addClass("show");
  //calculateHeight();
} else {
  $(".messages-container").addClass("show");
  $(".messanger-header").addClass("show");
  $(".messanger__chat").addClass("show");
  //calculateHeight();
}

if (myParam === "1") {
  $(".notifications .block__empty").addClass("show");
  $(".notifications .block__header").addClass("with-empty");
} else {
  $(".notifications .block__footer").addClass("show");
  $(".notifications .notifications__messages").addClass("show");
}


const adsParam = new URLSearchParams(window.location.search).get("template");

if (adsParam === "active") {
  $(".user-ads__type").attr("href", "/ads.php");
  $(".user-ads__type").removeClass("active");
  $(".user-ads__title h2").text("Активные объявления");
  $(".user-ads__type .dashed-border").text("Архивные объявления");
} else {
  $(".user-ads__type").attr("href", "/ads.php?template=active");
  $(".user-ads__type").addClass("active");
  $(".user-ads__title h2").text("Архивные объявления");
  $(".user-ads__type .dashed-border").text("Активные объявления");
}
