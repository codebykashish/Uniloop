/* UniLoop Marketplace Browse & Listing Details (Mock Data Only) */
(function () {
  'use strict';

  const data = window.UNILOOP_MOCK_DATA;
  if (!data) return;

  function formatModeLabel(mode) {
    if (mode === 'sell') return 'Sell';
    if (mode === 'swap') return 'Swap';
    if (mode === 'borrow') return 'Borrow';
    return mode;
  }

  function formatStatusLabel(status) {
    return status.charAt(0).toUpperCase() + status.slice(1);
  }

  function getExchangeSummary(item) {
    if (item.mode === 'sell') return item.price || 'Price on request';
    if (item.mode === 'swap') return item.swapPreference || 'Open to academic swap';
    if (item.mode === 'borrow') return item.expectedReturn ? `Return by ${item.expectedReturn}` : 'Short-term borrow';
    return '';
  }

  function renderListingCard(item) {
    return `
      <article class="listing-card">
        <div class="listing-card__media">
          <img src="${item.image}" alt="${item.title}">
        </div>
        <div class="listing-card__body">
          <div class="listing-card__meta">
            <span class="listing-card__category">${item.category} · ${item.courseCode}</span>
            <span class="badge badge-${item.mode}">${formatModeLabel(item.mode)}</span>
          </div>
          <h3 class="listing-card__title">${item.title}</h3>
          <p class="listing-card__detail">${getExchangeSummary(item)}</p>
          <p class="listing-card__sub">${item.subject} · ${item.condition}</p>
          <div class="listing-card__footer">
            <span class="badge badge-${item.status}">${formatStatusLabel(item.status)}</span>
            <a class="btn btn-primary btn-sm" href="listing.php?id=${item.id}">View Details</a>
          </div>
        </div>
      </article>`;
  }

  // =========================================================
  // LANDING PAGE 3-ITEM EXPLORE PREVIEW (index.php)
  // =========================================================
  constGrid = document.getElementById('explorePreviewGrid');
  if (previewGrid) {
   Grid.innerHTML = data.listings.slice(0, 3).map(renderListingCard).join('');
  }

  // =========================================================
  // EXPLORE / BROWSE PAGE (explore.php)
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

      grid.innerHTML = slice
        .map(
          (item) => `
        <article class="listing-card">
          <div class="listing-card__media">
            <img src="${item.image}" alt="${item.title}">
          </div>
          <div class="listing-card__body">
            <div class="listing-card__meta">
              <span class="listing-card__category">${item.category} · ${item.courseCode}</span>
              <span class="badge badge-${item.mode}">${formatModeLabel(item.mode)}</span>
            </div>
            <h2 class="listing-card__title">${item.title}</h2>
            <p class="listing-card__detail">${getExchangeSummary(item)}</p>
            <p class="listing-card__sub">${item.subject} · ${item.condition}</p>
            <div class="listing-card__footer">
              <span class="badge badge-${item.status}">${formatStatusLabel(item.status)}</span>
              <a class="btn btn-primary btn-sm" href="listing.php?id=${item.id}">View Details</a>
            </div>
          </div>
        </article>`
        )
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
