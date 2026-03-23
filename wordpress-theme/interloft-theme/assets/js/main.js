/**
 * INTERloft Theme – Main JavaScript
 * Handles: preloader, navbar, dropdowns, mobile menu,
 *          search modal, hero slider, product gallery,
 *          contact form, newsletter form, favorites.
 */

(function () {
  'use strict';

  /* ─────────────────────────────────────────
     1. PRELOADER
  ───────────────────────────────────────── */
  function initPreloader() {
    var preloader = document.getElementById('il-preloader');
    if (!preloader) return;

    window.addEventListener('load', function () {
      preloader.style.opacity = '0';
      preloader.style.transition = 'opacity 0.5s ease';
      setTimeout(function () {
        preloader.style.display = 'none';
      }, 500);
    });

    // Fallback: hide after 3 seconds no matter what
    setTimeout(function () {
      if (preloader && preloader.style.display !== 'none') {
        preloader.style.opacity = '0';
        setTimeout(function () { preloader.style.display = 'none'; }, 500);
      }
    }, 3000);
  }

  /* ─────────────────────────────────────────
     2. DESKTOP DROPDOWN MENUS
  ───────────────────────────────────────── */
  function initDropdowns() {
    var dropdowns = document.querySelectorAll('.il-dropdown');

    dropdowns.forEach(function (dropdown) {
      var trigger = dropdown.querySelector('.il-dropdown__trigger');
      var panel   = dropdown.querySelector('.il-dropdown__panel');
      var chevron = dropdown.querySelector('.il-dropdown__chevron');
      if (!trigger || !panel) return;

      // Open on mouseenter (desktop)
      dropdown.addEventListener('mouseenter', function () {
        panel.style.display = 'block';
        requestAnimationFrame(function () {
          panel.classList.add('is-open');
          if (chevron) chevron.classList.add('is-open');
        });
      });

      // Close on mouseleave
      dropdown.addEventListener('mouseleave', function () {
        panel.classList.remove('is-open');
        if (chevron) chevron.classList.remove('is-open');
        setTimeout(function () {
          if (!panel.classList.contains('is-open')) {
            panel.style.display = '';
          }
        }, 300);
      });

      // Toggle on click/touch
      trigger.addEventListener('click', function (e) {
        e.preventDefault();
        var isOpen = panel.classList.contains('is-open');
        closeAllDropdowns();
        if (!isOpen) {
          panel.style.display = 'block';
          requestAnimationFrame(function () {
            panel.classList.add('is-open');
            if (chevron) chevron.classList.add('is-open');
          });
        }
      });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function (e) {
      if (!e.target.closest('.il-dropdown') && !e.target.closest('.il-hero-dropdown')) {
        closeAllDropdowns();
      }
    });
  }

  function closeAllDropdowns() {
    document.querySelectorAll('.il-dropdown__panel.is-open, .il-hero-dropdown__panel.is-open').forEach(function (panel) {
      panel.classList.remove('is-open');
      var chevron = panel.closest('.il-dropdown, .il-hero-dropdown');
      if (chevron) {
        var ch = chevron.querySelector('.il-dropdown__chevron, .il-hero-dropdown__chevron');
        if (ch) ch.classList.remove('is-open');
      }
      setTimeout(function () {
        if (!panel.classList.contains('is-open')) panel.style.display = '';
      }, 300);
    });
  }

  /* ─────────────────────────────────────────
     3. HERO DROPDOWNS (overlay variant)
  ───────────────────────────────────────── */
  function initHeroDropdowns() {
    var heroDropdowns = document.querySelectorAll('.il-hero-dropdown');
    heroDropdowns.forEach(function (dropdown) {
      var trigger = dropdown.querySelector('.il-hero-dropdown__trigger');
      var panel   = dropdown.querySelector('.il-hero-dropdown__panel');
      var chevron = dropdown.querySelector('.il-hero-dropdown__chevron');
      if (!trigger || !panel) return;

      dropdown.addEventListener('mouseenter', function () {
        panel.style.display = 'block';
        requestAnimationFrame(function () {
          panel.classList.add('is-open');
          if (chevron) chevron.classList.add('is-open');
        });
      });

      dropdown.addEventListener('mouseleave', function () {
        panel.classList.remove('is-open');
        if (chevron) chevron.classList.remove('is-open');
        setTimeout(function () {
          if (!panel.classList.contains('is-open')) panel.style.display = '';
        }, 300);
      });
    });
  }

  /* ─────────────────────────────────────────
     4. MOBILE MENU
  ───────────────────────────────────────── */
  function initMobileMenu() {
    var hamburgers  = document.querySelectorAll('.il-hamburger');
    var mobileMenu  = document.getElementById('il-mobile-menu');
    var closeBtn    = document.getElementById('il-mobile-menu-close');
    var body        = document.body;

    if (!mobileMenu) return;

    function openMenu() {
      mobileMenu.classList.add('is-open');
      body.style.overflow = 'hidden';
      hamburgers.forEach(function (h) { h.classList.add('is-open'); });
    }

    function closeMenu() {
      mobileMenu.classList.remove('is-open');
      body.style.overflow = '';
      hamburgers.forEach(function (h) { h.classList.remove('is-open'); });
    }

    hamburgers.forEach(function (hamburger) {
      hamburger.addEventListener('click', function (e) {
        e.preventDefault();
        if (mobileMenu.classList.contains('is-open')) {
          closeMenu();
        } else {
          openMenu();
        }
      });
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        closeMenu();
      });
    }

    // Mobile submenu toggles
    var toggleBtns = mobileMenu.querySelectorAll('.il-mobile-menu__toggle');
    toggleBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var sub = this.nextElementSibling;
        var isOpen = this.classList.contains('is-open');

        // Close all other submenus
        toggleBtns.forEach(function (b) {
          b.classList.remove('is-open');
          var s = b.nextElementSibling;
          if (s && s.classList.contains('il-mobile-menu__sub')) {
            s.style.maxHeight = '0';
            s.style.overflow = 'hidden';
          }
        });

        if (!isOpen && sub && sub.classList.contains('il-mobile-menu__sub')) {
          this.classList.add('is-open');
          sub.style.maxHeight = sub.scrollHeight + 'px';
          sub.style.overflow = 'hidden';
          sub.style.transition = 'max-height 0.35s ease';
        }
      });
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
        closeMenu();
      }
    });
  }

  /* ─────────────────────────────────────────
     5. SEARCH MODAL
  ───────────────────────────────────────── */
  function initSearchModal() {
    var modal      = document.getElementById('il-search-modal');
    var openBtns   = document.querySelectorAll('[data-search-open], .il-search-open, #il-search-btn, #il-hero-search-btn');
    var closeBtn   = document.getElementById('il-search-close');
    var input      = document.getElementById('il-search-input');
    var resultsEl  = document.getElementById('il-search-results');
    var catsEl     = document.getElementById('il-search-cats');
    var body       = document.body;

    if (!modal) return;

    var searchTimer = null;

    function openModal() {
      modal.classList.add('is-open');
      body.style.overflow = 'hidden';
      setTimeout(function () {
        if (input) input.focus();
      }, 200);
    }

    function closeModal() {
      modal.classList.remove('is-open');
      body.style.overflow = '';
      if (input) input.value = '';
      if (resultsEl) resultsEl.innerHTML = '';
    }

    openBtns.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        openModal();
      });
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        closeModal();
      });
    }

    // Close on backdrop click
    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeModal();
    });

    // Escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });

    // Live search
    if (input) {
      input.addEventListener('input', function () {
        clearTimeout(searchTimer);
        var query = this.value.trim();

        if (query.length < 2) {
          if (resultsEl) resultsEl.innerHTML = '';
          return;
        }

        searchTimer = setTimeout(function () {
          doSearch(query);
        }, 300);
      });
    }

    function doSearch(query) {
      if (!window.interloftData || !resultsEl) return;

      resultsEl.innerHTML = '<p style="padding:1rem; text-align:center; opacity:.5;">Recherche…</p>';

      var formData = new FormData();
      formData.append('action', 'interloft_search');
      formData.append('nonce', interloftData.nonce);
      formData.append('query', query);

      fetch(interloftData.ajaxUrl, { method: 'POST', body: formData })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          renderSearchResults(data);
        })
        .catch(function () {
          resultsEl.innerHTML = '<p style="padding:1rem; text-align:center; color:var(--muted-foreground);">Erreur de recherche.</p>';
        });
    }

    function renderSearchResults(data) {
      if (!resultsEl) return;

      if (!data.success || (!data.data.products.length && !data.data.categories.length)) {
        resultsEl.innerHTML = '<p style="padding:1rem; text-align:center; opacity:.5;">Aucun résultat trouvé.</p>';
        return;
      }

      var html = '';

      if (data.data.products.length) {
        html += '<div class="il-search-modal__results-grid">';
        data.data.products.forEach(function (p) {
          html += '<a href="' + escapeHtml(p.url) + '" class="il-search-result-item">';
          if (p.image) {
            html += '<img src="' + escapeHtml(p.image) + '" alt="' + escapeHtml(p.name) + '" loading="lazy">';
          } else {
            html += '<div class="il-search-result-item__placeholder"></div>';
          }
          html += '<span>' + escapeHtml(p.name) + '</span>';
          html += '</a>';
        });
        html += '</div>';
      }

      if (data.data.categories.length) {
        html += '<div class="il-search-modal__cats">';
        data.data.categories.forEach(function (c) {
          html += '<a href="' + escapeHtml(c.url) + '" class="il-search-modal__cat-pill">' + escapeHtml(c.name) + '</a>';
        });
        html += '</div>';
      }

      resultsEl.innerHTML = html;
    }
  }

  /* ─────────────────────────────────────────
     6. HERO SLIDER
  ───────────────────────────────────────── */
  function initHeroSlider() {
    var slider = document.getElementById('il-hero-slider');
    if (!slider) return;

    var slides    = slider.querySelectorAll('.il-hero__slide');
    var dotsEl    = document.getElementById('il-hero-dots');
    var prevBtn   = document.getElementById('il-hero-prev');
    var nextBtn   = document.getElementById('il-hero-next');
    var current   = 0;
    var total     = slides.length;
    var autoTimer = null;

    if (total <= 1) return;

    // Build dots
    if (dotsEl) {
      slides.forEach(function (_, i) {
        var dot = document.createElement('button');
        dot.className = 'il-hero__dot' + (i === 0 ? ' is-active' : '');
        dot.setAttribute('aria-label', 'Diapositive ' + (i + 1));
        dot.addEventListener('click', function () { goTo(i); });
        dotsEl.appendChild(dot);
      });
    }

    function goTo(index) {
      slides[current].classList.remove('is-active');
      updateDot(current, false);

      current = (index + total) % total;

      slides[current].classList.add('is-active');
      updateDot(current, true);
    }

    function updateDot(index, active) {
      if (!dotsEl) return;
      var dots = dotsEl.querySelectorAll('.il-hero__dot');
      if (dots[index]) {
        dots[index].classList.toggle('is-active', active);
      }
    }

    function next() { goTo(current + 1); }
    function prev() { goTo(current - 1); }

    if (nextBtn) nextBtn.addEventListener('click', function () { stopAuto(); next(); startAuto(); });
    if (prevBtn) prevBtn.addEventListener('click', function () { stopAuto(); prev(); startAuto(); });

    function startAuto() {
      autoTimer = setInterval(next, 5000);
    }

    function stopAuto() {
      clearInterval(autoTimer);
    }

    // Touch/swipe support
    var touchStartX = 0;
    slider.addEventListener('touchstart', function (e) {
      touchStartX = e.touches[0].clientX;
    }, { passive: true });

    slider.addEventListener('touchend', function (e) {
      var diff = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) {
        stopAuto();
        if (diff > 0) { next(); } else { prev(); }
        startAuto();
      }
    }, { passive: true });

    // Init first slide
    slides[0].classList.add('is-active');
    startAuto();

    // Pause on hover
    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);
  }

  /* ─────────────────────────────────────────
     7. PRODUCT IMAGE GALLERY
  ───────────────────────────────────────── */
  // Global function for inline onclick in template
  window.ilSwitchImage = function (url, btn) {
    var mainImg = document.getElementById('mainProductImg');
    if (mainImg) mainImg.src = url;
    document.querySelectorAll('.il-product-detail__thumb').forEach(function (t) {
      t.classList.remove('is-active');
    });
    if (btn) btn.classList.add('is-active');
  };

  function initProductGallery() {
    // Keyboard navigation for gallery thumbs
    var thumbs = document.querySelectorAll('.il-product-detail__thumb');
    thumbs.forEach(function (thumb, i) {
      thumb.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          thumb.click();
        }
      });
    });
  }

  /* ─────────────────────────────────────────
     8. CONTACT FORM
  ───────────────────────────────────────── */
  function initContactForm() {
    var form = document.getElementById('il-contact-form');
    if (!form) return;

    var submitBtn  = form.querySelector('[type="submit"]');
    var successEl  = form.querySelector('.il-form-success');
    var errorEl    = form.querySelector('.il-form-error');

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      // Clear previous messages
      if (successEl) successEl.style.display = 'none';
      if (errorEl)   errorEl.style.display   = 'none';

      // Basic validation
      var valid = true;
      form.querySelectorAll('[required]').forEach(function (field) {
        field.classList.remove('has-error');
        if (!field.value.trim()) {
          field.classList.add('has-error');
          valid = false;
        }
      });

      // Email validation
      var emailField = form.querySelector('[name="email"]');
      if (emailField && emailField.value && !isValidEmail(emailField.value)) {
        emailField.classList.add('has-error');
        valid = false;
      }

      if (!valid) {
        if (errorEl) {
          errorEl.textContent = 'Veuillez remplir tous les champs obligatoires.';
          errorEl.style.display = 'block';
        }
        return;
      }

      if (!window.interloftData) return;

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Envoi…';
      }

      var formData = new FormData(form);
      formData.append('action', 'interloft_contact');
      formData.append('nonce', interloftData.nonce);

      fetch(interloftData.ajaxUrl, { method: 'POST', body: formData })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data.success) {
            form.reset();
            if (successEl) {
              successEl.textContent = data.data.message || 'Message envoyé avec succès !';
              successEl.style.display = 'block';
            }
          } else {
            if (errorEl) {
              errorEl.textContent = data.data || 'Une erreur est survenue. Veuillez réessayer.';
              errorEl.style.display = 'block';
            }
          }
        })
        .catch(function () {
          if (errorEl) {
            errorEl.textContent = 'Erreur de connexion. Veuillez réessayer.';
            errorEl.style.display = 'block';
          }
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Envoyer';
          }
        });
    });

    // Remove error class on input
    form.querySelectorAll('input, textarea').forEach(function (field) {
      field.addEventListener('input', function () {
        this.classList.remove('has-error');
      });
    });
  }

  /* ─────────────────────────────────────────
     9. NEWSLETTER FORM
  ───────────────────────────────────────── */
  function initNewsletterForm() {
    var forms = document.querySelectorAll('.il-newsletter-form, #il-newsletter-form');

    forms.forEach(function (form) {
      var input     = form.querySelector('input[type="email"]');
      var submitBtn = form.querySelector('[type="submit"]');
      var msgEl     = form.querySelector('.il-newsletter-msg');

      // Footer newsletter toggle
      var toggleBtn = document.querySelector('.il-footer__newsletter-toggle');
      var panel     = document.querySelector('.il-footer__newsletter-panel');
      if (toggleBtn && panel) {
        toggleBtn.addEventListener('click', function () {
          var isOpen = panel.classList.contains('is-open');
          panel.classList.toggle('is-open');
          toggleBtn.classList.toggle('is-open');
          if (!isOpen) {
            panel.style.maxHeight = panel.scrollHeight + 'px';
          } else {
            panel.style.maxHeight = '0';
          }
        });
      }

      if (!form) return;

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!input || !input.value.trim() || !isValidEmail(input.value)) {
          if (msgEl) {
            msgEl.textContent = 'Veuillez entrer une adresse email valide.';
            msgEl.className = 'il-newsletter-msg il-form-error';
            msgEl.style.display = 'block';
          }
          return;
        }

        if (!window.interloftData) return;

        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = '…';
        }

        var formData = new FormData();
        formData.append('action', 'interloft_newsletter');
        formData.append('nonce', interloftData.nonce);
        formData.append('email', input.value.trim());

        fetch(interloftData.ajaxUrl, { method: 'POST', body: formData })
          .then(function (r) { return r.json(); })
          .then(function (data) {
            if (msgEl) {
              msgEl.textContent = data.success
                ? (data.data.message || 'Inscription réussie !')
                : (data.data || 'Une erreur est survenue.');
              msgEl.className = 'il-newsletter-msg ' + (data.success ? 'il-form-success' : 'il-form-error');
              msgEl.style.display = 'block';
            }
            if (data.success) {
              input.value = '';
            }
          })
          .catch(function () {
            if (msgEl) {
              msgEl.textContent = 'Erreur de connexion.';
              msgEl.className = 'il-newsletter-msg il-form-error';
              msgEl.style.display = 'block';
            }
          })
          .finally(function () {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.textContent = "S'inscrire";
            }
          });
      });
    });
  }

  /* ─────────────────────────────────────────
     10. FAVORITES (localStorage)
  ───────────────────────────────────────── */
  var FAVORITES_KEY = 'interloft_favorites';

  function getFavorites() {
    try {
      return JSON.parse(localStorage.getItem(FAVORITES_KEY)) || [];
    } catch (e) {
      return [];
    }
  }

  function saveFavorites(favs) {
    try {
      localStorage.setItem(FAVORITES_KEY, JSON.stringify(favs));
    } catch (e) {}
  }

  function toggleFavorite(productId) {
    var favs  = getFavorites();
    var index = favs.indexOf(String(productId));
    if (index > -1) {
      favs.splice(index, 1);
    } else {
      favs.push(String(productId));
    }
    saveFavorites(favs);
    return index === -1; // returns true if added
  }

  function initFavoriteButtons() {
    var favBtns = document.querySelectorAll('.il-favorite-btn');
    var favs    = getFavorites();

    favBtns.forEach(function (btn) {
      var productId = btn.dataset.productId || btn.getAttribute('data-product-id');
      if (!productId) return;

      // Set initial state
      if (favs.indexOf(String(productId)) > -1) {
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');
      }

      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var added = toggleFavorite(productId);
        btn.classList.toggle('is-active', added);
        btn.setAttribute('aria-pressed', String(added));

        // Sync all buttons for same product
        document.querySelectorAll('.il-favorite-btn[data-product-id="' + productId + '"]').forEach(function (b) {
          b.classList.toggle('is-active', added);
        });
      });
    });
  }

  /* ─────────────────────────────────────────
     11. SCROLL EFFECTS
  ───────────────────────────────────────── */
  function initScrollEffects() {
    var navbar = document.querySelector('.il-navbar');
    if (!navbar) return;

    var lastScrollY = 0;

    function onScroll() {
      var scrollY = window.scrollY || window.pageYOffset;

      // Add scrolled class after 80px
      navbar.classList.toggle('is-scrolled', scrollY > 80);

      // Hide/show navbar on scroll direction
      if (scrollY > 200) {
        navbar.classList.toggle('is-hidden', scrollY > lastScrollY + 5);
        navbar.classList.toggle('is-visible', scrollY < lastScrollY - 5);
      } else {
        navbar.classList.remove('is-hidden', 'is-visible');
      }

      lastScrollY = scrollY;
    }

    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ─────────────────────────────────────────
     12. SMOOTH REVEAL ON SCROLL (IntersectionObserver)
  ───────────────────────────────────────── */
  function initRevealOnScroll() {
    if (!('IntersectionObserver' in window)) return;

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.il-reveal').forEach(function (el) {
      observer.observe(el);
    });
  }

  /* ─────────────────────────────────────────
     13. FOOTER NEWSLETTER ACCORDION
  ───────────────────────────────────────── */
  function initFooterNewsletter() {
    var toggleBtn = document.querySelector('.il-footer__newsletter-toggle');
    var panel     = document.getElementById('il-newsletter-panel');
    if (!toggleBtn || !panel) return;

    // Start closed
    panel.style.maxHeight = '0';
    panel.style.overflow  = 'hidden';
    panel.style.transition = 'max-height 0.35s ease';

    toggleBtn.addEventListener('click', function () {
      var isOpen = panel.classList.contains('is-open');
      if (isOpen) {
        panel.style.maxHeight = '0';
        panel.classList.remove('is-open');
        toggleBtn.classList.remove('is-open');
      } else {
        panel.style.maxHeight = panel.scrollHeight + 'px';
        panel.classList.add('is-open');
        toggleBtn.classList.add('is-open');
      }
    });
  }

  /* ─────────────────────────────────────────
     14. BACK TO TOP
  ───────────────────────────────────────── */
  function initBackToTop() {
    var btn = document.getElementById('il-back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', function () {
      btn.classList.toggle('is-visible', (window.scrollY || window.pageYOffset) > 400);
    }, { passive: true });

    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ─────────────────────────────────────────
     15. COPY TO CLIPBOARD (share links, etc.)
  ───────────────────────────────────────── */
  function initCopyLinks() {
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var text = this.dataset.copy || window.location.href;
        navigator.clipboard && navigator.clipboard.writeText(text).then(function () {
          var orig = btn.textContent;
          btn.textContent = 'Copié !';
          setTimeout(function () { btn.textContent = orig; }, 2000);
        });
      });
    });
  }

  /* ─────────────────────────────────────────
     16. ACCESSIBILITY – TRAP FOCUS IN MODALS
  ───────────────────────────────────────── */
  function trapFocus(element) {
    var focusableEls = element.querySelectorAll(
      'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])'
    );
    var first = focusableEls[0];
    var last  = focusableEls[focusableEls.length - 1];

    element.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab') return;
      if (e.shiftKey) {
        if (document.activeElement === first) { last.focus(); e.preventDefault(); }
      } else {
        if (document.activeElement === last) { first.focus(); e.preventDefault(); }
      }
    });
  }

  /* ─────────────────────────────────────────
     UTILITIES
  ───────────────────────────────────────── */
  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  function escapeHtml(str) {
    var d = document.createElement('div');
    d.appendChild(document.createTextNode(str || ''));
    return d.innerHTML;
  }

  /* ─────────────────────────────────────────
     INIT ALL
  ───────────────────────────────────────── */
  function init() {
    initPreloader();
    initDropdowns();
    initHeroDropdowns();
    initMobileMenu();
    initSearchModal();
    initHeroSlider();
    initProductGallery();
    initContactForm();
    initNewsletterForm();
    initFavoriteButtons();
    initScrollEffects();
    initRevealOnScroll();
    initFooterNewsletter();
    initBackToTop();
    initCopyLinks();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
