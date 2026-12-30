# UniLoop — Future Database Schema (Planning Reference Only)

> **D2 restriction:** This document records the proposed future data model for planning. Do not create a database, SQL file, migration, seed data, connection, PDO configuration or database-backed feature during D2.

## 1. Future database technology
Proposed: MySQL 8+ or compatible MariaDB, accessed from PHP using PDO and prepared statements.

## 2. Proposed tables

### users
| Field | Proposed type | Notes |
|---|---|---|
| id | INT PK auto increment | User identifier |
| full_name | VARCHAR(120) | Display name |
| email | VARCHAR(190) UNIQUE | Login email |
| password_hash | VARCHAR(255) | Store hash only |
| role | ENUM(student, admin) | Public registration creates student only |
| status | ENUM(active, deactivated) | Account status |
| created_at | DATETIME | Created |
| updated_at | DATETIME | Updated |

### categories
| Field | Proposed type | Notes |
|---|---|---|
| id | INT PK auto increment | Category identifier |
| name | VARCHAR(80) UNIQUE | e.g. Textbooks, Notes |
| description | VARCHAR(255) NULL | Optional |
| is_active | BOOLEAN | Availability |

### listings
| Field | Proposed type | Notes |
|---|---|---|
| id | INT PK auto increment | Listing identifier |
| user_id | INT FK users.id | Owner |
| category_id | INT FK categories.id | Category |
| title | VARCHAR(180) | Listing title |
| description | TEXT | Details |
| mode | ENUM(sell, swap, borrow) | Listing mode |
| price | DECIMAL(10,2) NULL | Sell only |
| swap_preference | VARCHAR(255) NULL | Swap only |
| expected_return | DATE NULL | Borrow expectation |
| subject | VARCHAR(120) NULL | Subject |
| course_code | VARCHAR(60) NULL | Course code |
| condition_label | VARCHAR(40) NULL | Condition |
| image_path | VARCHAR(255) NULL | Stored image path |
| status | ENUM(available, reserved, completed, removed) | Listing state |
| created_at | DATETIME | Created |
| updated_at | DATETIME | Updated |

### requests
| Field | Proposed type | Notes |
|---|---|---|
| id | INT PK auto increment | Request identifier |
| listing_id | INT FK listings.id | Requested listing |
| requester_id | INT FK users.id | Requesting student |
| message | TEXT NULL | Optional note |
| status | ENUM(pending, accepted, rejected, completed) | Request state |
| created_at | DATETIME | Created |
| updated_at | DATETIME | Updated |

### saved_items
| Field | Proposed type | Notes |
|---|---|---|
| id | INT PK auto increment | Saved-item identifier |
| user_id | INT FK users.id | Student |
| listing_id | INT FK listings.id | Saved listing |
| created_at | DATETIME | Saved |

Proposed unique constraint: `(user_id, listing_id)`.

### reports
| Field | Proposed type | Notes |
|---|---|---|
| id | INT PK auto increment | Report identifier |
| listing_id | INT FK listings.id | Reported listing |
| reporter_id | INT FK users.id | Reporting student |
| reason | VARCHAR(100) | Reason |
| details | TEXT NULL | Additional details |
| status | ENUM(pending, reviewed, dismissed) | Moderation state |
| reviewed_by | INT NULL FK users.id | Admin reviewer |
| created_at | DATETIME | Created |
| updated_at | DATETIME | Updated |

## 3. Relationships
- One user owns many listings.
- One category classifies many listings.
- One listing can receive many requests.
- One student can send many requests.
- Users and listings have a many-to-many saved relationship through `saved_items`.
- One listing can receive many reports.
- An administrator may review many reports.

## 4. Future integrity and security
Use foreign keys and indexes; enforce unique emails; hash passwords with PHP `password_hash()` and verify with `password_verify()`; use PDO prepared statements; enforce role and ownership checks server-side; validate listing-mode fields; validate and safely store images; use CSRF protection; escape output.

## 5. Explicit D2 exclusion
Planning reference only. Do not implement or submit database functionality as part of D2 unless the assessment brief is formally changed.
