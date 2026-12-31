
function showHolidays() {
  const country = $('#country').val();
  const year = $('#year').val();
  $('#result').text('Loading…');
  $.ajax({ url: 'api/holidays.php', data: { country: country, year: year }, dataType: 'json' })
    .done(function (holidays) {
      if (holidays.length === 0) {
        $('#result').empty().append($('<p class="mb-0">').text('No holidays found.'));
        return;
      }
      const list = $('<ul class="list-group list-group-flush">');
      holidays.forEach(function (h) {
        list.append(
          $('<li class="list-group-item d-flex justify-content-between">').append(
            $('<span>').text(h.name),
            $('<span class="text-muted">').text(h.date)
          )
        );
      });
      $('#result').empty().append(list);
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#load').on('click', showHolidays);
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showHolidays();
});