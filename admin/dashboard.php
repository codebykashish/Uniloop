<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — UniLoop</title>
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
    <button class="nav-toggle" type="button" data-sidebar-toggle aria-expanded="false" aria-label="Toggle admin menu">Menu</button>
  </header>

  <div class="app-shell">
    <aside class="app-sidebar app-sidebar--admin" data-app-sidebar aria-label="Admin navigation">
      <a class="brand-logo brand-logo--light" href="../index.php">
        Uni<span class="brand-logo__accent">Loop</span>
      </a>

      <div class="app-sidebar__role">Admin Moderation</div>
      <nav class="sidebar-nav">
        <a class="sidebar-link is-active" href="dashboard.php">Overview</a>
        <a class="sidebar-link" href="users.php">Manage Users</a>
        <a class="sidebar-link" href="listings.php">Manage Listings</a>
        <a class="sidebar-link" href="reports.php">Reports</a>
      </nav>

      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../explore.php">Public Marketplace</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="alert-banner">
        <strong>UniLoop:</strong> Admin overview uses counts and mock moderation records only.
      </div>

      <div class="page-header">
        <div>
          <h1 class="page-header__title">Administrator Overview</h1>
          <p class="text-muted" style="margin-bottom: 0;">Monitor marketplace listings, user accounts and submitted reports.</p>
        </div>
        <a class="btn btn-primary" href="reports.php">Review Reports</a>
      </div>

      <section class="stats-grid" aria-label="Admin summary">
        <div class="stat-card">
          <div class="stat-card__label">Users</div>
          <div class="stat-card__value">5</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Listings</div>
          <div class="stat-card__value">8</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Pending Reports</div>
          <div class="stat-card__value">1</div>
        </div>
        <div class="stat-card">
          <div class="stat-card__label">Active Modes</div>
          <div class="stat-card__value">3</div>
        </div>
      </section>

      <div class="form-grid-2" style="gap: 24px;">
        <section class="card">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h2 style="font-size: 1.125rem; margin: 0;">Recent Reports</h2>
            <a href="reports.php" style="font-size: 0.875rem; font-weight: 600;">View all →</a>
          </div>
          <div class="table-wrap">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Listing</th>
                  <th>Reason</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Engineering Drawing Set</td>
                  <td>Unclear exchange terms</td>
                  <td><span class="badge badge-pending">Pending</span></td>
                </tr>
                <tr>
                  <td>Database Systems Past Papers</td>
                  <td>Duplicate listing</td>
                  <td><span class="badge badge-reviewed">Reviewed</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="card">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h2 style="font-size: 1.125rem; margin: 0;">Recent Listings</h2>
            <a href="listings.php" style="font-size: 0.875rem; font-weight: 600;">Manage all →</a>
          </div>
          <div class="table-wrap">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Mode</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Introduction to Algorithms</td>
                  <td><span class="badge badge-sell">Sell</span></td>
                  <td><span class="badge badge-available">Available</span></td>
                </tr>
                <tr>
                  <td>Linear Algebra Lecture Notes</td>
                  <td><span class="badge badge-swap">Swap</span></td>
                  <td><span class="badge badge-available">Available</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
</body>
</html>
