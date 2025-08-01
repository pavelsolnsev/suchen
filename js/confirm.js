  // ENTER CODE FOCUS
  enterCodeFocus();
  function enterCodeFocus() {
  	$('body').on('input paste', '.num-code-input', function (e) {
  		$(e.target).val($(e.target).val().replace(/[^\d]/g, ''));
  
  		const lastLetter = $(e.target).attr('data-last-letter');
  		const inputs = $(e.target).closest('.code-block').find('.num-code-input');
  		const index = inputs.index($(e.target));
  		const val = $(e.target).val();
  		const hasFilledInput = inputs.filter((i, item) => $(item).val() == '').length == 0;
  
  		// Вставка 6 цифр сразу
  		if (val.length == 6 && lastLetter == '') {
  			inputs.each((i, item) => {
  				$(item).val(val[i]);
  				$(item).attr('data-last-letter', val[i]);
  			});
  			inputs.blur();
  		} else {
  			// Попытка ввести ещё один символ
  			if (val.length > 1 && val != '')
  				$(e.target).val(lastLetter);
  			else {
  				// Если все заполнены
  				if (hasFilledInput)
  					inputs.blur();
  				else if (val != '')
  					inputs.eq(index + 1).focus();
  			}
  		}
  		$(e.target).attr('data-last-letter', $(e.target).val());
  	});
  
  	$('body').on('keydown', '.code-block', function (e) {
  		const inputs = $(e.currentTarget).find('.num-code-input');
  		const index = inputs.index($(e.target));
  		if (e.keyCode == 8 && $(e.target).hasClass('num-code-input') && $(e.target).val() == '' && index > 0) {
  			inputs.eq(index - 1).focus();
  			inputs.eq(index - 1).val('');
  		}
  	});
  }
  