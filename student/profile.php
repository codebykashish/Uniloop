<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile — UniLoop</title>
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
        <a class="sidebar-link" href="dashboard.php">Dashboard</a>
        <a class="sidebar-link" href="explore.php">Explore</a>
        <a class="sidebar-link" href="listings.php">My Listings</a>
        <a class="sidebar-link" href="requests.php">My Requests</a>
        <a class="sidebar-link" href="received-requests.php">Received Requests</a>
        <a class="sidebar-link" href="saved.php">Saved Resources</a>
        <a class="sidebar-link is-active" href="profile.php">My Profile</a>
      </nav>
      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../index.php">Public Home</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <h1 class="page-header__title">My Profile</h1>
          <p class="text-muted" style="margin-bottom: 0;">Manage your student photo and campus details.</p>
        </div>
      </div>

      <div class="card" style="max-width: 720px;">
        <!-- Profile Photo Upload Section -->
        <div class="profile-photo-wrap">
          <div id="profilePhotoAvatar" class="profile-photo-avatar" aria-label="Profile photo preview">
            <img id="profilePhotoImg" src="" alt="Maya Perera profile photo" hidden>
            <span id="profilePhotoInitial">M</span>
          </div>
          <div>
            <h2 style="margin-bottom: 4px; font-size: 1.125rem;">Maya Perera</h2>
            <p class="text-muted" style="margin-bottom: 12px; font-size: 0.875rem;">maya.demo@example.edu · Computing &amp; Engineering</p>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
              <label class="btn btn-outline btn-sm" for="profilePhotoInput" style="cursor: pointer;">Add / Change Photo</label>
              <input type="file" id="profilePhotoInput" accept="image/*" hidden>
              <button id="profilePhotoRemoveBtn" class="btn btn-text btn-sm" type="button" hidden>Remove</button>
            </div>
          </div>
        </div>

        <form id="profileForm" novalidate>
          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="profileName">Display Name</label>
              <input class="form-input" type="text" id="profileName" value="Maya Perera" required>
              <span class="form-error" aria-live="polite"></span>
            </div>

            <div class="form-group">
              <label class="form-label" for="profileEmail">Email Address</label>
              <input class="form-input" type="email" id="profileEmail" value="maya.demo@example.edu" required>
              <span class="form-error" aria-live="polite"></span>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="profileCampus">University / Campus</label>
            <input class="form-input" type="text" id="profileCampus" value="Main Campus — Computing &amp; Engineering">
          </div>

          <div class="form-group">
            <label class="form-label" for="profileNote">Preferred Handover Spot (Optional)</label>
            <input class="form-input" type="text" id="profileNote" value="Main Library entrance or Engineering cafeteria">
          </div>

          <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button class="btn btn-primary" type="submit">Save Changes</button>
            <a class="btn btn-outline" href="dashboard.php">Cancel</a>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/forms.js"></script>
</body>
</html>
