# UniLoop — Project Memory & D2 Build Reference

> **Purpose:** Persistent working memory for the UniLoop D2 frontend build. Summarizes mandatory rules, design tokens, architecture, sitemap, and phase status across all documentation files (`AGENTS.md`, `README.md`, `PRD.md`, `features.md`, `sitemap.md`, `design.md`, `architecture.md`, `database_schema.md`, `phases.md`).

---

## 1. Product Identity
- **Name:** UniLoop
- **Tagline:** Buy. Sell. Swap. Share.
- **Purpose:** Student-to-student marketplace for academic resources (textbooks, lecture notes, lab manuals, past papers, stationery, other study materials).
- **Listing Modes:** `Sell` (price), `Swap` (swap preference), `Borrow` (expected return).
- **Handover:** Arranged directly by students on campus (no online payments, no delivery/tracking, no real-time chat in MVP).

---

## 2. Mandatory D2 Boundary (Frontend-Only)
- **Allowed:** HTML5, CSS3, vanilla JavaScript (ES6+), static/mock data in JS, client-side validation, clearly labelled demo feedback/toasts, responsive navigation, filters, tabs, modals, and UI states.
- **Forbidden in D2:** MySQL/MariaDB, SQL, migrations, seeds, database connections, PHP business logic/auth/sessions, backend APIs, server-side form handlers, real file uploads, email, real persistence, payments, real-time chat.
- **Security Note:** Never store passwords/secrets in JS, HTML, `localStorage`, or source code. Demo login/signup screens must clearly state they are frontend prototypes.
- **Content Rule:** Never invent statistics, testimonials, ratings, reviews, partnerships, contact emails, or app-store download buttons. All mock records must be clearly illustrative.

---

## 3. Visual Design System (`design.md` — Source of Truth)
- **Fonts:** `Inter` (primary), `Plus Jakarta Sans` (fallback), system sans-serif.
- **Color Tokens:**
  - Navy: `#171B35` (hero/footer dark surfaces, strong headings)
  - Purple: `#7055E8` (primary actions, links, highlights)
  - Lavender: `#F0EDFF` (soft section backgrounds)
  - Warm white: `#FCFBFF` (main page background)
  - White: `#FFFFFF` (cards and form surfaces)
  - Charcoal: `#29283A` (main body text)
  - Muted: `#77758A` (supporting text)
  - Border: `#E8E6F1` (dividers and input borders)
  - Mint: `#BCEBD9` (occasional accent only)
- **Layout & Shape:**
  - Max-width container: `1200–1280px` centered
  - 4px / 8px spacing rhythm, generous whitespace
  - Cards: `16–20px` radius; large images/banners: `20–24px` radius
  - Subtle shadows; prefer spacing and borders over heavy shadows
  - Status badges must include text, not color alone
  - Respect `prefers-reduced-motion`

---

## 4. Sitemap & Page Inventory
### Public Pages
- `index.html` — Landing (Full-bleed Hero, Z-shaped Explore, How It Works, Join Our Community split banner, compact Navy Footer)
- `explore.html` — Explore / Browse Marketplace (search, category & mode filters, newest-first sort, responsive grid, empty state)
- `listing.html` — Listing Details (breadcrumb, image, mode/status, details, owner summary, demo Request & Save actions, Report link)

### Authentication Presentation
- `login.html` — Student Log In (email, password, remember-me visual, forgot-password placeholder, demo feedback)
- `register.html` — Student Sign Up (full name, email, password, confirm password, terms checkbox, inline validation, demo feedback)
- `admin-login.html` — Administrator Sign In (separate restrained layout, no hardcoded credentials)

### Student Area (`student/`)
- `student/dashboard.html` — Overview (summary cards, recent activity, Add Listing CTA)
- `student/listings.html` — My Listings (Available/Reserved/Completed/Removed badges, Edit/Remove demo controls)
- `student/listing-form.html` — Add / Edit Listing (conditional Sell price / Swap preference / Borrow expected return, local image preview)
- `student/requests.html` — My Requests (Pending/Accepted/Rejected/Completed)
- `student/received-requests.html` — Received Requests (Accept/Reject demo controls)
- `student/saved.html` — Saved Resources (listing cards, remove-saved demo action)
- `student/profile.html` — My Profile (avatar, name, email, optional campus, edit form)
- `student/report.html` — Report Listing (listing summary, reason selector, details, demo confirmation)

### Admin Area (`admin/`)
- `admin/dashboard.html` — Admin Overview (summary cards, recent reports, recent listings)
- `admin/users.html` — Manage Users (search/filter, role/status, demo deactivate/reactivate)
- `admin/listings.html` — Manage Listings (search/filter, moderation demo controls)
- `admin/reports.html` — Reports Management (Pending/Reviewed/Dismissed, review demo actions)

---

## 5. Planned File Structure
```text
/
├── memory.md
├── index.html
├── explore.html
├── listing.html
├── login.html
├── register.html
├── admin-login.html
├── student/
│   ├── dashboard.html
│   ├── listings.html
│   ├── listing-form.html
│   ├── requests.html
│   ├── received-requests.html
│   ├── saved.html
│   ├── profile.html
│   └── report.html
├── admin/
│   ├── dashboard.html
│   ├── users.html
│   ├── listings.html
│   └── reports.html
├── assets/
│   ├── css/
│   │   ├── tokens.css
│   │   ├── base.css
│   │   ├── components.css
│   │   ├── pages.css
│   │   └── responsive.css
│   ├── js/
│   │   ├── main.js
│   │   ├── marketplace.js
│   │   ├── forms.js
│   │   └── dashboard.js
│   └── images/
└── data/
    └── mock-data.js
```

---

## 6. Phase Progress Tracker
- [x] **Phase 0:** Setup and design alignment (Docs reviewed, `memory.md` created, folder structure & assets initialized)
- [x] **Phase 1:** Shared design system and landing page (`index.html`, `assets/css/*`, `assets/js/main.js`, `assets/images/*`)
- [x] **Phase 2:** Public marketplace (`explore.html`, `listing.html`, `data/mock-data.js`, `assets/js/marketplace.js`)
- [x] **Phase 3:** Authentication presentation (`login.html`, `register.html`, `admin-login.html`, `assets/js/forms.js`)
- [x] **Phase 4:** Student dashboard frontend (`student/dashboard.html`, `listings.html`, `listing-form.html`, `requests.html`, `received-requests.html`, `saved.html`, `profile.html`, `report.html`, `assets/js/dashboard.js`)
- [x] **Phase 5:** Admin frontend (`admin/dashboard.html`, `users.html`, `listings.html`, `reports.html`)
- [x] **Phase 6:** QA and consistency (18 HTML files verified; all local `href`/`src` paths resolve cleanly)
- [ ] **Phase 7:** D2 evidence and submission (screenshots, report, Figma — user-managed)
