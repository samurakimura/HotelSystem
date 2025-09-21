🏨 The Astral Haven - Hotel Management System
The Astral Haven is a complete, full-stack hotel management system inspired by the vibrant heart of Nairobi, Kenya. This web application provides a seamless booking experience for guests and a powerful, secure management dashboard for various hotel staff roles. It's built from the ground up using core web technologies to showcase a real-world application.

This project was developed on a Sunday evening, September 21st, 2025, in Nairobi.

✨ Key Features
Public-Facing Portal: A stunning, responsive website where guests can browse rooms, explore local activities, and make booking reservations.

Secure Authentication: A unified login system for both customers and staff, utilizing PHP sessions and securely hashed passwords.

Role-Based Access Control (RBAC): A secure admin panel where staff access is strictly controlled based on their job function:

Admin & Manager: Full control over rooms, bookings, and staff.

Customer Care: Manages guest bookings.

Accounts: Views and generates financial reports.

IT & HR: Access to their respective system functions.

Dynamic Management: Staff can easily add, edit, and manage room availability and tour offerings.

Database Security: All database queries use prepared statements (MySQLi) to prevent SQL injection attacks.

🚀 Technology Stack
Frontend: HTML5, CSS3 (Flexbox/Grid), Vanilla JavaScript

Backend: PHP

Database: MySQL / MariaDB

Server Environment: XAMPP

🔧 Local Setup and Installation
To get this project running on your local machine, follow these steps.

1. Prerequisites
Ensure you have XAMPP installed and running (Apache and MySQL services must be active).

2. Clone the Repository
Clone this repository directly into your XAMPP installation's htdocs folder.

Bash

git clone [your-repo-url] C:/xampp/htdocs/HotelSystem
(If you downloaded the files as a ZIP, simply extract the project to C:/xampp/htdocs/HotelSystem)

3. Database Setup
Open phpMyAdmin by navigating to http://localhost/phpmyadmin.

Create a new database and name it hotel_system.

Select the new database, click on the "Import" tab.

Click "Choose File" and select the database.sql file included in this project.

Click "Go" to import the schema and seed data.

4. Run the Application
You're all set! Open your browser and navigate to:
http://localhost/HotelSystem/
