/* UniLoop Student & Admin Dashboard Demo Interactions (D2 Frontend Only) */
(function () {
  'use strict';

  // Demo Status Toggle Buttons (Accept/Reject, Deactivate/Reactivate, Review/Dismiss, Remove)
  document.addEventListener('click', (e) => {
    const actionBtn = e.target.closest('[data-demo-action]');
    if (!actionBtn) return;

    const action = actionBtn.getAttribute('data-demo-action');
    const row = actionBtn.closest('tr, .listing-card, .card');
    const badge = row ? row.querySelector('[data-status-badge]') : null;

    if (action === 'accept' && badge) {
      badge.className = 'badge badge-accepted';
      badge.textContent = 'Accepted';
      if (window.UniLoopToast) window.UniLoopToast('Request marked Accepted.', 'success');
    } else if (action === 'reject' && badge) {
      badge.className = 'badge badge-rejected';
      badge.textContent = 'Rejected';
      if (window.UniLoopToast) window.UniLoopToast('Request marked Rejected.', 'info');
    } else if (action === 'remove-listing' && badge) {
      badge.className = 'badge badge-removed';
      badge.textContent = 'Removed';
      if (window.UniLoopToast) window.UniLoopToast('Listing marked Removed.', 'info');
    } else if (action === 'remove-saved' && row) {
      row.remove();
      const grid = document.getElementById('savedGrid');
      const empty = document.getElementById('savedEmpty');
      if (grid && empty && grid.children.length === 0) {
        empty.hidden = false;
      }
      if (window.UniLoopToast) window.UniLoopToast('Removed from Saved Resources.', 'info');
    } else if (action === 'toggle-user' && badge) {
      const isDeactivated = badge.textContent.trim().toLowerCase() === 'deactivated';
      badge.className = isDeactivated ? 'badge badge-active' : 'badge badge-deactivated';
      badge.textContent = isDeactivated ? 'Active' : 'Deactivated';
      actionBtn.textContent = isDeactivated ? 'Deactivate' : 'Reactivate';
      if (window.UniLoopToast) window.UniLoopToast(`User status set to ${badge.textContent}.`, 'info');
    } else if (action === 'review-report' && badge) {
      badge.className = 'badge badge-reviewed';
      badge.textContent = 'Reviewed';
      if (window.UniLoopToast) window.UniLoopToast('Report marked Reviewed.', 'success');
    } else if (action === 'dismiss-report' && badge) {
      badge.className = 'badge badge-dismissed';
      badge.textContent = 'Dismissed';
      if (window.UniLoopToast) window.UniLoopToast('Report marked Dismissed.', 'info');
    } else if (action === 'moderate-listing' && badge) {
      const isRemoved = badge.textContent.trim().toLowerCase() === 'removed';
      badge.className = isRemoved ? 'badge badge-available' : 'badge badge-removed';
      badge.textContent = isRemoved ? 'Available' : 'Removed';
      actionBtn.textContent = isRemoved ? 'Remove' : 'Restore';
      if (window.UniLoopToast) window.UniLoopToast(`Listing status set to ${badge.textContent}.`, 'info');
    }
  });

  // Admin Users Search & Filter
  const userSearch = document.getElementById('adminUserSearch');
  const userStatusFilter = document.getElementById('adminUserStatus');
  const userRows = document.querySelectorAll('[data-user-row]');

  function filterAdminUsers() {
    if (!userRows.length) return;
    const q = (userSearch ? userSearch.value : '').trim().toLowerCase();
    const st = userStatusFilter ? userStatusFilter.value : 'all';
    userRows.forEach((row) => {
      const text = row.textContent.toLowerCase();
      const rowStatus = row.getAttribute('data-user-status');
      const matchQ = !q || text.includes(q);
      const matchS = st === 'all' || rowStatus === st;
      row.hidden = !(matchQ && matchS);
    });
  }

  if (userSearch) userSearch.addEventListener('input', filterAdminUsers);
  if (userStatusFilter) userStatusFilter.addEventListener('change', filterAdminUsers);

  // Admin Listings Search & Filter
  const adminListingSearch = document.getElementById('adminListingSearch');
  const adminListingStatus = document.getElementById('adminListingStatus');
  const adminListingRows = document.querySelectorAll('[data-admin-listing-row]');

  function filterAdminListings() {
    if (!adminListingRows.length) return;
    const q = (adminListingSearch ? adminListingSearch.value : '').trim().toLowerCase();
    const st = adminListingStatus ? adminListingStatus.value : 'all';
    adminListingRows.forEach((row) => {
      const text = row.textContent.toLowerCase();
      const rowStatus = row.getAttribute('data-listing-status');
      const matchQ = !q || text.includes(q);
      const matchS = st === 'all' || rowStatus === st;
      row.hidden = !(matchQ && matchS);
    });
  }

  if (adminListingSearch) adminListingSearch.addEventListener('input', filterAdminListings);
  if (adminListingStatus) adminListingStatus.addEventListener('change', filterAdminListings);

  // Edit Listing Prefill (when ?edit=1 is passed to student/listing-form.php)
  const listingFormTitle = document.getElementById('listingFormHeading');
  if (listingFormTitle) {
    const params = new URLSearchParams(window.location.search);
    if (params.get('edit') === '1') {
      listingFormTitle.textContent = 'Edit Listing';
      const titleInput = document.getElementById('listingTitle');
      const catSelect = document.getElementById('listingCategory');
      const modeSelect = document.getElementById('listingMode');
      const priceInput = document.getElementById('listingPrice');
      const subjectInput = document.getElementById('listingSubject');
      const courseInput = document.getElementById('listingCourse');
      const condSelect = document.getElementById('listingCondition');
      const descInput = document.getElementById('listingDescription');

      if (titleInput) titleInput.value = 'Introduction to Algorithms (4th Ed.)';
      if (catSelect) catSelect.value = 'Textbooks';
      if (modeSelect) {
        modeSelect.value = 'sell';
        modeSelect.dispatchEvent(new Event('change'));
      }
      if (priceInput) priceInput.value = '3200';
      if (subjectInput) subjectInput.value = 'Computer Science';
      if (courseInput) courseInput.value = 'CS2040';
      if (condSelect) condSelect.value = 'Good';
      if (descInput) descInput.value = 'Complete hardcover edition used for Data Structures & Algorithms. Clean spine, minor pencil annotations.';
    }
  }
})();
