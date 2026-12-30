/* UniLoop Marketplace Browse & Listing Details (Mock Data Only) */
(function () {
  'use strict';

  const data = window.UNILOOP_MOCK_DATA;
  if (!data) return;

  function formatModeLabel(mode) {
    if (mode === 'sell') return 'Sell';
    if (mode === 'swap') return 'Swap';
    if (mode === 'borrow') return 'Borrow · Free';
    return mode;
  }

  function formatStatusLabel(status) {
    return status.charAt(0).toUpperCase() + status.slice(1);
  }

  function getExchangeSummary(item) {
    if (item.mode === 'sell') {
      return item.price === 'Free' || item.price === '0' ? 'Free (LKR 0)' : (item.price || 'Price on request');
    }
    if (item.mode === 'swap') return item.swapPreference || 'Open to academic swap';
    if (item.mode === 'borrow') {
      return item.expectedReturn ? `Free to Borrow · Return by ${item.expectedReturn}` : 'Free to Borrow';
    }
    return '';
  }

  const savedIds = new Set([101, 102]);

  function getCardPriceDisplay(item) {
    if (item.mode === 'sell') {
      const isFree = item.price === 'Free' || item.price === '0';
      return {
        text: isFree ? 'Free' : (item.price || 'Price on request'),
        cls: isFree ? 'listing-card__price listing-card__price--free' : 'listing-card__price'
      };
    }
    if (item.mode === 'swap') {
      return { text: 'Open to Swap', cls: 'listing-card__price listing-card__price--swap' };
    }
    return { text: 'Free to Borrow', cls: 'listing-card__price listing-card__price--free' };
  }

  function renderListingCard(item, headingTag = 'h3', options = { showActions: true, basePath: '' }) {
    const ratingHtml = item.conditionRating ? `<span class="listing-card__rating">★ ${item.conditionRating}/5</span>` : '';
    const base = options.basePath || '';
    const isSaved = savedIds.has(item.id);
    const priceInfo = getCardPriceDisplay(item);
    const subLine = item.mode === 'swap' && item.swapPreference
      ? `${item.courseCode} · ${item.swapPreference}`
      : `${item.courseCode} · ${item.category}`;

    const saveButtonHtml = options.showActions
      ? `<button type="button" class="card-save-btn ${isSaved ? 'is-saved' : ''}" data-card-save="${item.id}" aria-label="${isSaved ? 'Remove from saved' : 'Save listing'}" aria-pressed="${isSaved}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
            </svg>
          </button>`
      : '';

    const detailModalEl = document.getElementById('listingDetailModal');
    const detailBtnHtml = detailModalEl
      ? `<button type="button" class="btn btn-outline btn-sm" data-card-detail="${item.id}">View Details</button>`
      : `<a class="btn btn-outline btn-sm" href="${base}listing.php?id=${item.id}">View Details</a>`;

    const footerHtml = options.showActions
      ? `<div class="listing-card__footer">
            <span class="badge badge-${item.status}">${formatStatusLabel(item.status)}</span>
            ${detailBtnHtml}
          </div>`
      : '';
    return `
      <article class="listing-card">
        <div class="listing-card__media">
          <img src="${base}${item.image}" alt="${item.title}">
          <span class="badge badge-${item.mode} listing-card__mode-badge">${formatModeLabel(item.mode)}</span>
          ${saveButtonHtml}
        </div>
        <div class="listing-card__body">
          <div class="listing-card__top-row">
            <span class="${priceInfo.cls}">${priceInfo.text}</span>
            ${ratingHtml}
          </div>
          <${headingTag} class="listing-card__title">${item.title}</${headingTag}>
          <p class="listing-card__sub">${subLine}</p>
          ${footerHtml}
        </div>
      </article>`;
  }

  // =========================================================
  // LANDING PAGE 3-ITEM EXPLORE PREVIEW (index.php)
  // =========================================================
  const previewGrid = document.getElementById('explorePreviewGrid');
  if (previewGrid) {
    previewGrid.innerHTML = data.listings
      .slice(0, 3)
      .map((item) => renderListingCard(item, 'h3', { showActions: false, basePath: '' }))
      .join('');
  }

  // =========================================================
  // SHARED CARD POPUP HANDLERS (DETAIL + REPORT + SAVE)
  // =========================================================
  let activeModalItem = null;
  const detailModal = document.getElementById('listingDetailModal');
  const reportModal = document.getElementById('cardReportModal');
  const reportTargetEl = document.getElementById('cardReportTarget');
  const reportForm = document.getElementById('cardReportForm');
  const reportReasonEl = document.getElementById('cardReportReason');

  function syncCardSaveButtons(id) {
    const isSaved = savedIds.has(id);
    document.querySelectorAll(`[data-card-save="${id}"]`).forEach((btn) => {
      btn.classList.toggle('is-saved', isSaved);
      btn.setAttribute('aria-pressed', String(isSaved));
      btn.setAttribute('aria-label', isSaved ? 'Remove from saved' : 'Save listing');
    });
  }

  function openReportPopup(item, triggerEl) {
    if (!item) return;
    if (reportModal) {
      if (reportTargetEl) reportTargetEl.textContent = `Reporting: ${item.title}`;
      if (window.openUniLoopModal) window.openUniLoopModal('cardReportModal', triggerEl);
    }
  }

  function openDetailPopup(item, basePath, triggerEl) {
    if (!item || !detailModal) return;
    activeModalItem = item;

    const imgEl = document.getElementById('detailModalImage');
    const titleEl = document.getElementById('detailModalTitle');
    const modeEl = document.getElementById('detailModalModeBadge');
    const statusEl = document.getElementById('detailModalStatusBadge');
    const exchangeEl = document.getElementById('detailModalExchange');
    const descEl = document.getElementById('detailModalDescription');
    const catEl = document.getElementById('detailModalCategory');
    const subEl = document.getElementById('detailModalSubject');
    const courseEl = document.getElementById('detailModalCourse');
    const condEl = document.getElementById('detailModalCondition');
    const ownerEl = document.getElementById('detailModalOwner');
    const ownerAvatarEl = document.getElementById('detailModalOwnerAvatar');
    const saveBtn = document.getElementById('detailModalSaveBtn');
    const reqForm = document.getElementById('detailModalRequestForm');

    if (imgEl) {
      imgEl.src = `${basePath}${item.image}`;
      imgEl.alt = item.title;
    }
    if (titleEl) titleEl.textContent = item.title;
    if (modeEl) {
      modeEl.textContent = formatModeLabel(item.mode);
      modeEl.className = `badge badge-${item.mode}`;
    }
    if (statusEl) {
      statusEl.textContent = formatStatusLabel(item.status);
      statusEl.className = `badge badge-${item.status}`;
    }
    if (exchangeEl) exchangeEl.textContent = getExchangeSummary(item);
    if (descEl) descEl.textContent = item.description;
    if (catEl) catEl.textContent = item.category;
    if (subEl) subEl.textContent = item.subject;
    if (courseEl) courseEl.textContent = item.courseCode;
    if (condEl) condEl.textContent = item.conditionRating ? `★ ${item.conditionRating}/5 · ${item.condition}` : item.condition;
    if (ownerEl) ownerEl.textContent = item.ownerDisplayName;
    if (ownerAvatarEl) ownerAvatarEl.textContent = item.ownerDisplayName.charAt(0).toUpperCase();
    if (saveBtn) saveBtn.textContent = savedIds.has(item.id) ? 'Saved' : 'Save';
    if (reqForm) {
      reqForm.hidden = true;
      reqForm.reset();
    }

    if (window.openUniLoopModal) window.openUniLoopModal('listingDetailModal', triggerEl);
  }

  function attachCardGridActions(gridEl, basePath) {
    if (!gridEl) return;
    gridEl.addEventListener('click', (e) => {
      const saveBtn = e.target.closest('[data-card-save]');
      if (saveBtn) {
        const id = Number(saveBtn.getAttribute('data-card-save'));
        if (savedIds.has(id)) {
          savedIds.delete(id);
          if (window.UniLoopToast) window.UniLoopToast('Removed from Saved Resources.', 'info');
        } else {
          savedIds.add(id);
          if (window.UniLoopToast) window.UniLoopToast('Saved to your Saved Resources.', 'success');
        }
        syncCardSaveButtons(id);
        return;
      }

      const detailBtn = e.target.closest('[data-card-detail]');
      if (detailBtn) {
        const id = Number(detailBtn.getAttribute('data-card-detail'));
        const item = data.listings.find((l) => l.id === id);
        openDetailPopup(item, basePath, detailBtn);
        return;
      }

      const reportBtn = e.target.closest('[data-card-report]');
      if (reportBtn) {
        const id = Number(reportBtn.getAttribute('data-card-report'));
        const item = data.listings.find((l) => l.id === id);
        openReportPopup(item, reportBtn);
      }
    });
  }

  if (detailModal) {
    const reqToggle = document.getElementById('detailModalRequestToggle');
    const reqForm = document.getElementById('detailModalRequestForm');
    const saveBtn = document.getElementById('detailModalSaveBtn');
    const reportBtn = document.getElementById('detailModalReportBtn');

    if (reqToggle && reqForm) {
      reqToggle.addEventListener('click', () => {
        reqForm.hidden = !reqForm.hidden;
        if (!reqForm.hidden) {
          const input = document.getElementById('detailModalRequestMsg');
          if (input) input.focus();
        }
      });

      reqForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const input = document.getElementById('detailModalRequestMsg');
        if (input && !input.value.trim()) {
          if (window.UniLoopToast) window.UniLoopToast('Please enter a message for the owner.', 'info');
          return;
        }
        reqForm.reset();
        reqForm.hidden = true;
        if (window.closeUniLoopModal) window.closeUniLoopModal('listingDetailModal');
        if (window.UniLoopToast) window.UniLoopToast('Request sent to the owner!', 'success');
      });
    }

    if (saveBtn) {
      saveBtn.addEventListener('click', () => {
        if (!activeModalItem) return;
        const id = activeModalItem.id;
        if (savedIds.has(id)) {
          savedIds.delete(id);
          saveBtn.textContent = 'Save';
          if (window.UniLoopToast) window.UniLoopToast('Removed from Saved Resources.', 'info');
        } else {
          savedIds.add(id);
          saveBtn.textContent = 'Saved';
          if (window.UniLoopToast) window.UniLoopToast('Saved to your Saved Resources.', 'success');
        }
        syncCardSaveButtons(id);
      });
    }

    if (reportBtn) {
      reportBtn.addEventListener('click', () => {
        if (!activeModalItem) return;
        if (window.closeUniLoopModal) window.closeUniLoopModal('listingDetailModal');
        openReportPopup(activeModalItem, reportBtn);
      });
    }
  }

  if (reportForm) {
    reportForm.addEventListener('submit', (e) => {
      e.preventDefault();
      if (reportReasonEl && !reportReasonEl.value) {
        if (window.UniLoopToast) window.UniLoopToast('Please select a reason for reporting.', 'info');
        return;
      }
      reportForm.reset();
      if (window.closeUniLoopModal) window.closeUniLoopModal('cardReportModal');
      if (window.UniLoopToast) window.UniLoopToast('Report submitted for moderator review.', 'success');
    });
  }

  // =========================================================
  // STUDENT DASHBOARD 3-ITEM EXPLORE PREVIEW (student/dashboard.php)
  // =========================================================
  const dashExploreGrid = document.getElementById('dashboardExploreGrid');
  if (dashExploreGrid) {
    dashExploreGrid.innerHTML = data.listings
      .slice(0, 3)
      .map((item) => renderListingCard(item, 'h3', { showActions: true, basePath: '../' }))
      .join('');

    attachCardGridActions(dashExploreGrid, '../');
  }

  // =========================================================
  // STUDENT SAVED RESOURCES GRID (student/saved.php)
  // =========================================================
  const savedGridEl = document.getElementById('savedGrid');
  if (savedGridEl) {
    attachCardGridActions(savedGridEl, '../');
  }

  // =========================================================
  // EXPLORE / BROWSE PAGE (explore.php & student/explore.php)
  // =========================================================
  const grid = document.getElementById('listingsGrid');
  if (grid) {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const modeFilter = document.getElementById('modeFilter');
    const sortSelect = document.getElementById('sortSelect');
    const resultsCount = document.getElementById('resultsCount');
    const emptyState = document.getElementById('emptyState');
    const resetBtn = document.getElementById('resetFiltersBtn');
    const loadMoreBtn = document.getElementById('loadMoreBtn');

    let visibleLimit = 6;

    function renderExplore() {
      const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
      const cat = categoryFilter ? categoryFilter.value : 'all';
      const mode = modeFilter ? modeFilter.value : 'all';
      const sort = sortSelect ? sortSelect.value : 'newest';

      let filtered = data.listings.filter((item) => {
        const matchesQuery =
          !q ||
          item.title.toLowerCase().includes(q) ||
          item.description.toLowerCase().includes(q) ||
          item.subject.toLowerCase().includes(q) ||
          item.courseCode.toLowerCase().includes(q);
        const matchesCat = cat === 'all' || item.category === cat;
        const matchesMode = mode === 'all' || item.mode === mode;
        return matchesQuery && matchesCat && matchesMode;
      });

      if (sort === 'newest') {
        filtered.sort((a, b) => b.createdAt.localeCompare(a.createdAt));
      } else if (sort === 'title') {
        filtered.sort((a, b) => a.title.localeCompare(b.title));
      }

      if (resultsCount) {
        resultsCount.textContent = `Showing ${Math.min(visibleLimit, filtered.length)} of ${filtered.length} resources`;
      }

      if (filtered.length === 0) {
        grid.innerHTML = '';
        if (emptyState) emptyState.hidden = false;
        if (loadMoreBtn) loadMoreBtn.hidden = true;
        return;
      }

      if (emptyState) emptyState.hidden = true;
      const slice = filtered.slice(0, visibleLimit);

      const gridBasePath = grid.getAttribute('data-base-path') || '';
      grid.innerHTML = slice
        .map((item) => renderListingCard(item, 'h2', { showActions: true, basePath: gridBasePath }))
        .join('');

      if (loadMoreBtn) {
        loadMoreBtn.hidden = filtered.length <= visibleLimit;
      }
    }

    [searchInput, categoryFilter, modeFilter, sortSelect].forEach((el) => {
      if (!el) return;
      el.addEventListener('input', () => {
        visibleLimit = 6;
        renderExplore();
      });
      el.addEventListener('change', () => {
        visibleLimit = 6;
        renderExplore();
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (categoryFilter) categoryFilter.value = 'all';
        if (modeFilter) modeFilter.value = 'all';
        if (sortSelect) sortSelect.value = 'newest';
        visibleLimit = 6;
        renderExplore();
      });
    }

    if (loadMoreBtn) {
      loadMoreBtn.addEventListener('click', () => {
        visibleLimit += 6;
        renderExplore();
      });
    }

    renderExplore();
    attachCardGridActions(grid, grid.getAttribute('data-base-path') || '');
  }

  // =========================================================
  // LISTING DETAILS PAGE (listing.php)
  // =========================================================
  const detailContainer = document.getElementById('listingDetailContainer');
  if (detailContainer) {
    const params = new URLSearchParams(window.location.search);
    const idParam = Number(params.get('id'));
    const item = data.listings.find((l) => l.id === idParam) || data.listings[0];

    document.title = `${item.title} — UniLoop`;

    const imgEl = document.getElementById('detailImage');
    const titleEl = document.getElementById('detailTitle');
    const modeBadgeEl = document.getElementById('detailModeBadge');
    const statusBadgeEl = document.getElementById('detailStatusBadge');
    const exchangeEl = document.getElementById('detailExchange');
    const descEl = document.getElementById('detailDescription');
    const categoryEl = document.getElementById('detailCategory');
    const subjectEl = document.getElementById('detailSubject');
    const courseEl = document.getElementById('detailCourse');
    const conditionEl = document.getElementById('detailCondition');
    const ownerEl = document.getElementById('detailOwner');
    const ownerAvatarEl = document.getElementById('detailOwnerAvatar');
    const breadcrumbTitle = document.getElementById('breadcrumbTitle');

    if (imgEl) {
      imgEl.src = item.image;
      imgEl.alt = item.title;
    }
    if (titleEl) titleEl.textContent = item.title;
    if (breadcrumbTitle) breadcrumbTitle.textContent = item.title;
    if (modeBadgeEl) {
      modeBadgeEl.textContent = formatModeLabel(item.mode);
      modeBadgeEl.className = `badge badge-${item.mode}`;
    }
    if (statusBadgeEl) {
      statusBadgeEl.textContent = formatStatusLabel(item.status);
      statusBadgeEl.className = `badge badge-${item.status}`;
    }
    if (exchangeEl) exchangeEl.textContent = getExchangeSummary(item);
    if (descEl) descEl.textContent = item.description;
    if (categoryEl) categoryEl.textContent = item.category;
    if (subjectEl) subjectEl.textContent = item.subject;
    if (courseEl) courseEl.textContent = item.courseCode;
    if (conditionEl) conditionEl.textContent = item.condition;
    if (ownerEl) ownerEl.textContent = item.ownerDisplayName;
    if (ownerAvatarEl) ownerAvatarEl.textContent = item.ownerDisplayName.charAt(0).toUpperCase();

    const saveBtn = document.getElementById('saveResourceBtn');
    if (saveBtn) {
      let isSaved = false;
      saveBtn.addEventListener('click', () => {
        isSaved = !isSaved;
        saveBtn.textContent = isSaved ? 'Saved' : 'Save Resource';
        saveBtn.setAttribute('aria-pressed', String(isSaved));
        if (window.UniLoopToast) {
          window.UniLoopToast(
            isSaved
              ? 'Added to Saved Resources.'
              : 'Removed from Saved Resources.',
            'info'
          );
        }
      });
    }

    const requestForm = document.getElementById('demoRequestForm');
    if (requestForm) {
      requestForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (window.closeUniLoopModal) window.closeUniLoopModal('requestModal');
        requestForm.reset();
        if (window.UniLoopToast) {
          window.UniLoopToast('Request sent. The owner will review your request shortly.', 'success');
        }
      });
    }
  }
})();
