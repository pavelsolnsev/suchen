  $(document).ready(function () {
      // Добавляет обработчик клика на кнопку с классом "terms__wrapper--burgerr"
      $(".terms__wrapper--burger").click(function () {
          // Отображает модальное окно\cons
          $("#modal-window").addClass("terms__modal--active");
          // Добавляет свойство overflow: hidden к элементу body
          $("body").css("overflow", "hidden");
      });
  
      // Добавляет обработчик клика на кнопку с классом "modal-window-close"
      $(".modal-window__close").click(function () {
          // Скрывает модальное окно
          $("#modal-window").removeClass("terms__modal--active");
          // Удаляет свойство overflow: hidden из элемента body
          $("body").css("overflow", "auto");
      });
  });
  
  
  $(document).ready(function () {
      // Добавляет обработчик события клика на элементы с классом `terms__accordion--button`
      $('.terms__accordion--button').click(function () {
          // Проверяет, есть ли у элемента атрибут `href`
          if ($(this).attr('href')) {
              // Если атрибут `href` есть, то переходит на страницу, указанную в нём
              window.location = $(this).attr('href');
              // Предотвращает действие по умолчанию (открытие или закрытие списка)
              return false;
          }
      });
  });
  
  $('.accordion-header').click(function () {
      $('.accordion-header').not(this).removeClass('active');
      $(this).toggleClass('active');
  });