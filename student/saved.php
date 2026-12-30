<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saved Resources — UniLoop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        <a class="sidebar-link" href="explore.php">Explore</a>
        <a class="sidebar-link" href="listings.php">My Listings</a>
        <a class="sidebar-link" href="requests.php">My Requests</a>
        <a class="sidebar-link" href="received-requests.php">Received Requests</a>
        <a class="sidebar-link is-active" href="saved.php">Saved Resources</a>
        <a class="sidebar-link" href="profile.php">My Profile</a>
      </nav>
      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <h1 class="page-header__title">Saved Resources</h1>
          <p class="text-muted" style="margin-bottom: 0;">Bookmarked study materials for quick access.</p>
        </div>
        <a class="btn btn-secondary" href="../explore.php">Browse Marketplace</a>
      </div>

      <div id="savedGrid" class="listings-grid">
        <article class="listing-card">
          <div class="listing-card__media">
            <img src="../assets/images/feature-resources.jpg" alt="Introduction to Algorithms">
            <span class="badge badge-sell listing-card__mode-badge">Sell</span>
          </div>
          <div class="listing-card__body">
            <div class="listing-card__top-row">
              <span class="listing-card__price">LKR 3,200</span>
              <span class="listing-card__rating">★ 4/5</span>
            </div>
            <h2 class="listing-card__title">Introduction to Algorithms (4th Ed.)</h2>
            <p class="listing-card__sub">CS2040 · Textbooks</p>
            <div class="listing-card__footer">
              <button class="btn btn-outline btn-sm" type="button" data-card-detail="101">View Details</button>
              <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-saved">Remove</button>
            </div>
          </div>
        </article>

        <article class="listing-card">
          <div class="listing-card__media">
            <img src="../assets/images/feature-community.jpg" alt="Linear Algebra Lecture Notes">
            <span class="badge badge-swap listing-card__mode-badge">Swap</span>
          </div>
          <div class="listing-card__body">
            <div class="listing-card__top-row">
              <span class="listing-card__price listing-card__price--swap">Open to Swap</span>
              <span class="listing-card__rating">★ 5/5</span>
            </div>
            <h2 class="listing-card__title">Linear Algebra &amp; Differential Equations Notes</h2>
            <p class="listing-card__sub">MA1020 · Swap for Probability &amp; Statistics notes</p>
            <div class="listing-card__footer">
              <button class="btn btn-outline btn-sm" type="button" data-card-detail="102">View Details</button>
              <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-saved">Remove</button>
            </div>
          </div>
        </article>

        <article class="listing-card">
          <div class="listing-card__media">
            <img src="../assets/images/feature-exchange.jpg" alt="Organic Chemistry Lab Manual">
            <span class="badge badge-borrow listing-card__mode-badge">Borrow · Free</span>
          </div>
          <div class="listing-card__body">
            <div class="listing-card__top-row">
              <span class="listing-card__price listing-card__price--free">Free to Borrow</span>
              <span class="listing-card__rating">★ 4/5</span>
            </div>
            <h2 class="listing-card__title">Organic Chemistry Lab Manual &amp; Goggles</h2>
            <p class="listing-card__sub">CH1105 · Lab Manuals</p>
            <div class="listing-card__footer">
              <button class="btn btn-outline btn-sm" type="button" data-card-detail="103">View Details</button>
              <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-saved">Remove</button>
            </div>
          </div>
        </article>
      </div>

      <div id="savedEmpty" class="empty-state" hidden>
        <h2 class="empty-state__title">No saved resources</h2>
        <p class="text-muted">Explore the marketplace and save textbooks or notes to compare later.</p>
        <a class="btn btn-primary" href="../explore.php">Browse Marketplace</a>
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
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
