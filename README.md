# Admiraty Hotel - Online Reservation System

This project is a complete hotel reservation system built with core PHP, MySQL, Bootstrap 5, and vanilla JavaScript. Designed to run on XAMPP localhost.

Installation:
1. Copy the `admiraty_hotel` folder to your XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP control panel.
3. Import `database/init.sql` into phpMyAdmin or run it via MySQL CLI.
4. Update `config/config.php` DB credentials if necessary.
5. Open `http://localhost/admiraty_hotel` in your browser.

Admin credentials:
- Username: admin
- Password: admin123

Notes:
- This is a demo project with simulated mobile money payments.
- Passwords in the SQL file are pre-hashed for demonstration.

Contact:
- For support, email: developer@example.com

http://localhost/admiraty_hotel/admin/login.php

## Functional Requirements

### Guest Features (FR-G)
| ID | Role | Requirement |
|---|---|---|
| FR-G1 | Guest | Browse available rooms by date range and room type |
| FR-G2 | Guest | View room details, photographs, amenities, and tariff |
| FR-G3 | Guest | Reserve a room by submitting personal particulars |
| FR-G4 | Guest | Initiate mobile-money payment (MTN MoMo or Orange Money) |
| FR-G5 | Guest | Receive booking confirmation by SMS and email |
| FR-G6 | Guest | Retry a failed payment without re-entering details |
| FR-G7 | Guest | Cancel a reservation subject to the cancellation policy |

### Admin Features (FR-A)
| ID | Role | Requirement |
|---|---|---|
| FR-A1 | Admin | Authenticate via secure login with role-based authorisation |
| FR-A2 | Admin | View today's arrivals, in-house guests, and departures |
| FR-A3 | Admin | Allocate physical rooms to confirmed reservations |
| FR-A4 | Admin | Manage room catalogue (CRUD) and tariff plans |
| FR-A5 | Admin | View payment ledger and reconciliation status |
| FR-A6 | Admin | Generate occupancy, ADR, RevPAR, and source-mix reports |
| FR-A7 | Admin | Process check-in and check-out with audit logging |

### Integration Features (FR-I)
| ID | Role | Requirement |
|---|---|---|
| FR-I1 | Integ | RequestToPay against MTN MoMo Collections API |
| FR-I2 | Integ | Verify Orange Money webhook HMAC signature |
| FR-I3 | Integ | Idempotent handling of duplicate payment callbacks |
| FR-I4 | Integ | Persist all API exchanges to an append-only log |
