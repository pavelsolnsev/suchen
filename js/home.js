  /* Swiper Cats */
  const swiperCats = new Swiper(".cat-items", {
    breakpoints: {
      0: {
        slidesPerView: 3.2,
        spaceBetween: 10,
      },
      350: {
        slidesPerView: 3.5,
        spaceBetween: 20,
      },
      480: {
        slidesPerView: 4.5,
        spaceBetween: 20,
      },
      768: {
        slidesPerView: 5.2,
        spaceBetween: 20,
      },
      992: {
        slidesPerView: 6,
        spaceBetween: 20,
      },
    },
    spaceBetween: 20,
    freeMode: true,
    mousewheel: {
      sensitivity: 1,
      eventsTarget: ".cat-items",
    },
  });
  
  /* Swiper Gallery */
  const swiperGalleryHome = new Swiper(".gallery-home-wrapper", {
    spaceBetween: 10,
    freeMode: true,
    mousewheel: {
      sensitivity: 1,
      eventsTarget: ".gallery-home-wrapper",
    },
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
        slidesPerView: 4.1,
        spaceBetween: 20,
        navigation: {
          prevEl: ".gallery-prev",
          nextEl: ".gallery-next",
        },
      },
      992: {
        spaceBetween: 20,
        slidesPerView: 5.2,
        navigation: {
          prevEl: ".gallery-prev",
          nextEl: ".gallery-next",
        },
      },
    },
  });