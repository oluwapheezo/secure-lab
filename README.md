# Secure Lab

A PHP and MySQL web security learning environment designed to practise, build, test, and demonstrate secure web application development.

## Project Overview

Secure Lab is a personal learning and portfolio project focused on practical web security using PHP, MySQL, PDO, HTML, CSS, and JavaScript.

## Features

- User registration and login
- Password hashing and verification
- Session security
- CSRF protection
- Input validation
- SQL injection prevention using PDO prepared statements
- XSS prevention through output escaping
- Failed login monitoring
- Temporary account lockout
- Security event logging
- Admin dashboard and account management
- Security learning centre
- Practical security testing modules

## Technologies Used

- PHP
- MySQL
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP

## Local Installation

1. Install XAMPP.
2. Copy the project into `htdocs/security-lab`.
3. Start Apache and MySQL.
4. Create a MySQL database named `secure_lab`.
5. Import `database/security_lab.sql` through phpMyAdmin.
6. Configure your database connection in `config/database.php`.
7. Visit `http://localhost/security-lab/`.

## Security Notice

This project is a learning environment and portfolio prototype, not a production-ready security platform.

All security testing should take place in a controlled local environment.

The SQL injection module uses a conceptual unsafe-query example; unsafe SQL execution is disabled in the public version.

Before production deployment, additional security review, configuration, testing, and hardening are required.

## Project Purpose

To develop practical skills in secure PHP development, database security, authentication, vulnerability awareness, and security monitoring.

## Author

Personal web security learning and portfolio project.

## Screenshots

### User Dashboard
![User Dashboard](assets/images/dashboard.png)

### Admin Dashboard
![Admin Dashboard](assets/images/admin-dashboard.png)

### Security Activity
![Security Activity](assets/images/security-activity.png)

### Learning Centre
![Learning Centre](assets/images/learning-centre.png)

### Security Testing Lab
![Security Testing Lab](assets/images/testing-lab.png)