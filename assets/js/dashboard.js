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

  // =========================================================
  // STUDENT MY LISTINGS CARDS + ADD/EDIT POPUP MODAL
  // =========================================================
  const studentGrid = document.getElementById('studentListingsGrid');
  const modalForm = document.getElementById('studentListingModalForm');
  const openAddBtn = document.getElementById('openAddListingModalBtn');

  if (studentGrid && modalForm) {
    let myListings = [
      {
        id: 1,
        title: 'Web Engineering Notes & Cheat Sheets',
        category: 'Lecture Notes',
        mode: 'sell',
        price: 'LKR 900',
        isFree: false,
        swapPreference: '',
        expectedReturn: '',
        subject: 'Software Engineering',
        courseCode: 'SE2020',
        conditionRating: 5,
        condition: 'Like New',
        description: 'Clean printed lecture notes and exam cheat sheets.',
        image: '../assets/images/feature-resources.jpg',
        status: 'available'
      },
      {
        id: 2,
        title: 'Discrete Mathematics Textbook',
        category: 'Textbooks',
        mode: 'swap',
        price: '',
        isFree: false,
        swapPreference: 'Swap for OS Textbook',
        expectedReturn: '',
        subject: 'Mathematics',
        courseCode: 'MA1040',
        conditionRating: 4,
        condition: 'Very Good',
        description: 'Complete hardcover textbook, minimal highlighting.',
        image: '../assets/images/feature-community.jpg',
        status: 'reserved'
      },
      {
        id: 3,
        title: 'Physics Lab Kit',
        category: 'Lab Manuals',
        mode: 'borrow',
        price: '',
        isFree: true,
        swapPreference: '',
        expectedReturn: '2027-04-15',
        subject: 'Physics',
        courseCode: 'PH1012',
        conditionRating: 4,
        condition: 'Very Good',
        description: 'Lab manual and safety kit available to borrow this semester.',
        image: '../assets/images/feature-exchange.jpg',
        status: 'completed'
      },
      {
        id: 4,
        title: 'First-Year Calculus Past Papers',
        category: 'Past Papers',
        mode: 'sell',
        price: 'Free',
        isFree: true,
        swapPreference: '',
        expectedReturn: '',
        subject: 'Mathematics',
        courseCode: 'MA1001',
        conditionRating: 3,
        condition: 'Good',
        description: 'Printed pack of past papers with worked solutions.',
        image: '../assets/images/feature-resources.jpg',
        status: 'available'
      }
    ];

    const modalTitleEl = document.getElementById('studentListingModalTitle');
    const idInput = document.getElementById('modalListingId');
    const titleInput = document.getElementById('modalListingTitle');
    const catSelect = document.getElementById('modalListingCategory');
    const modeSelect = document.getElementById('modalListingMode');
    const sellGroup = document.getElementById('modalFieldSell');
    const swapGroup = document.getElementById('modalFieldSwap');
    const borrowGroup = document.getElementById('modalFieldBorrow');
    const priceInput = document.getElementById('modalListingPrice');
    const freeCheckbox = document.getElementById('modalListingFree');
    const swapInput = document.getElementById('modalListingSwapPref');
    const borrowInput = document.getElementById('modalListingBorrowDate');
    const subjectInput = document.getElementById('modalListingSubject');
    const courseInput = document.getElementById('modalListingCourse');
    const ratingInput = document.getElementById('modalListingRating');
    const conditionLabelInput = document.getElementById('modalListingConditionLabel');
    const ratingStatusEl = document.getElementById('modalRatingStatus');
    const ratingPills = modalForm.querySelectorAll('.linear-scale__btn');
    const imageInput = document.getElementById('modalListingImage');
    const imagePreview = document.getElementById('modalListingImagePreview');
    const imageHint = document.getElementById('modalListingImageHint');
    const descInput = document.getElementById('modalListingDescription');

    let uploadedImageDataUrl = '';

    function formatMode(mode) {
      if (mode === 'sell') return 'Sell';
      if (mode === 'swap') return 'Swap';
      if (mode === 'borrow') return 'Borrow · Free';
      return mode;
    }

    function formatExchange(item) {
      if (item.mode === 'sell') {
        return item.isFree || item.price === 'Free' ? 'Free (LKR 0)' : (item.price || 'Price on request');
      }
      if (item.mode === 'swap') {
        return item.swapPreference || 'Open to swap';
      }
      if (item.mode === 'borrow') {
        return item.expectedReturn ? `Free to Borrow · Return by ${item.expectedReturn}` : 'Free to Borrow';
      }
      return '';
    }

    function setModalError(input, msg) {
      if (!input) return;
      const group = input.closest('.form-group');
      const err = group ? group.querySelector('.form-error') : null;
      if (msg) {
        input.classList.add('is-invalid');
        if (err) err.textContent = msg;
      } else {
        input.classList.remove('is-invalid');
        if (err) err.textContent = '';
      }
    }

    function syncModalMode() {
      const mode = modeSelect.value;
      sellGroup.hidden = mode !== 'sell';
      swapGroup.hidden = mode !== 'swap';
      borrowGroup.hidden = mode !== 'borrow';
    }

    function selectRating(val) {
      ratingPills.forEach((pill) => {
        const match = pill.getAttribute('data-rating-value') === String(val);
        pill.classList.toggle('is-selected', match);
        if (match) {
          const ratingVal = pill.getAttribute('data-rating-value');
          const ratingLabel = pill.getAttribute('data-rating-label');
          ratingInput.value = ratingVal;
          conditionLabelInput.value = ratingLabel;
          if (ratingStatusEl) {
            ratingStatusEl.textContent = `Selected: ${ratingVal} / 5 — ${ratingLabel}`;
          }
        }
      });
    }

    ratingPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        selectRating(pill.getAttribute('data-rating-value'));
      });
    });

    modeSelect.addEventListener('change', syncModalMode);

    freeCheckbox.addEventListener('change', () => {
      priceInput.disabled = freeCheckbox.checked;
      if (freeCheckbox.checked) {
        priceInput.value = '0';
        setModalError(priceInput, '');
      } else if (priceInput.value === '0') {
        priceInput.value = '';
      }
    });

    imageInput.addEventListener('change', () => {
      const file = imageInput.files && imageInput.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        uploadedImageDataUrl = ev.target.result;
        imagePreview.src = uploadedImageDataUrl;
        imagePreview.hidden = false;
        imageHint.textContent = `Preview ready (${file.name}).`;
      };
      reader.readAsDataURL(file);
    });

    function openListingModal(item, triggerEl) {
      modalForm.reset();
      [titleInput, catSelect, priceInput, swapInput, borrowInput, descInput].forEach((el) => setModalError(el, ''));
      uploadedImageDataUrl = '';
      imagePreview.hidden = true;
      imagePreview.src = '';
      imageHint.textContent = 'Select an image to preview on your listing card.';
      priceInput.disabled = false;

      if (item) {
        modalTitleEl.textContent = 'Edit Listing';
        idInput.value = String(item.id);
        titleInput.value = item.title;
        catSelect.value = item.category;
        modeSelect.value = item.mode;
        freeCheckbox.checked = Boolean(item.isFree);
        priceInput.disabled = Boolean(item.isFree);
        priceInput.value = item.isFree ? '0' : (item.price ? item.price.replace(/[^0-9]/g, '') : '');
        swapInput.value = item.swapPreference || '';
        borrowInput.value = item.expectedReturn || '';
        subjectInput.value = item.subject || '';
        courseInput.value = item.courseCode || '';
        descInput.value = item.description || '';
        selectRating(item.conditionRating || 4);
        if (item.image) {
          imagePreview.src = item.image;
          imagePreview.hidden = false;
          imageHint.textContent = 'Current listing image.';
        }
      } else {
        modalTitleEl.textContent = 'Add New Listing';
        idInput.value = '';
        modeSelect.value = 'sell';
        selectRating(5);
      }

      syncModalMode();
      if (window.openUniLoopModal) {
        window.openUniLoopModal('studentListingModal', triggerEl);
      }
    }

    function renderStudentCards() {
      const cardsHtml = myListings
        .map((item) => {
          const statusLabel = item.status.charAt(0).toUpperCase() + item.status.slice(1);
          const courseMeta = item.courseCode ? `${item.courseCode} · ${item.category}` : item.category;
          let priceText = item.isFree || item.price === 'Free' ? 'Free' : (item.price || 'Price on request');
          let priceCls = item.isFree || item.price === 'Free' ? 'listing-card__price listing-card__price--free' : 'listing-card__price';
          if (item.mode === 'swap') {
            priceText = 'Swap';
            priceCls = 'listing-card__price listing-card__price--swap';
          } else if (item.mode === 'borrow') {
            priceText = 'Free to Borrow';
            priceCls = 'listing-card__price listing-card__price--free';
          }

          return `
            <article class="listing-card" data-student-listing-id="${item.id}">
              <div class="listing-card__media">
                <img src="${item.image}" alt="${item.title}">
                <span class="badge badge-${item.mode} listing-card__mode-badge">${formatMode(item.mode)}</span>
              </div>
              <div class="listing-card__body">
                <div class="listing-card__top-row">
                  <span class="${priceCls}">${priceText}</span>
                  <span class="listing-card__rating">★ ${item.conditionRating}/5</span>
                </div>
                <h2 class="listing-card__title">${item.title}</h2>
                <p class="listing-card__sub">${courseMeta}</p>
                <div class="listing-card__footer">
                  <span class="badge badge-${item.status}" data-status-badge>${statusLabel}</span>
                  <div style="display: flex; gap: 6px;">
                    <button class="btn btn-outline btn-sm" type="button" data-edit-student-listing="${item.id}">Edit</button>
                    <button class="btn btn-danger btn-sm" type="button" data-remove-student-listing="${item.id}">Remove</button>
                  </div>
                </div>
              </div>
            </article>`;
        })
        .join('');

      const addCardHtml = `
        <button type="button" class="listing-card listing-card--add" id="addListingCardTrigger">
          <span class="listing-card--add__icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
          </span>
          <strong style="font-size: 1.0625rem; color: var(--color-navy); margin-bottom: 4px;">Add New Listing</strong>
          <span class="text-muted" style="font-size: 0.875rem;">Post a book or notes with image, condition rating and price</span>
        </button>`;

      studentGrid.innerHTML = cardsHtml + addCardHtml;
    }

    if (openAddBtn) {
      openAddBtn.addEventListener('click', () => openListingModal(null, openAddBtn));
    }

    studentGrid.addEventListener('click', (e) => {
      const addCard = e.target.closest('#addListingCardTrigger');
      if (addCard) {
        openListingModal(null, addCard);
        return;
      }

      const editBtn = e.target.closest('[data-edit-student-listing]');
      if (editBtn) {
        const id = Number(editBtn.getAttribute('data-edit-student-listing'));
        const item = myListings.find((l) => l.id === id);
        if (item) openListingModal(item, editBtn);
        return;
      }

      const removeBtn = e.target.closest('[data-remove-student-listing]');
      if (removeBtn) {
        const id = Number(removeBtn.getAttribute('data-remove-student-listing'));
        const item = myListings.find((l) => l.id === id);
        if (item) {
          item.status = 'removed';
          renderStudentCards();
          if (window.UniLoopToast) window.UniLoopToast('Listing marked Removed.', 'info');
        }
      }
    });

    modalForm.addEventListener('submit', (e) => {
      e.preventDefault();
      let valid = true;

      if (!titleInput.value.trim()) {
        setModalError(titleInput, 'Please enter a book or resource title.');
        valid = false;
      } else {
        setModalError(titleInput, '');
      }

      if (!catSelect.value) {
        setModalError(catSelect, 'Please select a category.');
        valid = false;
      } else {
        setModalError(catSelect, '');
      }

      const mode = modeSelect.value;
      if (mode === 'sell' && !freeCheckbox.checked) {
        if (!priceInput.value || Number(priceInput.value) <= 0) {
          setModalError(priceInput, 'Enter a valid price or check Free.');
          valid = false;
        } else {
          setModalError(priceInput, '');
        }
      } else {
        setModalError(priceInput, '');
      }

      if (mode === 'swap' && !swapInput.value.trim()) {
        setModalError(swapInput, 'Describe what you want to swap for.');
        valid = false;
      } else {
        setModalError(swapInput, '');
      }

      if (mode === 'borrow' && !borrowInput.value) {
        setModalError(borrowInput, 'Select an expected return date.');
        valid = false;
      } else {
        setModalError(borrowInput, '');
      }

      if (!descInput.value.trim()) {
        setModalError(descInput, 'Please enter a short description.');
        valid = false;
      } else {
        setModalError(descInput, '');
      }

      if (!valid) return;

      const editId = idInput.value ? Number(idInput.value) : null;
      const existing = editId ? myListings.find((l) => l.id === editId) : null;
      const formattedPrice = freeCheckbox.checked
        ? 'Free'
        : (priceInput.value ? `LKR ${Number(priceInput.value).toLocaleString()}` : '');

      const payload = {
        id: existing ? existing.id : Date.now(),
        title: titleInput.value.trim(),
        category: catSelect.value,
        mode,
        price: mode === 'sell' ? formattedPrice : '',
        isFree: mode === 'borrow' || (mode === 'sell' && freeCheckbox.checked),
        swapPreference: mode === 'swap' ? swapInput.value.trim() : '',
        expectedReturn: mode === 'borrow' ? borrowInput.value : '',
        subject: subjectInput.value.trim(),
        courseCode: courseInput.value.trim().toUpperCase(),
        conditionRating: Number(ratingInput.value) || 5,
        condition: conditionLabelInput.value || 'Like New',
        description: descInput.value.trim(),
        image: uploadedImageDataUrl || (existing ? existing.image : '../assets/images/feature-resources.jpg'),
        status: 'available'
      };

      if (existing) {
        Object.assign(existing, payload);
      } else {
        myListings.unshift(payload);
      }

      renderStudentCards();
      if (window.closeUniLoopModal) window.closeUniLoopModal('studentListingModal');
      if (window.UniLoopToast) {
        window.UniLoopToast(existing ? 'Listing updated.' : 'New listing added!', 'success');
      }
    });

    renderStudentCards();

    // Auto-open Add Listing modal if navigated with ?add=1
    const params = new URLSearchParams(window.location.search);
    if (params.get('add') === '1') {
      openListingModal(null, openAddBtn);
    }
  }

  // =========================================================
  // RECEIVED REQUESTS GROUPED BY PRODUCT + MESSAGING
  // =========================================================
  const groupedContainer = document.getElementById('receivedRequestsGrouped');
  const productFilter = document.getElementById('receivedProductFilter');

  if (groupedContainer) {
    const productGroups = [
      {
        productId: 'prod-1',
        productTitle: 'Web Engineering Notes & Cheat Sheets',
        productMeta: 'Sell · LKR 900',
        image: '../assets/images/feature-resources.jpg',
        requests: [
          {
            id: 'RCV-301',
            requester: 'Nadeesha Gamage',
            date: '2026-12-29 · 2:15 PM',
            status: 'pending',
            messages: [
              { sender: 'them', text: 'Hi! Can we meet near the main library after 2 PM?', time: 'Dec 29, 2:15 PM' }
            ]
          },
          {
            id: 'RCV-304',
            requester: 'Tharushi Fernando',
            date: '2026-12-28 · 10:40 AM',
            status: 'pending',
            messages: [
              { sender: 'them', text: 'Are the lecture slides printed in colour? Interested in buying today.', time: 'Dec 28, 10:40 AM' }
            ]
          }
        ]
      },
      {
        productId: 'prod-2',
        productTitle: 'Discrete Mathematics Textbook',
        productMeta: 'Swap · For OS Textbook',
        image: '../assets/images/feature-community.jpg',
        requests: [
          {
            id: 'RCV-302',
            requester: 'Supun Rathnayake',
            date: '2026-12-27 · 4:05 PM',
            status: 'pending',
            messages: [
              { sender: 'them', text: 'Interested in swapping for my Operating Systems book (good condition).', time: 'Dec 27, 4:05 PM' }
            ]
          }
        ]
      },
      {
        productId: 'prod-3',
        productTitle: 'Physics Lab Kit',
        productMeta: 'Borrow · Free',
        image: '../assets/images/feature-exchange.jpg',
        requests: [
          {
            id: 'RCV-303',
            requester: 'Kavindi Jayasuriya',
            date: '2026-12-22 · 11:20 AM',
            status: 'accepted',
            messages: [
              { sender: 'them', text: 'Would love to borrow this until April.', time: 'Dec 22, 11:20 AM' },
              { sender: 'me', text: 'Sure! Let us meet outside Lab 2 tomorrow morning.', time: 'Dec 22, 12:05 PM' }
            ]
          }
        ]
      }
    ];

    if (productFilter) {
      productGroups.forEach((group) => {
        const opt = document.createElement('option');
        opt.value = group.productId;
        opt.textContent = `${group.productTitle} (${group.requests.length})`;
        productFilter.appendChild(opt);
      });
    }

    let activeThread = null;
    const msgTitleEl = document.getElementById('requestMessageTitle');
    const msgSubEl = document.getElementById('requestMessageSubtitle');
    const msgBox = document.getElementById('messageThreadBox');
    const msgForm = document.getElementById('messageReplyForm');
    const msgInput = document.getElementById('messageReplyInput');

    function renderMessageThread() {
      if (!activeThread || !msgBox) return;
      msgBox.innerHTML = activeThread.req.messages
        .map(
          (m) => `
          <div class="message-bubble ${m.sender === 'me' ? 'message-bubble--outgoing' : 'message-bubble--incoming'}">
            <div>${m.text}</div>
            <span class="message-bubble__meta">${m.sender === 'me' ? 'You' : activeThread.req.requester} · ${m.time}</span>
          </div>`
        )
        .join('');
      msgBox.scrollTop = msgBox.scrollHeight;
    }

    function renderGroupedRequests() {
      const selected = productFilter ? productFilter.value : 'all';
      const visibleGroups =
        selected === 'all' ? productGroups : productGroups.filter((g) => g.productId === selected);

      groupedContainer.innerHTML = visibleGroups
        .map((group) => {
          const rowsHtml = group.requests
            .map((req) => {
              const latestMsg = req.messages[req.messages.length - 1];
              const badgeClass =
                req.status === 'accepted'
                  ? 'badge-accepted'
                  : req.status === 'rejected'
                  ? 'badge-rejected'
                  : 'badge-pending';
              const badgeLabel = req.status === 'rejected' ? 'Declined' : req.status.charAt(0).toUpperCase() + req.status.slice(1);
              return `
                <div class="product-request-item" data-req-id="${req.id}">
                  <div class="product-request-item__who">
                    <div class="avatar-circle" aria-hidden="true">${req.requester.charAt(0)}</div>
                    <div>
                      <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <strong style="color: var(--color-navy);">${req.requester}</strong>
                        <span class="text-muted" style="font-size: 0.75rem;">${req.date}</span>
                      </div>
                      <p style="margin: 4px 0 0; font-size: 0.875rem; color: var(--color-charcoal);">${latestMsg ? latestMsg.text : ''}</p>
                    </div>
                  </div>
                  <div class="product-request-item__actions">
                    <span class="badge ${badgeClass}">${badgeLabel}</span>
                    <button class="btn btn-outline btn-sm" type="button" data-open-msg="${group.productId}:${req.id}">Message (${req.messages.length})</button>
                    ${
                      req.status === 'pending'
                        ? `<button class="btn btn-primary btn-sm" type="button" data-req-action="accept:${group.productId}:${req.id}">Accept</button>
                           <button class="btn btn-danger btn-sm" type="button" data-req-action="reject:${group.productId}:${req.id}">Decline</button>`
                        : ''
                    }
                  </div>
                </div>`;
            })
            .join('');

          return `
            <section class="product-request-group" aria-label="${group.productTitle}">
              <div class="product-request-group__header">
                <div class="product-request-group__product">
                  <img class="product-request-group__thumb" src="${group.image}" alt="${group.productTitle}">
                  <div>
                    <strong style="color: var(--color-navy); display: block;">${group.productTitle}</strong>
                    <span class="text-muted" style="font-size: 0.8125rem;">${group.productMeta}</span>
                  </div>
                </div>
                <span class="badge badge-info">${group.requests.length} ${group.requests.length === 1 ? 'request' : 'requests'}</span>
              </div>
              <div>${rowsHtml}</div>
            </section>`;
        })
        .join('');
    }

    if (productFilter) {
      productFilter.addEventListener('change', renderGroupedRequests);
    }

    groupedContainer.addEventListener('click', (e) => {
      const msgBtn = e.target.closest('[data-open-msg]');
      if (msgBtn) {
        const [prodId, reqId] = msgBtn.getAttribute('data-open-msg').split(':');
        const group = productGroups.find((g) => g.productId === prodId);
        const req = group ? group.requests.find((r) => r.id === reqId) : null;
        if (group && req) {
          activeThread = { group, req };
          if (msgTitleEl) msgTitleEl.textContent = `Chat with ${req.requester}`;
          if (msgSubEl) msgSubEl.textContent = `Regarding: ${group.productTitle}`;
          renderMessageThread();
          if (window.openUniLoopModal) window.openUniLoopModal('requestMessageModal', msgBtn);
        }
        return;
      }

      const actBtn = e.target.closest('[data-req-action]');
      if (actBtn) {
        const [action, prodId, reqId] = actBtn.getAttribute('data-req-action').split(':');
        const group = productGroups.find((g) => g.productId === prodId);
        const req = group ? group.requests.find((r) => r.id === reqId) : null;
        if (req) {
          req.status = action === 'accept' ? 'accepted' : 'rejected';
          renderGroupedRequests();
          if (window.UniLoopToast) {
            window.UniLoopToast(
              action === 'accept' ? `Accepted request from ${req.requester}.` : `Declined request from ${req.requester}.`,
              action === 'accept' ? 'success' : 'info'
            );
          }
        }
      }
    });

    if (msgForm && msgInput) {
      msgForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = msgInput.value.trim();
        if (!text || !activeThread) return;
        activeThread.req.messages.push({
          sender: 'me',
          text,
          time: 'Just now'
        });
        msgInput.value = '';
        renderMessageThread();
        renderGroupedRequests();
        if (window.UniLoopToast) window.UniLoopToast('Message sent.', 'success');
      });
    }

    renderGroupedRequests();
  }
})();
