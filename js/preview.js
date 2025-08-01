  $.fn.HvrSlider = function () {
  	return this.each(function () {
  		let el = $(this);
  		if (el.find('img').length > 1) {
  			let hvr = $('<div>', {
  				class: 'card-item__hvr',
  				append: [
  					$('<div>', {
  						class: 'card-item__hvr-images',
  						append: $('<div>', {
  							class: 'card-item__hvr-sectors',
  						}),
  					}),
  					$('<div>', {
  						class: 'card-item__hvr-dots',
  					}),
  				],
  				insertAfter: el,
  				prepend: el,
  			});
  			let hvrImages = $('.card-item__hvr-images', hvr);
  			let hvrImage = $('img', hvr);
  			let hvrSectors = $('.card-item__hvr-sectors', hvr);
  			let hvrDots = $('.card-item__hvr-dots', hvr);
  			el.prependTo(hvrImages);
  			hvrImage.each(function () {
  				hvrSectors.prepend('<div class="card-item__hvr-sector"></div>');
  				hvrDots.append('<div class="card-item__hvr-dot"></div>');
  			});
  			$('.card-item__hvr-dot:first', hvrDots).addClass('card-item__hvr-dot--active');
  			let setActiveEl = function (el) {
  				hvrImage.hide().eq(el.index()).show();
  				$('.card-item__hvr-dot', hvrDots).removeClass('card-item__hvr-dot--active').eq(el.index()).addClass('card-item__hvr-dot--active');
  			};
  			$('.card-item__hvr-sector', hvrSectors).hover(function () {
  				setActiveEl($(this));
  			});
  			hvrSectors.on('touchmove', function (e) {
  				let position = e.originalEvent.changedTouches[0];
  				let target = document.elementFromPoint(position.clientX, position.clientY);
  				if ($(target).is('.card-item__hvr-sector')) {
  					setActiveEl($(target));
  				}
  			});
  		}
  	});
  };
  $('.card-item__images').HvrSlider();
  