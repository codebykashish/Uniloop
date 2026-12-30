<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Listing — UniLoop</title>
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
        <a class="sidebar-link" href="saved.php">Saved Resources</a>
        <a class="sidebar-link" href="profile.php">My Profile</a>
        <a class="sidebar-link is-active" href="report.php">Report Listing</a>
      </nav>
      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../explore.php">Browse Marketplace</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <h1 class="page-header__title">Report Listing</h1>
          <p class="text-muted" style="margin-bottom: 0;">Flag an inaccurate or inappropriate listing for administrator review.</p>
        </div>
        <a class="btn btn-outline" href="../explore.php">Back to Explore</a>
      </div>

      <div class="card" style="max-width: 680px;">
        <div class="alert-banner" style="margin-bottom: 20px;">
          <strong>Listing Summary:</strong> Introduction to Algorithms (4th Ed.) · Listed by Kasun Perera
        </div>

        <form id="reportForm" novalidate>
          <div class="form-group">
            <label class="form-label" for="reportReason">Reason for Report</label>
            <select class="form-select" id="reportReason" required>
              <option value="">Select a reason</option>
              <option value="Inaccurate description">Inaccurate description or condition</option>
              <option value="Incorrect category">Incorrect category or course code</option>
              <option value="Duplicate listing">Duplicate listing</option>
              <option value="Prohibited item">Prohibited or non-academic item</option>
              <option value="Other">Other</option>
            </select>
            <span class="form-error" aria-live="polite"></span>
          </div>

          <div class="form-group">
            <label class="form-label" for="reportDetails">Additional Details (Optional)</label>
            <textarea class="form-textarea" id="reportDetails" rows="4" placeholder="Provide any helpful context for moderators..."></textarea>
          </div>

          <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button class="btn btn-primary" type="submit">Submit Report</button>
            <a class="btn btn-outline" href="../listing.php?id=101">Cancel</a>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/forms.js"></script>
</body>
</html>
