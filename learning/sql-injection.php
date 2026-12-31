<?php

$pageTitle = "SQL Injection | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">SECURITY LESSON 01</p>

            <h1>SQL Injection</h1>

            <p>
                Understand how SQL injection happens and how
                prepared statements help protect databases.
            </p>

        </div>

        <div class="lesson-content">

            <h2>1. What is SQL Injection?</h2>

            <p>
                SQL Injection is a security vulnerability that
                occurs when an application places untrusted user
                input directly into an SQL query.
            </p>

            <p>
                An attacker may manipulate the query and cause
                the database to perform unintended actions.
            </p>

            <h2>2. Why is SQL Injection dangerous?</h2>

            <p>
                Poorly protected applications may expose sensitive
                information, allow unauthorized access, or permit
                unwanted changes to database records.
            </p>

            <h2>3. An unsafe PHP example</h2>

            <p>
                The following example is intentionally unsafe.
                It combines user input directly with an SQL query.
            </p>

            <div class="code-example">

                <pre><code>$email = $_POST["email"];

$sql = "SELECT * FROM users
        WHERE email = '$email'";</code></pre>

            </div>

            <h2>4. How prepared statements protect us</h2>

            <p>
                Prepared statements separate SQL instructions
                from user-supplied values. This prevents input
                from being interpreted as part of the SQL command.
            </p>

            <div class="code-example">

                <h3>Safer PHP example using PDO</h3>

                <pre><code>$email = $_POST["email"];

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE email = :email"
);

$stmt->execute([
    "email" => $email
]);

$user = $stmt->fetch();</code></pre>

            </div>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Always use prepared statements when working
                with user input in database queries.

            </div>

            <a href="index.php" class="primary-button">
                Back to Learning Centre
            </a>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>