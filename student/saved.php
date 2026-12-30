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
        <a class="sidebar-link" href="dashboard.php">Overview</a>
        <a class="sidebar-link" href="listings.php">My Listings</a>
        <a class="sidebar-link" href="listing-form.php">Add Listing</a>
        <a class="sidebar-link" href="requests.php">My Requests</a>
        <a class="sidebar-link" href="received-requests.php">Received Requests</a>
        <a class="sidebar-link is-active" href="saved.php">Saved Resources</a>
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
          <h1 class="page-header__title">Saved Resources</h1>
          <p class="text-muted" style="margin-bottom: 0;">Bookmarked study materials for quick access.</p>
        </div>
        <a class="btn btn-secondary" href="../explore.php">Browse Marketplace</a>
      </div>

      <div id="savedGrid" class="listings-grid">
        <article class="listing-card">
          <div class="listing-card__media">
            <img src="../assets/images/feature-resources.jpg" alt="Introduction to Algorithms">
          </div>
          <div class="listing-card__body">
            <div class="listing-card__meta">
              <span class="listing-card__category">Textbooks · CS2040</span>
              <span class="badge badge-sell">Sell</span>
            </div>
            <h2 class="listing-card__title">Introduction to Algorithms (4th Ed.)</h2>
            <p class="listing-card__detail">LKR 3,200</p>
            <div class="listing-card__footer">
              <a class="btn btn-outline btn-sm" href="../listing.php?id=101">View Details</a>
              <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-saved">Remove</button>
            </div>
          </div>
        </article>

        <article class="listing-card">
          <div class="listing-card__media">
            <img src="../assets/images/feature-community.jpg" alt="Linear Algebra Lecture Notes">
          </div>
          <div class="listing-card__body">
            <div class="listing-card__meta">
              <span class="listing-card__category">Lecture Notes · MA1020</span>
              <span class="badge badge-swap">Swap</span>
            </div>
            <h2 class="listing-card__title">Linear Algebra &amp; Differential Equations Notes</h2>
            <p class="listing-card__detail">Swap for Probability &amp; Statistics notes</p>
            <div class="listing-card__footer">
              <a class="btn btn-outline btn-sm" href="../listing.php?id=102">View Details</a>
              <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-saved">Remove</button>
            </div>
          </div>
        </article>

        <article class="listing-card">
          <div class="listing-card__media">
            <img src="../assets/images/feature-exchange.jpg" alt="Organic Chemistry Lab Manual">
          </div>
          <div class="listing-card__body">
            <div class="listing-card__meta">
              <span class="listing-card__category">Lab Manuals · CH1105</span>
              <span class="badge badge-borrow">Borrow</span>
            </div>
            <h2 class="listing-card__title">Organic Chemistry Lab Manual &amp; Goggles</h2>
            <p class="listing-card__detail">Return by 2027-04-30</p>
            <div class="listing-card__footer">
              <a class="btn btn-outline btn-sm" href="../listing.php?id=103">View Details</a>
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

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
