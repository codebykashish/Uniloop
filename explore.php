<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Marketplace — UniLoop</title>
  <meta name="description" content="Browse textbooks, lecture notes, lab manuals, past papers and stationery shared by fellow students.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/pages.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <header class="site-header">
    <div class="container site-header__inner">
      <a class="brand-logo" href="index.php" aria-label="UniLoop Home">
        Uni<span class="brand-logo__accent">Loop</span>
      </a>

      <nav class="site-nav" aria-label="Primary navigation">
        <ul class="site-nav__links">
          <li><a class="site-nav__link" href="index.php">Home</a></li>
          <li><a class="site-nav__link" href="explore.php" aria-current="page">Explore</a></li>
          <li><a class="site-nav__link" href="index.php#how-it-works">How It Works</a></li>
          <li><a class="site-nav__link" href="index.php#about">About</a></li>
        </ul>
        <div class="site-nav__actions">
          <a class="btn btn-outline btn-sm" href="login.php">Log In</a>
          <a class="btn btn-primary btn-sm" href="register.php">Sign Up</a>
        </div>
      </nav>

      <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle navigation menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>
    </div>

    <div id="mobile-menu" class="mobile-menu" data-mobile-menu>
      <ul class="mobile-menu__links">
        <li><a class="mobile-menu__link" href="index.php">Home</a></li>
        <li><a class="mobile-menu__link" href="explore.php">Explore</a></li>
        <li><a class="mobile-menu__link" href="index.php#how-it-works">How It Works</a></li>
        <li><a class="mobile-menu__link" href="index.php#about">About</a></li>
      </ul>
      <div class="mobile-menu__actions">
        <a class="btn btn-outline btn-block" href="login.php">Log In</a>
        <a class="btn btn-primary btn-block" href="register.php">Sign Up</a>
      </div>
    </div>
  </header>

  <main id="main-content">
    <section class="page-banner">
      <div class="container">
        <span class="demo-pill">Campus Marketplace</span>
        <h1 style="margin-top: 12px;">Explore Campus Resources</h1>
        <p class="text-muted" style="margin-bottom: 0;">Search textbooks, lecture notes, lab manuals, past papers and study materials shared by fellow students.</p>
      </div>
    </section>

    <section class="section-sm">
      <div class="container">
        <!-- Search & Filter Bar -->
        <div class="filter-bar" role="search" aria-label="Filter academic resources">
          <div class="form-group">
            <label class="form-label" for="searchInput">Search</label>
            <input class="form-input" type="search" id="searchInput" placeholder="Search textbooks, subjects, course codes...">
          </div>

          <div class="form-group">
            <label class="form-label" for="categoryFilter">Category</label>
            <select class="form-select" id="categoryFilter">
              <option value="all">All Categories</option>
              <option value="Textbooks">Textbooks</option>
              <option value="Lecture Notes">Lecture Notes</option>
              <option value="Lab Manuals">Lab Manuals</option>
              <option value="Past Papers">Past Papers</option>
              <option value="Stationery">Stationery</option>
              <option value="Other Study Materials">Other Study Materials</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="modeFilter">Exchange Mode</label>
            <select class="form-select" id="modeFilter">
              <option value="all">All Modes</option>
              <option value="sell">Sell</option>
              <option value="swap">Swap</option>
              <option value="borrow">Borrow</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="sortSelect">Sort By</label>
            <select class="form-select" id="sortSelect">
              <option value="newest">Newest First</option>
              <option value="title">Title (A–Z)</option>
            </select>
          </div>
        </div>

        <div class="results-meta">
          <span id="resultsCount">Loading resources...</span>
        </div>

        <div id="listingsGrid" class="listings-grid"></div>

        <div id="emptyState" class="empty-state" hidden>
          <h2 class="empty-state__title">No matching resources found</h2>
          <p class="text-muted">Try adjusting your search keywords, category, or exchange mode filter.</p>
          <button id="resetFiltersBtn" class="btn btn-secondary" type="button">Reset All Filters</button>
        </div>

        <div class="pagination-bar">
          <button id="loadMoreBtn" class="btn btn-outline" type="button" hidden>Load More Resources</button>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="site-footer__grid">
        <div>
          <a class="brand-logo brand-logo--light" href="index.php">
            Uni<span class="brand-logo__accent">Loop</span>
          </a>
          <p class="site-footer__desc">Making student resources more affordable, accessible and connected.</p>
          <span class="site-footer__tagline">Buy. Sell. Swap. Share.</span>
        </div>

        <div>
          <h3 class="site-footer__heading">Quick Links</h3>
          <ul class="site-footer__list">
            <li><a href="index.php">Home</a></li>
            <li><a href="explore.php">Explore</a></li>
            <li><a href="index.php#how-it-works">How It Works</a></li>
            <li><a href="register.php">Sign Up</a></li>
          </ul>
        </div>

        <div>
          <h3 class="site-footer__heading">Contact Us</h3>
          <ul class="site-footer__list">
            <li>Official contact email: [Placeholder — university contact email]</li>
            <li>Campus handover arranged directly by students.</li>
          </ul>
        </div>
      </div>

      <div class="site-footer__bottom">
        <span>© 2026 UniLoop — UniLoop.</span>
        <div class="site-footer__legal">
          <a href="#privacy-placeholder" onclick="UniLoopToast('Privacy Policy.', 'info'); return false;">Privacy Policy</a>
          <a href="#terms-placeholder" onclick="UniLoopToast('Terms of Use.', 'info'); return false;">Terms</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Listing Details Popup Modal -->
  <div id="listingDetailModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
    <div class="modal modal--detail">
      <div class="modal__header">
        <div style="display: flex; align-items: center; gap: 8px;">
          <span id="detailModalModeBadge" class="badge badge-sell">Sell</span>
          <span id="detailModalStatusBadge" class="badge badge-available">Available</span>
        </div>
        <button class="modal__close" type="button" data-close-modal="listingDetailModal" aria-label="Close modal">&times;</button>
      </div>

      <div class="detail-modal-grid">
        <div class="detail-modal-media">
          <img id="detailModalImage" src="" alt="Resource preview">
        </div>

        <div>
          <h2 id="detailModalTitle" style="font-size: 1.35rem; margin-bottom: 6px;"></h2>
          <div id="detailModalExchange" style="font-size: 1.125rem; font-weight: 800; color: var(--color-purple); margin-bottom: 10px;"></div>
          <p id="detailModalDescription" class="text-muted" style="font-size: 0.9375rem; margin-bottom: 0;"></p>

          <div class="detail-modal-specs">
            <div>
              <span class="detail-modal-spec-label">Category</span>
              <strong id="detailModalCategory"></strong>
            </div>
            <div>
              <span class="detail-modal-spec-label">Subject</span>
              <strong id="detailModalSubject"></strong>
            </div>
            <div>
              <span class="detail-modal-spec-label">Course Code</span>
              <strong id="detailModalCourse"></strong>
            </div>
            <div>
              <span class="detail-modal-spec-label">Condition</span>
              <strong id="detailModalCondition"></strong>
            </div>
          </div>

          <div class="owner-card" style="margin-bottom: 14px; padding: 12px 14px;">
            <div id="detailModalOwnerAvatar" class="avatar-circle" aria-hidden="true">K</div>
            <div>
              <strong id="detailModalOwner" style="display: block; font-size: 0.9375rem;"></strong>
              <span class="text-muted" style="font-size: 0.8125rem;">Campus handover arranged directly by students</span>
            </div>
          </div>

          <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
            <button id="detailModalRequestToggle" class="btn btn-primary btn-sm" type="button">Request Resource</button>
            <button id="detailModalSaveBtn" class="btn btn-outline btn-sm" type="button">Save</button>
            <button id="detailModalReportBtn" class="card-report-btn" type="button">Report listing</button>
          </div>

          <form id="detailModalRequestForm" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--color-border);" hidden>
            <div class="form-group" style="margin-bottom: 10px;">
              <label class="form-label" for="detailModalRequestMsg">Message to Owner</label>
              <textarea class="form-textarea" id="detailModalRequestMsg" rows="2" placeholder="Suggest a campus meeting time or swap offer..." required></textarea>
            </div>
            <button class="btn btn-primary btn-sm" type="submit">Send Request</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Report Listing Modal -->
  <div id="cardReportModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="cardReportTitle">
    <div class="modal">
      <div class="modal__header">
        <h2 id="cardReportTitle" style="font-size: 1.2rem; margin: 0;">Report Listing</h2>
        <button class="modal__close" type="button" data-close-modal="cardReportModal" aria-label="Close modal">&times;</button>
      </div>
      <p id="cardReportTarget" class="text-muted" style="font-size: 0.875rem; margin-bottom: 16px;"></p>
      <form id="cardReportForm" novalidate>
        <div class="form-group">
          <label class="form-label" for="cardReportReason">Reason</label>
          <select class="form-select" id="cardReportReason" required>
            <option value="">Select a reason</option>
            <option value="Inaccurate description">Inaccurate description or condition</option>
            <option value="Incorrect category">Incorrect category or course code</option>
            <option value="Duplicate listing">Duplicate listing</option>
            <option value="Prohibited item">Prohibited or non-academic item</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="cardReportDetails">Details (Optional)</label>
          <textarea class="form-textarea" id="cardReportDetails" rows="3" placeholder="Share any helpful context..."></textarea>
        </div>
        <div class="modal__actions">
          <button class="btn btn-outline" type="button" data-close-modal="cardReportModal">Cancel</button>
          <button class="btn btn-primary" type="submit">Submit Report</button>
        </div>
      </form>
    </div>
  </div>

  <script src="data/mock-data.js"></script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/marketplace.js"></script>
</body>
</html>
