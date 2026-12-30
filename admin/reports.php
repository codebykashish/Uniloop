<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports Management — UniLoop Admin</title>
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
        <a class="sidebar-link" href="dashboard.php">Overview</a>
        <a class="sidebar-link" href="users.php">Manage Users</a>
        <a class="sidebar-link" href="listings.php">Manage Listings</a>
        <a class="sidebar-link is-active" href="reports.php">Reports</a>
      </nav>
      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../explore.php">Public Marketplace</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <h1 class="page-header__title">Reports Management</h1>
          <p class="text-muted" style="margin-bottom: 0;">Review student-submitted listing reports.</p>
        </div>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Reason</th>
              <th>Reported Listing</th>
              <th>Reporter</th>
              <th>Date</th>
              <th>Status</th>
              <th>Review Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Unclear exchange terms</strong></td>
              <td>Engineering Drawing Set &amp; Calculator</td>
              <td>Amaya Jayawardena</td>
              <td>2026-12-28</td>
              <td><span class="badge badge-pending" data-status-badge>Pending</span></td>
              <td>
                <button class="btn btn-primary btn-sm" type="button" data-demo-action="review-report">Mark Reviewed</button>
                <button class="btn btn-outline btn-sm" type="button" data-demo-action="dismiss-report">Dismiss</button>
              </td>
            </tr>
            <tr>
              <td><strong>Duplicate listing</strong></td>
              <td>Database Systems Past Papers Pack</td>
              <td>Kasun Perera</td>
              <td>2026-12-25</td>
              <td><span class="badge badge-reviewed" data-status-badge>Reviewed</span></td>
              <td>
                <button class="btn btn-outline btn-sm" type="button" data-demo-action="dismiss-report">Dismiss</button>
              </td>
            </tr>
            <tr>
              <td><strong>Incorrect category</strong></td>
              <td>Human Anatomy Flashcards</td>
              <td>Nethmi Silva</td>
              <td>2026-12-20</td>
              <td><span class="badge badge-dismissed" data-status-badge>Dismissed</span></td>
              <td>
                <button class="btn btn-primary btn-sm" type="button" data-demo-action="review-report">Mark Reviewed</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
