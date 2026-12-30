<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Received Requests — UniLoop</title>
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
        <a class="sidebar-link is-active" href="received-requests.php">Received Requests</a>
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
          <h1 class="page-header__title">Received Requests</h1>
          <p class="text-muted" style="margin-bottom: 0;">Review incoming requests from fellow students.</p>
        </div>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Requested Resource</th>
              <th>Requester</th>
              <th>Message</th>
              <th>Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Web Engineering Notes &amp; Cheat Sheets</strong></td>
              <td>Nadeesha Gamage</td>
              <td>Hi! Can we meet near the main library after 2 PM?</td>
              <td>2026-12-29</td>
              <td><span class="badge badge-pending" data-status-badge>Pending</span></td>
              <td>
                <button class="btn btn-primary btn-sm" type="button" data-demo-action="accept">Accept</button>
                <button class="btn btn-danger btn-sm" type="button" data-demo-action="reject">Reject</button>
              </td>
            </tr>
            <tr>
              <td><strong>Discrete Mathematics Textbook</strong></td>
              <td>Supun Rathnayake</td>
              <td>Interested in swapping for my Operating Systems book.</td>
              <td>2026-12-27</td>
              <td><span class="badge badge-pending" data-status-badge>Pending</span></td>
              <td>
                <button class="btn btn-primary btn-sm" type="button" data-demo-action="accept">Accept</button>
                <button class="btn btn-danger btn-sm" type="button" data-demo-action="reject">Reject</button>
              </td>
            </tr>
            <tr>
              <td><strong>Physics Lab Kit</strong></td>
              <td>Kavindi Jayasuriya</td>
              <td>Would love to borrow this until April.</td>
              <td>2026-12-22</td>
              <td><span class="badge badge-accepted" data-status-badge>Accepted</span></td>
              <td>
                <span class="text-muted" style="font-size: 0.8125rem;">Handover arranged</span>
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
