$(function () {
  function setError($el, msg) {
    var $field = $el.closest('.field');
    $field.find('.error').text(msg);
    $field.find('input[type=text],input[type=email],input[type=tel],input[type=date],select,textarea')
          .toggleClass('invalid', !!msg);
  }

  function validate() {
    var ok = true;
    var v = function (sel) { return $.trim($(sel).val()); };

    if (v('#name').length < 3 || !/^[A-Za-z .'-]+$/.test(v('#name'))) { setError($('#name'), 'Enter a valid name (letters only, min 3 chars).'); ok = false; } else setError($('#name'), '');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v('#email'))) { setError($('#email'), 'Enter a valid email address.'); ok = false; } else setError($('#email'), '');
    if (!/^[6-9]\d{9}$/.test(v('#phone'))) { setError($('#phone'), 'Enter a valid 10-digit Indian mobile number.'); ok = false; } else setError($('#phone'), '');

    var dob = v('#dob');
    if (!dob || new Date(dob) >= new Date()) { setError($('#dob'), 'Select a valid date of birth.'); ok = false; } else setError($('#dob'), '');

    if (!$('input[name=gender]:checked').length) { setError($('input[name=gender]').first(), 'Select a gender.'); ok = false; } else setError($('input[name=gender]').first(), '');
    if (!v('#course')) { setError($('#course'), 'Select a course.'); ok = false; } else setError($('#course'), '');
    if (!$('input[name="interests[]"]:checked').length) { setError($('input[name="interests[]"]').first(), 'Select at least one interest.'); ok = false; } else setError($('input[name="interests[]"]').first(), '');
    if (v('#address').length < 10) { setError($('#address'), 'Address must be at least 10 characters.'); ok = false; } else setError($('#address'), '');
    if (!$('#agree').is(':checked')) { setError($('#agree'), 'You must accept the declaration.'); ok = false; } else setError($('#agree'), '');

    return ok;
  }

  // live feedback after first attempt
  $('#regForm').on('change blur', 'input, select, textarea', function () {
    if ($('#regForm').data('tried')) validate();
  });

  $('#regForm').on('submit', function (e) {
    e.preventDefault();
    $(this).data('tried', true);
    if (!validate()) return;

    var $btn = $('#submitBtn').prop('disabled', true).text('Submitting...');
    $.ajax({
      url: 'submit.php',
      method: 'POST',
      data: $(this).serialize(),
      dataType: 'html'
    }).done(function (html) {
      $('#result').html(html).removeClass('hidden');
      $('html, body').animate({ scrollTop: $('#result').offset().top - 20 }, 400);
    }).fail(function () {
      $('#result').html('<div class="alert">Something went wrong. Please try again.</div>').removeClass('hidden');
    }).always(function () {
      $btn.prop('disabled', false).text('Submit');
    });
  });

  $('#regForm').on('reset', function () {
    $('.error').text(''); $('.invalid').removeClass('invalid');
    $('#result').addClass('hidden').empty();
    $(this).data('tried', false);
  });

  // Print button (rendered by PHP inside the result)
  $('#result').on('click', '#printBtn', function () { window.print(); });
});
