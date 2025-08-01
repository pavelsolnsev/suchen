/* Swiper Vacancies */
const swiperVacancies = new Swiper(".career-page__vacancies-slider", {
  spaceBetween: 24,
  freeMode: true,
  slidesPerView: 1.2,
  navigation: {
    prevEl: ".career-page__vacancies-prev",
    nextEl: ".career-page__vacancies-next",
  },
  mousewheel: {
    sensitivity: 1,
    eventsTarget: ".career-page__vacancies-slider",
  },
  breakpoints: {
    576: {
      slidesPerView: 2,
    },
    992: {
      slidesPerView: 3,
    },
    1300: {
      slidesPerView: 4,
    },
  },
});