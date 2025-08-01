
$(function () {
  // SEARCH
  function searchAutocomplete(searchList, val) {
      const url = $("#search-autocomplete").data("url-search-autocomplete");
      searchList.removeClass("d-none");
      $.ajax({
          url: url,
          type: "POST",
          data: { searchText: val },
          success: function (data) {
              console.log(data);
              let types = "";
              let suffix = `?q=${val}`;
              data.types.forEach((type) => {
                  let categories = "";
                  type.categories.forEach((category) => {
                      categories += `
  				<a class="search-list-item d-flex align-items-center" href="/search/${type.url}/${category.url}${suffix}">
  					<div class="h6 mr-2"><i class="fa-light fa-car-side"></i></div>
  					<div class="text-3">${val}</div>
  					<span class="text-3 mx-2">/</span>
  					<span class="text-3 ">${category.name}</span>
  					<div class="ml-auto text-5"><i class="fa-solid fa-chevron-right"></i></div>
  				</a>
  								 `;
                  });
                  types += `
  			<div>
  				<div class="search-list-title font-weight-600 text-3 mb-2">${type.name}</div>
  				<div>${categories}</div>
  			</div>
  			 `;
              });
  
              types = `
  			<div class="search-list-visible">
  				${types}
  			</div>
  		`;
  
              if (data.types.length > 0)
                  types += `<a class="search-list-all d-flex align-items-center text-3 px-4" href="/search/all${suffix}">Alle Suchergebnisse</a>`;
              else
                  types = `<a class="search-list-all d-flex align-items-center text-3 px-4" href="#">Результатов не найдено</a>`;
  
              searchList.empty();
              searchList.append(types);
              selectLinks(searchList);
          },
          error: function (error) {
              iziToast.error({ title: "Error", message: error });
          },
      });
  }
  
  const searchInput = $("[data-search-list]");
  const searchList = $(searchInput.data("search-list"));
  searchInput.on("focus", (e) => {
      const val = $(e.currentTarget).val();
      if (val != "") {
          searchAutocomplete(searchList, val);
      }
  });
  searchInput.on("input", (e) => {
      const val = $(e.currentTarget).val();
      if (typeof val != "undefined" && val && val.length > 2) {
          searchAutocomplete(searchList, val);
      } else {
          searchList.addClass("d-none");
      }
  });
  $(document).click((e) => {
      if (
          $(e.target).closest(searchInput.attr("data-search-list")).length == 0 &&
          !$(e.target).is(searchInput)
      )
          searchList.addClass("d-none");
  });
  
  const searchListWrapper = document.querySelector(".search-list-wrapper");
  const searchFormFieldsInner = document.querySelector(".search-form-fields-inner");
  if (searchListWrapper) {
      if (!searchListWrapper.classList.contains("d-none")) {
          searchFormFieldsInner.classList.add("active");
      } else {
          searchFormFieldsInner.classList.remove("active");
      }
  }
  
  
  /* Scroll */
  function scroll() {
      const startSearch = 200; // Отстут от верха страницы на котором начинается показ поиска
      const pathSearch = 100; // Количество пкселей, проскроленное пользователем до полного отображения скрола
      const heightSearch = 74; // Высота поисковой строки после добавления класса
  
      const startBtnAdd = 80; // Отстут от верха страницы на котором начинается кнопки "добавить объявление"
      const pathBtnAdd = 100; // Количество пкселей, проскроленное пользователем до полного скрытия кнопки "добавить объявление"
      floatingHeader(startSearch, pathSearch, heightSearch);
      btnAdd(startBtnAdd, pathBtnAdd);
  }
  
  scroll();
  $(window).scroll(scroll);
  
  /* Floating header */
  function floatingHeader(start, path, searchHeight) {
      const offset = window.pageYOffset; // Отстут от верха страницы
      const $header = $(".header");
      const $search = $(".form-wrapper");
      if (offset > start) {
          $header.css("margin-bottom", $search.height() + "px");
          $search.addClass("header-fixed");
          if (offset > start && offset <= start + path)
              $search.css(
                  "top",
                  "-" + ((path - (offset - start)) / path) * searchHeight + "px"
              );
          else $search.css("top", "0");
      } else {
          $search.removeClass("header-fixed");
          $header.css("margin-bottom", "0");
      }
  }
  
  /* Add ad btn */
  function btnAdd(start, path) {
      if ($(window).width() < 768) {
          const $btn = $(".btn-list_m");
          const height = $btn.height() + 5;
          const offset = window.pageYOffset; // Отстут от верха страницы
          const offsetBottom = 20; // Отстут от низа страницы до кнопки
  
          if (offset > start) {
              if (offset > start && offset <= start + path)
                  $btn.css(
                      "bottom",
                      offsetBottom -
                      ((offset - start) / path) * (height + offsetBottom) +
                      "px"
                  );
              else $btn.css("bottom", "-" + height + "px");
          } else {
              $btn.css("bottom", offsetBottom + "px");
          }
      }
  }
  
  // TYPES
  let currentElem;
  if (window.innerWidth > 1024) {
      $("body").on("mouseover", (e) => {
          const isHeadElem = $(e.target).closest(".types-head-elem").length > 0;
          const isTypes = $(e.target).closest(".types2").length > 0;
          const isHead = $(e.target).closest(".types-head2").length > 0;
          const isBody = $(e.target).closest(".types-body").length > 0;
          if (isHead && isHeadElem) {
              if (!$(e.target).closest(".types-head-elem").is(currentElem))
                  $(".types-body .nav, .types-head2 li").removeClass("active");
              $($(e.target).closest("li").attr("data-target")).addClass("active");
              $(e.target).closest("li").addClass("active");
              $(".types-body .nav a").addClass("transition");
          } else if (!isHeadElem && !isBody) {
              $(".types-body .nav, .types-head2 li").removeClass("active");
              $(".types-body .nav a").removeClass("transition");
          }
          currentElem = $(e.target).closest(".types-head-elem");
      });
  }
  
  $("body").on("click", function (e) {
      if (window.innerWidth <= 1024) {
          if (!$(e.target).closest(".types-head-elem, .types-body-elem").length) {
              $(".types-head-elem, .types-body-elem").removeClass("active");
          }
      }
  });
  $("body")
      .on("click", ".types-head-elem > div", function (e) {
          e.preventDefault();
          if (window.innerWidth <= 1024) {
              var $thisElem = $(this).closest(".types-head-elem");
              var $targetElem = $($thisElem.data("target"));
              $thisElem.toggleClass("active").siblings().removeClass("active");
              $targetElem.toggleClass("active").siblings().removeClass("active");
          }
      })
  
  const initTypeRange = () => {
      // Input type rangeD
      function setLocRangeValue(input) {
          var value =
              ((input.val() - input.attr("min")) /
                  (input.attr("max") - input.attr("min"))) *
              100;
          input.css(
              "background",
              "linear-gradient(to right, #02AF8C 0%, #02AF8C " +
              value +
              "%, rgba(1, 33, 105, 0.1) " +
              value +
              "%, rgba(1, 33, 105, 0.1) 100%)"
          );
      }
      $("body").on("input", 'input[type="range"]', (e) =>
          setLocRangeValue($(e.target))
      );
      setLocRangeValue($('input[type="range"]'));
  };
  initTypeRange();
  
  
  $("body").on('click', function (event) {
      var mapParams = $('#map-params');
      var targetElement = event.target;
  
      if (mapParams.is(targetElement) || mapParams.has(targetElement).length) {
          mapParams.addClass('show');
      } else {
          mapParams.removeClass('show');
      }
  });
    /* On the top btn */
    $(window).scroll(function () {
      if ($(this).scrollTop() > 200) {
        $("#go-top").fadeIn(200);
      } else {
        $("#go-top").fadeOut(200);
      }
    });
    $("#go-top").click(function () {
      $("html, body").animate(
        {
          scrollTop: 0,
        },
        700
      );
      return false;
    });
  // active, hover
  const isTuchDevice = ('ontouchstart' in document.documentElement);
  if (isTuchDevice) {
  	$('body').on("touchstart", e => {
  		const hovering = $(e.target).closest('.hovering');
  		const head = $(e.target).closest('.hovering-head');
  
  		// calculateHoveringBlockPosition(hovering)
  		if (hovering.length == 0) {
  			$('.hovering').removeClass('js-hover');
  		} else if (head.length > 0) {
  			$('.hovering').not(hovering).removeClass('js-hover');
  			hovering.toggleClass('js-hover');
  		}
  	});
  } else {
  	$('body')
  		.on("mouseenter", ".hovering", function () {
  			// calculateHoveringBlockPosition($(this))
  			$(this).addClass('js-hover');
  		})
  		.on("mouseleave", ".hovering", function () {
  			$(this).removeClass('js-hover');
  		})
  		.on("click", ".hovering:not(.page-create-item)", function (e) {
  			if ($(e.target).closest('.hovering-block').length) {
  				return;
  			}
  			$('.hovering').not(e.currentTarget).removeClass('js-hover');
  			$(e.currentTarget).toggleClass('js-hover');
  		})
  }
  
  // Позиционирование всплывающих подсказок
  const hoveringEl = $('.hovering')
  if (hoveringEl.length) {
  	hoveringEl.each(function () {
  		if ($(this).hasClass('user-menu')) return
  
  		calculateHoveringBlockPosition($(this))
  	})
  }
  // end - Позиционирование всплывающих подсказок
  function calculateHoveringBlockPosition(hParent) {
  	const windowWidth = $(window).width()
  	const hParentLeft = hParent.offset().left
  	const hBlock = hParent.find('.hovering-block')
  	const decore = $('<div class="decore"></div>')
  	decore.appendTo(hBlock);
  
  	if (hBlock.length) {
  		const hoveringBlockWidth = hBlock.outerWidth()
  
  		if (((hoveringBlockWidth + hParentLeft) > windowWidth)) {
  			let delta = (hoveringBlockWidth + hParentLeft) - windowWidth
  			delta = delta + 10
  			hBlock.css({
  				"left": "-" + delta + "px"
  			})
  			decore.css({
  				"left": delta + "px"
  			})
  		} else if (hParentLeft < (hoveringBlockWidth / 2)) {
  			let delta = hParentLeft - 10
  			hBlock.css({
  				"left": "-" + delta + "px"
  			})
  			decore.css({
  				"left": delta + "px"
  			})
  		} else {
  			hBlock.css({
  				"transform": "translateX(-50%)"
  			})
  			decore.css({
  				"left": "50%"
  			})
  		}
  	}
  }
  
  // COUNTER SYMBOLS
  $(".char-count-input").on("input", (e) => {
  	let dataMax = $(this).find('.char-count-max').data("max");
  	let dataCurrentOne = $(this).find(".char-count-current").data("currentone");
  	let dataCurrentTwo = $(this).find(".char-count-current").data("currenttwo");
  	$(this).find('.char-count-max').text(dataMax)
  	let maxLen = $(e.currentTarget).attr("maxlength");
  	let modulo = (maxLen - $(e.currentTarget).val().length) % 10;
  	let charEnding = "ов";
  	if (modulo > 1 && modulo < 5) {
  		charEnding = "a";
  	} else if (modulo == 1) charEnding = "";
  	$(e.currentTarget)
  		.siblings(".char-count")
  		.find(".char-count-current")
  		.text(dataCurrentOne + ' ' + (maxLen - $(e.currentTarget).val().length) + ' ' + dataCurrentTwo);
  });
  
  const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
  const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
  
  // Filter-listings hide when clicked out of filter
  jQuery(document).ready(function ($) {
      const textOpenerToggleEls = $('.js-text-opener-toggle')
  
      if (textOpenerToggleEls.length) {
  
          textOpenerToggleEls.each(function() {
              const textOpenerTarget = $(this).data('target')
  
              $(this).on('click', function(event) {
                  event.preventDefault()
                  const openText = $(this).data('open-text')
                  const closeText = $(this).data('close-text')
                  $(this).toggleClass('is-expanded')
                  $(this).find('span').text($(textOpenerTarget).hasClass('is-expanded') ? openText : closeText);
  
  
                  const curHeight = $(textOpenerTarget).height()
                  $(textOpenerTarget).toggleClass('is-expanded')
                  const autoHeight = $(textOpenerTarget).css('height', 'auto').height();
                  $(textOpenerTarget).height(curHeight).animate({height: autoHeight}, 300, 'swing');
              })
          })
      }
  })
  jQuery(document).ready(function ($) {
      const photoTableToggleEl = $('#js-photo-table-toggle')
      const photoTableBody = $('.photo-table__body')
      const photoTableItems = $('.photo-table__body .photo-table__item')
  
      if(photoTableItems.length <= 1) {
          photoTableToggleEl.hide()
      }
  
      if (photoTableToggleEl.length) {
          const photoTableTarget = photoTableToggleEl.data('target')
          const closeHeight = $(photoTableTarget).find('.photo-table__item:first').outerHeight()
          $(photoTableTarget).height(closeHeight)
  
          let openHeight = document.querySelector(photoTableTarget).scrollHeight;
  
          if(photoTableItems.length > 8) {
              openHeight = 0
              for (let i = 0; i < 8 ; i++) {
                  openHeight = openHeight + $(photoTableItems[i]).outerHeight(true)
              }
          }
  
          photoTableToggleEl.on('click', function (event) {
              event.preventDefault()
              const openText = photoTableToggleEl.data('open-text')
              const closeText = photoTableToggleEl.data('close-text')
              photoTableToggleEl.toggleClass('is-expanded')
              photoTableToggleEl.find('span').text($(photoTableTarget).hasClass('is-expanded') ? openText : closeText);
  
  
              if ($(photoTableTarget).hasClass('is-expanded')) {
                  photoTableBody.animate({
                      scrollTop: 0
                  }, 200, 'swing');
                  photoTableBody.removeClass('scroll-bar');
                  $(photoTableTarget).animate({height: closeHeight}, 300, 'swing');
              } else {
                  photoTableBody.addClass('scroll-bar')
                  $(photoTableTarget).animate({height: openHeight}, 300, 'swing');
              }
              $(photoTableTarget).toggleClass('is-expanded')
          })
      }
  })
  // initCloseIcon();
  // initNoticeToggle();
  // initNoticeClose();
  // initSwitchLocation();
});

// const initSwitchLocation = () => {
//   // Disabled location window
//   try {
//     const btn = document.querySelector("#SwitchLocation");

//     btn.addEventListener("click", ({ target }) => {
//       if (target.classList.contains("disabled")) {
//         $(".location-block__controller").attr("data-bs-toggle", "modal");
//         $(".location-block__controller").removeClass("disabled");
//       } else {
//         $(".location-block__controller").removeAttr("data-bs-toggle");
//         $(".location-block__controller").addClass("disabled");
//       }

//       target.classList.toggle("disabled");
//     });
//   } catch (ex) {
//     console.error(ex);
//   }
// };



// $("#input_range").change((e) => {
//     const value = Number($(e.currentTarget).val());
//     const target = $("#input_radius");
//     value < 1000
//         ? target.val(value + "м")
//         : target.val(Math.round(value / 1000) + "км");
// });





