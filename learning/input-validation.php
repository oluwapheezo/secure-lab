<?php

$pageTitle = "Input Validation | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">SECURITY LESSON 04</p>

            <h1>Input Validation</h1>

            <p>
                Learn how to check user-submitted information
                before processing it in a web application.
            </p>

        </div>

        <div class="lesson-content">

            <h2>1. What is input validation?</h2>

            <p>
                Input validation is the process of checking
                whether information submitted by a user meets
                the requirements expected by an application.
            </p>

            <h2>2. Why is input validation important?</h2>

            <p>
                Without proper validation, applications may
                accept incomplete, incorrectly formatted or
                unexpected information.
            </p>

            <h2>3. Validate an email address in PHP</h2>

            <p>
                PHP provides filter_var() to check whether
                an email address has a valid format.
            </p>

            <div class="code-example">

                <pre><code>$email = $_POST["email"] ?? "";

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo "Valid email address.";

} else {

    echo "Invalid email address.";

}</code></pre>

            </div>

            <h2>4. Check required fields</h2>

            <p>
                Applications should check that required fields
                are not empty before processing submitted data.
            </p>

            <div class="code-example">

                <pre><code>$fullName = trim($_POST["full_name"] ?? "");

if ($fullName === "") {

    echo "Full name is required.";

} else {

    echo "Input received.";

}</code></pre>

            </div>

            <h2>5. Validate password length</h2>

            <p>
                Password requirements should be checked on
                the server, even if the form also has
                browser-side validation.
            </p>

            <div class="code-example">

                <pre><code>$password = $_POST["password"] ?? "";

if (strlen($password) < 8) {

    echo "Password must be at least 8 characters.";

} else {

    echo "Password length accepted.";

}</code></pre>

            </div>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Always validate information on the server.
                Browser-side validation improves user experience
                but can be bypassed.

            </div>

            <a href="index.php" class="primary-button">
                Back to Learning Centre
            </a>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>