$(function () {
  $('.burger').on('click', function () {
    var open = $('#nav').toggleClass('open').hasClass('open');
    $(this).attr('aria-expanded', open);
  });
  $('#regForm').on('submit', function (e) {
    var ok = true;
    $('.fe').remove(); $('.bad').removeClass('bad');
    function fail($el, msg) { ok = false; $el.addClass('bad').closest('label').append('<small class="fe">' + msg + '</small>'); }
    $(this).find('[required]').not('[type=checkbox]').each(function () {
      if (!$.trim($(this).val())) fail($(this), 'This field is required.');
    });
    var $m = $('[name=mobile]'), $em = $('[name=email]');
    if ($m.val() && !/^[6-9]\d{9}$/.test($m.val())) fail($m, 'Enter a 10-digit mobile number.');
    if ($em.val() && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test($em.val())) fail($em, 'Enter a valid email.');
    if (!$('[name=confirm]').is(':checked')) { ok = false; $('.check').append('<small class="fe">Please confirm to continue.</small>'); }
    if (!ok) { e.preventDefault(); $('.bad').first().focus(); }
  });
});
