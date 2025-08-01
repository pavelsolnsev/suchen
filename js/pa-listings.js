  const cardBtnToggle = () => {
      const cardButtonsOpen = $('.js-card-item-buttons-open')
      cardButtonsOpen.on('click', function() {
          $(this).closest('.card-item').addClass('show-btn')
      })
  
      const cardButtonsClose = $('.js-card-item-buttons-close')
      cardButtonsClose.on('click', function() {
          $(this).closest('.card-item').removeClass('show-btn')
      })
  
  }
  
  const toggleSelectCard = () => {
      const checkAllCard = document.getElementById('pa-listings-check_all_card');
      const checkCards = document.querySelectorAll('.pa-listings .card-item-checkbox')
  
      if (checkAllCard) {
          checkAllCard.addEventListener('change', function () {
              if (this.checked) {
                  checkCards.forEach(cardCheck => {
                      cardCheck.checked = true;
                  })
              } else {
                  checkCards.forEach(cardCheck => {
                      cardCheck.checked = false;
                  })
              }
          })
      }
  }
  
  jQuery(document).ready(function ($) {
      cardBtnToggle()
      toggleSelectCard()
  })
  // Filter-listings hide when clicked out of filter
  jQuery(document).ready(function ($) {
      if ($('#collapseFilter').length > 0) {
          const filterListingsFilterCollapse = new bootstrap.Collapse('#collapseFilter', {
              toggle: false
          })
  
          const filterListingsElement = document.getElementById('filter-listings');
  
          document.addEventListener('click', function (event) {
              // Проверяем, был ли клик сделан внутри открытого элемента
              if (!filterListingsElement.contains(event.target)) {
                  // Если нет, то закрываем элемент
                  filterListingsFilterCollapse.hide()
              }
          });
      }
  })