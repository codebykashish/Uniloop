<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Listings — UniLoop</title>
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
        <button id="openAddListingModalBtn" class="btn btn-primary" type="button">+ Add Listing</button>
      </div>

      <div id="studentListingsGrid" class="listings-grid"></div>
    </main>
  </div>

  <!-- Add / Edit Listing Popup Modal (D2 Frontend Demo Only) -->
  <div id="studentListingModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="studentListingModalTitle">
    <div class="modal modal--wide">
      <div class="modal__header">
        <div>
          <h2 id="studentListingModalTitle" style="font-size: 1.25rem; margin: 0;">Add New Listing</h2>
          <p class="form-hint" style="margin: 4px 0 0;">Demo preview only — saved in this browser session.</p>
        </div>
        <button class="modal__close" type="button" data-close-modal="studentListingModal" aria-label="Close modal">&times;</button>
      </div>

      <form id="studentListingModalForm" novalidate>
        <input type="hidden" id="modalListingId" value="">

        <div class="modal-form-section">
          <div class="modal-form-section__title">1. Resource Details</div>
          <div class="form-group">
            <label class="form-label" for="modalListingTitle">Book / Resource Title</label>
            <input class="form-input" type="text" id="modalListingTitle" placeholder="e.g. Introduction to Algorithms (4th Ed.)" required>
            <span class="form-error" aria-live="polite"></span>
          </div>

          <div class="form-grid-2">
            <div class="form-group" style="margin-bottom: 0;">
              <label class="form-label" for="modalListingCategory">Category</label>
              <select class="form-select" id="modalListingCategory" required>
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

            <div class="form-group" style="margin-bottom: 0;">
              <label class="form-label" for="modalListingCourse">Course Code</label>
              <input class="form-input" type="text" id="modalListingCourse" placeholder="e.g. CS2040">
            </div>
          </div>

          <div class="form-group" style="margin-top: var(--space-3); margin-bottom: 0;">
            <label class="form-label" for="modalListingSubject">Subject</label>
            <input class="form-input" type="text" id="modalListingSubject" placeholder="e.g. Computer Science">
          </div>
        </div>

        <div class="modal-form-section">
          <div class="modal-form-section__title">2. Exchange &amp; Price</div>
          <div class="form-group">
            <label class="form-label" for="modalListingMode">What is this for?</label>
            <select class="form-select" id="modalListingMode">
              <option value="sell">Sell</option>
              <option value="swap">Swap</option>
              <option value="borrow">Borrow (Free)</option>
            </select>
          </div>

          <!-- Conditional Exchange Fields -->
          <div id="modalFieldSell" class="form-group" style="margin-bottom: 0;">
            <label class="form-label" for="modalListingPrice">Price (LKR)</label>
            <input class="form-input" type="number" id="modalListingPrice" min="0" placeholder="e.g. 1500">
            <label class="form-check" style="margin-top: 8px;">
              <input type="checkbox" id="modalListingFree">
              <span>Offer this resource for free (LKR 0)</span>
            </label>
            <span class="form-error" aria-live="polite"></span>
          </div>

          <div id="modalFieldSwap" class="form-group" style="margin-bottom: 0;" hidden>
            <label class="form-label" for="modalListingSwapPref">Swap For What?</label>
            <input class="form-input" type="text" id="modalListingSwapPref" placeholder="e.g. Swap for Operating Systems textbook or notes">
            <span class="form-error" aria-live="polite"></span>
          </div>

          <div id="modalFieldBorrow" class="form-group" style="margin-bottom: 0;" hidden>
            <label class="form-label" for="modalListingBorrowDate">Expected Return Date (Free to Borrow)</label>
            <input class="form-input" type="date" id="modalListingBorrowDate">
            <span class="form-error" aria-live="polite"></span>
          </div>
        </div>

        <div class="modal-form-section">
          <div class="modal-form-section__title">3. Condition Rating</div>
          <div class="linear-scale" role="radiogroup" aria-label="Condition rating scale from 1 to 5">
            <span class="linear-scale__anchor">Acceptable</span>
            <div class="linear-scale__options">
              <label class="linear-scale__item">
                <button type="button" class="linear-scale__btn" data-rating-value="1" data-rating-label="Acceptable" aria-label="1 out of 5 Acceptable">1</button>
              </label>
              <label class="linear-scale__item">
                <button type="button" class="linear-scale__btn" data-rating-value="2" data-rating-label="Fair" aria-label="2 out of 5 Fair">2</button>
              </label>
              <label class="linear-scale__item">
                <button type="button" class="linear-scale__btn" data-rating-value="3" data-rating-label="Good" aria-label="3 out of 5 Good">3</button>
              </label>
              <label class="linear-scale__item">
                <button type="button" class="linear-scale__btn" data-rating-value="4" data-rating-label="Very Good" aria-label="4 out of 5 Very Good">4</button>
              </label>
              <label class="linear-scale__item">
                <button type="button" class="linear-scale__btn is-selected" data-rating-value="5" data-rating-label="Like New" aria-label="5 out of 5 Like New">5</button>
              </label>
            </div>
            <span class="linear-scale__anchor">Like New</span>
          </div>
          <span id="modalRatingStatus" class="linear-scale__status">Selected: 5 / 5 — Like New</span>
          <input type="hidden" id="modalListingRating" value="5">
          <input type="hidden" id="modalListingConditionLabel" value="Like New">
        </div>

        <div class="modal-form-section" style="margin-bottom: 0;">
          <div class="modal-form-section__title">4. Photo &amp; Notes</div>
          <div class="form-group">
            <label class="form-label" for="modalListingImage">Book / Resource Image (Local Preview)</label>
            <input class="form-input" type="file" id="modalListingImage" accept="image/*">
            <div class="image-preview-box" style="margin-top: 8px;">
              <img id="modalListingImagePreview" src="" alt="Selected resource preview" hidden>
              <p id="modalListingImageHint" class="form-hint" style="margin: 0;">Select an image to preview on your listing card.</p>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" for="modalListingDescription">Description</label>
            <textarea class="form-textarea" id="modalListingDescription" rows="3" placeholder="Mention edition, highlights, or campus handover details..." required></textarea>
            <span class="form-error" aria-live="polite"></span>
          </div>
        </div>

        <div class="modal__actions">
          <button class="btn btn-outline" type="button" data-close-modal="studentListingModal">Cancel</button>
          <button class="btn btn-primary" type="submit">Save Listing</button>
        </div>
      </form>
    </div>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
