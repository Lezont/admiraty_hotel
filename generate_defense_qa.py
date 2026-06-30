#!/usr/bin/env python3
"""
Generate 100 Q&A PDF for Admiralty Hotel Reservation System Defense
Covers: Architecture, Database Design, Features, Security, and Implementation Details
"""

from reportlab.lib.pagesizes import letter, A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import inch
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, PageBreak, Table, TableStyle
from reportlab.lib import colors
from reportlab.lib.enums import TA_LEFT, TA_CENTER, TA_JUSTIFY
from datetime import datetime

# QA Data - 100 Questions and Answers
qa_data = [
    # SYSTEM OVERVIEW & ARCHITECTURE
    ("1. What is the primary purpose of the Admiralty Hotel Reservation System?", 
     "The system is an online hotel room reservation platform specifically designed for Admiralty Hotel in Bamenda, Northwest Region. It enables customers to browse rooms, make reservations, process payments via mobile money (MTN/Orange), manage bookings, and communicate directly with hotel staff. It includes separate user and admin dashboards for streamlined operations."),
    
    ("2. What is the technology stack used in this project?", 
     "The system uses: PHP 8.2.12 (backend), MySQL (database), Bootstrap 5 (frontend UI), JavaScript (client-side interactivity), AJAX (asynchronous operations), and PDO (database abstraction). The server runs on Apache via XAMPP for development."),
    
    ("3. What are the main modules/sections of the application?", 
     "Main modules include: (1) Public section with home, room browsing, reviews; (2) User authentication (login/register); (3) Booking and reservation management; (4) Payment processing; (5) User dashboard; (6) Admin dashboard with booking management, room management, and payment tracking; (7) Messaging system; (8) Review and testimonial system."),
    
    ("4. How is the application structured at the file system level?", 
     "The application follows an MVC-like structure: /admin (admin-specific pages), /user (user dashboard pages), /includes (shared components like header, navbar, footer, functions), /config (database configuration), /assets (CSS, JS, images), /database (SQL migrations), /uploads (room images), and root-level PHP files for public pages."),
    
    ("5. What database management system is used and why?", 
     "MySQL is used for its reliability, ACID compliance, and widespread support. We interact with it using PDO (PHP Data Objects) which provides prepared statements for SQL injection prevention, abstraction layer benefits, and transaction support."),
    
    # DATABASE DESIGN
    ("6. Describe the users table structure.",
     "The users table contains: id (INT, primary key), username (VARCHAR 100), email (VARCHAR 100, unique), password (VARCHAR 255, hashed), first_name (VARCHAR 100), last_name (VARCHAR 100), phone (VARCHAR 20), created_at (DATETIME). This stores all registered user information for authentication and profile purposes."),
    
    ("7. How is the bookings table structured?",
     "The bookings table includes: id (INT, PK), user_id (INT, FK to users), room_id (INT, FK to rooms), checkin_date (DATE), checkout_date (DATE), adults (INT), children (INT), total_price (DECIMAL), status (VARCHAR, 'pending'/'confirmed'/'cancelled'), created_at (DATETIME). This tracks all guest reservations."),
    
    ("8. What fields does the rooms table contain?",
     "The rooms table has: id (INT, PK), name (VARCHAR 200), description (TEXT), price_per_night (DECIMAL), capacity (INT, max guests), amenities (TEXT, JSON or comma-separated), image (VARCHAR 255, filename), is_available (TINYINT, boolean), created_at (DATETIME). This represents hotel inventory."),
    
    ("9. Explain the payments table structure.",
     "The payments table contains: id (INT, PK), booking_id (INT, FK to bookings), user_id (INT, FK to users), amount (DECIMAL), payment_method (VARCHAR, 'mtn'/'orange'/'other'), payment_reference (VARCHAR 100), status (VARCHAR, 'pending'/'completed'/'failed'), approved_by (INT, admin who approved), created_at (DATETIME), updated_at (DATETIME). This tracks all payment transactions."),
    
    ("10. What is the reviews table used for?",
     "The reviews table stores: id (INT, PK), booking_id (INT, FK to bookings), user_id (INT, FK to users), rating (INT, 1-5), comment (TEXT), likes (INT, count of likes), created_at (DATETIME). It allows guests to rate and review their stay experience."),
    
    ("11. How is the admin user role managed?",
     "Admin users are stored in a separate 'admins' table with fields: id (INT, PK), username (VARCHAR 100), email (VARCHAR 100), password (VARCHAR 255, hashed), role (VARCHAR, 'admin'/'receptionist'/'manager'), created_at (DATETIME). Sessions store admin_id and admin_name for authorization checks."),
    
    ("12. Describe the messages table schema.",
     "The messages table (for user-admin communication) contains: id (INT, PK), sender (VARCHAR 50, 'user' or 'admin'), sender_id (INT), receiver (VARCHAR 50, 'user' or 'admin'), receiver_id (INT), message (TEXT), is_read (TINYINT, default 0), created_at (DATETIME). This enables two-way messaging between users and staff."),
    
    ("13. What is the testimonials table used for?",
     "The testimonials table stores: id (INT, PK), user_id (INT, FK to users), name (VARCHAR 100), email (VARCHAR 100), message (TEXT), rating (INT, 1-5), is_approved (TINYINT), created_at (DATETIME). This stores customer testimonials displayed on the homepage."),
    
    # AUTHENTICATION & SECURITY
    ("14. How is user authentication implemented?",
     "User authentication uses sessions ($_SESSION). On login, credentials are verified against the users table (password verified with password_verify() against bcrypt hashes). On successful authentication, user_id and username are stored in $_SESSION. The require_login() function in includes/functions.php checks for active session on protected pages."),
    
    ("15. How are passwords securely stored in the database?",
     "Passwords are hashed using PHP's password_hash() function with the bcrypt algorithm. When stored, they appear as long hash strings (e.g., '$2y$10$...'). On login, the submitted password is verified using password_verify() which compares it against the stored hash. This prevents plaintext password storage and rainbow table attacks."),
    
    ("16. Is there two-factor authentication (2FA) implemented?",
     "Yes, admin 2FA is implemented in /admin/2fa.php. After admin login, a temporary admin session (temp_admin_id) is created. The admin must enter a 2FA code (currently hardcoded for demo, but could integrate with SMS/email). Only after 2FA verification does the final admin_id session variable get set."),
    
    ("17. What SQL injection prevention measures are used?",
     "PDO prepared statements are used throughout the application. All user input is passed as parameters to prepared statements rather than concatenated into SQL strings. Example: $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?'); $stmt->execute([$email]);"),
    
    ("18. How are CSRF attacks prevented?",
     "CSRF tokens should be generated on forms using session tokens and validated on form submission. The current implementation should include a CSRF_TOKEN generator in functions.php and validation on POST requests, though this may need review for completeness."),
    
    ("19. Are there session timeout mechanisms?",
     "Yes, sessions are PHP default (typically 24 minutes of inactivity). Users are logged out if: (1) Session expires from inactivity, (2) Logout button is clicked (/logout.php, /admin/logout.php), (3) Browser is closed (session-only cookies)."),
    
    ("20. How is role-based access control (RBAC) implemented?",
     "Two helper functions enforce RBAC: require_login() checks if user is logged in (checks for $_SESSION['user_id']), and require_admin() checks if user is admin (checks for $_SESSION['admin_id']). These are called at the top of protected pages to redirect unauthorized users."),
    
    # PAYMENT & MOBILE MONEY
    ("21. What payment methods are supported?",
     "The system supports mobile money payments via MTN Mobile Money and Orange Money, which are popular payment methods in Cameroon (where the hotel is located). The payment_method field in the payments table stores 'mtn' or 'orange'."),
    
    ("22. How is the payment workflow implemented?",
     "Payment workflow: (1) User selects room and booking dates, (2) System calculates total price (price_per_night × number_of_nights), (3) User proceeds to checkout on /payment.php, (4) User enters payment details (mobile money number, payment method), (5) Backend initiates payment on /payment.php (in production, would call mobile money API), (6) Payment status tracked in payments table, (7) Admin approves payment via admin/confirm_payment.php."),
    
    ("23. What is the payment_reference field used for?",
     "The payment_reference stores the unique transaction ID from the mobile money provider (MTN or Orange). This is used for payment verification, reconciliation with the mobile money service, and refund processing."),
    
    ("24. How are failed payments handled?",
     "Failed payments are tracked in the payments table with status='failed'. Users can retry payment from their dashboard (/user/bookings.php). The booking remains 'pending' until payment is 'completed' and admin approval."),
    
    ("25. What happens after successful payment?",
     "After successful payment: (1) Payment record created with status='pending', (2) Admin receives notification (unread badge in navbar), (3) Admin reviews payment via admin/bookings.php, (4) Admin clicks confirm_payment button, (5) admin/confirm_payment.php updates payment status to 'completed', approves booking, and inserts audit trail."),
    
    # USER FEATURES
    ("26. What is the booking workflow for users?",
     "Booking workflow: (1) User browses rooms on homepage (#rooms section), (2) Selects room and fills checkin/checkout dates and guest count on reserve.php, (3) Views booking summary with calculated price, (4) Completes payment on /payment.php, (5) Booking appears in /user/bookings.php with 'pending' status, (6) Admin approves, status changes to 'confirmed'."),
    
    ("27. Can users modify their bookings after creation?",
     "Current implementation allows viewing bookings in /user/bookings.php. Modification depends on booking status: pending bookings may allow date/guest changes (functionality should check), confirmed bookings require admin cancellation for rebooking."),
    
    ("28. How can users leave reviews and ratings?",
     "Users can leave reviews on /review_submit.php after their stay. The form captures: rating (1-5 stars), comment (text), and booking reference. Reviews are stored in the reviews table. On homepage, approved reviews display with user name, rating, and comment."),
    
    ("29. What is the testimonial submission feature?",
     "Testimonials allow any visitor to submit feedback on /testimonial_submit.php. Unlike reviews (tied to bookings), testimonials are general feedback. Fields: name, email, rating, message. Admin can approve testimonials for display on the homepage."),
    
    ("30. How does the user dashboard work?",
     "The user dashboard (/user/dashboard.php) displays: (1) Welcome message, (2) Current bookings with status, (3) Past bookings, (4) Quick links to make reservations, (5) Messages from admin, (6) Profile information with update option (/user/profile.php)."),
    
    ("31. What information can users update in their profile?",
     "Users can update in /user/profile.php: first_name, last_name, phone number, email (if unique). Password changes may be supported via /reset_password.php. Updates are validated on backend before saving to database."),
    
    ("32. How does the messaging system work for users?",
     "Users access /user/messages.php to view conversation history with admin (last 50 messages). Users can type and send messages on this page. Form submits to /user/send_message.php which: (1) Validates user is logged in, (2) Inserts message into messages table, (3) Sends JSON response. Unread messages are auto-marked as read on page load."),
    
    ("33. Can users request refunds?",
     "Yes, users have /user/refund_request.php to submit refund requests for completed bookings. Admin can review these requests in dashboard and process refunds via manual transfer (UI button 'Process Refund' triggers backend logic to calculate refund and mark booking as 'refunded')."),
    
    ("34. How are room availability and pricing displayed?",
     "Room availability is determined by is_available field in rooms table (1=available, 0=unavailable). Pricing is displayed as price_per_night. On reserve.php, total price is calculated: (checkout_date - checkin_date) × price_per_night. Availability checks prevent double-booking by querying overlapping bookings."),
    
    ("35. How does the password reset process work?",
     "Password reset workflow: (1) User clicks 'Forgot Password' on /forgot_password.php, (2) Enters email, (3) System generates reset token stored in session/database, (4) User clicks reset link (in production: via email), (5) /reset_password.php verifies token and allows new password entry, (6) Password updated using password_hash()."),
    
    # ADMIN FEATURES
    ("36. What is the admin dashboard?",
     "Admin dashboard (/admin/dashboard.php) shows: (1) Total revenue from completed payments, (2) Pending transactions count, (3) Recent bookings, (4) Unread messages count, (5) Room availability overview, (6) Revenue trends/charts (if implemented), (7) Quick action buttons for common tasks."),
    
    ("37. How does admin booking management work?",
     "In /admin/bookings.php, admin can: (1) View all bookings in table with user details, dates, status, (2) See associated payment info (amount, method, reference), (3) Click 'Confirm Payment' button to approve booking, (4) Booking status changes to 'confirmed', payment marked as 'completed', and user is notified."),
    
    ("38. What room management features exist?",
     "Admin can manage rooms in /admin/rooms.php by: (1) Viewing all rooms (room_add.php to add, room_edit.php to modify, room_delete.php to remove), (2) Updating room details: name, description, price, capacity, amenities, (3) Upload/update room image, (4) Toggle availability status (is_available)."),
    
    ("39. How does the payment approval process work?",
     "In /admin/bookings.php, unconfirmed payments appear. Admin clicks 'Confirm Payment' button. This calls /admin/confirm_payment.php which: (1) Verifies admin is logged in, (2) Updates payment status='completed', approved_by=admin_id, (3) Updates booking status='confirmed', (4) Inserts audit trail in payment_approvals table, (5) Returns success message."),
    
    ("40. Can admins communicate with users?",
     "Yes, admin can view and send messages via /admin/messages.php. Messages from users appear with their names and user IDs. Admin can: (1) View message history, (2) Mark messages as read, (3) Send replies using form at bottom, (4) Messages are stored with sender='admin' in messages table."),
    
    ("41. What is the admin 2FA login process?",
     "Admin login flow: (1) Admin enters username/password on /admin/login.php, (2) Credentials verified, temp_admin_id stored in session, (3) Redirect to /admin/2fa.php, (4) Admin enters 2FA code, (5) If correct, admin_id set in session, (6) Redirect to /admin/dashboard.php. 2FA code typically sent via SMS or email."),
    
    ("42. How does admin logout work?",
     "Admin clicks logout link which redirects to /admin/logout.php. This script: (1) Unsets $_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['temp_admin_id'], (2) Starts fresh session with session_destroy() if needed, (3) Redirects to /admin/login.php. This ensures secure session termination."),
    
    ("43. Can admins view financial reports?",
     "Yes, /admin/bookings.php displays: (1) Total Revenue card showing sum of all completed payments, (2) Pending Transactions count, (3) Payment details in table (amount, method, who approved). In production, could add date range filtering, export to CSV, and detailed financial reports."),
    
    ("44. What is the 'make admin' feature?",
     "In /admin/make_admin.php, a superadmin can promote users to admin/staff roles. This typically: (1) Selects user by email or ID, (2) Sets their role to 'admin' or 'receptionist', (3) Creates admin account entry, (4) User can now login via /admin/login.php."),
    
    ("45. Can admins reject payments?",
     "Yes, /admin/reject_payment.php allows admin to reject pending payments. This: (1) Updates payment status='failed', (2) Updates booking status back to 'pending', (3) Notifies user to resubmit payment, (4) Payment can be reattempted."),
    
    # TECHNICAL IMPLEMENTATION DETAILS
    ("46. How is the contact form implemented?",
     "Contact form on /contact_submit.php captures: name, email, phone, subject, message. On submission: (1) Data validated (email format, required fields), (2) Sent to admin email or stored in database, (3) Confirmation email sent to user, (4) Success message displayed."),
    
    ("47. What is the database initialization process?",
     "On first application run, /database/init.sql contains CREATE TABLE IF NOT EXISTS statements for all tables. This can be: (1) Manually executed via phpMyAdmin, (2) Auto-executed by setup script that checks if tables exist, (3) Tables auto-create on first data insert (some functions include CREATE TABLE IF NOT EXISTS)."),
    
    ("48. How does the navbar display unread message counts?",
     "In includes/navbar.php, getUnreadCount() function retrieves unread messages for current user/admin. If count > 0, a red badge displays in navbar next to messaging icon. Badge updates on page reload; real-time updates use AJAX polling."),
    
    ("49. What is the role of the config/config.php file?",
     "config.php contains: (1) Database credentials (host, user, password, dbname), (2) PDO connection initialization, (3) BASE_URL constant for consistent linking, (4) Error handling settings (whether to display errors in production), (5) Included in every PHP file for centralized configuration."),
    
    ("50. How are database connections managed?",
     "A single PDO connection is created in config/config.php and stored in $pdo variable. This is included on every page via require_once. The same connection object is reused, improving performance. Connection string: 'mysql:host=localhost;dbname=admiraty_hotel;charset=utf8mb4'"),
    
    ("51. What error handling is implemented?",
     "Error handling uses try/catch blocks around database queries. On error: (1) PDOException caught, (2) Error logged (optionally to file), (3) User-friendly message displayed (not raw SQL error), (4) Execution continues or exits gracefully. Some critical functions wrapped to prevent cascade failures."),
    
    ("52. How does the application handle file uploads (room images)?",
     "File uploads on /admin/room_add.php and room_edit.php: (1) HTML form with enctype='multipart/form-data', (2) File validated: type (image/jpeg, image/png), size (< 5MB), (3) Saved to /uploads/rooms/ with renamed filename to prevent conflicts, (4) Filename stored in rooms.image field, (5) Displayed via <img src='uploads/rooms/filename'>."),
    
    ("53. How is pagination implemented for large datasets?",
     "Pagination can be implemented using LIMIT and OFFSET in SQL queries. Example: SELECT * FROM bookings LIMIT 10 OFFSET 0 (first 10), LIMIT 10 OFFSET 10 (next 10). Frontend displays page numbers; clicking page number passes page parameter, which calculates offset = (page - 1) × items_per_page."),
    
    ("54. What is the message notification popup system?",
     "Notification system in includes/footer.php: (1) JavaScript AJAX polls /api/check_messages.php every 8 seconds, (2) Returns unread count, (3) If count increased since last check, shows Bootstrap toast notification, (4) Toast displays count and link to messages page, (5) Auto-dismisses after 6 seconds or on user close."),
    
    ("55. How does the API endpoint check_messages.php work?",
     "GET /api/check_messages.php returns JSON: {status: 'ok', unread: <count>, role: 'user' or 'admin'}. Function called getUnreadCount() in functions.php returns count from messages table WHERE is_read=0 and receiver matches current user/admin. Wrapped in try/catch to prevent errors if messages table doesn't exist."),
    
    ("56. What is the purpose of includes/functions.php?",
     "functions.php contains helper functions used throughout application: require_login(), require_admin(), getUnreadCount(), ensureMessagesTable(), and other utility functions. This centralizes common logic and reduces code duplication."),
    
    ("57. How is the PDF generation implemented?",
     "If PDF features exist (e.g., receipt.php), likely use TCPDF or similar library. Receives data (booking, payment info), renders formatted HTML to PDF, sends via email to user or forces download."),
    
    ("58. What is the ensureMessagesTable() function?",
     "ensureMessagesTable() executes CREATE TABLE IF NOT EXISTS for messages table. This function is called on first page load related to messaging, ensuring table exists before first message insert. Idempotent—safe to call multiple times."),
    
    # DATA FLOW & PROCESSES
    ("59. Describe the complete booking-to-confirmation flow.",
     "Complete flow: (1) User logged in, selects room, enters dates/guests on reserve.php, (2) POST to same page validates data, calculates price, (3) Form displays confirmation, user clicks 'Proceed to Payment', (4) POST to payment.php processes payment via mobile money (calls external API), (5) Payment recorded in payments table, (6) User redirected to success page, booking shows in user dashboard as 'pending', (7) Admin receives notification (unread badge), (8) Admin reviews in bookings.php, clicks 'Confirm Payment', (9) admin/confirm_payment.php updates payment to 'completed' and booking to 'confirmed', (10) Confirmation email sent to user."),
    
    ("60. How are room availability conflicts prevented?",
     "On reserve.php, before accepting booking: (1) Query bookings table for overlapping dates: SELECT * WHERE room_id=? AND ((checkin_date <= ? AND checkout_date > ?) OR (checkin_date < ? AND checkout_date >= ?)), (2) If any booking found with status 'confirmed'/'pending', room is unavailable for those dates, (3) Display error or redirect to date selection, (4) Only after confirming no conflicts, allow booking creation."),
    
    ("61. What happens when a user changes their password?",
     "Password change flow: (1) User navigates to /reset_password.php, (2) Enters current password (verified against stored hash), (3) Enters new password (validated: min 8 chars, complexity), (4) Backend hashes new password, updates users table, (5) Session may be invalidated forcing re-login, (6) Success message displayed."),
    
    ("62. How are reviews associated with bookings?",
     "Each review record has booking_id FK pointing to specific booking. Only users with completed bookings (status='confirmed' and checkout_date < today) can leave reviews. Review form on review_submit.php references booking_id, preventing reviews for non-existent bookings."),
    
    ("63. What is the data flow for user notifications?",
     "Notification flow: (1) Event occurs (admin sends message, payment approved, booking confirmed), (2) Record inserted/updated in database, (3) User checks system: (a) Page reload fetches getUnreadCount() for badge update, (b) AJAX polling fetches check_messages.php, detects new unread count, (c) Toast notification displayed, (4) User clicks notification to view details."),
    
    # VALIDATION & TESTING
    ("64. What input validation is performed on forms?",
     "Client-side validation: HTML5 type, required attributes prevent obvious errors. Server-side validation: (1) email validation using filter_var($email, FILTER_VALIDATE_EMAIL), (2) Numeric fields validated with is_numeric() or intval(), (3) Date fields validated with DateTime::createFromFormat(), (4) Text length checked with strlen(), (5) All values trimmed and sanitized before database insert."),
    
    ("65. How are SQL injection attacks prevented?",
     "All database queries use PDO prepared statements. User input never concatenated into SQL strings. Example: UNSAFE: 'SELECT * FROM users WHERE email = \"' . $_GET['email'] . '\"' vs SAFE: $pdo->prepare('SELECT * FROM users WHERE email = ?')->execute([$_GET['email']])."),
    
    ("66. What testing has been performed on the system?",
     "Testing should include: (1) Unit testing of critical functions (payment calculation, date validation), (2) Integration testing (booking flow end-to-end), (3) Security testing (SQL injection, XSS, CSRF), (4) Performance testing (concurrent bookings), (5) Usability testing (UI clarity, mobile responsiveness)."),
    
    ("67. Are there automated tests in the codebase?",
     "The provided codebase appears to be procedural PHP without formal automated test suite. Testing would require adding PHPUnit framework and writing test cases for each critical function."),
    
    ("68. How is XSS (Cross-Site Scripting) prevented?",
     "XSS prevention: (1) All dynamic output escaped using htmlspecialchars() or htmlentities() before displaying, (2) Example: <?= htmlspecialchars($user['name']) ?> instead of <?= $user['name'] ?>, (3) JavaScript responses use json_encode() for safe JSON output, (4) User input never directly inserted into HTML or JavaScript context."),
    
    ("69. What logging is implemented?",
     "Logging should include: (1) Payment transactions logged with user, amount, status, timestamp, (2) Admin actions logged (who approved payment, when), (3) Errors logged to file or error_log(), (4) User login/logout events recorded for security audit trail."),
    
    ("70. How does the system handle concurrent bookings on same room?",
     "Concurrency handled by: (1) Transaction-based approach using BEGIN TRANSACTION, (2) Check overlapping bookings, (3) If conflict detected, ROLLBACK transaction, (4) If no conflict, INSERT booking, COMMIT, (5) Database locking prevents race conditions where two users simultaneously book same dates."),
    
    # DEPLOYMENT & PERFORMANCE
    ("71. What are the production deployment requirements?",
     "Production requirements: (1) PHP 8.2+ with mysqli/PDO extensions, (2) MySQL 5.7+, (3) Web server (Apache/Nginx) with HTTPS (SSL certificate), (4) composer dependencies if any (currently none indicated), (5) Proper file permissions (uploads writable, config readable), (6) Environment variables for DB credentials (not hardcoded), (7) Email service for notifications."),
    
    ("72. How should database credentials be managed in production?",
     "Best practices: (1) Store credentials in environment variables (not in config.php), (2) Use .env file (git-ignored) for local development, (3) Production server uses system environment variables or secrets manager, (4) config.php reads from these: $db_host = getenv('DB_HOST');"),
    
    ("73. What caching mechanisms are implemented?",
     "Caching considerations: (1) Room availability queries could cache with short TTL (rooms don't change frequently), (2) User session data cached in $_SESSION (server-side), (3) Static assets (CSS, JS, images) cached in browser via Cache-Control headers, (4) Database query results could cache with Redis/Memcached for high-traffic scenarios."),
    
    ("74. What performance optimizations have been applied?",
     "Performance optimizations: (1) Indexes on FK columns (user_id, room_id, booking_id) for fast joins, (2) Prepared statements reused to avoid parsing overhead, (3) Lazy loading of related data (load reviews only when needed), (4) Pagination of large result sets (bookings, messages), (5) Minification of CSS/JS assets, (6) Database connection pooling (single PDO connection reused)."),
    
    ("75. How is the application monitored in production?",
     "Monitoring: (1) Error logs reviewed for exceptions, (2) Payment gateway monitoring for failed transactions, (3) Database query logs for slow queries, (4) Server resource monitoring (CPU, memory, disk), (5) Uptime monitoring (external service pings app regularly), (6) User feedback and support tickets for issues."),
    
    ("76. What backup strategy is recommended?",
     "Backup strategy: (1) Automated daily database backups (MySQL dump to S3 or external storage), (2) Backup retention: 7 daily, 4 weekly, 12 monthly, (3) Test backup restoration quarterly, (4) File uploads backed up separately, (5) Version control for code (Git), (6) Disaster recovery plan for data loss scenarios."),
    
    ("77. How should the application scale if user base grows?",
     "Scaling strategies: (1) Database optimization: add indexes, query optimization, (2) Read replicas for scaling read-heavy queries, (3) Horizontal scaling: load balancer distributes traffic to multiple servers, (4) Caching layer (Redis) to reduce database hits, (5) Static file CDN for asset delivery, (6) Asynchronous processing (queue system) for heavy operations like emails."),
    
    ("78. Are there any security hardening measures needed?",
     "Security hardening: (1) Enable HTTPS/TLS for all connections, (2) Add rate limiting on login endpoints to prevent brute force, (3) Implement CAPTCHA on public forms, (4) Regular security audits and penetration testing, (5) Keep dependencies updated, (6) Implement proper CORS headers if APIs accessed from external domains, (7) Use Security Headers (CSP, X-Frame-Options, etc.)."),
    
    # ADVANCED FEATURES
    ("79. How could the system be extended with email notifications?",
     "Email notifications: (1) Use PHPMailer or SwiftMailer library, (2) On booking confirmation, send email to user with booking details, (3) On payment approval, send receipt email, (4) Admin receives email alerts for new bookings/messages, (5) Password reset link sent via email, (6) Implement email templates for consistency."),
    
    ("80. How could SMS reminders be implemented?",
     "SMS reminders: (1) Integrate SMS provider API (Twilio, AWS SNS, or local Cameroon provider), (2) Schedule reminder job 24 hours before checkin, (3) Send SMS to user phone number, (4) Log SMS delivery status, (5) Admin panel to manage SMS templates, (6) Cost: typically $0.01-0.05 per SMS."),
    
    ("81. What features would improve the user experience?",
     "UX improvements: (1) Mobile app (React Native/Flutter) for easier booking, (2) Wishlist for favorite rooms, (3) Advanced search/filter (price range, amenities, availability calendar), (4) Virtual room tours (360 photos/video), (5) Guest reviews/ratings displayed on room pages, (6) Live chat support, (7) Multiple language support (French for Cameroon)."),
    
    ("82. How could the admin dashboard be enhanced?",
     "Dashboard enhancements: (1) Revenue charts and analytics, (2) Occupancy rate over time, (3) Guest demographics and booking patterns, (4) Refund request management with approval workflows, (5) Staff performance metrics (response time, booking processed), (6) Inventory management (room maintenance schedules), (7) Promotional campaigns and discount codes."),
    
    ("83. What integration with external services could add value?",
     "External integrations: (1) Google Maps for hotel location, (2) Weather API for destination forecasts, (3) Tourism recommendation APIs, (4) Payment gateway APIs (Stripe, PayPal in addition to mobile money), (5) Calendar sync (Google Calendar for availability), (6) CRM integration for customer relationship management."),
    
    ("84. How could a loyalty program be implemented?",
     "Loyalty program: (1) Points table tracking user points balance, (2) Points earned per booking (1 point per $1 spent), (3) Points redeemed for discounts (100 points = $10 off), (4) Status levels (Gold, Platinum) with tier benefits, (5) Points expiration rules, (6) Admin panel to manage program rules, (7) User dashboard showing points balance and redemption options."),
    
    ("85. What would a recommendation engine look like?",
     "Recommendation engine: (1) Analyze user booking history (room types preferred, length of stay), (2) Analyze reviews submitted (amenities they valued), (3) Collaborative filtering: find similar users, recommend rooms they booked, (4) Content-based: recommend rooms similar to ones user previously booked, (5) Machine learning: train model on historical data, (6) Display recommendations on user dashboard, homepage."),
    
    # SECURITY CONCERNS & RESOLUTIONS
    ("86. What vulnerabilities exist in the current codebase?",
     "Potential vulnerabilities: (1) XSS if output not properly escaped (needs audit of all <?= ?> statements), (2) Missing CSRF tokens on forms (POST requests should validate token), (3) No rate limiting on login/API endpoints (vulnerable to brute force), (4) File upload path traversal if not validated properly, (5) Sensitive data in error messages (should hide in production), (6) No helmet/security headers set (CSP, X-Frame-Options)."),
    
    ("87. How should password policies be enforced?",
     "Password policy: (1) Minimum 8 characters, (2) Must contain uppercase, lowercase, number, special character, (3) Cannot reuse last 5 passwords, (4) Expiration: change every 90 days (optional), (5) Account lockout after 5 failed login attempts, (6) Require strong password on user registration, (7) Validate all these on backend, not just client-side."),
    
    ("88. How should sensitive data be protected?",
     "Sensitive data protection: (1) Payment data not stored (use tokenization), (2) PII (emails, phone) encrypted at rest, (3) Passwords always hashed (never encrypted), (4) API keys/credentials in environment variables only, (5) Database connection over SSL/TLS (if remote), (6) Access logs show who accessed what data and when."),
    
    ("89. What disaster recovery plan exists?",
     "Disaster recovery: (1) RTO (Recovery Time Objective): system back online within 1 hour, (2) RPO (Recovery Point Objective): lose at most 15 minutes of data, (3) Automated daily backups to off-site storage, (4) Test restoration quarterly, (5) Documented failover procedures, (6) DNS failover to backup server if primary fails."),
    
    ("90. How is audit trailing implemented?",
     "Audit trail: (1) Payment approvals logged in payment_approvals table (who, when, booking_id), (2) User login/logout events logged, (3) Admin actions (room edits, refunds) logged with timestamp and user ID, (4) Review approvals logged, (5) System changes (config updates) logged, (6) Logs retained for 1+ years for compliance/legal purposes."),
    
    # COMPLIANCE & STANDARDS
    ("91. What data privacy regulations should the system comply with?",
     "Privacy compliance: (1) GDPR (if handling EU users): data subject rights, consent, DPA, (2) CCPA (US): user data access rights, (3) PIPEDA (Canada) if applicable, (4) Cameroon privacy laws (if exist), (5) Payment Card Industry Data Security Standard (PCI DSS) if storing payment data (should not store, tokenize instead), (6) Privacy policy and terms of service on website."),
    
    ("92. How is user consent managed for data collection?",
     "Consent management: (1) Privacy policy visible at registration explaining data use, (2) Checkbox: 'I agree to Terms of Service and Privacy Policy', (3) Cookie consent for tracking (Google Analytics), (4) Newsletter subscription opt-in, (5) Consent records logged with timestamp, (6) Users can withdraw consent, delete account and associated data."),
    
    ("93. What accessibility standards should the application meet?",
     "Accessibility: (1) WCAG 2.1 Level AA compliance, (2) Keyboard navigation support, (3) Screen reader compatible (semantic HTML, alt tags on images), (4) Color contrast ratios meet minimum standards, (5) Resizable text, (6) Form labels associated with inputs, (7) Focus indicators visible."),
    
    ("94. How should user data deletion be handled?",
     "Data deletion: (1) Users can request account deletion via settings, (2) Soft delete: mark user as deleted (doesn't remove from DB for audit trail), (3) Hard delete: completely remove user data (except audit logs), (4) Data anonymization: replace personal data with pseudonyms for historical records, (5) Deletion requests processed within 30 days (GDPR requirement)."),
    
    ("95. What documentation should be maintained?",
     "Documentation: (1) System architecture diagram, (2) Database schema diagram (ERD), (3) API documentation (endpoints, parameters, responses), (4) Deployment procedure, (5) Configuration guide, (6) Troubleshooting guide, (7) User manuals (for admin and regular users), (8) Security procedures."),
    
    # TECHNICAL CHALLENGES & SOLUTIONS
    ("96. What challenges existed during development and how were they resolved?",
     "Challenges: (1) PDOException parameter mismatches → Fixed by ensuring SQL placeholders match execute() parameters, (2) Login page crashes → Wrapped getUnreadCount() in try/catch for graceful error handling, (3) Payment processing → Implemented confirmation workflow with admin approval, (4) Concurrent bookings → Database transactions and locking, (5) Real-time notifications → AJAX polling implemented (could upgrade to WebSocket)."),
    
    ("97. What debugging techniques would you use if issues arise?",
     "Debugging techniques: (1) Check error_log for PHP exceptions, (2) Use browser developer tools (Network tab for API calls, Console for JS errors), (3) Add die(var_dump($variable)) in code to inspect data, (4) Enable PDO errorMode=ERRMODE_EXCEPTION to get detailed SQL errors, (5) Check database directly (phpMyAdmin) to verify data state, (6) Use Xdebug for step-through debugging."),
    
    ("98. How would you optimize database queries?",
     "Query optimization: (1) Add EXPLAIN prefix to query, analyze execution plan, (2) Add indexes on WHERE/JOIN columns, (3) Avoid SELECT *, specify only needed columns, (4) Avoid N+1 queries (fetch related data in single query with JOIN), (5) Use LIMIT for pagination instead of fetching all rows, (6) Cache frequently-run queries."),
    
    ("99. What happens if the payment gateway is down?",
     "Payment gateway downtime: (1) Display user-friendly error: 'Payment service temporarily unavailable. Please try again later.', (2) Store attempted transaction attempt in database, (3) Implement retry logic with exponential backoff, (4) Admin alerts sent when payment service is down, (5) Automatic failover to alternate payment provider if available, (6) Process manual payment later when service restored."),
    
    ("100. What would you recommend for the next phase of development?",
     "Recommendations: (1) Migrate to modern framework (Laravel/Symfony) for better scalability, (2) Implement automated testing suite (PHPUnit), (3) Add API layer (REST/GraphQL) for future mobile apps, (4) Implement real-time notifications (WebSocket), (5) Database query optimization and indexing audit, (6) Security audit by professional firm, (7) Performance testing under load, (8) Mobile app development, (9) Multi-language support, (10) Cloud deployment (AWS/Azure) for better reliability."),
]

def create_pdf():
    """Generate PDF with 100 Q&A pairs"""
    
    # Create PDF
    filename = "Admiralty_Hotel_Defense_QA.pdf"
    doc = SimpleDocTemplate(filename, pagesize=letter, 
                           topMargin=0.5*inch, bottomMargin=0.5*inch,
                           leftMargin=0.5*inch, rightMargin=0.5*inch)
    
    # Container for elements
    elements = []
    
    # Styles
    styles = getSampleStyleSheet()
    title_style = ParagraphStyle(
        'CustomTitle',
        parent=styles['Heading1'],
        fontSize=18,
        textColor=colors.HexColor('#1a472a'),
        spaceAfter=12,
        alignment=TA_CENTER,
        fontName='Helvetica-Bold'
    )
    
    subtitle_style = ParagraphStyle(
        'CustomSubtitle',
        parent=styles['Normal'],
        fontSize=11,
        textColor=colors.HexColor('#444'),
        spaceAfter=20,
        alignment=TA_CENTER,
        fontName='Helvetica-Oblique'
    )
    
    question_style = ParagraphStyle(
        'Question',
        parent=styles['Normal'],
        fontSize=10,
        textColor=colors.HexColor('#1a472a'),
        spaceAfter=6,
        fontName='Helvetica-Bold',
        bulletIndent=10
    )
    
    answer_style = ParagraphStyle(
        'Answer',
        parent=styles['Normal'],
        fontSize=9,
        textColor=colors.HexColor('#333'),
        spaceAfter=12,
        alignment=TA_JUSTIFY,
        leftIndent=20,
        fontName='Helvetica'
    )
    
    # Title
    title = Paragraph("Admiralty Hotel Reservation System", title_style)
    elements.append(title)
    
    subtitle = Paragraph("100 Questions & Answers for Thesis Defense", subtitle_style)
    elements.append(subtitle)
    
    subtitle2 = Paragraph(f"<b>Development of an Online Hotel Room Reservation System with Mobile Money</b><br/>Case Study: Admiralty Hotel, Bamenda, Northwest Region, Cameroon<br/><i>Generated: {datetime.now().strftime('%B %d, %Y')}</i>", 
                         subtitle_style)
    elements.append(subtitle2)
    
    elements.append(Spacer(1, 0.2*inch))
    
    # Table of Categories
    categories = {
        "System Overview & Architecture": (1, 5),
        "Database Design": (6, 13),
        "Authentication & Security": (14, 20),
        "Payment & Mobile Money": (21, 25),
        "User Features": (26, 35),
        "Admin Features": (36, 45),
        "Technical Implementation": (46, 58),
        "Data Flow & Processes": (59, 63),
        "Validation & Testing": (64, 70),
        "Deployment & Performance": (71, 78),
        "Advanced Features": (79, 85),
        "Security Concerns": (86, 90),
        "Compliance & Standards": (91, 95),
        "Technical Challenges": (96, 100),
    }
    
    toc_data = [[Paragraph("<b>Category</b>", styles['Normal']), Paragraph("<b>Questions</b>", styles['Normal'])]]
    for category, (start, end) in categories.items():
        toc_data.append([Paragraph(category, styles['Normal']), Paragraph(f"{start}-{end}", styles['Normal'])])
    
    toc_table = Table(toc_data, colWidths=[4*inch, 1.5*inch])
    toc_table.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#1a472a')),
        ('TEXTCOLOR', (0, 0), (-1, 0), colors.whitesmoke),
        ('ALIGN', (0, 0), (-1, -1), 'LEFT'),
        ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
        ('FONTSIZE', (0, 0), (-1, 0), 10),
        ('BOTTOMPADDING', (0, 0), (-1, 0), 12),
        ('BACKGROUND', (0, 1), (-1, -1), colors.beige),
        ('GRID', (0, 0), (-1, -1), 1, colors.grey),
        ('FONTSIZE', (0, 1), (-1, -1), 9),
        ('ROWBACKGROUNDS', (0, 1), (-1, -1), [colors.white, colors.HexColor('#f5f5f5')])
    ]))
    
    elements.append(toc_table)
    elements.append(PageBreak())
    
    # Add Q&A
    for i, (question, answer) in enumerate(qa_data, 1):
        # Question
        q_para = Paragraph(question, question_style)
        elements.append(q_para)
        
        # Answer
        a_para = Paragraph(answer, answer_style)
        elements.append(a_para)
        
        # Add page break every 5 Q&A pairs
        if i % 5 == 0 and i < len(qa_data):
            elements.append(PageBreak())
    
    # Build PDF
    doc.build(elements)
    print(f"✅ PDF Generated: {filename}")
    print(f"📄 Total Questions: {len(qa_data)}")
    print(f"📊 Topics Covered: {len(categories)}")

if __name__ == "__main__":
    create_pdf()
