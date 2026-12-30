# UniLoop — Technical Architecture

## 1. Purpose
Define the complete intended technical direction and the restricted D2 frontend architecture.

## 2. Intended technology
- Frontend: HTML5, CSS3, vanilla JavaScript.
- Future server-side application: PHP.
- Future database: MySQL 8+ or compatible MariaDB.
- Local development: XAMPP.
- Future database access: PHP PDO with prepared statements.

## 3. D2 architecture — frontend only
The browser renders static pages/templates and runs client-side interactions. There is no database, backend API, server-side authentication or data persistence.

```text
Browser
  ├── HTML pages / PHP presentation templates
  ├── CSS design system and responsive layouts
  └── Vanilla JavaScript
       ├── Mock listing data
       ├── Search / filters / sorting
       ├── Client-side validation
       └── Demo UI states
```

PHP may be used only for presentation includes (header/footer/sidebar) when served through XAMPP. No PHP processing of credentials, forms, uploads or records is allowed in D2.

## 4. Suggested frontend structure
```text
uniloop/
├── index.php (or index.html)
├── explore.php
├── listing.php
├── login.php
├── register.php
├── admin-login.php
├── student/
│   ├── dashboard.php
│   ├── listings.php
│   ├── listing-form.php
│   ├── requests.php
│   ├── received-requests.php
│   ├── saved.php
│   └── profile.php
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── listings.php
│   └── reports.php
├── includes/
│   ├── public-header.php
│   ├── public-footer.php
│   ├── student-sidebar.php
│   └── admin-sidebar.php
├── assets/
│   ├── css/ (style.css, components.css, pages.css, responsive.css)
│   ├── js/ (main.js, marketplace.js, forms.js, dashboard.js)
│   ├── images/
│   └── icons/
├── data/
│   └── mock-listings.js
└── docs/
```
This is a suggested structure; create only files needed for the implemented pages.

## 5. Page/layout architecture
Public pages share public header/footer. Student pages share student shell/sidebar. Admin pages share admin shell/sidebar. Listing cards, badges, buttons, form fields, tables and modals use reusable CSS classes and small JS modules.

## 6. Mock data
Suggested listing fields: id, title, category, mode, price (Sell only), swapPreference (Swap only), expectedReturn (Borrow only), subject, courseCode, condition, description, image, ownerDisplayName, createdAt and status. All records must be clearly illustrative, not represented as real users/listings.

## 7. Frontend interactions
- Search/filter/sort: operate on mock objects in JavaScript.
- Forms: native HTML constraints plus JS validation.
- Image preview: temporary browser preview only; no upload.
- Modals: keyboard accessible, close on Escape where appropriate, return focus to trigger.
- Toasts: clearly communicate demo-only actions.
- Navigation: valid local routes/anchors.
- Avoid unnecessary dependencies.

## 8. Future backend integration — not D2
Later, when authorised, replace mock data with PHP endpoints/controllers; add PDO/prepared SQL, server-side validation and escaping, password hashing, secure sessions, CSRF protection, role/ownership checks and secure image upload handling. Do not start this work during D2.

## 9. Security note
A frontend-only prototype cannot provide real authentication, authorization or data security. Never store passwords/secrets in JavaScript, HTML, localStorage or source code. Demo login screens must not be represented as secure.
