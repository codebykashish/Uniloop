<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Received Requests — UniLoop</title>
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
        <a class="sidebar-link is-active" href="received-requests.php">Received Requests</a>
        <a class="sidebar-link" href="saved.php">Saved Resources</a>
        <a class="sidebar-link" href="profile.php">My Profile</a>
      </nav>
      <div class="app-sidebar__footer">
        <a class="sidebar-link" href="../index.php">Public Home</a>
        <a class="sidebar-link" href="../index.php">Log Out</a>
      </div>
    </aside>

    <main class="app-main">
      <div class="page-header">
        <div>
          <h1 class="page-header__title">Received Requests</h1>
          <p class="text-muted" style="margin-bottom: 0;">Requests grouped by your listed resources so you can scan and reply easily.</p>
        </div>

        <div style="min-width: 240px;">
          <label class="sr-only" for="receivedProductFilter">Filter by product</label>
          <select class="form-select" id="receivedProductFilter">
            <option value="all">All Listed Products</option>
          </select>
        </div>
      </div>

      <div id="receivedRequestsGrouped" class="product-request-groups"></div>
    </main>
  </div>

  <!-- Message Thread Modal (D2 Frontend Demo Only) -->
  <div id="requestMessageModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="requestMessageTitle">
    <div class="modal modal--wide">
      <div class="modal__header">
        <div>
          <h2 id="requestMessageTitle" style="font-size: 1.15rem; margin: 0;">Message Requester</h2>
          <p id="requestMessageSubtitle" class="form-hint" style="margin: 4px 0 0;"></p>
        </div>
        <button class="modal__close" type="button" data-close-modal="requestMessageModal" aria-label="Close modal">&times;</button>
      </div>

      <div id="messageThreadBox" class="message-thread"></div>

      <form id="messageReplyForm" novalidate>
        <div class="form-group" style="margin-bottom: 12px;">
          <label class="sr-only" for="messageReplyInput">Write a message</label>
          <textarea class="form-textarea" id="messageReplyInput" rows="2" placeholder="Write a reply to arrange campus handover..." required></textarea>
        </div>
        <div class="modal__actions" style="margin-top: 0;">
          <button class="btn btn-outline" type="button" data-close-modal="requestMessageModal">Close</button>
          <button class="btn btn-primary" type="submit">Send Message</button>
        </div>
      </form>
    </div>
  </div>

  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>
</html>
