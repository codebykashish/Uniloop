# UniLoop — Product Requirements Document

**Product:** UniLoop  
**Tagline:** Buy. Sell. Swap. Share.  
**Current delivery:** D2 — Website Design and Initial Frontend Implementation.

## 1. Product overview
UniLoop is a student-to-student academic resource marketplace. It helps university students discover, buy, sell, swap or borrow study materials from other students. Resources include textbooks, lecture notes, lab manuals, past papers, stationery and other study materials. Students arrange collection or handover directly. The intended MVP does not process online payments or provide delivery.

## 2. Problem
Students often face high costs when buying new academic materials, while other students have resources they no longer need. Informal channels make it difficult to discover suitable second-hand materials. UniLoop provides one organised place to discover and exchange these resources.

## 3. Goals
1. Make academic resources easier to discover.
2. Support affordability through selling, swapping and borrowing.
3. Help students reuse materials.
4. Provide a clear, simple marketplace experience.
5. Provide basic moderation and user-management interfaces for administrators.

## 4. Target users
- **Guest:** views the landing page, browses resources and opens listing details.
- **Student:** in the complete product, manages a profile, listings, saved resources and requests.
- **Administrator:** in the complete product, moderates listings, reviews reports and manages accounts.

For D2, all roles are represented by frontend screens and demo states only. No real identity, authentication or authorization is implemented.

## 5. Scope
### Complete intended product
- Landing page and marketplace browsing.
- Search by title, description, subject and course code.
- Category and Sell/Swap/Borrow filters.
- Listing detail pages.
- Student registration, login, logout and profile.
- Create, edit and remove own listings.
- Listing statuses: Available, Reserved, Completed and Removed.
- Student dashboard, My Listings, My Requests, Received Requests and Saved Resources.
- Request acceptance/rejection and listing reservation workflow.
- Report listing.
- Admin dashboard, user management, listing moderation and report management.

### D2 implementation — frontend only
Implement static pages/templates, mock data, client-side search/filter/sort, client-side validation, demo interactions, responsive layouts and UI states.

Do not implement databases, APIs, backend processing, PHP authentication/sessions, persistent records, server-side uploads or integrations.

### Out of scope for intended MVP
Online payments, delivery/tracking, real-time chat, AI recommendations, ratings/reviews, mobile apps, complex role hierarchies and mandatory university email verification in v1.

## 6. Functional requirements
| ID | Requirement | D2 treatment |
|---|---|---|
| FR-01 | Public landing page | Fully implement UI and navigation |
| FR-02 | Browse resources | Search/filter/sort mock data |
| FR-03 | Listing details | Static/mock details and demo actions |
| FR-04 | Account access | Login/register/logout screens only |
| FR-05 | Student listings | Forms and demo states only |
| FR-06 | Requests | Screens and demo interactions only |
| FR-07 | Saved resources | Mock state only |
| FR-08 | Student profile/dashboard | Mock data and screens |
| FR-09 | Administration | Admin screens with mock data |

## 7. Non-functional requirements
Responsive on desktop/tablet/mobile; consistent visual system; accessible semantic structure and focus states; clear feedback and empty states; maintainable separated HTML/CSS/JS; no broken links or overflow; suitable for screenshots and assessment demonstration.

## 8. D2 success criteria
- Landing page follows the approved UniLoop direction.
- Sitemap and page designs are documented.
- Figma low-fidelity wireframes and annotated mock-ups are prepared.
- At least one key user journey is documented.
- Main public, student and admin frontend screens are implemented.
- Navigation and client-side interactions work using mock data.
- Desktop and mobile layouts are usable.
- Implementation matches Figma.
- Source code and screenshots are ready.

## 9. Assumptions
Public registration is intended to use email and password; mandatory university email verification is not in v1. Campus handover is arranged by students. D2 is design and initial implementation, not the backend/database stage. The official D2 report template and one-page requirements DOCX must be checked before final submission; their supplied download URLs were inaccessible during document generation.
