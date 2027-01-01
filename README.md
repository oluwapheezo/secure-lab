# Secure Lab 🔐

A PHP and MySQL web security learning environment built to practise, implement, test, and demonstrate secure web application development.

## 📌 Project Overview

Secure Lab is a hands-on web security learning and portfolio project focused on understanding common web application vulnerabilities and implementing practical security measures.

The application demonstrates secure authentication, session management, database protection, input validation, security monitoring, and practical security testing using PHP and MySQL.

## ✨ Features

### Authentication and Account Security
- User registration and login.
- Secure password hashing and verification.
- Session management and session ID regeneration.
- CSRF protection.
- Input validation.
- Temporary account lockout after failed login attempts.

### Database and Application Security
- SQL injection prevention using PDO prepared statements.
- XSS prevention through output escaping.
- Secure database interaction.
- Security event logging.

### Security Monitoring and Administration
- Failed login monitoring.
- Security activity dashboard.
- User account management.
- Administrative dashboard.
- Security event history.

### Practical Learning Environment
- Security learning centre.
- Practical security testing modules.
- Demonstrations of common web security concepts.

## 🛠️ Technologies Used

- PHP
- MySQL
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP

## ⚙️ Local Installation

1. Install [XAMPP](https://www.apachefriends.org/).
2. Copy the project into your XAMPP `htdocs` directory:

   `htdocs/security-lab`

3. Start Apache and MySQL.
4. Create a MySQL database named `secure_lab`.
5. Import `database/security_lab.sql` using phpMyAdmin.
6. Configure your database connection in `config/database.php`.
7. Open the application in your browser:

   `http://localhost/security-lab/`

## 🔒 Security Notice

Secure Lab is a personal learning environment and portfolio prototype. It is not a production-ready security platform.

- Security testing should only take place in controlled local environments.
- The SQL injection module uses a conceptual unsafe-query example; unsafe SQL execution is disabled in the public version.
- Production deployment would require additional security review, configuration, testing, and hardening.

## 🎯 Project Objectives

- Develop practical PHP and MySQL development skills.
- Understand common web application vulnerabilities.
- Implement secure authentication and session handling.
- Practise database security and input validation.
- Build an understanding of security monitoring and event logging.

## 📸 Screenshots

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

## 👨‍💻 Author

**Oluwapheezo**

- GitHub: [@oluwapheezo](https://github.com/oluwapheezo)
- Portfolio: [Visit my portfolio](https://olaportforlio.netlify.app/)
- LinkedIn: [Connect with me](https://www.linkedin.com/in/olamilekan-animashaun-13b44b152/)

---

*Building practical web applications while learning and applying secure development principles.*
