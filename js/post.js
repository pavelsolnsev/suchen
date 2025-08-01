  /* Ad Gallery */
  const swiperSimilarHome = new Swiper(".similar-wrapper", {
    breakpoints: {
      0: {
        slidesPerView: 1.4,
      },
      350: {
        slidesPerView: 2.2,
      },
      576: {
        slidesPerView: 3.2,
      },
      768: {
        slidesPerView: 4.2,
        spaceBetween: 20,
        navigation: {
          prevEl: ".gallery-prev",
          nextEl: ".gallery-next",
        },
      },
    },
    spaceBetween: 10,
    freeMode: true,
    mousewheel: {
      sensitivity: 1,
      eventsTarget: ".gallery-home-wrapper",
    },
  });
  
  /* Ad Gallery */
  var swiper2 = new Swiper(".post-gallery", {
    freeMode: true,
    loop: true,
    navigation: {
      prevEl: ".post-gallery-prev",
      nextEl: ".post-gallery-next",
    }
  });
  
  
  const initCollapseText = () => {
    $(".post-desk__more-link[aria-expanded='false']").click(function () {
      let dataOpen = $(this).find("span").data("open");
      let dataClose = $(this).find("span").data("close");
      if ($(this).attr("aria-expanded") == "false") {
        $(this).find("span").text(dataOpen);
      } else {
        $(this).find("span").text(dataClose);
      }
    });
  };
  initCollapseText();