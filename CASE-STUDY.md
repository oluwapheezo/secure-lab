# Secure Lab — Project Case Study

## 1. Project Overview

**Project:** Secure Lab  
**Category:** Web Development / Web Application Security  
**Developer:** Independent Developer  
**Status:** Working learning and portfolio prototype  
**Repository:** https://github.com/oluwapheezo/secure-lab  
**Technologies:** PHP, MySQL, PDO, HTML5, CSS3, JavaScript, XAMPP

Secure Lab is a web security learning environment developed to explore, implement and demonstrate practical security techniques in PHP and MySQL applications.

The project combines application development, authentication, database protection, security monitoring and practical learning modules in one platform.

## 2. The Problem

Web applications can be exposed to security risks when authentication, database queries, user input, sessions and access permissions are not handled correctly.

I wanted to develop a practical environment where I could understand these risks, implement appropriate protections and test the results rather than relying exclusively on theoretical learning.

## 3. Project Objectives

The main objectives were to:

- Develop a functional PHP and MySQL application.
- Implement secure user registration and authentication.
- Protect application forms against CSRF.
- Apply password hashing and verification.
- Practise secure database access using PDO.
- Demonstrate input validation and XSS prevention.
- Monitor authentication activity.
- Build administrative account-management functionality.
- Create practical security learning and testing modules.

## 4. Technologies and Tools

| Technology | Application |
|---|---|
| PHP | Backend application logic |
| MySQL | Data storage |
| PDO | Database access and prepared statements |
| HTML5 | Page structure |
| CSS3 | Interface styling |
| JavaScript | Frontend functionality |
| XAMPP | Local development environment |
| Git | Version control |
| GitHub | Source code hosting and documentation |

## 5. Key Features Implemented

### Authentication and Account Management
- User registration and login.
- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- Session management and session ID regeneration.
- CSRF token validation.

### Account Protection
- Failed login attempt tracking.
- Temporary account lockout after five failed attempts.
- Automatic lockout expiry after 15 minutes.
- Security event recording.

### Database Security
- PDO database connections.
- Prepared statements for database queries.
- Input validation.
- Database error logging.

### Security Monitoring
- User dashboard.
- Login activity monitoring.
- Successful and failed login records.
- Security activity history.
- Administrative monitoring dashboard.

### Learning Centre
Six learning topics:

1. SQL Injection
2. Cross-Site Scripting (XSS)
3. Password Security
4. Session Security
5. Input Validation
6. Database Security

### Practical Testing Modules
Six corresponding testing and demonstration modules designed for a controlled local environment.

## 6. Challenges and Solutions

### Challenge: Repeated Failed Login Attempts

**Solution:** Implemented failed-login tracking and a temporary account lockout mechanism. The feature was tested using a separate test account.

### Challenge: Database Query Protection

**Solution:** Used PDO prepared statements to separate SQL instructions from user-supplied values.

### Challenge: Session Protection

**Solution:** Centralised session configuration and implemented strict session mode, HTTP-only cookies, SameSite cookie settings and session ID regeneration after login.

### Challenge: Cross-Site Scripting Prevention

**Solution:** Applied `htmlspecialchars()` to user-controlled output to prevent submitted content from being interpreted as HTML or JavaScript.

### Challenge: Security Monitoring

**Solution:** Developed a security logging system and dashboards to monitor authentication events and account activity.

## 7. Testing and Verification

The following functionality was tested in the local development environment:

- User registration and duplicate email handling.
- Successful and unsuccessful login.
- Five-attempt account lockout.
- Database recording of failed login and account lockout events.
- Automatic account unlock after the lockout period.
- User logout and protected dashboard access.
- Administrative account unlocking.
- Input validation.
- Database search using prepared statements.
- Session security demonstration.
- Output escaping in the XSS module.

These were functional checks and code reviews, not a formal penetration test or independent security assessment.

## 8. What I Learned

Building Secure Lab strengthened my practical understanding of:

- PHP backend development.
- MySQL database integration.
- Authentication workflows.
- Password security.
- Session management.
- CSRF protection.
- SQL injection prevention.
- XSS prevention.
- Role-based access control.
- Security logging and monitoring.
- Debugging and testing.
- Git and GitHub version control.

It also taught me how to approach application development as a sequence of small, testable improvements.

## 9. Current Limitations and Future Improvements

Secure Lab is currently a learning and portfolio prototype. It has not been independently audited or hardened for production use.

Future improvements include:

- Automated application tests.
- Rate limiting and additional authentication safeguards.
- Stronger production session and deployment configuration.
- More comprehensive security testing.
- Improved administrative audit trails.
- Deployment documentation.
- Expanded security learning exercises.
- Accessibility and interface improvements.

The intentionally unsafe SQL execution example is disabled in the public version.

## 10. Project Links

**GitHub Repository:**  
https://github.com/oluwapheezo/secure-lab

**Project Screenshots:**  
Available in the repository README.

---

## Conclusion

Secure Lab represents a practical step in my development journey as a web developer.

I designed and implemented the application myself, working through its architecture, authentication, database integration, security controls, testing modules and documentation.

My goal is to continue improving the platform while developing stronger skills in secure web application engineering.