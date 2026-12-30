<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add / Edit Listing — UniLoop</title>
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
        <a class="sidebar-link is-active" href="listing-form.php">Add Listing</a>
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
          <h1 id="listingFormHeading" class="page-header__title">Add New Listing</h1>
          <p class="text-muted" style="margin-bottom: 0;">Switch between Sell, Swap and Borrow to fill in the matching exchange details.</p>
        </div>
        <a class="btn btn-outline" href="listings.php">Back to My Listings</a>
      </div>

      <form id="listingForm" class="card" style="max-width: 780px;" novalidate>
        <div class="form-group">
          <label class="form-label" for="listingTitle">Resource Title</label>
          <input class="form-input" type="text" id="listingTitle" placeholder="e.g. Introduction to Algorithms (4th Ed.)" required>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="listingCategory">Category</label>
            <select class="form-select" id="listingCategory" required>
              <option value="">Select category</option>
              <option value="Textbooks">Textbooks</option>
              <option value="Lecture Notes">Lecture Notes</option>
              <option value="Lab Manuals">Lab Manuals</option>
              <option value="Past Papers">Past Papers</option>
              <option value="Stationery">Stationery</option>
              <option value="Other Study Materials">Other Study Materials</option>
            </select>
            <span class="form-error" aria-live="polite"></span>
          </div>

          <div class="form-group">
            <label class="form-label" for="listingMode">Exchange Mode</label>
            <select class="form-select" id="listingMode">
              <option value="sell">Sell</option>
              <option value="swap">Swap</option>
              <option value="borrow">Borrow</option>
            </select>
          </div>
        </div>

        <!-- Conditional Mode Fields -->
        <div id="fieldSellPrice" class="form-group">
          <label class="form-label" for="listingPrice">Price (LKR)</label>
          <input class="form-input" type="number" id="listingPrice" min="1" placeholder="e.g. 2500">
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div id="fieldSwapPref" class="form-group" hidden>
          <label class="form-label" for="listingSwapPref">Swap Preference</label>
          <input class="form-input" type="text" id="listingSwapPref" placeholder="e.g. Swap for Probability &amp; Statistics notes">
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div id="fieldBorrowReturn" class="form-group" hidden>
          <label class="form-label" for="listingBorrowDate">Expected Return Date</label>
          <input class="form-input" type="date" id="listingBorrowDate">
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label" for="listingSubject">Subject</label>
            <input class="form-input" type="text" id="listingSubject" placeholder="e.g. Computer Science">
          </div>
          <div class="form-group">
            <label class="form-label" for="listingCourse">Course Code</label>
            <input class="form-input" type="text" id="listingCourse" placeholder="e.g. CS2040">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="listingCondition">Condition</label>
          <select class="form-select" id="listingCondition">
            <option value="Like New">Like New</option>
            <option value="Very Good">Very Good</option>
            <option value="Good">Good</option>
            <option value="Fair">Fair</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="listingDescription">Description</label>
          <textarea class="form-textarea" id="listingDescription" rows="4" placeholder="Describe edition, notes included, or handover details..." required></textarea>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-group">
          <label class="form-label" for="listingImage">Resource Image (Local Preview Only)</label>
          <input class="form-input" type="file" id="listingImage" accept="image/*">
          <div class="image-preview-box" style="margin-top: 8px;">
            <img id="listingImagePreview" src="" alt="Selected resource" hidden>
            <p id="listingImageHint" class="form-hint" style="margin: 0;">Choose an image to locally in your browser. No file is uploaded in D2.</p>
          </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 24px;">
          <button class="btn btn-primary" type="submit">Save Listing</button>
          <a class="btn btn-outline" href="listings.php">Cancel</a>
        </div>
      </form>
    </main>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/forms.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
