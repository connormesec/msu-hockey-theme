(function () {
  function init() {
    var cards = document.querySelectorAll('.ch-featured-player-card[data-headshot]');
    if (!cards.length) return;

    if (!('IntersectionObserver' in window)) {
      cards.forEach(function (card) {
        var url = card.getAttribute('data-headshot');
        if (url) card.style.setProperty('--headshot', "url('" + url + "')");
      });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var card = entry.target;
        var url = card.getAttribute('data-headshot');
        if (url) card.style.setProperty('--headshot', "url('" + url + "')");
        observer.unobserve(card);
      });
    }, { rootMargin: '200px' });

    cards.forEach(function (card) {
      observer.observe(card);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
