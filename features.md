# UniLoop — Feature and Page Specification

This describes the intended complete website and its D2 frontend representation. The frontend-only rules in `AGENTS.md` always apply.

## Public pages
### P01 — Landing
Purpose: introduce UniLoop and direct visitors to explore or register.
- Header: logo, Home, Explore, How It Works, About, Log In, Sign Up.
- Full-screen desktop hero; headline “Your Campus. Your Resources. One Loop.”
- Supporting text: “Buy, sell, swap and borrow study materials with fellow students. Make learning more affordable, one resource at a time.”
- CTAs: Explore UniLoop; Join Our Community.
- Z-shaped Explore content rows; three-step How It Works.
- Join Our Community banner with message left and signup form right.
- Compact footer.
D2: anchor scrolling and local page links; signup is a demo only.

### P02 — Explore / Browse
Purpose: discover available resources.
- Search placeholder: “Search textbooks, subjects, course codes...”
- Category and Sell/Swap/Borrow filters.
- Newest-first sorting, responsive listing cards and pagination/load-more presentation.
- Empty/no-results state.
D2: search and filters operate on local mock data.

### P03 — Listing Details
Purpose: show resource details before a student makes a request.
- Image, title, category, mode, status, price (Sell), swap preference (Swap), expected return (Borrow), description, subject/course, condition and owner summary.
- Request and Save actions; breadcrumb back to Explore.
D2: demo confirmation and visual saved toggle only.

## Authentication pages
### P04 — Student Registration
Fields: full name, email, password, confirm password and terms checkbox. Include inline validation, password visibility and link to Log In. D2: client validation/demo confirmation only; never create accounts or store passwords.

### P05 — Student Login
Fields: email, password, remember-me visual option and forgot-password placeholder. Link to registration. D2: required-field validation and demo response only; no authentication.

### P06 — Logout
Intended sign-out action. D2: link/button navigates to public landing or login as a demo; no session exists.

### P07 — Admin Login
Separate administrator sign-in presentation, email/password fields and return-to-site link. D2: visual form only; no hardcoded credentials or real authentication.

## Student area
### P08 — Student Dashboard
Welcome heading, summary cards (My Listings, Active Requests, Received Requests, Saved Resources), recent activity, Add Listing CTA and sidebar. All values are sample data.

### P09 — My Listings
Listing cards/table with Available, Reserved, Completed and Removed badges; Edit/Remove controls, Add Listing CTA and empty state. Demo controls only.

### P10 — Add Listing
Fields: title, category, mode, Sell price, Swap preference, Borrow expected return, subject/course code, condition, description and image picker. Conditional fields by mode; local image preview only; no upload or persistence.

### P11 — Edit Listing
Same form prefilled with illustrative data. Frontend only.

### P12 — My Requests
Resource, owner, date and Pending/Accepted/Rejected/Completed status. Mock data only.

### P13 — Received Requests
Requested resource, requester, date/message preview and Accept/Reject controls. Demo state only; no reservation.

### P14 — Saved Resources
Saved listing cards, remove action, browse CTA and empty state. Mock state only.

### P15 — Student Profile
Avatar, name, email, optional university/campus field, edit form, Save/Cancel. Demo state only; no personal data persistence.

### P16 — Report Listing
Listing summary, reason selector, optional description and submit. Client validation/demo confirmation only.

## Admin area
### P17 — Admin Dashboard
Illustrative summary cards, recent reports, recent listings and quick links.

### P18 — Manage Users
Search, status filter, user table (name, email, role, status, joined date), view and deactivate/reactivate controls. Mock data only.

### P19 — Manage Listings
Search/filter, listing/owner/mode/status and moderation controls. Mock data only.

### P20 — Reports Management
Report reason, listing, reporter, date, Pending/Reviewed/Dismissed status and review actions. Mock data only.

## Shared components
Public header/footer; student/admin shells and sidebars; listing card; category/mode/status badges; buttons; form controls; search/filter bar; confirmation modal; toast/inline feedback; loading skeleton; empty/error/access-denied states.

## Listing modes and states
- Sell: show price.
- Swap: show exchange preference.
- Borrow: show expected return.
- Listing statuses: Available, Reserved, Completed, Removed.
- Request statuses: Pending, Accepted, Rejected, Completed.
