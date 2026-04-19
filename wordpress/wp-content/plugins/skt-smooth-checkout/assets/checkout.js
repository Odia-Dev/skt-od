(function ($) {
  function showFieldError($field, message) {
    $field.addClass('woocommerce-invalid');
    if ($field.find('.skt-error').length === 0) {
      $field.append('<small class="skt-error" style="color:#b81c23;display:block;margin-top:4px;">' + message + '</small>');
    }
  }

  function clearFieldError($field) {
    $field.removeClass('woocommerce-invalid');
    $field.find('.skt-error').remove();
  }

  function validateRequiredFields() {
    var valid = true;

    $('.woocommerce-checkout .validate-required').each(function () {
      var $field = $(this);
      var $input = $field.find('input, select, textarea').first();

      if ($input.length === 0) {
        return;
      }

      if (!$input.val()) {
        valid = false;
        showFieldError($field, 'This field is required.');
      } else {
        clearFieldError($field);
      }
    });

    return valid;
  }

  var refreshTimer;
  function scheduleCheckoutRefresh() {
    window.clearTimeout(refreshTimer);
    refreshTimer = window.setTimeout(function () {
      $(document.body).trigger('update_checkout');
    }, 250);
  }

  $(document.body).on('change keyup', '.woocommerce-checkout input, .woocommerce-checkout select', scheduleCheckoutRefresh);

  $('form.checkout').on('checkout_place_order', function () {
    var ok = validateRequiredFields();

    if (!ok) {
      var $firstError = $('.woocommerce-checkout .woocommerce-invalid').first();
      if ($firstError.length) {
        $('html, body').animate({ scrollTop: $firstError.offset().top - 120 }, 300);
      }
    }

    return ok;
  });

  $('form.checkout').on('blur change', 'input, select, textarea', function () {
    var $field = $(this).closest('.form-row');
    if ($(this).val()) {
      clearFieldError($field);
    }
  });
})(jQuery);
