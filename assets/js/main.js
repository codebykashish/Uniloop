/* UniLoop Shared UI Utilities (Navigation, Solution Tabs, Toasts, Modals) */
(function () {
  'use strict';

  // Mobile Public Navigation Toggle
  const navToggle = document.querySelector('[data-nav-toggle]');
  const mobileMenu = document.querySelector('[data-mobile-menu]');

  if (navToggle && mobileMenu) {
    navToggle.addEventListener('click', () => {
      const isOpen = mobileMenu.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });
  }

  // Dashboard Mobile Sidebar Toggle
  const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
  const sidebar = document.querySelector('[data-app-sidebar]');

  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => {
      const isOpen = sidebar.classList.toggle('is-open');
      sidebarToggle.setAttribute('aria-expanded', String(isOpen));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
        sidebar.classList.remove('is-open');
        sidebarToggle.setAttribute('aria-expanded', 'false');
        sidebarToggle.focus();
      }
    });
  }

  // Interactive "UniLoop - The Solution" Tabs on Landing Page
  const solutionTabs = document.querySelectorAll('[data-solution-tab]');
  const solutionPanels = document.querySelectorAll('[data-solution-panel]');

  if (solutionTabs.length && solutionPanels.length) {
    solutionTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const target = tab.getAttribute('data-solution-tab');

        solutionTabs.forEach((t) => {
          const active = t === tab;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-selected', String(active));
        });

        solutionPanels.forEach((panel) => {
          const match = panel.getAttribute('data-solution-panel') === target;
          panel.hidden = !match;
        });
      });
    });
  }

  // Toast Notification Helper (Demo-Only Feedback)
  function ensureToastContainer() {
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      container.setAttribute('aria-live', 'polite');
      document.body.appendChild(container);
    }
    return container;
  }

  window.UniLoopToast = function (message, variant = 'info') {
    const container = ensureToastContainer();
    const toast = document.createElement('div');
    toast.className = `toast toast--${variant}`;
    toast.setAttribute('role', 'status');
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
      toast.remove();
    }, 4200);
  };

  // Password Visibility Toggle
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = document.getElementById(targetId);
      if (!input) return;
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      btn.textContent = isPassword ? 'Hide' : 'Show';
      btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
    });
  });

  // Accessible Modal Controller
  let lastTrigger = null;

  window.openUniLoopModal = function (modalId, triggerEl) {
    const backdrop = document.getElementById(modalId);
    if (!backdrop) return;
    lastTrigger = triggerEl || document.activeElement;
    backdrop.classList.add('is-open');
    const focusable = backdrop.querySelector('button, [href], input, select, textarea');
    if (focusable) focusable.focus();
  };

  window.closeUniLoopModal = function (modalId) {
    const backdrop = document.getElementById(modalId);
    if (!backdrop) return;
    backdrop.classList.remove('is-open');
    if (lastTrigger && typeof lastTrigger.focus === 'function') {
      lastTrigger.focus();
    }
  };

  document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const modalId = btn.getAttribute('data-close-modal');
      window.closeUniLoopModal(modalId);
    });
  });

  document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) {
        window.closeUniLoopModal(backdrop.id);
      }
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-backdrop.is-open').forEach((backdrop) => {
        window.closeUniLoopModal(backdrop.id);
      });
    }
  });
})();
