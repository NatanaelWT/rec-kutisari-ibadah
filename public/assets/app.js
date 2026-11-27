(function () {
  var ready = function (callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
      callback();
    }
  };

  function setupClock() {
    var nodes = document.querySelectorAll('[data-live-jakarta-time]');
    if (nodes.length === 0) return;
    var formatter = new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Asia/Jakarta',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: false,
    });
    var update = function () {
      var label = formatter.format(new Date()) + ' WIB';
      nodes.forEach(function (node) {
        node.textContent = label;
      });
    };
    update();
    window.setInterval(update, 1000);
  }

  function setupSidebar() {
    var shell = document.querySelector('.app-shell');
    var sidebar = shell ? shell.querySelector('.sidebar') : null;
    var toggle = shell ? shell.querySelector('[data-sidebar-toggle]') : null;
    var backdrop = shell ? shell.querySelector('[data-sidebar-backdrop]') : null;
    if (!shell || !sidebar || !toggle || !backdrop) return;

    var mobile = window.matchMedia('(max-width: 1024px)');
    var returnFocus = null;
    var focusableSelector = [
      'a[href]',
      'button:not([disabled])',
      'input:not([disabled]):not([type="hidden"])',
      'select:not([disabled])',
      'textarea:not([disabled])',
      '[tabindex]:not([tabindex="-1"])',
    ].join(',');

    var focusable = function () {
      return Array.from(sidebar.querySelectorAll(focusableSelector)).filter(function (node) {
        var style = getComputedStyle(node);
        var rect = node.getBoundingClientRect();
        return style.display !== 'none' && style.visibility !== 'hidden' && rect.width > 0 && rect.height > 0;
      });
    };

    sidebar.setAttribute('tabindex', '-1');

    var setOpen = function (open) {
      var active = Boolean(open) && mobile.matches;
      if (active && !shell.classList.contains('sidebar-open')) {
        returnFocus = toggle;
      }
      shell.classList.toggle('sidebar-open', active);
      document.body.classList.toggle('sidebar-open', active);
      toggle.setAttribute('aria-expanded', active ? 'true' : 'false');
      sidebar.setAttribute('aria-hidden', active || !mobile.matches ? 'false' : 'true');
      if (active) {
        var focusSidebar = function () {
          if (shell.classList.contains('sidebar-open')) {
            var target = focusable()[0] || sidebar;
            if (target && typeof target.focus === 'function') target.focus();
          }
        };
        focusSidebar();
        window.requestAnimationFrame(focusSidebar);
        window.setTimeout(focusSidebar, 260);
      } else {
        var back = returnFocus instanceof HTMLElement && returnFocus.isConnected ? returnFocus : toggle;
        if (back && typeof back.focus === 'function') back.focus();
        returnFocus = null;
      }
    };

    sidebar.setAttribute('aria-hidden', mobile.matches ? 'true' : 'false');
    toggle.addEventListener('mousedown', function (event) {
      if (mobile.matches && !shell.classList.contains('sidebar-open')) event.preventDefault();
    });
    toggle.addEventListener('click', function () {
      setOpen(!shell.classList.contains('sidebar-open'));
    });
    backdrop.addEventListener('click', function () {
      setOpen(false);
    });
    document.addEventListener('keydown', function (event) {
      if (!shell.classList.contains('sidebar-open')) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        setOpen(false);
        return;
      }
      if (event.key !== 'Tab') return;
      var items = focusable();
      if (items.length === 0) {
        event.preventDefault();
        sidebar.focus();
        return;
      }
      var first = items[0];
      var last = items[items.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    });
    sidebar.addEventListener('click', function (event) {
      if (mobile.matches && event.target.closest('a, button[type="submit"]')) setOpen(false);
    });
    var viewportChanged = function () {
      if (!mobile.matches) {
        setOpen(false);
      } else if (!shell.classList.contains('sidebar-open')) {
        sidebar.setAttribute('aria-hidden', 'true');
      }
    };
    if (typeof mobile.addEventListener === 'function') {
      mobile.addEventListener('change', viewportChanged);
    }
  }

  function setupTableScrollAccessibility() {
    var areas = document.querySelectorAll('.table-wrap, .worship-steward-table-wrap');
    areas.forEach(function (area) {
      if (area.getAttribute('data-table-scroll-a11y-ready') === '1') return;
      var table = area.querySelector('table');
      if (!table) return;
      area.setAttribute('data-table-scroll-a11y-ready', '1');
      area.setAttribute('data-table-horizontal-scroll', '');
      if (!area.hasAttribute('tabindex')) area.setAttribute('tabindex', '0');
      if (!area.hasAttribute('role')) area.setAttribute('role', 'region');
      if (!area.hasAttribute('aria-label')) {
        var caption = table.querySelector('caption');
        var label = table.getAttribute('aria-label') || (caption ? caption.textContent.trim() : '') || 'Tabel';
        area.setAttribute('aria-label', label + '. Geser untuk melihat kolom lain.');
      }

      var dragging = false;
      var moved = false;
      var startX = 0;
      var startLeft = 0;

      var finish = function () {
        if (!dragging) return;
        dragging = false;
        area.classList.remove('is-dragging');
        if (moved) {
          area.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
          }, { capture: true, once: true });
        }
      };

      area.addEventListener('mousedown', function (event) {
        if (event.button !== 0 || event.target.closest('button, a, input, select, textarea, label')) return;
        dragging = true;
        moved = false;
        startX = event.clientX;
        startLeft = area.scrollLeft;
        area.classList.add('is-dragging');
      });
      window.addEventListener('mousemove', function (event) {
        if (!dragging) return;
        var delta = event.clientX - startX;
        if (Math.abs(delta) > 3) moved = true;
        area.scrollLeft = startLeft - delta;
      });
      window.addEventListener('mouseup', finish);
      area.addEventListener('mouseleave', finish);
      area.addEventListener('keydown', function (event) {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        var maxScroll = Math.max(0, area.scrollWidth - area.clientWidth);
        if (maxScroll <= 0) return;
        var step = Math.max(48, Math.round(area.clientWidth * 0.72));
        var target = event.key === 'Home'
          ? 0
          : event.key === 'End'
            ? maxScroll
            : area.scrollLeft + (event.key === 'ArrowRight' ? step : -step);
        event.preventDefault();
        area.scrollTo({ left: Math.max(0, Math.min(maxScroll, target)), behavior: 'auto' });
      });
    });
  }

  ready(function () {
    setupClock();
    setupSidebar();
    setupTableScrollAccessibility();
  });
})();
