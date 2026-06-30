from reportlab.lib.pagesizes import letter
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, PageBreak


def build_pdf(output_path: str) -> None:
    doc = SimpleDocTemplate(output_path, pagesize=letter, rightMargin=40, leftMargin=40, topMargin=40, bottomMargin=40)
    styles = getSampleStyleSheet()
    styles.add(ParagraphStyle(name='CustomHeading1', parent=styles['Heading1'], fontSize=18, leading=22, spaceAfter=12))
    styles.add(ParagraphStyle(name='CustomHeading2', parent=styles['Heading2'], fontSize=14, leading=18, spaceAfter=10))
    styles.add(ParagraphStyle(name='CustomBodyText', parent=styles['BodyText'], fontSize=11, leading=15, spaceAfter=8))

    story = []
    story.append(Paragraph('Admiraty Hotel Documentation', styles['CustomHeading1']))
    story.append(Spacer(1, 12))

    chapters = [
        ('Chapter 1: How the Website Works',
         'The Admiraty Hotel website is a booking platform built with PHP, MySQL, Bootstrap, and JavaScript. Visitors can browse rooms, view availability, reserve a room by providing check-in and check-out dates, and complete a simulated mobile money payment. User sessions are tracked with PHP sessions, while the admin side uses a separate session and login flow. All form submissions and database interactions use PDO to prevent SQL injection and centralize database access through config/config.php.'
         '\n\nThe booking flow begins on the public homepage, where rooms are listed. When a guest selects a room, they go to room.php and then reserve.php, where they choose dates and submit the reservation form. The reservation is stored in the bookings table, and the user is redirected to payment.php. Payment records are created with status pending, and the booking remains pending until an admin confirms the payment through the admin booking management page. Receipt generation is handled by receipt.php, which loads the payment and booking details after payment submission.'
         '\n\nThe admin portion allows administrators to manage rooms, view and confirm or reject bookings, add receptionists, and create new admin accounts. Admin dashboard actions are protected by require_admin() and two-factor authentication flows in admin/2fa.php. User interactions such as reviews, likes, and replies are stored in dedicated tables and displayed on the homepage or review sections.'),

        ('Chapter 2: Limitations and Future Improvements',
         'Current limitations of this website include: \n'
         '1. Simulated payment workflow: payments are not integrated with a real payment provider.\n'
         '2. Minimal user role management: receptionists are stored in a separate table without authentication or access control on the frontend.\n'
         '3. Limited validation: form validation relies mostly on basic PHP checks and missing client-side protection for some inputs.\n'
         '4. No admin audit history: changes such as room edits or booking approvals are not logged in detail.\n'
         '5. Insufficient error handling: most flows redirect silently on failure, so users and admins may not receive detailed feedback.\n'
         '6. No responsive notification system for important states like payment rejection or refund processing.'
         '\n\nSuggested improvements: \n'
         '1. Integrate a real payment gateway so bookings are confirmed only after a verified transaction.\n'
         '2. Build proper role-based access control for admins, receptionists, and guests.\n'
         '3. Add robust client-side validation and server-side sanitation with reusable validators.\n'
         '4. Implement logging and activity history for admin actions.\n'
         '5. Create a dedicated refund dashboard to view and process refund requests.\n'
         '6. Improve UI feedback with flash messages, toast notifications, and better error pages.'),

        ('Chapter 3: Frontend Page Explanation',
         'index.php: The homepage loads public rooms from the database and displays testimonials or reviews. It includes search and navigation elements, plus a review submission interface. The page uses Bootstrap for layout and JavaScript for interactive elements such as review likes and toggling reply forms.\n'
         '\n'
         'room.php: Displays room details and a booking button for selecting a specific room. It loads the room by ID and shows images, features, and pricing.\n'
         '\n'
         'reserve.php: Displays the reservation form for selected room details. It collects check-in/check-out dates, guest count, and user contact details. The page also shows a booking summary and dynamically calculates the total amount based on the number of nights selected.\n'
         '\n'
         'payment.php: Shows a payment summary and captures mobile money method and reference. It calculates the total amount from the booking record and stores a pending payment entry in the database.\n'
         '\n'
         'receipt.php: Loads the completed payment details and booking receipt. It displays a confirmation number, room details, check-in/out dates, total amount paid, and customer information.\n'
         '\n'
         'login.php / register.php / forgot_password.php / reset_password.php: Handle frontend authentication. These pages provide forms for user login, registration, password reset request, and password change. They post to server-side scripts that manage user accounts and sessions.\n'
         '\n'
         'user/dashboard.php / user/bookings.php / user/profile.php: User-facing pages for viewing booking history, editing profile information, and reviewing reservation summaries. They require a logged-in user session and show data filtered by the current user account.\n'
         '\n'
         'admin/dashboard.php: Displays admin controls, quick links to room management, booking management, and account creation pages. It summarizes site metrics and provides a central admin navigation panel.\n'
         '\n'
         'admin/rooms.php / admin/room_add.php / admin/room_edit.php: Allow administrators to create, update, and delete room listings. These pages handle form submission, image uploads, and room property management.\n'
         '\n'
         'admin/bookings.php: Lists all bookings for admin review, including payment status and actions for confirmation or rejection. It displays related user and room data and includes buttons to confirm payments or request refunds.\n'
         '\n'
         'admin/make_admin.php / admin/saveReceptionist.php: Provide admin interfaces to create new admin accounts and save receptionist records. They include validation and password hashing for secure storage.\n'
         '\n'
         'review_submit.php / review_like.php: Handle review submission and like actions via AJAX. Users can post reviews, like existing reviews, and reply to review comments. The homepage or review section displays those interactions.'),

        ('Chapter 4: Backend Code Explanation',
         'config/config.php: Defines database connection settings and application constants like BASE_URL. It initializes PDO and handles shared configuration used across the entire site.\n'
         '\n'
         'includes/functions.php: Contains utility helper functions such as formatMoney(), sanitize(), badgeStatus(), require_admin(), and review loading routines. These helpers standardize formatting, security, and admin access checks.\n'
         '\n'
         'Database schema: The database stores users, admins, rooms, bookings, payments, testimonials/reviews, review likes, refunds, and room images. Each table is linked by foreign keys or IDs to maintain relational consistency.\n'
         '\n'
         'Booking flow backend: Reservation submissions insert rows into the bookings table. The payment page creates a pending payment entry and the booking remains pending until admin confirmation. The admin confirm endpoint updates payment status to completed and booking status to confirmed. The reject endpoint records refund phone details and marks the payment rejected and booking cancelled.\n'
         '\n'
         'Authentication backend: User login and registration use secure password hashing and sessions. Admin authentication has its own login and can use two-factor authentication to verify one-time codes. Role checks ensure admin-only pages require valid admin sessions.\n'
         '\n'
         'Review backend: Review submission inserts review records into testimonials or review tables. Like actions are recorded with a review_likes table to prevent duplicate likes. Reply logic saves threaded comments associated with parent review IDs.\n'
         '\n'
         'Support pages: Contact submissions and refund requests are processed via dedicated server-side scripts. These scripts sanitize input, store requests in the database, and return success or error responses to the frontend.\n'
         '\n'
         'Admin utility pages: The backend for room_add.php and room_edit.php handles file uploads, writes images to the uploads folder, and updates database rows. Manage booking pages use JOIN queries to show combined user, room, and payment details, while admin actions update statuses and log activity.'),
    ]

    for title, text in chapters:
        story.append(Paragraph(title, styles['CustomHeading2']))
        for paragraph in text.split('\n\n'):
            story.append(Paragraph(paragraph.strip(), styles['CustomBodyText']))
            story.append(Spacer(1, 4))
        story.append(PageBreak())

    doc.build(story)


if __name__ == '__main__':
    output_file = 'Admiraty_Hotel_Chapter_Documentation.pdf'
    build_pdf(output_file)
    print(f'Generated PDF: {output_file}')
