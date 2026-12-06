/**
 * Twenty Twenty-Five for Typecho
 * Lightweight UI interactions: mobile navigation drawer, header search toggle, responsive tables.
 */
(function () {
  'use strict';

  function initMobileNav() {
    var openBtn = document.querySelector('[data-tt5-nav-open]');
    var closeBtn = document.querySelector('[data-tt5-nav-close]');
    var drawer = document.getElementById('tt5-mobile-drawer');
    if (!openBtn || !drawer) return;

    function openDrawer() {
      drawer.classList.add('is-open');
      drawer.setAttribute('aria-hidden', 'false');
      openBtn.setAttribute('aria-expanded', 'true');
      document.body.classList.add('tt5-nav-open');
      if (closeBtn) closeBtn.focus();
    }

    function closeDrawer() {
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
      openBtn.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('tt5-nav-open');
      openBtn.focus();
    }

    openBtn.addEventListener('click', openDrawer);
    if (closeBtn) {
      closeBtn.addEventListener('click', closeDrawer);
    }

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
      }
    });
  }

  function initHeaderSearch() {
    var toggleBtn = document.querySelector('[data-tt5-search-toggle]');
    var panel = document.getElementById('tt5-header-search');
    if (!toggleBtn || !panel) return;

    var input = panel.querySelector('input[type="search"], input[name="s"]');

    function setOpen(open) {
      panel.classList.toggle('is-open', open);
      panel.setAttribute('aria-hidden', open ? 'false' : 'true');
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open && input) {
        setTimeout(function () {
          input.focus();
        }, 20);
      }
    }

    toggleBtn.addEventListener('click', function () {
      var isOpen = panel.classList.contains('is-open');
      setOpen(!isOpen);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && panel.classList.contains('is-open')) {
        setOpen(false);
        toggleBtn.focus();
      }
    });

    document.addEventListener('click', function (event) {
      if (
        panel.classList.contains('is-open') &&
        !panel.contains(event.target) &&
        !toggleBtn.contains(event.target)
      ) {
        setOpen(false);
      }
    });
  }

  function wrapArticleTables() {
    var tables = document.querySelectorAll('.tt5-entry-content table');
    for (var i = 0; i < tables.length; i++) {
      var table = tables[i];
      if (table.parentElement && table.parentElement.classList.contains('tt5-table-wrap')) {
        continue;
      }
      var wrap = document.createElement('div');
      wrap.className = 'tt5-table-wrap';
      table.parentNode.insertBefore(wrap, table);
      wrap.appendChild(table);
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    initMobileNav();
    initHeaderSearch();
    wrapArticleTables();
  });
})();
