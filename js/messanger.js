const chatsList = $(".chats-list");
const messages = $(".messages");
const messagesMainHeader = $(".messages-main__header");

root.style.setProperty("--messages-form-height", "106px");
window.addEventListener("resize", function () {
  root.style.setProperty(
    "--messages-form-height",
    $(".messanger-form").outerHeight(true) + "px"
  );
});

window.addEventListener("resize", function () {
  toggleMessagesMainHeaderShowing();
  //calculateHeight();
  // showChatsList();
  // If we want to hide when display is resized
  // $(".messages-modal").removeClass("show");
});

function toggleMessagesMainHeaderShowing() {
  if (chatsList.hasClass("mobile") && window.innerWidth < 768) {
    messagesMainHeader.addClass("hide");
  } else {
    messagesMainHeader.removeClass("hide");
  }
}

$(".chats-item__link").on("click", function (e) {
  e.preventDefault();
  toggleMessagesMainHeaderShowing();
  messages.addClass('mobile')
  //calculateHeight();
});

$("#back-from-messages").on("click", function (e) {
  e.preventDefault();
  toggleMessagesMainHeaderShowing();
  messages.removeClass('mobile')
  //calculateHeight();
});

$(".rating-form__textarea-input").bind("input", function () {
  console.log($(this).val());
  if ($(this).val()) {
    $(".message-length").addClass("hide");
    $(".length-info")
      .addClass("show")
      .text(`Осталось ${100 - $(this).val().length} символов`);
  } else {
    $(".message-length").removeClass("hide");
    $(".length-info").removeClass("show");
  }
});

$("#send-rating-btn").on("click", function (e) {
  e.preventDefault();
  $(".rating-form").addClass("sended");
  $(".length-info").removeClass("show");
  $(".rating-form__text").text($(".rating-form__textarea-input").val());
  $(".rating-form__title").text("Оценка отправлена!");
  $(".rating-form .rating input").prop("disabled", true).removeAttr("id");
});

$("#scroll-chats-list").on("click", function () {
  chatsList.animate(
    {
      scrollTop: 0,
    },
    1000
  );
});

$(".rating input[type=radio]").on("click", function () {
  $(".rating input[type=radio]").attr("checked", false);
  $(this).attr("checked", true);
});

$(".messanger-form__btn-send").on("click", function (e) {
  e.preventDefault();
  $(".messages-modal").addClass("show");
});

$("#close-messages-icon, #close-messages-backdrop, #close-messages-btn").on(
  "click",
  function (e) {
    e.preventDefault();
    $(".messages-modal").removeClass("show");
  }
);
