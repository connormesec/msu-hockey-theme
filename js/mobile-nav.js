(function () {
  var toggle   = document.querySelector('.ch-menu-toggle');
  var header   = document.querySelector('.ch-header');
  var nav      = document.querySelector('.ch-nav');
  var sentinel = document.getElementById('ch-header-sentinel');
  var bannerEl = document.querySelector('.ch-header-banner');

  if (!toggle || !header || !nav) return;

  var navList = nav.querySelector('.ch-nav-list');
  if (!navList) return;

  // ── Sticky detection ─────────────────────────────────────────
  if (sentinel && 'IntersectionObserver' in window) {
    var stickyObserver = new IntersectionObserver(function (entries) {
      header.classList.toggle('is-sticky', !entries[0].isIntersecting);
    }, { threshold: 0 });
    stickyObserver.observe(sentinel);
  }

  // ── Logo morph on scroll (desktop only) ──────────────────────
  // A fixed-position clone of the logo transitions from the large
  // banner position down to the small sticky-nav position as the
  // user scrolls. Only runs when the banner is visible (>480px).
  var bannerLogoLink = document.querySelector('.ch-banner-logo-link');
  var bannerLogoImg  = bannerLogoLink && bannerLogoLink.querySelector('img');

  if (bannerEl && bannerLogoLink && bannerLogoImg && window.innerWidth > 480) {

    // Suppress the native CSS sticky-logo fade-in; morph handles it.
    header.classList.add('ch-has-morph');

    // Create the floating morph element
    var morphEl = document.createElement('div');
    morphEl.id = 'ch-logo-morph';
    morphEl.setAttribute('aria-hidden', 'true');
    var morphImg = document.createElement('img');
    morphImg.src = bannerLogoImg.src;
    morphImg.alt = '';
    morphEl.appendChild(morphImg);
    document.body.appendChild(morphEl);

    // Start state: banner logo page-absolute position.
    // Stored as page-absolute Y (not viewport) so it stays correct
    // regardless of when captureStart() is called.
    var startPageY = 0, startLeft = 0, startW = 172, startH = 150;

    function captureStart() {
      var r    = bannerLogoLink.getBoundingClientRect();
      startPageY = r.top + window.scrollY; // page-absolute top
      startLeft  = r.left;
      startW     = r.width;
      startH     = r.height;
    }
    captureStart();

    // Hide the real banner logo immediately — the morph covers it
    // at all times, so two logos are never visible simultaneously.
    bannerLogoLink.style.opacity = '0';

    var stickyLogoLink = document.querySelector('.ch-sticky-logo-link');

    // End state: logo height in the nav bar (from CSS).
    // Width is derived from the image's natural aspect ratio.
    var endLogoH = 36;
    var endW     = endLogoH; // fallback (square)
    var endLeft  = 24;       // fallback; recomputed from actual element position

    function computeEndW() {
      if (bannerLogoImg.naturalWidth && bannerLogoImg.naturalHeight) {
        endW = Math.round(endLogoH * (bannerLogoImg.naturalWidth / bannerLogoImg.naturalHeight));
      }
    }
    // Read the sticky logo link's actual viewport-left so the morph lands
    // correctly when ch-header-inner is centered by a max-width constraint.
    function computeEndLeft() {
      if (stickyLogoLink) {
        endLeft = stickyLogoLink.getBoundingClientRect().left;
      }
    }
    computeEndW();
    computeEndLeft();
    if (!bannerLogoImg.complete) {
      bannerLogoImg.addEventListener('load', computeEndW);
    }

    function lerp(a, b, t) { return a + (b - a) * t; }
    function ease(t) { return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t; }

    var rafId = null;

    function updateMorph() {
      rafId = null;

      var scrolled = window.scrollY;
      var bannerH  = bannerEl.offsetHeight || 80;
      var navH     = header.offsetHeight   || 52;
      var raw      = Math.min(Math.max(scrolled / (bannerH + navH), 0), 1);
      var t        = ease(raw);

      // End: centered vertically in sticky nav, aligned with sticky logo link
      var endTop  = (navH - endLogoH) / 2;

      // At raw=0 the morph sits exactly over the (hidden) banner logo.
      // As the user scrolls it shrinks and moves into the sticky nav.
      var curTop  = lerp(startPageY - scrolled, endTop, t);
      var curLeft = lerp(startLeft, endLeft, t);
      var curW    = lerp(startW, endW, t);
      var curH    = lerp(startH, endLogoH, t);

      // Shrink the nav placeholder in sync so the nav expands to fill the gap
      if (stickyLogoLink) {
        stickyLogoLink.style.width = curW + 'px';
      }

      morphEl.style.cssText =
        'position:fixed' +
        ';top:'    + curTop  + 'px' +
        ';left:'   + curLeft + 'px' +
        ';width:'  + curW    + 'px' +
        ';height:' + curH    + 'px' +
        ';opacity:1' +
        ';pointer-events:none' +
        ';z-index:2000' +
        ';overflow:hidden';
    }

    window.addEventListener('scroll', function () {
      if (!rafId) rafId = requestAnimationFrame(updateMorph);
    }, { passive: true });

    window.addEventListener('resize', function () {
      if (window.innerWidth <= 480) {
        // Banner is hidden by CSS at this width — hide morph so it doesn't float
        morphEl.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
      } else {
        captureStart();
        computeEndW();
        computeEndLeft();
        if (!rafId) rafId = requestAnimationFrame(updateMorph);
      }
    });

    updateMorph(); // run once to set initial state
  }

  // ── Sliding ink underline (desktop) ──────────────────────────
  var ink = document.getElementById('ch-nav-ink');
  if (ink) {
    var topLinks = navList.querySelectorAll(':scope > li:not(.tix) > a');
    topLinks.forEach(function (el) {
      el.addEventListener('mouseenter', function () {
        var nr = nav.getBoundingClientRect();
        var er = el.getBoundingClientRect();
        ink.style.left    = (er.left - nr.left) + 'px';
        ink.style.width   = er.width + 'px';
        ink.style.opacity = '1';
      });
    });
    nav.addEventListener('mouseleave', function () {
      ink.style.opacity = '0';
    });

    var tixItem = navList.querySelector('li.tix');
    if (tixItem) {
      tixItem.addEventListener('mouseenter', function () {
        ink.style.opacity = '0';
      });
    }
  }

  // ── Ticket CTA ───────────────────────────────────────────────
  // Ensures the SVG icon is present in the desktop .tix nav item
  // (WordPress may strip it on save), and creates a compact icon
  // button in the header bar for mobile (before the hamburger).
  var tixSvg = '<svg viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="m128 160h320v192h-320zm400 96c0 26.51 21.49 48 48 48v96c0 26.51-21.49 48-48 48h-480c-26.51 0-48-21.49-48-48v-96c26.51 0 48-21.49 48-48s-21.49-48-48-48v-96c0-26.51 21.49-48 48-48h480c26.51 0 48 21.49 48 48v96c-26.51 0-48 21.49-48 48zm-48-104c0-13.255-10.745-24-24-24h-336c-13.255 0-24 10.745-24 24v208c0 13.255 10.745 24 24 24h336c13.255 0 24-10.745 24-24z"></path></svg>';
  var tixLi   = navList.querySelector('li.tix');
  var tixLink = tixLi && tixLi.querySelector('a');

  if (tixLink) {
    // Inject icon into desktop nav item if WordPress stripped it
    if (!tixLi.querySelector('svg')) {
      tixLink.insertAdjacentHTML('beforeend', tixSvg);
    }

    // Create icon-only button in the header bar for mobile
    var tixBtn = document.createElement('a');
    tixBtn.href      = tixLink.href;
    tixBtn.className = 'ch-tix-mobile-btn';
    tixBtn.setAttribute('aria-label', 'Buy Tickets');
    tixBtn.target    = '_blank';
    tixBtn.rel       = 'noopener';
    tixBtn.innerHTML = tixSvg;
    toggle.parentNode.insertBefore(tixBtn, toggle);
  }

  // ── Mobile menu toggle ────────────────────────────────────────
  toggle.addEventListener('click', function () {
    var expanded = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!expanded));
    navList.classList.toggle('ch-nav-open');
  });

  navList.addEventListener('click', function (e) {
    if (e.target.tagName === 'A') {
      toggle.setAttribute('aria-expanded', 'false');
      navList.classList.remove('ch-nav-open');
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 820) {
      toggle.setAttribute('aria-expanded', 'false');
      navList.classList.remove('ch-nav-open');
    }
  });
})();
