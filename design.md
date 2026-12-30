# UniLoop — Visual Design Specification

**This is the visual source of truth for Antigravity.** All pages must follow this system. Preserve the approved UniLoop landing-page direction and extend it consistently.

## 1. Audience and visual goal
Primary audience: university students seeking affordable academic resources or wanting to sell, swap or lend materials they no longer need. Secondary audience: administrators moderating the marketplace.

The interface should feel modern, student-friendly, trustworthy, welcoming and polished. Avoid a dated university portal, generic template appearance, clutter or excessive effects.

## 2. Brand identity
- Name: UniLoop.
- Tagline: Buy. Sell. Swap. Share.
- Logo: simple loop/exchange symbol suggesting connection and reuse, paired with UniLoop wordmark.
- Light surfaces: purple symbol and navy wordmark.
- Dark surfaces: light/white wordmark.
- Do not use a generic shopping cart as the main logo.

## 3. Colour tokens
| Token | Hex | Usage |
|---|---|---|
| Navy | `#171B35` | Hero/footer dark surfaces, strong headings |
| Purple | `#7055E8` | Primary actions, links, highlights |
| Lavender | `#F0EDFF` | Soft section backgrounds |
| Warm white | `#FCFBFF` | Main page background |
| White | `#FFFFFF` | Cards and form surfaces |
| Charcoal | `#29283A` | Main body text |
| Muted | `#77758A` | Supporting text |
| Border | `#E8E6F1` | Dividers and input borders |
| Mint | `#BCEBD9` | Occasional accent only |

Use purple as the primary accent, not everywhere. Use navy for contrast. Keep body text dark on light surfaces. Status badges must include text, not colour alone.

## 4. Typography and layout
- Preferred font: Inter; Plus Jakarta Sans is an acceptable alternative.
- Bold, expressive headings; readable body copy; compact labels.
- Centred content container, max-width approximately 1200–1280px.
- Generous whitespace and consistent 4px/8px spacing rhythm.
- Cards: 16–20px radius; large images/banners: 20–24px.
- Subtle shadows; prefer spacing and borders over heavy shadows.

## 5. Landing page composition

### Navigation
White/warm-white horizontal header. Logo left; Home, Explore, How It Works and About links right; Log In as quiet/outlined action and Sign Up as filled purple. Sticky only if it does not obscure content. Mobile hamburger menu.

### Hero
- Full-bleed desktop-covering visual, approximately 85–100vh below the header.
- Cinematic student/campus/resource visual: students studying, sharing or exchanging books and notes.
- Dark navy overlay/gradient behind copy for contrast.
- Left eyebrow: `THE STUDENT RESOURCE MARKETPLACE`.
- Headline: `Your Campus. Your Resources. One Loop.`
- Supporting copy: `Buy, sell, swap and borrow study materials with fellow students. Make learning more affordable, one resource at a time.`
- CTAs: `Explore UniLoop` and `Join Our Community`.
- Small line: `Made for students. Powered by students.`
- Image is the dominant visual; do not clutter it with floating UI.

### Explore UniLoop — Z-shaped layout
Three alternating rows, not a repeated grid:
1. Image left / text right — **Find the resources you need.** Explain textbooks, lecture notes, lab manuals and past papers.
2. Text left / image right — **Your old materials can help someone else.** Explain selling, swapping or lending unused materials.
3. Image left / text right — **Better learning starts together.** Explain discovering resources and connecting with students.

Use concise copy, distinct relevant visuals, rounded image corners and restrained scroll reveals. On mobile, stack each row in reading order.

### How It Works
Soft lavender or neutral background. Heading `How UniLoop Works`. Three connected steps:
1. **Discover — Find what you need.** Search resources shared by students.
2. **Connect — Connect with students.** Find a resource and send a request.
3. **Exchange — Buy, swap or borrow.** Arrange a campus handover.
Use simple purple line icons in pale circular containers and subtle connecting arrows.

### Join Our Community banner
Wide rounded navy or rich-purple banner with two columns on desktop.
- Left: eyebrow `BE PART OF THE LOOP`; heading `Join Our Community.`; short invitation about affordable resources, sharing and connecting; three benefits (find affordable materials, share resources, make semesters more sustainable).
- Right: contrasting white/warm-white signup card.
- Card title: `Start your UniLoop journey.`
- Fields: Full Name, Email Address, Password.
- Button: `Create Account`.
- Link: `Already have an account? Log in`.
This is a frontend prototype in D2; do not claim a real account is created. On mobile, stack message above form.

### Footer
Compact navy footer. Light UniLoop logo and short description: “Making student resources more affordable, accessible and connected.” Include tagline, Quick Links (Home, Explore, How It Works, Sign Up), Contact Us and a placeholder for the official contact email. Do not invent an email. Bottom strip: copyright and Privacy Policy/Terms links (use clear placeholders if pages do not exist).

## 6. Marketplace pages
### Explore / Browse
Public header; page title and concise intro; prominent search; category, Sell/Swap/Borrow and newest-first controls; responsive listing grid. Cards show image, title, category, mode badge, price or swap/borrow detail and View Details. Use illustrative sample content only. Include no-results state.

### Listing Details
Breadcrumb; large image/gallery beside details on desktop; title, mode/status, price or exchange detail, description, category, subject/course and condition; owner summary; Request and Save actions. Stack naturally on mobile.

## 7. Authentication pages
Student Login and Registration use a focused, calm layout, optionally split-screen with student/resource visual. Include logo, return-home link, clear heading, labelled fields, focus states and links between pages. Registration: full name, email, password, confirm password. Login: email and password. No social login unless requested. No real authentication in D2.

Admin Login uses a separate restrained layout with `Administrator Sign In`, email/password fields and return-to-site link. Do not hardcode credentials or implement authentication.

## 8. Student dashboard and pages
Use a shared student shell with left sidebar on desktop and collapsible/mobile navigation. Main content has page title and contextual action. Summary cards and recent activity use sample data.
Navigation: Overview, My Listings, Add Listing, My Requests, Received Requests, Saved Resources, My Profile, Log Out.
- My Listings: cards/table with image, title, mode, status and Edit/Remove.
- Add/Edit Listing: conditional fields: Sell reveals price; Swap reveals preference; Borrow reveals expected return.
- My Requests: resource, owner, date and status.
- Received Requests: requester, resource and Accept/Reject demo controls.
- Saved Resources: listing cards and remove-saved action.
- Profile: avatar, name, email, optional campus field and edit form.
- Report Listing: listing summary, reason and optional details.

## 9. Admin interface
Dedicated admin shell with restrained navy/light sidebar, purple active state and warm-white main content. Use compact statistic cards, search/filter controls, clear tables and responsive card treatment on mobile.
Navigation: Overview, Manage Users, Manage Listings, Reports, Log Out.
- Dashboard: illustrative summary cards, recent reports and listings.
- Manage Users: search/filter and columns for name, email, role, status, joined date; demo action controls.
- Manage Listings: search/filter, listing/owner/mode/status and moderation controls.
- Reports: reason, listing, reporter, date, status and review actions.
All records/actions are mock/demo only.

## 10. Components and interaction states
Reusable styles: primary/secondary/outline/text buttons, inputs/selects/textareas/checkboxes, listing cards, badges, tables, sidebars, modals, toast feedback, empty/loading/error/access-denied states.
Include hover/pressed states, visible keyboard focus, dropdown/mobile menu, client-side validation, mock-data filters and demo-only feedback. Respect reduced-motion preferences.

## 11. Responsive rules
- Desktop: full nav, full-screen hero, Z rows, three-step section, two-column community banner.
- Tablet: reduce gutters and type scale; preserve balanced compositions.
- Mobile: hamburger nav; intentional hero crop; stacked feature rows and How It Works; message above signup form; dashboard sidebar becomes menu; tables scroll or become cards; no horizontal overflow.

## 12. Quality checks
Every page must use the same palette, typography, header/footer and component language. Ensure readable image overlays, clear hierarchy, functional focus/hover states and Figma consistency. Avoid arbitrary gradients, excessive glass effects and decorative clutter.
