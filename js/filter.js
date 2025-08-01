const initFilter = () => {
  // Background filter
  const filterWrapper = $(".filter-wrapper");
  // filterWrapper.find('.filter-content').css({ 'top': filterWrapper.height() + 'px' });
  filterWrapper
    .find(".filter-btn")
    .click((e) => filterWrapper.toggleClass("active"));
  filterWrapper
    .find(".filter-backdrop")
    .click((e) => filterWrapper.removeClass("active"));
};

$(window).resize(function () {
  initFilter();
});

$(document).ready(function () {
  $(window).resize();
});

const initMobileFilter = () => {
  $(".select-link").click(function () {
    let elem = $(this).text();
    $(this).closest(".select-wrapper").find(".select-text").text(elem).addClass('active');
    $(this).closest(".select-wrapper").find(".form-reg__dropdown").removeClass('show');
    $(this).closest(".select-wrapper").find(".form-reg__select").attr("aria-expanded", "false");
  });
};
initMobileFilter();

