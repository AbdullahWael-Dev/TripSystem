# Trip Booking System

A web-based Trip Booking System built with **Native PHP** and **Microsoft SQL Server**, designed to provide separate interfaces for users and administrators.

## 📌 Project Overview

Trip Booking System is a web application that organizes trip-related operations through a user interface and an admin area.

The project uses PHP for server-side logic and Microsoft SQL Server for database management.

## 🛠️ Technologies Used

- **Backend:** Native PHP
- **Database:** Microsoft SQL Server
- **Database Connectivity:** PHP SQLSRV Driver
- **Frontend:** HTML, CSS, JavaScript
- **Version Control:** Git & GitHub

## 📂 Project Structure

```text
Trip-Booking-System/
│
├── admin/              # Admin dashboard and management
├── assets/             # CSS, JavaScript, and images
├── config/             # Database configuration
├── includes/           # Shared PHP files
├── user/               # User-related pages
│
├── database.sql        # Database structure and SQL scripts
├── index.php           # Main entry point
├── login.php           # User login
├── logout.php          # Logout functionality
├── register.php        # User registration
└── trip-details.php    # Trip details page
```

## ⚙️ Requirements

- PHP 8.x
- Microsoft SQL Server
- SQLSRV PHP Extension
- Apache Server (XAMPP recommended)
- Git

## 🚀 Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/Trip-Booking-System.git
```

### 2. Move the Project

Move the project folder into your local server directory.

For XAMPP:

```text
C:/xampp/htdocs/
```

### 3. Configure the Database

- Create a database in Microsoft SQL Server.
- Execute the SQL scripts from `database.sql`.
- Update the database connection settings inside the `config/` directory.

### 4. Configure PHP SQLSRV

Make sure the SQLSRV extensions are enabled in your PHP configuration:

```ini
extension=sqlsrv
extension=pdo_sqlsrv
```

### 5. Run the Application

Start Apache and open:

```text
http://localhost/Trip-Booking-System/
```

## 🔐 Authentication

The project includes:

- User Registration
- User Login
- Logout Functionality
- User and Admin Roles

## 👨‍💻 Developer

**Abdallah Wael**

- GitHub: https://github.com/AbdullahWael-Dev

---

*This project was developed as a practical application of PHP backend development and SQL Server database management.*