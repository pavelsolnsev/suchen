const initSwitchers = () => {
  // Switchers
  try {
    $(".site-switcher-list__item-link").click(function () {
      let switcherText = $(this).text();
      $(this)
        .closest(".switcher-wrapper")
        .find(".dashed-text")
        .text(switcherText);
      let switcherImg = $(this).find("img").attr("src");
      if (switcherImg)
        $(this)
          .closest(".switcher-wrapper")
          .find(".language-switcher-icon")
          .attr("src", switcherImg);
    });
  } catch (ex) {
    console.error(ex);
  }
};
initSwitchers();