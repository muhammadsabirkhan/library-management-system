# 📚 Full-Stack Library Management System (LMS)

A robust, secure, and fully functional enterprise-level Library Management System built with core PHP and MySQL. This system features a modern, premium animated UI (Glassmorphism design) and a complete backend engine to handle books, members, circulation, and financial reporting.

## ✨ Key Features

* **🔐 Secure Authentication:** PDO prepared statements, password hashing (`password_verify`), and secure session management.
* **📊 Interactive Dashboard:** Real-time statistics, visually appealing widgets, and dynamic metrics.
* **📖 Complete Book Catalog:** Advanced CRUD operations, multi-author mapping, category/publisher tracking, and automated inventory stock management.
* **👥 Member Management:** Member registration, account statuses, and membership expiry tracking.
* **🔄 Circulation Engine:** Flawless Issue/Return logic with automatic stock decrement/increment and real-time validation.
* **💰 Automated Fines:** Auto-calculates overdue fines based on due dates and processes fine payments.
* **📈 Reports & Analytics:** Generate Overdue Books and Fine Collection reports with 1-click **Export to Excel (CSV)** and Print to PDF functionality.
* **🔖 Book Requests:** System to handle requests for out-of-stock books with nearest availability date calculations.
* **🎨 Premium UI/UX:** Built with Bootstrap 5, custom CSS gradients, Animate.css, and FontAwesome icons for a stunning user experience.

## 💻 Tech Stack

* **Backend:** PHP 8.x (Native / Procedural with PDO)
* **Database:** MySQL (Fully normalized relational database with Foreign Keys and Cascades)
* **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
* **Styling:** Bootstrap 5, FontAwesome 6, Animate.css, Google Fonts (Merriweather & Nunito)

## 📁 Modular Folder Structure

The project follows a strict separation of concerns and a clean modular architecture:

```text
library-management-system/
│
├── config/                 # Database connection settings
├── database/               # SQL schema and dummy data
├── includes/               # Reusable UI components (Header, Sidebar, Footer)
├── modules/                # Core Application Modules
│   ├── auth/               # Login, Logout, Authentication
│   ├── books/              # Book CRUD and catalog management
│   ├── fines/              # Fine calculation and payment tracking
│   ├── issues/             # Circulation: Issue and Return logic
│   ├── members/            # Member registration and management
│   ├── reports/            # Data export (CSV) and analytics
│   └── requests/           # Out-of-stock book reservation system
│
├── index.php               # Main Dashboard
└── README.md               # Project documentation
