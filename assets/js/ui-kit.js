/**
 * Manajemen Barang — Lightweight Vanilla JS UI Kit
 * Zero-dependency replacement for Bootstrap JS (Dropdowns, Modals, Tabs, Alerts).
 */
(function () {
  'use strict';

  /* =========================================================
     1. Dropdown Controller
     ========================================================= */
  function closeAllDropdowns(exceptDropdown) {
    document.querySelectorAll('.mb-dropdown.open').forEach(function (dd) {
      if (dd === exceptDropdown) return;
      dd.classList.remove('open');
      var btn = dd.querySelector('[data-mb-dropdown-toggle]');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    });
  }

  document.addEventListener('click', function (e) {
    var toggle = e.target.closest('[data-mb-dropdown-toggle]');
    if (toggle) {
      e.preventDefault();
      e.stopPropagation();
      var dropdown = toggle.closest('.mb-dropdown');
      if (!dropdown) return;
      var willOpen = !dropdown.classList.contains('open');
      closeAllDropdowns(dropdown);
      dropdown.classList.toggle('open', willOpen);
      toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      return;
    }

    // If clicking an option inside an open dropdown, close it unless data-mb-keep-open
    var insideMenu = e.target.closest('.mb-dropdown-menu');
    if (insideMenu) {
      var item = e.target.closest('a, button, .theme-dropdown-option');
      if (item && !insideMenu.hasAttribute('data-mb-keep-open')) {
        closeAllDropdowns(null);
      }
      return;
    }

    // Clicked outside any dropdown
    closeAllDropdowns(null);
  });

  /* =========================================================
     2. Modal Controller (window.MBModal)
     ========================================================= */
  function openModal(modalOrSelector) {
    var modal = typeof modalOrSelector === 'string'
      ? document.querySelector(modalOrSelector)
      : modalOrSelector;
    if (!modal) return;

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    // Focus first focusable input inside modal if present
    setTimeout(function () {
      var autoEl = modal.querySelector('[autofocus], input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])');
      if (autoEl && typeof autoEl.focus === 'function') {
        autoEl.focus({ preventScroll: true });
      }
    }, 60);

    modal.dispatchEvent(new CustomEvent('mb:modal:open', { bubbles: true }));
  }

  function closeModal(modalOrSelector) {
    var modal = typeof modalOrSelector === 'string'
      ? document.querySelector(modalOrSelector)
      : modalOrSelector;
    if (!modal) return;

    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');

    // Only restore body scroll if no other modal or mobile sidebar is open
    var anyOpenModal = document.querySelector('.mb-modal.open');
    var sidebarOpen = document.querySelector('.app-sidebar.show');
    if (!anyOpenModal && !sidebarOpen) {
      document.body.style.overflow = '';
    }

    modal.dispatchEvent(new CustomEvent('mb:modal:close', { bubbles: true }));
  }

  document.addEventListener('click', function (e) {
    var openTrigger = e.target.closest('[data-mb-modal-open]');
    if (openTrigger) {
      e.preventDefault();
      var targetSel = openTrigger.getAttribute('data-mb-modal-open');
      if (targetSel) openModal(targetSel);
      return;
    }

    var closeTrigger = e.target.closest('[data-mb-modal-close]');
    if (closeTrigger) {
      e.preventDefault();
      var modal = closeTrigger.closest('.mb-modal');
      if (modal) closeModal(modal);
      return;
    }

    // Backdrop click
    if (e.target.classList && e.target.classList.contains('mb-modal')) {
      if (e.target.getAttribute('data-mb-static') !== 'true') {
        closeModal(e.target);
      }
    }
  });

  /* =========================================================
     3. Global Escape Key Handler (Dropdowns + Top Modal)
     ========================================================= */
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    closeAllDropdowns(null);
    var openModals = document.querySelectorAll('.mb-modal.open');
    if (openModals.length > 0) {
      var topModal = openModals[openModals.length - 1];
      if (topModal.getAttribute('data-mb-static') !== 'true') {
        closeModal(topModal);
      }
    }
  });

  /* =========================================================
     4. Tab Controller (window.MBTabs)
     ========================================================= */
  function activateTab(tabBtn) {
    if (!tabBtn) return;
    var targetSel = tabBtn.getAttribute('data-mb-tab-target');
    if (!targetSel) return;
    var targetPane = document.querySelector(targetSel);
    if (!targetPane) return;

    var tabGroup = tabBtn.closest('[role="tablist"], .settings-tabs-container, .report-tabs-container');
    if (tabGroup) {
      tabGroup.querySelectorAll('[data-mb-tab-target]').forEach(function (btn) {
        btn.classList.remove('active');
        btn.setAttribute('aria-selected', 'false');
      });
    }

    var paneContainer = targetPane.parentElement;
    if (paneContainer) {
      Array.prototype.forEach.call(paneContainer.children, function (pane) {
        if (pane.classList.contains('mb-tab-pane')) {
          pane.classList.remove('active');
          pane.classList.add('hidden');
        }
      });
    }

    tabBtn.classList.add('active');
    tabBtn.setAttribute('aria-selected', 'true');
    targetPane.classList.remove('hidden');
    targetPane.classList.add('active');

    tabBtn.dispatchEvent(new CustomEvent('mb:tab:shown', {
      bubbles: true,
      detail: { target: targetSel, pane: targetPane }
    }));
  }

  document.addEventListener('click', function (e) {
    var tabBtn = e.target.closest('[data-mb-tab-target]');
    if (!tabBtn) return;
    e.preventDefault();
    activateTab(tabBtn);
  });

  /* =========================================================
     5. Dismissible Alert Controller
     ========================================================= */
  document.addEventListener('click', function (e) {
    var dismissBtn = e.target.closest('[data-mb-dismiss="alert"]');
    if (!dismissBtn) return;
    var alertEl = dismissBtn.closest('.mb-alert');
    if (alertEl) {
      alertEl.remove();
    }
  });

  window.MBModal = {
    open: openModal,
    close: closeModal
  };

  window.MBTabs = {
    show: activateTab
  };

  window.MBDropdown = {
    closeAll: function () { closeAllDropdowns(null); }
  };
})();
