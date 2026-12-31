
<?php

$pageTitle = "Password Security | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">SECURITY LESSON 03</p>

            <h1>Password Security</h1>

            <p>
                Learn how applications protect user passwords
                through hashing and verification.
            </p>

        </div>

        <div class="lesson-content">

            <h2>1. What is password hashing?</h2>

            <p>
                Password hashing converts a password into a
                one-way cryptographic hash. Applications store
                the hash instead of the original password.
            </p>

            <h2>2. Why is password hashing important?</h2>

            <p>
                If a database is exposed, properly hashed
                passwords are much safer than passwords stored
                as plain text.
            </p>

            <h2>3. How PHP protects passwords</h2>

            <p>
                PHP provides password_hash() to generate
                password hashes and password_verify() to
                check passwords during login.
            </p>

            <div class="code-example">

                <h3>Example: Hashing a password</h3>

                <pre><code>$password = "ExamplePassword123";

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);</code></pre>

                <h3>Example: Verifying a password</h3>

                <pre><code>if (password_verify(
    $password,
    $hashedPassword
)) {
    echo "Password is correct.";
}</code></pre>

            </div>

            <div class="lesson-note">
                <strong>Security reminder:</strong>
                Never store real user passwords as plain text.
                Use secure password hashing and verification.
            </div>

            <a href="index.php" class="primary-button">
                Back to Learning Centre
            </a>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>
