<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Requests — UniLoop</title>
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
        <a class="sidebar-link is-active" href="requests.php">My Requests</a>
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
          <h1 class="page-header__title">My Requests</h1>
          <p class="text-muted" style="margin-bottom: 0;">Track requests you have sent to other students.</p>
        </div>
        <a class="btn btn-secondary" href="../explore.php">Browse More</a>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Resource</th>
              <th>Owner</th>
              <th>Mode</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Introduction to Algorithms (4th Ed.)</strong></td>
              <td>Kasun Perera</td>
              <td><span class="badge badge-sell">Sell</span></td>
              <td>2026-12-28</td>
              <td><span class="badge badge-pending">Pending</span></td>
            </tr>
            <tr>
              <td><strong>Organic Chemistry Lab Manual &amp; Safety Goggles</strong></td>
              <td>Dilan Fernando</td>
              <td><span class="badge badge-borrow">Borrow</span></td>
              <td>2026-12-26</td>
              <td><span class="badge badge-accepted">Accepted</span></td>
            </tr>
            <tr>
              <td><strong>Principles of Microeconomics (9th Ed.)</strong></td>
              <td>Sithumi Wijesinghe</td>
              <td><span class="badge badge-swap">Swap</span></td>
              <td>2026-12-21</td>
              <td><span class="badge badge-rejected">Rejected</span></td>
            </tr>
            <tr>
              <td><strong>Database Systems Past Papers Pack</strong></td>
              <td>Amaya Jayawardena</td>
              <td><span class="badge badge-sell">Sell</span></td>
              <td>2026-12-14</td>
              <td><span class="badge badge-completed">Completed</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
</body>
</html>
