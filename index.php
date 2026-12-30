<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniLoop — Buy. Sell. Swap. Share.</title>
  <meta name="description" content="Buy, sell, swap and borrow textbooks, lecture notes, lab manuals and past papers with fellow students.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/tokens.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/pages.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <!-- Public Header (Clean UniLoop Wordmark) -->
  <header class="site-header">
    <div class="container site-header__inner">
      <a class="brand-logo" href="index.php" aria-label="UniLoop Home">
        Uni<span class="brand-logo__accent">Loop</span>
      </a>

      <nav class="site-nav" aria-label="Primary navigation">
        <ul class="site-nav__links">
          <li><a class="site-nav__link" href="index.php" aria-current="page">Home</a></li>
          <li><a class="site-nav__link" href="#explore-preview">Explore</a></li>
          <li><a class="site-nav__link" href="#solution">Solution</a></li>
          <li><a class="site-nav__link" href="#how-it-works">How It Works</a></li>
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
        <li><a class="mobile-menu__link" href="#explore-preview">Explore</a></li>
        <li><a class="mobile-menu__link" href="#solution">Solution</a></li>
        <li><a class="mobile-menu__link" href="#how-it-works">How It Works</a></li>
      </ul>
      <div class="mobile-menu__actions">
        <a class="btn btn-outline btn-block" href="login.php">Log In</a>
        <a class="btn btn-primary btn-block" href="register.php">Sign Up</a>
      </div>
    </div>
  </header>

  <main id="main-content">
    <!-- 1. Full-Screen Illustrated Hero -->
    <section class="hero" aria-label="Welcome to UniLoop">
      <div class="hero__media">
        <img src="assets/images/hero-students.svg" alt="Illustrated students surrounded by floating textbooks and notebooks">
      </div>
      <div class="hero__overlay" aria-hidden="true"></div>
      <div class="container">
        <div class="hero__content">
          <h1 class="hero__title">
            Stop Overpaying for
            <span class="hero__accent">Study Materials!</span>
          </h1>
          <p class="hero__subtitle">Buy, sell, swap and borrow textbooks, lecture notes, lab manuals and past papers directly with fellow students on campus.</p>
          <div class="hero__actions">
            <a class="btn btn-primary btn-lg" href="#explore-preview">Explore UniLoop</a>
            <a class="btn btn-outline-light btn-lg" href="#join-community">Join Our Community</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Explore Section Directly Below Hero (3 Items + Explore More Button) -->
    <section id="explore-preview" class="section explore-preview">
      <div class="container">
        <div class="section-intro section-intro--center">
          <span class="eyebrow">Explore Resources</span>
          <h2>Latest Campus Study Materials</h2>
          <p class="text-muted">Browse textbooks, lecture notes and lab manuals shared by students.</p>
        </div>

        <div id="explorePreviewGrid" class="listings-grid"></div>

        <div class="explore-preview__cta">
          <a class="btn btn-outline btn-pill" href="explore.php">Explore All Resources →</a>
        </div>
      </div>
    </section>

    <!-- 3. Interactive "UniLoop - The Solution" Section (Replaces Z-layout) -->
    <section id="solution" class="section solution-section">
      <div class="container">
        <div class="solution-grid">
          <div class="solution-media">
            <img src="assets/images/solution-students.jpg" alt="Smiling university students standing beside a mobile book exchange app">
          </div>

          <div>
            <h2 class="solution-heading"><span class="solution-heading__brand">UniLoop</span> — The Solution</h2>
            <p class="text-muted" style="font-size: 1.0625rem; margin-bottom: 20px;">Choose how you want to exchange study materials on campus:</p>

            <div class="solution-tabs" role="tablist" aria-label="Exchange modes">
              <button class="solution-tab is-active" type="button" role="tab" aria-selected="true" data-solution-tab="sell">Buy &amp; Sell</button>
              <button class="solution-tab" type="button" role="tab" aria-selected="false" data-solution-tab="swap">Swap</button>
              <button class="solution-tab" type="button" role="tab" aria-selected="false" data-solution-tab="borrow">Borrow</button>
            </div>

            <div class="solution-panel" role="tabpanel" data-solution-panel="sell">
              <div class="solution-cards-grid">
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                  </div>
                  <h3>Course Search</h3>
                  <p>Filter by title or code</p>
                </div>
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                  </div>
                  <h3>Fair Prices</h3>
                  <p>Clear student rates</p>
                </div>
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path></svg>
                  </div>
                  <h3>Campus Meet</h3>
                  <p>Direct student handover</p>
                </div>
              </div>
            </div>

            <div class="solution-panel" role="tabpanel" data-solution-panel="swap" hidden>
              <div class="solution-cards-grid">
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="17 1 21 5 17 9"></polyline><path d="M3 11V9a4 4 0 0 1 4-4h14"></path><polyline points="7 23 3 19 7 15"></polyline><path d="M21 13v2a4 4 0 0 1-4 4H3"></path></svg>
                  </div>
                  <h3>Pick Your Trade</h3>
                  <p>List the book you want</p>
                </div>
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"></circle><path d="M8 12h8"></path></svg>
                  </div>
                  <h3>Zero Cash</h3>
                  <p>Direct book-for-book swap</p>
                </div>
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  </div>
                  <h3>Easy Approval</h3>
                  <p>Accept or decline offers</p>
                </div>
              </div>
            </div>

            <div class="solution-panel" role="tabpanel" data-solution-panel="borrow" hidden>
              <div class="solution-cards-grid">
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                  </div>
                  <h3>Return Dates</h3>
                  <p>Clear borrow timeline</p>
                </div>
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                  </div>
                  <h3>Free to Share</h3>
                  <p>Lab kits &amp; manuals</p>
                </div>
                <div class="solution-mini-card">
                  <div class="solution-mini-card__circle" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                  </div>
                  <h3>Track Status</h3>
                  <p>Manage in your dashboard</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. How UniLoop Works -->
    <section id="how-it-works" class="section how-section">
      <div class="container">
        <div class="section-intro section-intro--center">
          <span class="eyebrow">Simple Process</span>
          <h2>How UniLoop Works</h2>
          <p class="text-muted">Three quick steps from finding a resource to campus handover.</p>
        </div>

        <div class="how-flow">
          <article class="how-step">
            <div class="how-step__node">
              <div class="how-step__circle" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="8"></circle>
                  <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
              </div>
              <span class="how-step__badge">1</span>
            </div>
            <h3>Discover</h3>
            <p>Search by course, title or mode.</p>
          </article>

          <article class="how-step">
            <div class="how-step__node">
              <div class="how-step__circle" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
              </div>
              <span class="how-step__badge">2</span>
            </div>
            <h3>Connect</h3>
            <p>Send a request to the student owner.</p>
          </article>

          <article class="how-step">
            <div class="how-step__node">
              <div class="how-step__circle" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="17 1 21 5 17 9"></polyline>
                  <path d="M3 11V9a4 4 0 0 1 4-4h14"></path>
                  <polyline points="7 23 3 19 7 15"></polyline>
                  <path d="M21 13v2a4 4 0 0 1-4 4H3"></path>
                </svg>
              </div>
              <span class="how-step__badge">3</span>
            </div>
            <h3>Exchange</h3>
            <p>Meet on campus to buy, swap or borrow.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- 5. Join Our Community (Lavender Illustrated Banner + Signup Form) -->
    <section id="join-community" class="section">
      <div class="container">
        <div class="community-banner">
          <div class="community-visual">
            <h2 class="community-visual__title">Lowering the cost of <span>learning</span> together</h2>
            <p class="community-visual__copy">The more students who use UniLoop, the easier it is to find affordable textbooks, notes and study kits on campus.</p>
            <div class="community-visual__img">
              <img src="assets/images/community-students.svg" alt="Diverse group of university students standing together holding textbooks and notebooks">
            </div>
          </div>

          <div class="community-card">
            <h3>Start your UniLoop journey.</h3>
            <p class="community-card__sub">Create your student account to start sharing and discovering resources.</p>

            <form id="communitySignupForm" novalidate>
              <div class="form-group">
                <label class="form-label" for="communityName">Full Name</label>
                <input class="form-input" type="text" id="communityName" name="fullName" placeholder="e.g. Maya Perera" required>
                <span class="form-error" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label class="form-label" for="communityEmail">Email Address</label>
                <input class="form-input" type="email" id="communityEmail" name="email" placeholder="maya@example.edu" required>
                <span class="form-error" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label class="form-label" for="communityPassword">Password</label>
                <div class="input-with-action">
                  <input class="form-input" type="password" id="communityPassword" name="password" placeholder="At least 6 characters" required>
                  <button class="input-action-btn" type="button" data-toggle-password="communityPassword" aria-label="Show password">Show</button>
                </div>
                <span class="form-error" aria-live="polite"></span>
              </div>

              <button class="btn btn-primary btn-block" type="submit">Create Account</button>
            </form>

            <p class="community-card__login">Already have an account? <a href="login.php">Log in</a></p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Compact Navy Footer -->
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
            <li><a href="#how-it-works">How It Works</a></li>
            <li><a href="register.php">Sign Up</a></li>
            <li><a href="student/dashboard.php">Student Area</a></li>
            <li><a href="admin-login.php">Admin Sign In</a></li>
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
  <script src="assets/js/forms.js"></script>
</body>
</html>
