# 📧 Email & CV Pixel Tracker

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=flat-square&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap)

A lightweight, self-hosted system designed to track email opens and document views (like PDF CVs) using a 1x1 transparent tracking pixel. Built strictly with PHP and PDO for database interactions, this tool allows developers to monitor engagement without relying on third-party services.

## 🚀 Key Features

- **Invisible Tracking:** Uses a base64-encoded 1x1 transparent GIF to track views without disrupting the email layout.
- **Detailed Analytics:** Captures the exact timestamp, IP address, and User-Agent of the reader.
- **Secure Dashboard:** A clean, Bootstrap-powered UI to view open counts and detailed logs.
- **Session Authentication:** The dashboard is protected by a secure, session-based password login system.
- **Lightweight & Fast:** Minimal codebase with no heavy frameworks required.

## 🛠️ Tech Stack

- **Backend:** PHP (PDO for secure database queries)
- **Database:** MySQL
- **Frontend (Dashboard):** HTML5, CSS3, Bootstrap 5.3 (RTL design)

## ⚙️ Installation & Setup

1. **Database Setup:** 
   Run the SQL query provided in `database.sql` in your MySQL server (via phpMyAdmin or terminal) to create the required table.

2. **Configuration:**
   - Rename `config.example.php` to `config.php`.
   - Update the database connection variables (`$host`, `$db`, `$user`, `$pass`) with your live server credentials.

3. **Deploy:**
   Upload the project files (`track.php`, `dashboard.php`, `config.php`) to your hosting server or local XAMPP environment.

4. **Security Check:**
   By default, the dashboard password is set to `999799`. Make sure to change `$correct_password` in `dashboard.php` to your preferred secret key.

## 💡 How to Use

To track an email or a document, embed the following HTML image tag at the bottom of your HTML email body (Cover Letter). 
Change the `id` parameter to uniquely identify the recipient:

```html
<img src="[https://yourdomain.com/track.php?id=Target_Company_Name](https://yourdomain.com/track.php?id=Target_Company_Name)" width="1" height="1" alt="" style="border:none; outline:none;" />
