  const legallinfoTextWrapper = $(".legallinfo__text-wrapper");
  const legallinfoDescriptionText = $(".legallinfo__description-text");
  legallinfoTextWrapper.height(legallinfoDescriptionText.outerHeight(true));
  
  $(".legallinfo__description-btn").on("click", function () {
    if ($(this).hasClass("active")) {
      legallinfoTextWrapper.removeClass("active");
      legallinfoTextWrapper.height(0);
    } else {
      legallinfoTextWrapper.addClass("active");
      legallinfoTextWrapper.height(legallinfoDescriptionText.outerHeight(true));
    }
    $(this).toggleClass("active");
  });
  