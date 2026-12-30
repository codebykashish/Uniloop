# UniLoop — Development Phases and D2 Delivery Plan

## Delivery principle
Build the design and frontend first. The complete product is described in the PRD, but D2 stops before backend and database implementation.

## Phase 0 — Setup and design alignment
- Review all project docs and inspect existing files.
- Preserve approved work.
- Set up HTML/CSS/vanilla JS structure.
- Confirm assets, fonts and design tokens.
**Exit:** project structure and design system agreed.

## Phase 1 — Shared design system and landing page
- Implement CSS tokens and typography.
- Build public header/footer.
- Build full-screen hero, Z-shaped Explore, How It Works and Join Our Community split banner.
- Add frontend-only signup form and responsive behaviour.
**Exit:** landing page is polished and responsive.

## Phase 2 — Public marketplace
- Build Explore/Browse and Listing Details.
- Add illustrative mock listing data.
- Implement client-side search, category/mode filters and newest-first sorting.
- Add empty/no-results states.
**Exit:** guest can browse and open a listing.

## Phase 3 — Authentication presentation
- Build student Login, Registration and Admin Login.
- Add client-side validation and demo-only feedback.
- Add login/register links and logout demo navigation.
**Exit:** screens work as frontend prototypes; no authentication or storage.

## Phase 4 — Student dashboard frontend
- Build shared student shell/sidebar.
- Build Dashboard, My Listings, Add/Edit Listing, My Requests, Received Requests, Saved Resources and Profile.
- Add conditional Sell/Swap/Borrow fields and demo interactions.
**Exit:** student pages navigable with mock data only.

## Phase 5 — Admin frontend
- Build admin shell/sidebar and Dashboard.
- Build Manage Users, Manage Listings and Reports Management.
- Add mock tables, filters, badges and demo controls.
**Exit:** admin pages are complete and consistent.

## Phase 6 — QA and consistency
- Test links, forms, validation, search and filters.
- Test desktop/tablet/mobile.
- Check keyboard navigation, focus and reduced motion.
- Fix broken assets, console errors, overflow and inconsistent styles.
- Compare implementation to Figma.
**Exit:** no known broken core navigation or major responsive issue.

## Phase 7 — D2 evidence and submission
- Capture implementation screenshots.
- Complete concise D2 report using the official template.
- Include one-page requirements, sitemap, key journey and design decisions.
- Prepare Figma wireframes and annotated mock-ups.
- Enable Figma viewing access.
- Package full frontend source code.
- State that backend/database work is deferred.
**Exit:** all D2 deliverables assembled.

## Later phases — not D2
Only after D2 and explicit approval: database/migrations; PHP backend and PDO; secure registration/login/logout and authorization; listing CRUD and uploads; requests, saved items and reports persistence; admin moderation; integration/security/deployment testing.

## D2 definition of done
- [ ] Responsive landing page implemented.
- [ ] Browse and listing details implemented.
- [ ] Student login and registration screens implemented.
- [ ] Student dashboard and key subpages implemented.
- [ ] Admin login and admin pages implemented.
- [ ] Shared components/design system used.
- [ ] Mock data is clearly illustrative.
- [ ] Client-side interactions work.
- [ ] No database/backend/authentication code added.
- [ ] Figma low-fidelity wireframes completed.
- [ ] Figma annotated mock-ups completed.
- [ ] Sitemap and key journey documented.
- [ ] Design decisions included in report.
- [ ] Screenshots captured.
- [ ] Figma viewing link enabled.
- [ ] Source code packaged.
