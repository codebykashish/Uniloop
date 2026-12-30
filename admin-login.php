<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administrator Sign In — UniLoop</title>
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
  <main class="auth-page auth-page--centered">
    <div class="auth-card">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <a class="brand-logo" href="index.php">
          Uni<span class="brand-logo__accent">Loop</span>
        </a>
        <a href="index.php" style="font-size: 0.875rem; font-weight: 600;">Return to site</a>
      </div>

      <span class="demo-pill" style="margin-bottom: 12px;">Admin Portal</span>
      <h1 style="font-size: 1.5rem;">Administrator Sign In</h1>
      <p class="text-muted" style="font-size: 0.9375rem;">Sign in with your administrator credentials.</p>

      <div id="adminDemoNotice" class="alert-banner" hidden></div>

      <form id="adminLoginForm" novalidate>
        <div class="form-group">
          <label class="form-label" for="adminEmail">Administrator Email</label>
          <input class="form-input" type="email" id="adminEmail" name="email" placeholder="admin@example.edu" required>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <div class="form-group">
          <label class="form-label" for="adminPassword">Password</label>
          <div class="input-with-action">
            <input class="form-input" type="password" id="adminPassword" name="password" placeholder="Enter password" required>
            <button class="input-action-btn" type="button" data-toggle-password="adminPassword" aria-label="Show password">Show</button>
          </div>
          <span class="form-error" aria-live="polite"></span>
        </div>

        <button class="btn btn-primary btn-block" type="submit">Sign In to Admin</button>
      </form>

      <p style="margin-top: 20px; margin-bottom: 0; text-align: center; font-size: 0.8125rem; color: var(--color-muted);">
        <a href="admin/dashboard.php">Open Admin Dashboard</a>
      </p>
    </div>
  </main>

  <script src="assets/js/main.js"></script>
  <script src="assets/js/forms.js"></script>
</body>
</html>
