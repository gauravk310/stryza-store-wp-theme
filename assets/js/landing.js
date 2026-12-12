(function () {
  // Restore dark/light theme preference
  try {
    var saved = localStorage.getItem('theme');
    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  } catch (e) {}

  // Theme toggler buttons
  document.querySelectorAll('[data-stryza-theme-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var isDark = document.documentElement.classList.toggle('dark');
      try {
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
      } catch (e) {}
    });
  });

  // Mobile menu toggle
  var menuBtn = document.querySelector('[data-stryza-menu-toggle]');
  var drawer = document.querySelector('[data-stryza-mobile-drawer]');
  if (menuBtn && drawer) {
    menuBtn.addEventListener('click', function () {
      drawer.classList.toggle('is-open');
    });
    drawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        drawer.classList.remove('is-open');
      });
    });
  }

  // Active nav link highlight on scroll
  var sectionIds = ['home', 'services', 'products', 'contact'];
  var sections = sectionIds
    .map(function (id) { return document.getElementById(id); })
    .filter(Boolean);

  if (sections.length && 'IntersectionObserver' in window) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var id = entry.target.id;
            document.querySelectorAll('[data-stryza-nav-id]').forEach(function (el) {
              el.classList.toggle('is-active', el.getAttribute('data-stryza-nav-id') === id);
            });
          }
        });
      },
      { root: null, rootMargin: '0px 0px -40% 0px', threshold: 0.3 }
    );
    sections.forEach(function (sec) { observer.observe(sec); });
  }

  // Service & Product Read More Modal
  var backdrop = document.getElementById('stryza-modal-backdrop');
  var modalBody = document.getElementById('stryza-modal-body');
  var closeBtn = document.getElementById('stryza-modal-close');

  function esc(str) {
    var div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
  }

  function openModal(item, type) {
    if (!backdrop || !modalBody) return;
    var html = '';
    html += '<h3 class="stryza-modal__title">' + esc(item.title) + '</h3>';
    html += '<p class="stryza-modal__tagline">' + esc(item.tagline) + '</p>';
    html += '<p class="stryza-modal__desc">' + esc(item.description) + '</p>';

    if (type === 'service') {
      html += '<h4 class="stryza-modal__h4">Our Services Include</h4><ul class="stryza-modal__list">';
      (item.includes || []).forEach(function (inc) {
        html += '<li><span class="stryza-modal__check">✓</span><span>' + esc(inc) + '</span></li>';
      });
      html += '</ul>';
      html += '<div class="stryza-modal__box"><h4 class="stryza-modal__h4">Why Choose Us?</h4><ul>';
      (item.whyUs || []).forEach(function (w) {
        html += '<li><span style="color:var(--stryza-primary)">⚡</span><span>' + esc(w) + '</span></li>';
      });
      html += '</ul></div>';
    } else {
      html += '<h4 class="stryza-modal__h4">Key Features</h4><ul class="stryza-modal__list">';
      (item.features || []).forEach(function (f) {
        html += '<li><span class="stryza-modal__check">✓</span><div><strong style="color:var(--stryza-fg)">' + esc(f.label) + '</strong> — ' + esc(f.detail) + '</div></li>';
      });
      html += '</ul>';
      html += '<div class="stryza-modal__box"><h4 class="stryza-modal__h4">Benefits</h4><ul>';
      (item.benefits || []).forEach(function (b) {
        html += '<li><span style="color:var(--stryza-primary)">★</span><span>' + esc(b) + '</span></li>';
      });
      html += '</ul></div>';
      html += '<h4 class="stryza-modal__h4">Ideal For</h4><div class="stryza-modal__tags">';
      (item.idealFor || []).forEach(function (tag) {
        html += '<span class="stryza-modal__tag">' + esc(tag) + '</span>';
      });
      html += '</div>';
    }

    modalBody.innerHTML = html;
    backdrop.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    if (!backdrop) return;
    backdrop.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-stryza-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      try {
        var data = JSON.parse(btn.getAttribute('data-stryza-modal'));
        var type = btn.getAttribute('data-stryza-type');
        openModal(data, type);
      } catch (e) {}
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (backdrop) {
    backdrop.addEventListener('click', function (e) {
      if (e.target === backdrop) closeModal();
    });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
  });
})();
