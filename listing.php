<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listing Details — UniLoop</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/pages.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <header class="site-header">
    <div class="container site-header__inner">
      <a class="brand-logo" href="index.php" aria-label="UniLoop Home">
        Uni<span class="brand-logo__accent">Loop</span>
      </a>

      <nav class="site-nav" aria-label="Primary navigation">
        <ul class="site-nav__links">
          <li><a class="site-nav__link" href="index.php">Home</a></li>
          <li><a class="site-nav__link" href="explore.php" aria-current="page">Explore</a></li>
          <li><a class="site-nav__link" href="index.php#how-it-works">How It Works</a></li>
          <li><a class="site-nav__link" href="index.php#about">About</a></li>
        </ul>
        <div class="site-nav__actions">
          <a class="btn btn-outline btn-sm" href="login.php">Log In</a>
          <a class="btn btn-primary btn-sm" href="register.php">Sign Up</a>
        </div>
      </nav>

      <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle navigation menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>
    </div>

    <div id="mobile-menu" class="mobile-menu" data-mobile-menu>
      <ul class="mobile-menu__links">
        <li><a class="mobile-menu__link" href="index.php">Home</a></li>
        <li><a class="mobile-menu__link" href="explore.php">Explore</a></li>
        <li><a class="mobile-menu__link" href="index.php#how-it-works">How It Works</a></li>
        <li><a class="mobile-menu__link" href="index.php#about">About</a></li>
      </ul>
      <div class="mobile-menu__actions">
        <a class="btn btn-outline btn-block" href="login.php">Log In</a>
        <a class="btn btn-primary btn-block" href="register.php">Sign Up</a>
      </div>
    </div>
  </header>

  <main id="main-content" class="section-sm">
    <div id="listingDetailContainer" class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a>
        <span aria-hidden="true">/</span>
        <a href="explore.php">Explore</a>
        <span aria-hidden="true">/</span>
        <span id="breadcrumbTitle">Listing Details</span>
      </nav>

      <div class="listing-detail-layout">
        <div class="listing-detail__media">
          <img id="detailImage" src="assets/images/feature-resources.jpg" alt="Resource">
        </div>

        <div>
          <div class="listing-detail__badges">
            <span id="detailModeBadge" class="badge badge-sell">Sell</span>
            <span id="detailStatusBadge" class="badge badge-available">Available</span>
          </div>

          <h1 id="detailTitle">Loading resource...</h1>
          <p id="detailExchange" class="listing-detail__price">—</p>
          <p id="detailDescription" class="text-muted">—</p>

          <div class="spec-list">
            <div>
              <span class="spec-list__label">Category</span>
              <span id="detailCategory" class="spec-list__value">—</span>
            </div>
            <div>
              <span class="spec-list__label">Subject</span>
              <span id="detailSubject" class="spec-list__value">—</span>
            </div>
            <div>
              <span class="spec-list__label">Course Code</span>
              <span id="detailCourse" class="spec-list__value">—</span>
            </div>
            <div>
              <span class="spec-list__label">Condition</span>
              <span id="detailCondition" class="spec-list__value">—</span>
            </div>
          </div>

          <div class="owner-box">
            <div id="detailOwnerAvatar" class="avatar-circle" aria-hidden="true">K</div>
            <div>
              <div style="font-weight: 700; color: var(--color-navy);" id="detailOwner">Student</div>
              <div style="font-size: 0.8125rem; color: var(--color-muted);">Campus handover arranged directly by students</div>
            </div>
          </div>

          <div class="listing-detail__actions">
            <button class="btn btn-primary btn-lg" type="button" onclick="openUniLoopModal('requestModal', this)">Request Resource</button>
            <button id="saveResourceBtn" class="btn btn-outline btn-lg" type="button" aria-pressed="false">Save Resource</button>
          </div>

          <p class="form-hint">
            <a href="student/report.php">Report this listing</a> if something looks inaccurate.
          </p>
        </div>
      </div>
    </div>
  </main>

  <!-- Demo Request Modal -->
  <div id="requestModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="requestModalTitle">
    <div class="modal">
      <div class="modal__header">
        <h2 id="requestModalTitle" style="margin: 0; font-size: 1.25rem;">Send Resource Request</h2>
        <button class="modal__close" type="button" data-close-modal="requestModal" aria-label="Close modal">×</button>
      </div>
      <p class="text-muted" style="font-size: 0.9375rem;">Send a message to the student offering this resource to arrange a campus handover.</p>
      <form id="demoRequestForm">
        <div class="form-group">
          <label class="form-label" for="requestNote">Optional Note for Campus Handover</label>
          <textarea class="form-textarea" id="requestNote" rows="3" placeholder="e.g. Hi, I can meet near the main library on Tuesday afternoon."></textarea>
        </div>
        <div class="modal__actions">
          <button class="btn btn-outline" type="button" data-close-modal="requestModal">Cancel</button>
          <button class="btn btn-primary" type="submit">Send Request</button>
        </div>
      </form>
    </div>
  </div>

  <footer class="site-footer">
    <div class="container">
      <div class="site-footer__grid">
        <div>
          <a class="brand-logo brand-logo--light" href="index.php">
            Uni<span class="brand-logo__accent">Loop</span>
          </a>
          <p class="site-footer__desc">Making student resources more affordable, accessible and connected.</p>
          <span class="site-footer__tagline">Buy. Sell. Swap. Share.</span>
        </div>

        <div>
          <h3 class="site-footer__heading">Quick Links</h3>
          <ul class="site-footer__list">
            <li><a href="index.php">Home</a></li>
            <li><a href="explore.php">Explore</a></li>
            <li><a href="index.php#how-it-works">How It Works</a></li>
            <li><a href="register.php">Sign Up</a></li>
          </ul>
        </div>

        <div>
          <h3 class="site-footer__heading">Contact Us</h3>
          <ul class="site-footer__list">
            <li>Official contact email: [Placeholder — university contact email]</li>
            <li>Campus handover arranged directly by students.</li>
          </ul>
        </div>
      </div>

      <div class="site-footer__bottom">
        <span>© 2026 UniLoop — UniLoop.</span>
        <div class="site-footer__legal">
          <a href="#privacy-placeholder" onclick="UniLoopToast('Privacy Policy.', 'info'); return false;">Privacy Policy</a>
          <a href="#terms-placeholder" onclick="UniLoopToast('Terms of Use.', 'info'); return false;">Terms</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="data/mock-data.js"></script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/marketplace.js"></script>
</body>
</html>
