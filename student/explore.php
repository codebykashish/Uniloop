<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Resources — UniLoop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/tokens.css">
  <link rel="stylesheet" href="../assets/css/base.css">
  <link rel="stylesheet" href="../assets/css/components.css">
  <link rel="stylesheet" href="../assets/css/pages.css">
  <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
  <header class="app-topbar">
    <a class="brand-logo" href="../index.php">Uni<span class="brand-logo__accent">Loop</span></a>
    <button class="nav-toggle" type="button" data-sidebar-toggle aria-expanded="false" aria-label="Toggle student menu">Menu</button>
  </header>

  <div class="app-shell">
    <aside class="app-sidebar" data-app-sidebar aria-label="Student navigation">
      <a class="brand-logo" href="../index.php">
        Uni<span class="brand-logo__accent">Loop</span>
      </a>
      <div class="app-sidebar__role">Student Area</div>
      <nav class="sidebar-nav">
        <a class="sidebar-link" href="dashboard.php">Dashboard</a>
        <a class="sidebar-link is-active" href="explore.php">Explore</a>
        <a class="sidebar-link" href="listings.php">My Listings</a>
        <a class="sidebar-link" href="requests.php">My Requests</a>
        <a class="sidebar-link" href="received-requests.php">Received Requests</a>
        <a class="sidebar-link" href="saved.php">Saved Resources</a>
        <a class="sidebar-link" href="profile.php">My Profile</a>
      </nav>
      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../index.php">Public Home</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <h1 class="page-header__title">Explore Campus Materials</h1>
          <p class="text-muted" style="margin-bottom: 0;">Browse textbooks, notes and lab kits shared by fellow students.</p>
        </div>
        <span id="resultsCount" class="text-muted" style="font-size: 0.875rem; font-weight: 600;"></span>
      </div>

      <div class="explore-side-layout">
        <!-- Side Filter Panel -->
        <aside class="side-filter-panel" aria-label="Filter listings">
          <div class="side-filter-panel__title">Filter Resources</div>

          <div class="form-group">
            <label class="form-label" for="searchInput">Search</label>
            <input class="form-input" type="search" id="searchInput" placeholder="Title, subject, code...">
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
              <option value="borrow">Borrow (Free)</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="sortSelect">Sort By</label>
            <select class="form-select" id="sortSelect">
              <option value="newest">Newest First</option>
              <option value="title">Title (A–Z)</option>
            </select>
          </div>

          <button id="resetFiltersBtn" class="btn btn-outline btn-sm btn-block" type="button">Reset Filters</button>
        </aside>

        <!-- Listings Grid -->
        <div>
          <div id="listingsGrid" class="listings-grid" data-base-path="../"></div>

          <div id="emptyState" class="empty-state" hidden>
            <h2 class="empty-state__title">No matching resources found</h2>
            <p class="text-muted">Try clearing one or more filters to see all available listings.</p>
          </div>

          <div style="display: flex; justify-content: center; margin-top: 28px;">
            <button id="loadMoreBtn" class="btn btn-outline" type="button" hidden>Load More</button>
          </div>
        </div>
      </div>
    </main>
  </div>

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

  <script src="../data/mock-data.js"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/marketplace.js"></script>
</body>
</html>
