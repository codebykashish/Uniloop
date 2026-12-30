<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Log In — UniLoop</title>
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
  <main class="auth-page">
    <section class="auth-panel">
      <div class="auth-box-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
          <a class="brand-logo" href="index.php">
            Uni<span class="brand-logo__accent">Loop</span>
          </a>
          <a href="index.php" style="font-size: 0.875rem; font-weight: 600;">← Back to Home</a>
        </div>

        <h1 style="font-size: 1.75rem; margin-bottom: 6px;">Welcome back</h1>
        <p class="text-muted" style="margin-bottom: 24px;">Log in to manage your study listings, requests and saved resources.</p>

        <div id="authDemoNotice" class="alert-banner" hidden></div>

        <form id="loginForm" novalidate>
          <div class="form-group">
            <label class="form-label" for="loginEmail">Email Address</label>
            <input class="form-input" type="email" id="loginEmail" name="email" placeholder="student@example.edu" required>
            <span class="form-error" aria-live="polite"></span>
          </div>

          <div class="form-group">
            <label class="form-label" for="loginPassword">Password</label>
            <div class="input-with-action">
              <input class="form-input" type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
              <button class="input-action-btn" type="button" data-toggle-password="loginPassword" aria-label="Show password">Show</button>
            </div>
            <span class="form-error" aria-live="polite"></span>
          </div>

          <div class="auth-links">
            <label class="form-check">
              <input type="checkbox" id="rememberMe">
              <span>Remember me</span>
            </label>
            <a href="#forgot-password" onclick="UniLoopToast('Password reset instructions would be sent to your email.', 'info'); return false;">Forgot password?</a>
          </div>

          <button class="btn btn-primary btn-block btn-lg" type="submit">Log In</button>
        </form>

        <p style="margin-top: 20px; margin-bottom: 8px; text-align: center; font-size: 0.9375rem; color: var(--color-muted);">
          Don’t have an account? <a href="register.php" style="font-weight: 600;">Sign Up</a>
        </p>
        <p style="margin-bottom: 0; text-align: center; font-size: 0.8125rem; color: var(--color-muted);">
          <a href="student/dashboard.php">Open Student Dashboard</a> · <a href="admin-login.php">Administrator Sign In</a>
        </p>
      </div>
    </section>

    <aside class="auth-visual" aria-hidden="true">
      <img src="assets/images/auth-illustration.jpg" alt="Illustrated students exchanging textbooks and study notes on campus">
      <div class="auth-visual__caption">
        <span class="hero__eyebrow">Buy. Sell. Swap. Share.</span>
        <h2>Keep academic resources circulating on campus.</h2>
        <p style="color: rgba(255,255,255,0.85); margin-bottom: 0;">Connect with fellow students to find affordable textbooks, lecture notes and lab manuals.</p>
      </div>
    </aside>
  </main>

  <script src="assets/js/main.js"></script>
  <script src="assets/js/forms.js"></script>
</body>
</html>
