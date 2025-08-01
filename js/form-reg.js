  const body = document.querySelector('body');
  
  function togglePasswordVisibility(event) {
      if (event.target.classList.contains('btnView')) {
          let btn = event.target;
          let inputPsw = document.querySelectorAll('.inputPsw');
          inputPsw.forEach(input => {
              let inputType = input.getAttribute('type');
              input.setAttribute('type', inputType === 'password' ? 'text' : 'password');
          });
          btn.classList.toggle('icon-eye-slash');
          btn.classList.toggle('icon-eye');
      }
  }
  
  body.addEventListener('click', togglePasswordVisibility);
  body.addEventListener('touchstart', togglePasswordVisibility);
  
  
  const inputIconClose = document.querySelectorAll('.input-js');
  
  inputIconClose.forEach(inputElement => {
      if (inputElement.value.length > 0 && inputElement.value !== '') {
          inputElement.closest('.input-js-wrap').classList.add('active');
      }
  });
  
  body.addEventListener('input', (e) => {
      const target = e.target;
      if (target.classList.contains('input-js')) {
          if (target.value.length > 0 && target.value !== '') {
              target.closest('.input-js-wrap').classList.add('active')
          } else {
              target.closest('.input-js-wrap').classList.remove('active')
          }
      }
  });
  
  function clearInputValue(e) {
      const target = e.target.closest('.icon-js');
      if (target && target.classList.contains('icon-js')) {
          const input = target.nextElementSibling;
          if (input && input.classList.contains('input-js')) {
              input.value = '';
              input.closest('.input-js-wrap').classList.remove('active');
              e.preventDefault();
          }
      }
  }
  
  body.addEventListener('click', clearInputValue);
  body.addEventListener('touchstart', clearInputValue);
  
  $('body').on('change', '.checkbox-js', function () {
      if ($(this).is(':checked')) {
          $('.form-reg__button').removeAttr('disabled');
      } else {
          $('.form-reg__button').attr('disabled', true);
      }
  });
  
  $('body').on('input', '.input-mask-phone', function (e) {
      let value = $(e.target).val().replace(/[^\d+]/g, '');
      let suffix = value.slice(-1);
      if (value.length > 1 && suffix == '+')
          value = value.substring(0, value.length - 1);
      $(e.target).val(value);
  });
  
  $('body').on('keydown', '.input-mask-phone', function (e) {
      if (e.key && !/\d|\+|Backspace/.test(e.key)) {
          e.preventDefault();
      }
  });
  
  $('body').on('input', '.input-mask-regular', function () {
      formatInput($(this));
    });
    
    $('body').on('click', '.input-arrow-bottom', function () {
      modifyInput($(this), -1);
    });
    
    $('body').on('click', '.input-arrow-top', function () {
      modifyInput($(this), 1);
    });
    
    function formatInput(input) {
      let value = +input.val().replace(/\./g, '');
      value = value.toLocaleString('en').replace(/,/g, '.');
      input.val(value);
    }
    
    function modifyInput(button, increment) {
      let total = button.closest('.input-container').find('.input-mask-phone');
      let value = +total.val().replace(/\./g, '');
      if (value + increment >= 1 && value + increment <= 999999) {
        total.val((value + increment).toLocaleString('en').replace(/,/g, '.'));
        if (value !== '') {
          total.closest('.input-js-wrap').addClass('active');
        }
      }
    }