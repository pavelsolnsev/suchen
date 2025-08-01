const initCollapseBootstrap = () => {
  /* Collapse elements */
  const collapseElements = document.querySelectorAll(".js-collapse-element");
  const collapseEl = (...el) => {
    try {
      if (!el || el.length === 0) return;

      for (let item of el) {
        if (!item) continue;

        const collapse = new bootstrap.Collapse(item, {
          toggle: false,
        });

        if (!collapse) continue;

        $(document).mouseup(function (e) {
          collapse.hide();
        });
      }
    } catch (ex) {
      console.error(ex);
    }
  };

  collapseElements.forEach((item) => {
    collapseEl(item);
  });
};
initCollapseBootstrap();