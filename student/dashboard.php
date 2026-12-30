<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard — UniLoop</title>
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
        <a class="sidebar-link is-active" href="dashboard.php">Overview</a>
        <a class="sidebar-link" href="listings.php">My Listings</a>
        <a class="sidebar-link" href="listing-form.php">Add Listing</a>
        <a class="sidebar-link" href="requests.php">My Requests</a>
        <a class="sidebar-link" href="received-requests.php">Received Requests</a>
        <a class="sidebar-link" href="saved.php">Saved Resources</a>
        <a class="sidebar-link" href="profile.php">My Profile</a>
        <a class="sidebar-link" href="report.php">Report Listing</a>
      </nav>

      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../explore.php">Browse Marketplace</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <span class="demo-pill" style="margin-bottom: 8px;">Student Overview</span>
          <h1 class="page-header__title">Welcome back, Maya</h1>
          <p class="text-muted" style="margin-bottom: 0;">Manage your shared materials, requests and saved items from one place.</p>
        </div>
        <a class="btn btn-primary" href="listing-form.php">+ Post a Resource</a>
      </div>

      <!-- 4 Simple Clickable Overview Cards -->
      <section class="stats-grid" aria-label="Quick summary">
        <a class="stat-card" href="listings.php">
          <span class="stat-card__label">My Listings</span>
          <span class="stat-card__value">4</span>
          <span class="stat-card__hint">Manage listings →</span>
        </a>
        <a class="stat-card" href="received-requests.php">
          <span class="stat-card__label">Incoming Requests</span>
          <span class="stat-card__value">2</span>
          <span class="stat-card__hint">Review &amp; respond →</span>
        </a>
        <a class="stat-card" href="requests.php">
          <span class="stat-card__label">My Requests</span>
          <span class="stat-card__value">4</span>
          <span class="stat-card__hint">Track status →</span>
        </a>
        <a class="stat-card" href="saved.php">
          <span class="stat-card__label">Saved Items</span>
          <span class="stat-card__value">3</span>
          <span class="stat-card__hint">View saved →</span>
        </a>
      </section>

      <!-- Clear 3-Step Action Guide -->
      <h2 style="font-size: 1.125rem; margin-bottom: 16px;">What would you like to do?</h2>
      <section class="quick-actions-grid" aria-label="Quick actions">
        <a class="action-tile" href="listing-form.php">
          <div class="action-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          </div>
          <h3>Share a Resource</h3>
          <p>Post a textbook, notes or lab kit to sell, swap or lend.</p>
        </a>

        <a class="action-tile" href="../explore.php">
          <div class="action-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </div>
          <h3>Find Study Materials</h3>
          <p>Search campus listings by course code, subject or mode.</p>
        </a>

        <a class="action-tile" href="received-requests.php">
          <div class="action-tile__icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          </div>
          <h3>Check Requests</h3>
          <p>Accept or decline incoming requests from fellow students.</p>
        </a>
      </section>

      <!-- Minimal Recent Activity -->
      <section class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
          <h2 style="font-size: 1.125rem; margin: 0;">Recent Activity</h2>
          <a href="requests.php" style="font-size: 0.875rem; font-weight: 600;">See all →</a>
        </div>
        <div class="activity-list">
          <div class="activity-item">
            <div>
              <div class="activity-item__title">Nadeesha Gamage requested Web Engineering Notes</div>
              <div class="activity-item__sub">Received Request · 2026-12-29</div>
            </div>
            <span class="badge badge-pending">Pending</span>
          </div>
          <div class="activity-item">
            <div>
              <div class="activity-item__title">You requested Introduction to Algorithms (4th Ed.)</div>
              <div class="activity-item__sub">My Request · 2026-12-28</div>
            </div>
            <span class="badge badge-pending">Pending</span>
          </div>
          <div class="activity-item">
            <div>
              <div class="activity-item__title">Dilan Fernando accepted Organic Chemistry Lab Manual</div>
              <div class="activity-item__sub">My Request · 2026-12-26</div>
            </div>
            <span class="badge badge-accepted">Accepted</span>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
