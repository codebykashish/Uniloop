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
          <h1 class="page-header__title">Welcome back, Maya</h1>
          <p class="text-muted" style="margin-bottom: 0;">Here is what is happening across your listings and requests.</p>
        </div>
        <a class="btn btn-primary" href="listings.php?add=1">+ Add Listing</a>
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

      <div class="overview-grid">
        <!-- Left Column: Incoming Requests Needing Action -->
        <section class="card">
          <div class="overview-section-head">
            <h2>Incoming Requests</h2>
            <a href="received-requests.php" style="font-size: 0.875rem; font-weight: 600;">View by product</a>
          </div>

          <div class="overview-list-row">
            <div>
              <strong style="display: block; color: var(--color-navy); font-size: 0.9375rem;">Web Engineering Notes &amp; Cheat Sheets</strong>
              <span class="text-muted" style="font-size: 0.8125rem;">Nadeesha Gamage · Dec 29</span>
            </div>
            <span class="badge badge-pending">Pending</span>
          </div>

          <div class="overview-list-row">
            <div>
              <strong style="display: block; color: var(--color-navy); font-size: 0.9375rem;">Discrete Mathematics Textbook</strong>
              <span class="text-muted" style="font-size: 0.8125rem;">Supun Rathnayake · Dec 27</span>
            </div>
            <span class="badge badge-pending">Pending</span>
          </div>

          <div class="overview-list-row">
            <div>
              <strong style="display: block; color: var(--color-navy); font-size: 0.9375rem;">Physics Lab Kit</strong>
              <span class="text-muted" style="font-size: 0.8125rem;">Kavindi Jayasuriya · Dec 22</span>
            </div>
            <span class="badge badge-accepted">Accepted</span>
          </div>
        </section>

        <!-- Right Column: Clean Quick Actions -->
        <section class="card">
          <div class="overview-section-head">
            <h2>Quick Actions</h2>
          </div>

          <div class="shortcut-list">
            <a class="shortcut-item" href="listings.php?add=1">
              <span>Post a new book or notes</span>
              <span>+</span>
            </a>
            <a class="shortcut-item" href="explore.php">
              <span>Explore campus materials</span>
              <span>Browse</span>
            </a>
            <a class="shortcut-item" href="received-requests.php">
              <span>Reply to requests</span>
              <span>2 new</span>
            </a>
            <a class="shortcut-item" href="profile.php">
              <span>Update profile photo</span>
              <span>Edit</span>
            </a>
          </div>
        </section>
      </div>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
