<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — UniLoop</title>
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
        <a class="sidebar-link is-active" href="dashboard.php">Dashboard</a>
        <a class="sidebar-link" href="explore.php">Explore</a>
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
          <h1 class="page-header__title">Dashboard</h1>
          <p class="text-muted" style="margin-bottom: 0;">Welcome back, Maya. Quick access to your listings, requests and campus materials.</p>
        </div>
      </div>

      <!-- Clean Scannable Summary Strip -->
      <section class="overview-strip" aria-label="Account summary">
        <a class="overview-metric" href="listings.php">
          <span class="overview-metric__num">4</span>
          <span class="overview-metric__label">Active Listings</span>
        </a>
        <a class="overview-metric" href="received-requests.php">
          <span class="overview-metric__num">3</span>
          <span class="overview-metric__label">Incoming Requests</span>
        </a>
        <a class="overview-metric" href="requests.php">
          <span class="overview-metric__num">4</span>
          <span class="overview-metric__label">Sent Requests</span>
        </a>
        <a class="overview-metric" href="saved.php">
          <span class="overview-metric__num">3</span>
          <span class="overview-metric__label">Saved Items</span>
        </a>
      </section>

      <!-- Box-Box Action Cards -->
      <section class="dash-action-grid" aria-label="Quick actions">
        <a class="dash-action-card dash-action-card--add" href="listings.php?add=1">
          <span class="dash-action-card__circle" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
          </span>
          <strong>Add Listing</strong>
          <span>Post a book or notes</span>
        </a>

        <a class="dash-action-card" href="explore.php">
          <span class="dash-action-card__circle" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
          </span>
          <strong>Explore Materials</strong>
          <span>Browse campus listings</span>
        </a>

        <a class="dash-action-card" href="received-requests.php">
          <span class="dash-action-card__circle" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
          </span>
          <strong>Received Requests</strong>
          <span>2 pending replies</span>
        </a>

        <a class="dash-action-card" href="profile.php">
          <span class="dash-action-card__circle" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
          </span>
          <strong>My Profile</strong>
          <span>Photo &amp; campus info</span>
        </a>
      </section>

      <!-- Explore Preview Cards inside Dashboard -->
      <section style="margin-top: 32px;" aria-label="Explore campus materials">
        <div class="overview-section-head">
          <h2>From Explore</h2>
          <a href="explore.php" style="font-size: 0.875rem; font-weight: 600;">See all</a>
        </div>
        <div id="dashboardExploreGrid" class="listings-grid"></div>
      </section>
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
