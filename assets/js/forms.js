/* UniLoop Client-Side Form Validation & Demo Feedback (D2 Frontend Only) */
(function () {
  'use strict';

  function setError(input, message) {
    if (!input) return;
    const group = input.closest('.form-group');
    const errorEl = group ? group.querySelector('.form-error') : null;
    if (message) {
      input.classList.add('is-invalid');
      input.setAttribute('aria-invalid', 'true');
      if (errorEl) errorEl.textContent = message;
    } else {
      input.classList.remove('is-invalid');
      input.removeAttribute('aria-invalid');
      if (errorEl) errorEl.textContent = '';
    }
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
  }

  // 1. Landing Page "Join Our Community" Demo Signup Form
  const communityForm = document.getElementById('communitySignupForm');
  if (communityForm) {
    communityForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('communityName');
      const email = document.getElementById('communityEmail');
      const password = document.getElementById('communityPassword');
      let valid = true;

      if (!name.value.trim()) {
        setError(name, 'Please enter your full name.');
        valid = false;
      } else {
        setError(name, '');
      }

      if (!isValidEmail(email.value)) {
        setError(email, 'Please enter a valid email address.');
        valid = false;
      } else {
        setError(email, '');
      }

      if (password.value.length < 6) {
        setError(password, 'Password must be at least 6 characters.');
        valid = false;
      } else {
        setError(password, '');
      }

      if (valid) {
        communityForm.reset();
        if (window.UniLoopToast) {
          window.UniLoopToast('Form validated. Welcome to UniLoop!', 'success');
        }
      }
    });
  }

  // 2. Student Registration Form (register.php)
  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('regName');
      const email = document.getElementById('regEmail');
      const password = document.getElementById('regPassword');
      const confirm = document.getElementById('regConfirmPassword');
      const terms = document.getElementById('regTerms');
      const termsErr = document.getElementById('regTermsError');
      let valid = true;

      if (!name.value.trim()) {
        setError(name, 'Full name is required.');
        valid = false;
      } else {
        setError(name, '');
      }

      if (!isValidEmail(email.value)) {
        setError(email, 'Enter a valid university or personal email.');
        valid = false;
      } else {
        setError(email, '');
      }

      if (password.value.length < 6) {
        setError(password, 'Password must be at least 6 characters.');
        valid = false;
      } else {
        setError(password, '');
      }

      if (confirm.value !== password.value || !confirm.value) {
        setError(confirm, 'Passwords do not match.');
        valid = false;
      } else {
        setError(confirm, '');
      }

      if (terms && !terms.checked) {
        if (termsErr) termsErr.textContent = 'Please accept the demo terms to continue.';
        valid = false;
      } else if (termsErr) {
        termsErr.textContent = '';
      }

      if (valid) {
        registerForm.reset();
        const statusBox = document.getElementById('authDemoNotice');
        if (statusBox) {
          statusBox.hidden = false;
          statusBox.textContent = 'Registration form validated. Your student account is ready.';
        }
        if (window.UniLoopToast) {
          window.UniLoopToast('Account created successfully!', 'success');
        }
      }
    });
  }

  // 3. Student Login Form (login.php)
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = document.getElementById('loginEmail');
      const password = document.getElementById('loginPassword');
      let valid = true;

      if (!isValidEmail(email.value)) {
        setError(email, 'Please enter a valid email address.');
        valid = false;
      } else {
        setError(email, '');
      }

      if (!password.value.trim()) {
        setError(password, 'Please enter your password.');
        valid = false;
      } else {
        setError(password, '');
      }

      if (valid) {
        const statusBox = document.getElementById('authDemoNotice');
        if (statusBox) {
          statusBox.hidden = false;
          statusBox.innerHTML = '<a href="student/dashboard.php">Open Student Dashboard</a>.';
        }
        if (window.UniLoopToast) {
          window.UniLoopToast('Signed in! Redirecting to your Student Dashboard.', 'info');
        }
      }
    });
  }

  // 4. Admin Login Form (admin-login.php)
  const adminLoginForm = document.getElementById('adminLoginForm');
  if (adminLoginForm) {
    adminLoginForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = document.getElementById('adminEmail');
      const password = document.getElementById('adminPassword');
      let valid = true;

      if (!isValidEmail(email.value)) {
        setError(email, 'Please enter a valid administrator email.');
        valid = false;
      } else {
        setError(email, '');
      }

      if (!password.value.trim()) {
        setError(password, 'Please enter your password.');
        valid = false;
      } else {
        setError(password, '');
      }

      if (valid) {
        const statusBox = document.getElementById('adminDemoNotice');
        if (statusBox) {
          statusBox.hidden = false;
          statusBox.innerHTML = '<a href="admin/dashboard.php">Open Admin Dashboard</a>.';
        }
        if (window.UniLoopToast) {
          window.UniLoopToast('Signed in! Redirecting to Admin Dashboard.', 'info');
        }
      }
    });
  }

  // 5. Add / Edit Listing Form (student/listing-form.php)
  const listingForm = document.getElementById('listingForm');
  if (listingForm) {
    const modeSelect = document.getElementById('listingMode');
    const sellGroup = document.getElementById('fieldSellPrice');
    const swapGroup = document.getElementById('fieldSwapPref');
    const borrowGroup = document.getElementById('fieldBorrowReturn');
    const imageInput = document.getElementById('listingImage');
    const previewImg = document.getElementById('listingImagePreview');
    const previewHint = document.getElementById('listingImageHint');

    function syncModeFields() {
      if (!modeSelect) return;
      const mode = modeSelect.value;
      if (sellGroup) sellGroup.hidden = mode !== 'sell';
      if (swapGroup) swapGroup.hidden = mode !== 'swap';
      if (borrowGroup) borrowGroup.hidden = mode !== 'borrow';
    }

    if (modeSelect) {
      modeSelect.addEventListener('change', syncModeFields);
      syncModeFields();
    }

    if (imageInput && previewImg) {
      imageInput.addEventListener('change', () => {
        const file = imageInput.files && imageInput.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
          previewImg.src = ev.target.result;
          previewImg.hidden = false;
          if (previewHint) previewHint.textContent = `Local only (${file.name}). No file is uploaded in D2.`;
        };
        reader.readAsDataURL(file);
      });
    }

    listingForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const title = document.getElementById('listingTitle');
      const category = document.getElementById('listingCategory');
      const description = document.getElementById('listingDescription');
      let valid = true;

      if (!title.value.trim()) {
        setError(title, 'Listing title is required.');
        valid = false;
      } else {
        setError(title, '');
      }

      if (!category.value) {
        setError(category, 'Select a resource category.');
        valid = false;
      } else {
        setError(category, '');
      }

      if (modeSelect && modeSelect.value === 'sell') {
        const price = document.getElementById('listingPrice');
        if (!price.value || Number(price.value) <= 0) {
          setError(price, 'Enter a valid price for Sell listings.');
          valid = false;
        } else {
          setError(price, '');
        }
      }

      if (modeSelect && modeSelect.value === 'swap') {
        const swapPref = document.getElementById('listingSwapPref');
        if (!swapPref.value.trim()) {
          setError(swapPref, 'Describe what you would like to swap for.');
          valid = false;
        } else {
          setError(swapPref, '');
        }
      }

      if (modeSelect && modeSelect.value === 'borrow') {
        const retDate = document.getElementById('listingBorrowDate');
        if (!retDate.value) {
          setError(retDate, 'Select an expected return date.');
          valid = false;
        } else {
          setError(retDate, '');
        }
      }

      if (!description.value.trim()) {
        setError(description, 'Please add a short description.');
        valid = false;
      } else {
        setError(description, '');
      }

      if (valid && window.UniLoopToast) {
        window.UniLoopToast('Listing form validated. Your listing has been saved.', 'success');
      }
    });
  }

  // 6. Student Profile Form & Photo Upload (student/profile.php)
  const profileForm = document.getElementById('profileForm');
  const photoInput = document.getElementById('profilePhotoInput');
  const photoImg = document.getElementById('profilePhotoImg');
  const photoInitial = document.getElementById('profilePhotoInitial');
  const photoRemoveBtn = document.getElementById('profilePhotoRemoveBtn');

  if (photoInput && photoImg && photoInitial) {
    photoInput.addEventListener('change', () => {
      const file = photoInput.files && photoInput.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        photoImg.src = ev.target.result;
        photoImg.hidden = false;
        photoInitial.hidden = true;
        if (photoRemoveBtn) photoRemoveBtn.hidden = false;
        if (window.UniLoopToast) {
          window.UniLoopToast('Profile photo updated (local preview).', 'success');
        }
      };
      reader.readAsDataURL(file);
    });

    if (photoRemoveBtn) {
      photoRemoveBtn.addEventListener('click', () => {
        photoInput.value = '';
        photoImg.src = '';
        photoImg.hidden = true;
        photoInitial.hidden = false;
        photoRemoveBtn.hidden = true;
        if (window.UniLoopToast) {
          window.UniLoopToast('Profile photo removed.', 'info');
        }
      });
    }
  }

  if (profileForm) {
    profileForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('profileName');
      const email = document.getElementById('profileEmail');
      let valid = true;

      if (!name.value.trim()) {
        setError(name, 'Display name is required.');
        valid = false;
      } else {
        setError(name, '');
      }

      if (!isValidEmail(email.value)) {
        setError(email, 'Enter a valid email address.');
        valid = false;
      } else {
        setError(email, '');
      }

      if (valid && window.UniLoopToast) {
        window.UniLoopToast('Profile changes validated successfully.', 'success');
      }
    });
  }

  // 7. Report Listing Form (student/report.php)
  const reportForm = document.getElementById('reportForm');
  if (reportForm) {
    reportForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const reason = document.getElementById('reportReason');
      if (!reason.value) {
        setError(reason, 'Please select a reason for reporting.');
        return;
      }
      setError(reason, '');
      reportForm.reset();
      if (window.UniLoopToast) {
        window.UniLoopToast('Report submitted for. Thank you for helping keep UniLoop safe.', 'success');
      }
    });
  }
})();
