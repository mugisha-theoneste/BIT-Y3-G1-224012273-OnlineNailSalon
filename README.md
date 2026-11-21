# Online Nail Salon Booking System (Glow Nail Studio)

**Student:** MUGISHA THEONESTE &middot; **Reg. No:** 224012273 &middot; **Group:** BIT Y3 G1
**Course:** Web Programming, Department of BIT, College of Business and Economics, University of Rwanda
**Project no.:** 59 &middot; **Repository:** `BIT-Y3-G1-224012273-OnlineNailSalon`

## 1. Description

A web application where clients book nail services online and the salon team manages technicians, services,
appointments and users. Clients register, choose a service and a technician, see which times are free, and book.
Administrators manage everything and follow the salon's activity on a dashboard.

Built with plain PHP, MySQL (PDO), HTML5, CSS3 and vanilla JavaScript only. No frameworks and no libraries.

## 2. Features

| Area | What it does |
|---|---|
| Accounts | Registration, login, logout, `password_hash()` / `password_verify()`, session ID regenerated at login |
| Roles | `client` and `admin`. Role is checked on every request, so a role change or a deleted account takes effect immediately |
| Dashboard | Live counts from the database (appointments by status, technicians, services, clients). Clients see only their own numbers |
| Technicians | Full CRUD (admin), search by name, phone or specialization |
| Services | Full CRUD (admin), price in RWF and duration in minutes |
| Appointments | Clients book, view and cancel their own. Admin creates, edits, changes status, cancels, deletes, searches and filters |
| Booking rules | No past dates, opening hours 08:00 to 18:00, 15-minute start times, up to 180 days ahead, no overlap for the same technician (cancelled bookings do not block) |
| Users | Full CRUD (admin). An admin cannot delete or demote themselves. Public registration can only create clients |
| Price list | Public page with live search (Fetch + JSON). Works without JavaScript too |
| Free-time checker | On the booking form: pick technician, service and date, then click a free start time (Fetch + JSON) |
| Responsive | Works on phone, tablet and desktop. The menu collapses into a button on small screens |

Demo credentials are in section 4.

## 3. Technologies

- PHP 8.1 or newer, sessions, PDO with prepared statements
- MySQL or MariaDB (InnoDB, foreign keys, constraints)
- HTML5, CSS3 (flexbox, grid, media queries), vanilla JavaScript (DOM, events, Fetch, async/await, AbortController)
- Architecture from Day 8: front controller, controllers, models, validator services, views, support functions

## 4. Installation (XAMPP on Windows)

**Requirements:** XAMPP with PHP 8.1+ and MySQL/MariaDB (or any Apache + PHP + MySQL stack).
Tested on: **XAMPP Control Panel v3.3.0 / PHP 8.2.12, Google Chrome**
1. Copy the project folder to `C:\xampp\htdocs\` so you have `C:\xampp\htdocs\online-nail-salon\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` and click **Import**.
   - Import `database/schema.sql` (creates the database `nail_salon` and the 4 tables).
   - Then import `database/seed.sql` (sample data).
4. Open **http://localhost/online-nail-salon/public/**

Without Apache you can also run, from the project folder: `php -S localhost:8000 -t public`
and open `http://localhost:8000/`.

### Database configuration
`config/database.php` uses the XAMPP defaults:

| Setting | Value |
|---|---|
| Host | `localhost` |
| Database | `nail_salon` |
| User | `root` |
| Password | *(empty)* |

Change them there if your MySQL uses other credentials. Booking rules (opening hours, time step, days ahead)
are in `config/app.php`.

### Demo accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@nailsalon.rw` | `Admin@123` |
| Client | `claire@example.com` | `Client@123` |
| Client (no appointments) | `jeanne@example.com` | `Client@123` |

These are demo passwords only. The database stores bcrypt hashes, never the plain passwords.

### Troubleshooting
- **"Database connection failed"**: MySQL is not running, or the credentials in `config/database.php` are wrong.
- **Blank or "Something went wrong" page**: set `APP_DEBUG` to `true` in `config/app.php` to see the message, and
  check the Apache error log (`C:\xampp\apache\logs\error.log`). Set it back to `false` afterwards.
- **Parse error mentioning `never`**: PHP is older than 8.1. Update XAMPP.

## 5. Database design

```mermaid
erDiagram
    USERS ||--o{ APPOINTMENTS : "makes"
    TECHNICIANS ||--o{ APPOINTMENTS : "performs"
    SERVICES ||--o{ APPOINTMENTS : "is booked as"
    USERS {
        int user_id PK
        varchar username UK
        varchar email UK
        varchar phone
        varchar password_hash
        enum role
        timestamp created_at
    }
    TECHNICIANS {
        int tech_id PK
        varchar full_name
        varchar phone
        varchar specialization
    }
    SERVICES {
        int service_id PK
        varchar name
        decimal price
        int duration_minutes
    }
    APPOINTMENTS {
        int appointment_id PK
        int user_id FK
        varchar client_name
        varchar client_phone
        int tech_id FK
        int service_id FK
        datetime appointment_time
        enum status
        timestamp created_at
    }
```

- **Keys:** every table has an auto-increment primary key. `appointments` has three foreign keys
  (`user_id`, `tech_id`, `service_id`). Deleting a record that is still referenced is blocked by the database
  and the application shows a friendly message.
- **Constraints:** `UNIQUE` username and email, `NOT NULL` on required fields, `ENUM` for `role` and `status`,
  `CHECK` for price (not negative) and duration (above zero), indexes on `(tech_id, appointment_time)` and `status`.
- **3NF:** a technician's or service's details are stored once and reached through the foreign keys, never copied.
  `client_name` and `client_phone` stay in `appointments` because they describe *who receives the service*, which can
  be someone other than the account holder (for example, a client booking for a friend). They are not a copy of the
  user's data.

### Differences from the assignment's field list
| Change | Reason |
|---|---|
| Added `appointments.user_id` (FK) | Links each booking to the account that made it. Clients can only see and cancel their own bookings |
| Added `users.phone` | Prefills the phone number on the booking form |
| Added `appointments.created_at` | Records when a booking was made |
| No `UNIQUE (tech_id, appointment_time)` | It would block re-booking a slot after a cancellation. Overlaps are checked in PHP and SQL instead, using the service duration |

Files: `database/schema.sql` (structure) and `database/seed.sql` (sample data: 3 users, 4 technicians, 6 services, 6 appointments).

## 6. Folder structure

```
online-nail-salon/
├── public/                    only this folder is served to the browser
│   ├── index.php              front controller: all pages and API routes start here
│   └── assets/
│       ├── css/style.css
│       └── js/                api.js, app.js, live-search.js, availability.js
├── app/
│   ├── bootstrap.php          settings, session, error handling, loads all files
│   ├── Controllers/           Home, Auth, Dashboard, Appointment, Technician, Service, User, PriceList, Api
│   ├── Models/                User, Technician, Service, Appointment (all SQL lives here)
│   ├── Services/              validators (UserValidator, TechnicianValidator, ServiceValidator, AppointmentValidator)
│   ├── Support/               helpers, auth, csrf, flash, view, json
│   └── Views/                 layouts/, auth/, dashboard/, appointments/, technicians/, services/, users/, errors/
├── config/                    app.php (settings), database.php (PDO connection)
├── database/                  schema.sql, seed.sql
├── docs/                      TEST_PLAN.md
└── README.md
```

**Request flow (Day 8):** browser → `public/index.php` (route table) → controller → validator and model (PDO) →
view inside the shared layout → HTML or JSON back to the browser.

## 7. Application routes

All pages use `public/index.php?route=NAME`. POST routes also require a CSRF token.

| Route | Method | Who | Purpose |
|---|---|---|---|
| `home` | GET | everyone | Home page |
| `price-list` | GET | everyone | Services and prices, live search |
| `register` | GET, POST | visitors | Create a client account |
| `login` | GET, POST | visitors | Log in |
| `logout` | POST | logged in | Log out |
| `dashboard` | GET | logged in | Statistics and recent appointments |
| `appointments` | GET | logged in | Own appointments (client) or all (admin), with filters |
| `appointment-form` | GET | logged in | Booking form. With `&id=` (edit): admin only |
| `appointment-view` | GET | logged in | Details of one appointment (clients: own only) |
| `appointment-store` | POST | logged in | Save a new booking |
| `appointment-cancel` | POST | owner or admin | Cancel a pending or confirmed appointment |
| `appointment-update` | POST | admin | Save changes to an appointment |
| `appointment-status` | POST | admin | Change status (pending, confirmed, completed, cancelled) |
| `appointment-delete` | POST | admin | Delete an appointment |
| `technicians`, `technician-form` | GET | admin | List (with search) and add/edit form |
| `technician-store`, `technician-update`, `technician-delete` | POST | admin | Create, update, delete |
| `services`, `service-form` | GET | admin | List and add/edit form |
| `service-store`, `service-update`, `service-delete` | POST | admin | Create, update, delete |
| `users`, `user-view`, `user-form` | GET | admin | List (search, role filter), details, add/edit form |
| `user-store`, `user-update`, `user-delete` | POST | admin | Create, update, delete |

## 8. JSON API

Read-only GET endpoints. Success: `{"data": ..., "meta": {...}}`. Error: `{"message": "..."}`.
Responses use `Content-Type: application/json`.

| Endpoint | Auth | Parameters | Returns |
|---|---|---|---|
| `index.php?route=api-services` | none | `q` (optional, max 100 characters) | Services whose name contains `q`: `service_id`, `name`, `price`, `duration_minutes` |
| `index.php?route=api-availability` | login | `tech_id`, `service_id`, `date` (YYYY-MM-DD) | Free start times for that technician and date, as `"HH:MM"` |

| Status | Meaning |
|---|---|
| 200 | OK (an empty `data` list is a valid answer) |
| 400 | Missing or invalid parameter (bad date, past date, more than 180 days ahead, text too long) |
| 401 | Not logged in (availability only) |
| 404 | Technician or service not found |
| 405 | Wrong HTTP method |
| 500 | Unexpected error. The message is generic. Details go only to the private PHP log |

Example: `index.php?route=api-services&q=gel`
```json
{"data":[{"service_id":3,"name":"Gel Nails","price":12000,"duration_minutes":75}],"meta":{"count":1,"query":"gel"}}
```

The front end uses one shared function, `apiGet()` in `public/assets/js/api.js`. It checks `response.ok`, handles invalid
JSON and network errors, and supports cancelling a request.

## 9. Security features

| Risk | Control | Where |
|---|---|---|
| SQL injection | PDO prepared statements with bound values, real (not emulated) prepares | `app/Models/*`, `config/database.php` |
| XSS | `htmlspecialchars()` through the `e()` helper on every output. JavaScript builds page content with `textContent`, never `innerHTML` | `app/Support/helpers.php`, all views, `public/assets/js/` |
| CSRF | Random per-session token in every form. Checked with `hash_equals()` for every POST in the front controller. An empty token is never accepted | `app/Support/csrf.php`, `public/index.php` |
| Weak passwords / theft | `password_hash()` and `password_verify()`. Plain passwords are never stored or shown. Password rules: at least 8 characters, a letter and a number | `app/Services/UserValidator.php`, `AuthController` |
| Session attacks | `session_regenerate_id(true)` at login and logout. Session cookie is HttpOnly and SameSite=Lax (Secure over HTTPS) | `app/Support/auth.php`, `app/bootstrap.php` |
| Broken access control | `require_login()` and `require_admin()` at the start of every protected action. The role is re-read from the database on every request. Clients can only open their own appointments | `app/Support/auth.php`, controllers |
| Privilege escalation | Public registration always creates a `client`. Role cannot be posted by clients. Admins cannot change their own role or delete themselves | `AuthController`, `UserController` |
| Bad input | Server-side validation for every field (type, length, format, range, allowed values, existence of related records). JavaScript validation is only for convenience | `app/Services/*Validator.php` |
| Information leaks | Generic error pages and JSON errors. Details go to the PHP error log. `APP_DEBUG` is `false` | `app/bootstrap.php`, `config/app.php` |
| Browser hardening | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` headers | `app/bootstrap.php` |
| Unsafe delete | POST only, CSRF token, confirmation naming the record, database foreign keys, friendly message when blocked, redirect after the action (Post-Redirect-Get) | all `*-delete` routes |

## 10. Testing

The manual test plan with 18 cases (successful and unsuccessful) is in **[docs/TEST_PLAN.md](docs/TEST_PLAN.md)**.

Test date: **2026-11-21** &middot; Result summary: **18 of 18 passed**.
## 11. Known limitations

- No email verification and no "forgot password" feature.
- No limit on repeated failed logins.
- Lists show at most 200 rows and are not paginated.
- Admin accounts are created in the database (seed file) or by an existing admin. There is no first-run setup page.
- Times use the PHP time zone `Africa/Kigali` (set in `app/bootstrap.php`).
- The application does not force HTTPS. Use HTTPS in real deployment so the session cookie can be marked Secure.
- Tests are manual (see the test plan). There is no automated test suite in this repository.

## 12. Possible improvements

SMS or WhatsApp reminders and mobile-money (MTN MoMo) deposits for Rwanda, technician working hours and days off,
pagination, login attempt limits, email notifications, and a calendar view for appointments.
