# UniLoop — Website Sitemap

```text
UniLoop
├── Public
│   ├── Home / Landing
│   ├── Explore Marketplace
│   │   └── Listing Details
│   ├── How It Works (landing section)
│   ├── About (section or concise page)
│   ├── Student Log In
│   └── Student Sign Up
├── Student Area (intended authenticated area)
│   ├── Dashboard
│   ├── My Listings
│   │   ├── Add Listing
│   │   └── Edit Listing
│   ├── My Requests
│   ├── Received Requests
│   ├── Saved Resources
│   ├── My Profile
│   ├── Report Listing
│   └── Log Out
└── Admin Area (intended administrator area)
    ├── Admin Login
    ├── Admin Dashboard
    ├── Manage Users
    ├── Manage Listings
    ├── Reports Management
    └── Log Out
```

## Navigation rules
- Logo returns to Landing.
- Explore opens marketplace browse.
- How It Works scrolls to its landing section.
- Log In and Sign Up open student authentication screens.
- Listing cards open Listing Details.
- Student and admin sidebars navigate within their respective areas.
- Logout returns to the public landing page in the D2 demo.

## Access model
The complete product distinguishes Guest, Student and Administrator. D2 does not implement access control. Student and admin screens may be directly accessible for design demonstration and are frontend mock-ups.

## Key user journey 1 — guest discovers a resource
Landing → Explore Marketplace → Search/Filter → Listing Details → Login or Sign Up prompt.

## Key user journey 2 — student contributes
Landing → Sign Up → Student Dashboard → Add Listing → Listing Preview / My Listings.

Journey 2 is a prototype flow only; no account or listing is created in D2.
