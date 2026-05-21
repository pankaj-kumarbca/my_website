# Citizen Voice System

A full-stack digital platform for citizen-government interaction — enabling citizens to submit complaints, report corruption, share development ideas, and track government transparency.

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)

---

## Features

### For Citizens
- **User Authentication** — Register, login, logout with password hashing & session management
- **Complaint Management** — Submit complaints with file uploads, priority levels, and anonymous option
- **Complaint Tracking** — Track complaints via unique IDs with real-time status updates
- **Development Ideas** — Submit and vote on community development proposals
- **Budget Transparency** — View government spending data with charts and progress bars
- **Notifications** — Real-time alerts for status changes, admin responses, and resolutions

### For Admins
- **Dashboard Analytics** — Charts showing monthly trends, department distribution, and key metrics
- **Complaint Management** — Update statuses, respond to citizens, delete fake complaints
- **User Management** — View, enable/disable citizen accounts
- **Department Management** — Add, edit, delete government departments
- **Budget Publishing** — Publish department-wise spending and project status reports
- **Ideas Review** — Approve/reject citizen development ideas

---

## Tech Stack

| Layer      | Technology |
|------------|------------|
| Frontend   | HTML5, CSS3, JavaScript, Bootstrap 5 |
| Backend    | PHP 8.0+ (Core PHP, PDO) |
| Database   | MySQL 8.0 |
| Charts     | Chart.js 4.x |
| Icons      | Bootstrap Icons |
| Fonts      | Google Fonts (Inter) |

---

## Project Structure

```
citizen-voice-system/
├── admin/                  # Admin panel
│   ├── includes/
│   │   └── sidebar.php     # Admin sidebar component
│   ├── index.php           # Admin dashboard
│   ├── login.php           # Admin login
│   ├── complaints.php      # Complaint management
│   ├── users.php           # User management
│   ├── departments.php     # Department management
│   ├── ideas.php           # Ideas management
│   └── budget.php          # Budget management
├── api/                    # JSON API endpoints
│   ├── notifications.php   # Notification polling
│   └── vote.php            # Idea voting
├── assets/
│   ├── img/                # Static images
│   └── uploads/            # User-uploaded files
├── css/
│   └── style.css           # Main stylesheet
├── database/
│   └── schema.sql          # MySQL schema & seed data
├── includes/
│   ├── config.php          # DB config, helpers, session
│   ├── header.php          # Shared HTML header & navbar
│   └── footer.php          # Shared HTML footer
├── js/
│   └── main.js             # Main JavaScript
├── index.php               # Landing page
├── login.php               # Citizen login
├── register.php            # Citizen registration
├── logout.php              # Session destroy
├── dashboard.php           # Citizen dashboard
├── submit-complaint.php    # File a complaint
├── my-complaints.php       # View & filter complaints
├── view-complaint.php      # Single complaint detail
├── notifications.php       # Notifications page
├── ideas.php               # Development ideas
├── budget.php              # Budget transparency
├── profile.php             # User profile
├── .htaccess               # Apache URL rewriting & security
└── README.md               # This file
```

---

## Installation & Setup

### Prerequisites
- PHP 8.0+
- MySQL 8.0+
- Apache (with `mod_rewrite` enabled) or Nginx
- Composer (optional)

### Step-by-step

1. **Clone the repository**
   ```bash
   git clone https://github.com/pankaj-kumarbca/citizen-voice-system.git
   cd citizen-voice-system
   ```

2. **Create the database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

3. **Configure database credentials**
   
   Edit `includes/config.php` and update:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'citizen_voice');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Set file permissions**
   ```bash
   chmod -R 755 assets/uploads/
   ```

5. **Start the server**
   
   Using PHP built-in server (development):
   ```bash
   php -S localhost:8000
   ```
   
   Or configure your Apache/Nginx virtual host to point to the project root.

6. **Access the application**
   - Frontend: `http://localhost:8000`
   - Admin Panel: `http://localhost:8000/admin/login.php`

### Default Admin Credentials
- **Email:** admin@citizenvoice.gov
- **Password:** Admin@123

> **Important:** Change the default admin password after first login.

---

## Database Schema

The system uses **9 interconnected MySQL tables**:

| Table              | Purpose |
|--------------------|---------|
| `users`            | Citizen and admin accounts |
| `departments`      | Government departments (8 seeded) |
| `complaints`       | Citizen complaints with tracking IDs |
| `complaint_files`  | Uploaded evidence (images/videos/PDFs) |
| `admin_responses`  | Admin replies to complaints |
| `notifications`    | User notification system |
| `ideas`            | Development idea submissions |
| `votes`            | Like/dislike votes on ideas |
| `budget_reports`   | Budget transparency data |

---

## Security Features

- **SQL Injection Prevention** — PDO prepared statements with parameterised queries throughout
- **XSS Protection** — `htmlspecialchars()` on all output via the `clean()` helper
- **Password Hashing** — `password_hash()` with `PASSWORD_DEFAULT` (bcrypt)
- **Session Security** — `session_regenerate_id()` after login, session-based auth checks
- **File Upload Validation** — Extension whitelist, size limits, unique file naming
- **CSRF-aware forms** — POST-only actions with redirect-after-POST pattern
- **Input Validation** — Server-side validation on all forms
- **Authentication Middleware** — `requireLogin()` and `requireAdmin()` guards

---

## Color Theme

| Usage           | Color     | Hex       |
|-----------------|-----------|-----------|
| Primary         | Dark Blue | `#1a3a5c` |
| Secondary       | Blue      | `#2c5282` |
| Accent          | Blue      | `#2b6cb0` |
| Success/Resolved| Green     | `#38a169` |
| Warning/Pending | Yellow    | `#d69e2e` |
| Danger/Critical | Red       | `#e53e3e` |
| Background      | Light Gray| `#f7fafc` |
| Surface         | White     | `#ffffff` |

---

## Future Enhancements

The architecture is designed for scalability:

- AI-powered complaint analysis & auto-categorisation
- SMS/Email notifications (Twilio, SendGrid integration)
- Email verification for registration
- Mobile app integration (REST API ready)
- GIS map integration for location-based complaints
- Real-time chat support (WebSocket)
- Multi-language (i18n) support
- Role-based access control (department-level admins)

---

## License

This project is open source and available under the [MIT License](LICENSE).
