<?php

$pageTitle = "Database Security | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">SECURITY LESSON 06</p>

            <h1>Database Security</h1>

            <p>
                Learn how to protect databases, secure connections
                and prevent unauthorized access to stored information.
            </p>

        </div>

        <div class="lesson-content">

            <h2>1. What is database security?</h2>

            <p>
                Database security involves protecting stored
                information against unauthorized access,
                modification, disclosure and destruction.
            </p>

            <h2>2. Why is database security important?</h2>

            <p>
                Applications store important information such
                as user accounts, email addresses and transaction
                records. Poor database security can expose
                sensitive information.
            </p>

            <h2>3. Use secure database connections</h2>

            <p>
                PHP Data Objects (PDO) provides a consistent
                interface for connecting PHP applications
                to databases.
            </p>

            <div class="code-example">

                <h3>Example: PDO connection</h3>

                <pre><code>$pdo = new PDO(
    "mysql:host=localhost;dbname=secure_lab;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);</code></pre>

            </div>

            <h2>4. Use prepared statements</h2>

            <p>
                Prepared statements separate SQL instructions
                from user input, helping prevent SQL injection.
            </p>

            <div class="code-example">

                <pre><code>$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE email = :email"
);

$stmt->execute([
    "email" => $email
]);

$user = $stmt->fetch();</code></pre>

            </div>

            <h2>5. Protect database credentials</h2>

            <p>
                Never publish database passwords or private
                credentials in public repositories. Keep
                sensitive configuration outside publicly
                accessible web directories and use environment
                variables or protected configuration files.
            </p>

            <h2>6. Use appropriate database permissions</h2>

            <p>
                Applications should connect using database
                accounts with only the permissions they need.
                Avoid using database administrator accounts
                for ordinary application operations.
            </p>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Use prepared statements, protect credentials,
                restrict database permissions and avoid exposing
                raw database errors to visitors.

            </div>

            <a href="index.php" class="primary-button">
                Back to Learning Centre
            </a>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>