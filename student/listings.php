<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Listings — UniLoop</title>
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
        <a class="sidebar-link is-active" href="listings.php">My Listings</a>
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
          <h1 class="page-header__title">My Listings</h1>
          <p class="text-muted" style="margin-bottom: 0;">Manage your shared textbooks, notes and study materials.</p>
        </div>
        <a class="btn btn-primary" href="listing-form.php">+ Add Listing</a>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Resource</th>
              <th>Mode</th>
              <th>Details</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Web Engineering Notes &amp; Cheat Sheets</strong></td>
              <td><span class="badge badge-sell">Sell</span></td>
              <td>LKR 900</td>
              <td><span class="badge badge-available" data-status-badge>Available</span></td>
              <td>
                <a class="btn btn-outline btn-sm" href="listing-form.php?edit=1">Edit</a>
                <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-listing">Remove</button>
              </td>
            </tr>
            <tr>
              <td><strong>Discrete Mathematics Textbook</strong></td>
              <td><span class="badge badge-swap">Swap</span></td>
              <td>Swap for OS Textbook</td>
              <td><span class="badge badge-reserved" data-status-badge>Reserved</span></td>
              <td>
                <a class="btn btn-outline btn-sm" href="listing-form.php?edit=1">Edit</a>
                <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-listing">Remove</button>
              </td>
            </tr>
            <tr>
              <td><strong>Physics Lab Kit</strong></td>
              <td><span class="badge badge-borrow">Borrow</span></td>
              <td>Return by 2027-04-15</td>
              <td><span class="badge badge-completed" data-status-badge>Completed</span></td>
              <td>
                <a class="btn btn-outline btn-sm" href="listing-form.php?edit=1">Edit</a>
                <button class="btn btn-danger btn-sm" type="button" data-demo-action="remove-listing">Remove</button>
              </td>
            </tr>
            <tr>
              <td><strong>First-Year Calculus Past Papers</strong></td>
              <td><span class="badge badge-sell">Sell</span></td>
              <td>LKR 450</td>
              <td><span class="badge badge-removed" data-status-badge>Removed</span></td>
              <td>
                <a class="btn btn-outline btn-sm" href="listing-form.php?edit=1">Edit</a>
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
