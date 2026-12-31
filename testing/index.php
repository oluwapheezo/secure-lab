<?php

$pageTitle = "Security Testing Lab | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">PRACTICAL SECURITY ENVIRONMENT</p>

            <h1>Security Testing Lab</h1>

            <p>
                Explore practical web security demonstrations
                and learn how to identify and prevent common
                application vulnerabilities.
            </p>

        </div>

        <div class="learning-grid">

            <div class="learning-card">

                <h3>SQL Injection</h3>

                <p>
                    Understand SQL injection vulnerabilities
                    and practise protecting database queries.
                </p>

                

                <a href="sql-injection/index.php"
                   class="primary-button">
                    Open Lab
                </a>

            </div>

            <div class="learning-card">

    <h3>Password Security</h3>

    <p>
        Generate password hashes and practise
        password verification using PHP.
    </p>

    

    <a href="password-security/index.php"
       class="primary-button">
        Open Lab
    </a>

</div>

            

            <div class="learning-card">

                <h3>XSS Testing</h3>

                <p>
                    Explore session management and
                    authentication protection.
                </p>

                <a href="xss/index.php" class="primary-button">
                    Open Lab
                </a>

            </div>

            <div class="learning-card">

                <h3>Session Security</h3>

                <p>
                    Practise validating submitted information
                    before processing it.
                </p>

                <a href="session-security/index.php" class="primary-button">
                    Open Lab
                </a>

            </div>

            <div class="learning-card">

                <h3>Input Validation</h3>

                <p>
                    Practise validating submitted information
                    before processing it.
                </p>

                <a href="input-validation/index.php" class="primary-button">
                    Open Lab
                </a>

            </div>

            <div class="learning-card">

    <h3>Database Security</h3>

    <p>
        Learn how prepared statements and secure
        database queries protect web applications.
    </p>

    

    <a href="database-security/index.php"
       class="primary-button">
        Open Lab
    </a>

</div>

        </div>

        <div style="margin-top: 35px;">

            <a href="../dashboard/index.php"
               class="primary-button">
                Back to Dashboard
            </a>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>