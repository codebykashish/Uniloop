<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users — UniLoop Admin</title>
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
        <a class="sidebar-link is-active" href="users.php">Manage Users</a>
        <a class="sidebar-link" href="listings.php">Manage Listings</a>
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
          <h1 class="page-header__title">Manage Users</h1>
          <p class="text-muted" style="margin-bottom: 0;">Search, filter and account status toggles.</p>
        </div>
      </div>

      <div class="filter-bar" style="grid-template-columns: 1.5fr 1fr;">
        <div class="form-group">
          <label class="form-label" for="adminUserSearch">Search Users</label>
          <input class="form-input" type="search" id="adminUserSearch" placeholder="Search by name or email...">
        </div>
        <div class="form-group">
          <label class="form-label" for="adminUserStatus">Status</label>
          <select class="form-select" id="adminUserStatus">
            <option value="all">All Statuses</option>
            <option value="active">Active</option>
            <option value="deactivated">Deactivated</option>
          </select>
        </div>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Joined</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr data-user-row data-user-status="active">
              <td><strong>Kasun Perera</strong></td>
              <td>kasun.demo@example.edu</td>
              <td>Student</td>
              <td><span class="badge badge-active" data-status-badge>Active</span></td>
              <td>2026-09-12</td>
              <td><button class="btn btn-outline btn-sm" type="button" data-demo-action="toggle-user">Deactivate</button></td>
            </tr>
            <tr data-user-row data-user-status="active">
              <td><strong>Nethmi Silva</strong></td>
              <td>nethmi.demo@example.edu</td>
              <td>Student</td>
              <td><span class="badge badge-active" data-status-badge>Active</span></td>
              <td>2026-09-18</td>
              <td><button class="btn btn-outline btn-sm" type="button" data-demo-action="toggle-user">Deactivate</button></td>
            </tr>
            <tr data-user-row data-user-status="deactivated">
              <td><strong>Tharindu Bandara</strong></td>
              <td>tharindu.demo@example.edu</td>
              <td>Student</td>
              <td><span class="badge badge-deactivated" data-status-badge>Deactivated</span></td>
              <td>2026-10-15</td>
              <td><button class="btn btn-outline btn-sm" type="button" data-demo-action="toggle-user">Reactivate</button></td>
            </tr>
            <tr data-user-row data-user-status="active">
              <td><strong>Admin Demo</strong></td>
              <td>admin.demo@example.edu</td>
              <td>Administrator</td>
              <td><span class="badge badge-active" data-status-badge>Active</span></td>
              <td>2026-09-01</td>
              <td><span class="text-muted" style="font-size: 0.8125rem;">Protected</span></td>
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
