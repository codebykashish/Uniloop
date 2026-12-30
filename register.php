<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Sign Up — UniLoop</title>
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
  <main class="auth-page">
    <section class="auth-panel">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <a class="brand-logo" href="index.php">
          Uni<span class="brand-logo__accent">Loop</span>
        </a>
        <a href="index.php" style="font-size: 0.875rem; font-weight: 600;">← Back to Home</a>
      </div>

      <span class="demo-pill" style="align-self: flex-start; margin-bottom: 16px;">Student Registration</span>
      <h1>Create your account</h1>
      <p class="text-muted">Join fellow students to buy, sell, swap and borrow academic resources.</p>

      <div id="authDemoNotice" class="alert-banner" hidden></div>

      <form id="registerForm" novalidate>
        <div class="form-group">
          <label class="form-label" for="regName">Full Name</label>
          <input class="form-input" type="text" id="regName" name="fullName" placeholder="e.g. Maya Perera" required>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-group">
          <label class="form-label" for="regEmail">Email Address</label>
          <input class="form-input" type="email" id="regEmail" name="email" placeholder="maya@example.edu" required>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-group">
          <label class="form-label" for="regPassword">Password</label>
          <div class="input-with-action">
            <input class="form-input" type="password" id="regPassword" name="password" placeholder="At least 6 characters" required>
            <button class="input-action-btn" type="button" data-toggle-password="regPassword" aria-label="Show password">Show</button>
          </div>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-group">
          <label class="form-label" for="regConfirmPassword">Confirm Password</label>
          <div class="input-with-action">
            <input class="form-input" type="password" id="regConfirmPassword" name="confirmPassword" placeholder="Re-enter password" required>
            <button class="input-action-btn" type="button" data-toggle-password="regConfirmPassword" aria-label="Show password">Show</button>
          </div>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-group">
          <label class="form-check">
            <input type="checkbox" id="regTerms" required>
            <span>I agree to the UniLoop Terms of Use and Community Guidelines.</span>
          </label>
          <span id="regTermsError" class="form-error" aria-live="polite"></span>
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">Create Account</button>
      </form>

      <p style="margin-top: 24px; text-align: center; font-size: 0.9375rem; color: var(--color-muted);">
        Already have an account? <a href="login.php" style="font-weight: 600;">Log In</a>
      </p>
    </section>

    <aside class="auth-visual" aria-hidden="true">
      <img src="assets/images/feature-community.jpg" alt="">
      <div class="auth-visual__caption">
        <span class="hero__eyebrow">BE PART OF THE LOOP</span>
        <h2>Start sharing and discovering study materials.</h2>
        <p style="color: rgba(255,255,255,0.8); margin-bottom: 0;">Client-side validation only. Passwords are never stored or transmitted.</p>
      </div>
    </aside>
  </main>

  <script src="assets/js/main.js"></script>
  <script src="assets/js/forms.js"></script>
</body>
</html>
