
<?php

$pageTitle = "Learning Centre | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">
            <p class="eyebrow">SECURE LAB ACADEMY</p>

            <h1>Learn Web Security</h1>

            <p>
                Understand common web vulnerabilities, learn how
                they work and discover how to protect your applications.
            </p>
        </div>

        <div class="learning-grid">

            <div class="learning-card">
    <h3>SQL Injection</h3>

    <p>
        Understand SQL injection vulnerabilities and learn
        how prepared statements protect databases.
    </p>

    <span class="lesson-status">Available</span>

    <a href="sql-injection.php" class="primary-button">
        Start Lesson
    </a>
</div>
            <div class="learning-card">
    <h3>Cross-Site Scripting (XSS)</h3>

    <p>
        Learn how XSS vulnerabilities work and how to
        protect web pages from malicious scripts.
    </p>

    <span class="lesson-status">Available</span>

    <a href="xss.php" class="primary-button">
        Start Lesson
    </a>
</div>

            <div class="learning-card">
                       
            <h3>Password Security</h3>

                <p>
                    Learn how to protect user passwords using
                    secure hashing and verification.
                </p>

                <span class="lesson-status">Available</span>

                <a href="password-security.php" class="primary-button">
                    Start Lesson
                </a>
            </div>

            <div class="learning-card">
    <h3>Session Security</h3>

    <p>
        Learn how PHP sessions work and how to protect
        authenticated users.
    </p>

    <span class="lesson-status">Available</span>

    <a href="session-security.php" class="primary-button">
        Start Lesson
    </a>
</div>

            <div class="learning-card">
    <h3>Input Validation</h3>

    <p>
        Learn how to validate user input and protect
        application forms from unexpected data.
    </p>

    <span class="lesson-status">Available</span>

    <a href="input-validation.php" class="primary-button">
        Start Lesson
    </a>
</div>

            <div class="learning-card">
    <h3>Database Security</h3>

    <p>
        Learn how to secure database connections,
        protect credentials and manage database permissions.
    </p>

    <span class="lesson-status">Available</span>

    <a href="database-security.php" class="primary-button">
        Start Lesson
    </a>
</div>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>
