<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Listings — UniLoop Admin</title>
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
        <a class="sidebar-link is-active" href="listings.php">Manage Listings</a>
        <a class="sidebar-link" href="reports.php">Reports</a>
      </nav>
      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../explore.php">Public Marketplace</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <h1 class="page-header__title">Manage Listings</h1>
          <p class="text-muted" style="margin-bottom: 0;">Filter and moderate marketplace listings.</p>
        </div>
      </div>

      <div class="filter-bar" style="grid-template-columns: 1.5fr 1fr;">
        <div class="form-group">
          <label class="form-label" for="adminListingSearch">Search Listings</label>
          <input class="form-input" type="search" id="adminListingSearch" placeholder="Search by title or owner...">
        </div>
        <div class="form-group">
          <label class="form-label" for="adminListingStatus">Status</label>
          <select class="form-select" id="adminListingStatus">
            <option value="all">All Statuses</option>
            <option value="available">Available</option>
            <option value="reserved">Reserved</option>
            <option value="removed">Removed</option>
          </select>
        </div>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Listing</th>
              <th>Owner</th>
              <th>Mode</th>
              <th>Status</th>
              <th>Moderation</th>
            </tr>
          </thead>
          <tbody>
            <tr data-admin-listing-row data-listing-status="available">
              <td><strong>Introduction to Algorithms (4th Ed.)</strong></td>
              <td>Kasun Perera</td>
              <td><span class="badge badge-sell">Sell</span></td>
              <td><span class="badge badge-available" data-status-badge>Available</span></td>
              <td><button class="btn btn-danger btn-sm" type="button" data-demo-action="moderate-listing">Remove</button></td>
            </tr>
            <tr data-admin-listing-row data-listing-status="available">
              <td><strong>Linear Algebra &amp; Differential Equations Notes</strong></td>
              <td>Nethmi Silva</td>
              <td><span class="badge badge-swap">Swap</span></td>
              <td><span class="badge badge-available" data-status-badge>Available</span></td>
              <td><button class="btn btn-danger btn-sm" type="button" data-demo-action="moderate-listing">Remove</button></td>
            </tr>
            <tr data-admin-listing-row data-listing-status="reserved">
              <td><strong>Engineering Drawing Set &amp; Calculator</strong></td>
              <td>Tharindu Bandara</td>
              <td><span class="badge badge-borrow">Borrow</span></td>
              <td><span class="badge badge-reserved" data-status-badge>Reserved</span></td>
              <td><button class="btn btn-danger btn-sm" type="button" data-demo-action="moderate-listing">Remove</button></td>
            </tr>
            <tr data-admin-listing-row data-listing-status="removed">
              <td><strong>First-Year Calculus Past Papers</strong></td>
              <td>Student</td>
              <td><span class="badge badge-sell">Sell</span></td>
              <td><span class="badge badge-removed" data-status-badge>Removed</span></td>
              <td><button class="btn btn-outline btn-sm" type="button" data-demo-action="moderate-listing">Restore</button></td>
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
