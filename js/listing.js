const initListingPage = () => {
  // Tile and list btn on the Listing Page
  try {
    $(".types-block__item-link_tile").click((e) => {
      $(".cards-inner").removeClass("cards-inner_row");
      $(".types-block__item-link").removeClass("active");
      $(".types-block__item-link_tile").addClass("active");
    });
    $(".types-block__item-link_list").click((e) => {
      $(".cards-inner").addClass("cards-inner_row");
      $(".types-block__item-link").removeClass("active");
      $(".types-block__item-link_list").addClass("active");
    });
  } catch (ex) {
    console.error(ex);
  }
};
initListingPage();