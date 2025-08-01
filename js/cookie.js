  
  const cookieInfo = () => {
      const cookieShowSettings = $('.js-cookie-show-settings')
  
      if (cookieShowSettings.length) {
          cookieShowSettings.on('click', function (e) {
              e.preventDefault()
              $('.cookie__text').hide()
              $('.cookie__settings').show()
          })
      }
  }
  jQuery(document).ready(function ($) {
      cookieInfo()
  })
  
  $('.modal-swiper__thumbs-list li').on('click', function () {
      $('.modal-swiper__thumbs-list li').removeClass('active')
      $(this).toggleClass('active')
  })