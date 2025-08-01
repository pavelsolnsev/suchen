$(function () {
     // $('.form-listing').submit(function (e) {
     //      e.preventDefault();
     //      let formData = new FormData(this);
     //      for (let [name, value] of formData) {
     //           alert(`${name} = ${value}`); // key1=value1, потом key2=value2
     //      }
     //      fetch('/sdfsdf', formData);
     // });

     //SLIDE
     let index = 0;
     $('body').on('change', '.add-drop-types .add-types input', function (e) {
          var index = $('.add-type').index($(e.target).closest('.add-type'));
          $('.add-category, .add-situation').addClass('d-none');
          $('.add-category').eq(index).removeClass('d-none');
          $('.add-situation').eq(index).removeClass('d-none');
          $('.add-categories').slideDown(400);
     });

     $('body').on('change', '.add-drop-types .add-categories input', function (e) {
          $('.add-situation').addClass('d-none');
          var index = $('.add-drop-types .add-types input').index($(e.target).closest('.add-type input'));
          $('.add-situation').eq(index).removeClass('d-none');
          $('.add-situations').slideDown(400);
     });

     $('body').on('click', '.page-create-item', function () {
          var $itemContainer = $(this).closest('.item-container');
          $itemContainer.find('.page-create-item').removeClass('active');
          $(this).toggleClass('active');
     });

     $('.daterange-single').daterangepicker({
          singleDatePicker: true,
          timePicker: true,
          opens: 'left',
          drops: "down",
          locale: {
               format: "DD.MM.YY, MM.HH",
               separator: "",
               cancelLabel: "<i class='fa-solid fa-xmark mr-1'></i><span>Отмена</span>",
               applyLabel: "Применить",
               weekLabel: "W",
               daysOfWeek: [
                    "Вс",
                    "Пн",
                    "Вт",
                    "Ср",
                    "Чт",
                    "Пт",
                    "Сб"
               ],
               monthNames: [
                    "Январь",
                    "Февраль",
                    "Март",
                    "Апрель",
                    "Май",
                    "Июнь",
                    "Июль",
                    "Август",
                    "Сентябрь",
                    "Октябрь",
                    "Ноябрь",
                    "Декабрь"
               ],
          }
     }, function (start, end, label) {
          //$(this.element).attr('disabled', false);
          console.log(start)
          console.log(end)
          console.log(label)
     });

     $('#EventDate').on('showCalendar.daterangepicker', function (ev, picker) {
          $('.drp-calendar').find('.hourselect, .minuteselect').select2();
      });
      $('#EventDate').on('timeChanged.daterangepicker', function (ev, picker) {
          $('.drp-calendar').find('.hourselect, .minuteselect').select2();
      });
      
     function initAnimate() {
          const animItems = document.querySelectorAll('.anim-items');
          if (animItems.length > 0) {
               window.addEventListener('scroll', animOnScroll);

               function animOnScroll() {
                    animItems.forEach((animItem, index) => {
                         const animItemHeight = animItem.offsetHeight;
                         const animItemOffset = offset(animItem).top;
                         const animStart = 400; // Отступ от верха экрана, при котором появляется класс "active"

                         const isVisible = (window.pageYOffset > animItemOffset - animStart) && (window.pageYOffset < animItemOffset + animItemHeight);

                         if (isVisible) {
                              // Проверяем, есть ли предыдущий активный элемент перед текущим
                              const prevActiveIndex = index - 1;
                              const prevActiveItem = animItems[prevActiveIndex];

                              if (prevActiveItem && prevActiveItem.classList.contains('active')) {
                                   prevActiveItem.classList.remove('active'); // Удаляем класс "active" у предыдущего активного элемента
                              }

                              animItem.classList.add('active'); // Добавляем класс "active" текущему элементу
                         } else {
                              animItem.classList.remove('active');
                         }
                    });
               }

               function offset(el) {
                    const rect = el.getBoundingClientRect();
                    const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    return {
                         top: rect.top + scrollTop,
                         left: rect.left + scrollLeft
                    };
               }

               setTimeout(() => {
                    animOnScroll();
               }, 400);
          }
     }

     initAnimate();

     $('body').on('click', '.create-modal .promotion__button', function (event) {
          event.preventDefault();
          let checkbox = $(this).closest('.create-promotion__item').find('.form-check-input');
          checkbox.eq(0).prop('checked', true);
          $(this).addClass('btn-hide');
     });

     $('body').on('change', '.create-promotion__item .form-check-input', function () {
          let button = $(this).closest('.create-promotion__item').find('.promotion__button');
          if ($(this).is(':checked')) {
               button.addClass('btn-hide');
          } else {
               button.removeClass('btn-hide');
          }
     });
});

