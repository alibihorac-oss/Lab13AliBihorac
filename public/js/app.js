function loadHolidays() {
  $('#holidays').empty();
  $('#message').text('Loading...');

  $.ajax({
    url: 'api/holidays.php',
    data: { country: $('#country').val(), year: $('#year').val() },
    dataType: 'json'
  })
    .done(function (response) {
      $('#message').text(response.holidays.length ? '' : 'No holidays found.');

      response.holidays.forEach(function (h) {
        $('<li class="list-group-item">')
          .text(h.date + ' - ' + h.name + ' (' + h.localName + ')')
          .appendTo('#holidays');
      });
    })
    .fail(function () {
      $('#message').text('Could not load holidays.');
    });
}

$('#country, #year').on('change', loadHolidays);
loadHolidays();
