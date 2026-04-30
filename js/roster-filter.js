document.addEventListener('DOMContentLoaded', function () {
  var buttons = document.querySelectorAll('.ch-roster-filter');
  var groups = document.querySelectorAll('.ch-roster-group');

  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      buttons.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      var filter = btn.getAttribute('data-filter');
      groups.forEach(function (group) {
        group.style.display = (filter === 'all' || group.getAttribute('data-position') === filter) ? '' : 'none';
      });
    });
  });
});
