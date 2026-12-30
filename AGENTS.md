# UniLoop — Antigravity Project Rules

These instructions are mandatory. Follow them before creating or editing project files.

## 1. D2 is frontend only
The PRD describes the intended complete product, but D2 is limited to design and initial frontend implementation.

Allowed:
- HTML5, CSS3 and vanilla JavaScript.
- PHP files used strictly as presentational templates/includes, if useful for XAMPP.
- Static/mock data in JavaScript objects or JSON.
- Client-side validation and clearly labelled demo feedback.
- Responsive navigation, filters, tabs, modals and visual states.

Forbidden during D2:
- MySQL/MariaDB, SQL, migrations, seeds or database connections.
- PHP business logic, authentication, sessions, password handling or authorization.
- Backend APIs, server-side form handlers, real uploads or email.
- Real account, listing, saved-item or request persistence.
- Payments, real-time chat, notification services or integrations.

If a feature needs a backend, build only its frontend representation and label it as a demo/placeholder. Never silently add backend functionality.

## 2. Technology
Use HTML5, CSS3 and vanilla JavaScript (ES6+). PHP is optional and presentation-only. Avoid React, Vue, Angular, Tailwind build pipelines or other frameworks unless the project owner explicitly changes the stack. Keep the project runnable through XAMPP if PHP templates are used.

## 3. Product identity
- Name: UniLoop.
- Tagline: Buy. Sell. Swap. Share.
- Purpose: student-to-student marketplace for academic resources.
- Resource types: textbooks, lecture notes, lab manuals, past papers, stationery and other study materials.
- Listing modes: Sell, Swap and Borrow.
- Campus handover is arranged directly by students in the intended product.

Do not rename the product or introduce unrelated marketplace categories.

## 4. Design rules
- Treat `design.md` as the visual source of truth.
- Preserve the agreed landing-page direction: full-screen desktop hero, Z-shaped Explore section, concise How It Works, Join Our Community split banner (message left, signup form right), compact footer.
- Use the exact design tokens in `design.md`.
- Build reusable header, footer, buttons, form controls, listing cards, badges, dashboard navigation, modal and empty states.
- Keep student and admin interfaces related but distinguishable.
- Do not redesign an approved landing page; extend its design language.
- Do not invent statistics, testimonials, ratings, reviews, partnerships or claims.
- Do not add app-store download buttons.

## 5. Functional rules
- Every visible control must work in the frontend or be clearly marked as a placeholder.
- Use semantic HTML, labels, keyboard focus and accessible controls.
- Search, filters, sorting and pagination may operate on mock data.
- Forms may validate client-side and show demo-only feedback.
- Do not imply demo actions have been saved to a real account.
- Logout is demo navigation only.
- Include empty, error, loading and disabled states where appropriate.

## 6. Code quality
- Separate HTML, CSS and JavaScript.
- Use shared CSS variables and reusable classes.
- Use descriptive filenames and consistent naming.
- Avoid duplicated markup where shared templates/components are appropriate.
- Keep JavaScript modular.
- Avoid unnecessary dependencies.
- No broken links, dead buttons, console errors or horizontal overflow.
- Use relative asset paths and fallback assets.

## 7. Accessibility and responsive design
Use semantic landmarks, logical headings, alt text, sufficient contrast, keyboard access and visible focus. Respect `prefers-reduced-motion`. Support desktop, tablet and mobile. Stack content logically on narrow screens.

## 8. Delivery discipline
Inspect existing files and preserve working work. Follow `phases.md`. After each phase, test navigation, interactions, responsive layouts, assets and console output.

Priority if instructions conflict:
1. Current explicit user instruction.
2. This D2 frontend-only boundary.
3. `design.md`.
4. `PRD.md`, `features.md`, `sitemap.md` and `architecture.md`.

Do not expand scope without asking.
