<?php

$pageTitle = "Session Security | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">SECURITY LESSON 05</p>

            <h1>Session Security</h1>

            <p>
                Learn how web applications manage authenticated
                users and protect their sessions.
            </p>

        </div>

        <div class="lesson-content">

            <h2>1. What is a PHP session?</h2>

            <p>
                A session allows a web application to maintain
                information about a user across multiple page
                requests. PHP stores session data on the server
                and uses a session identifier to associate
                requests with that data.
            </p>

            <h2>2. Why is session security important?</h2>

            <p>
                If someone obtains another user's session
                identifier, they may be able to impersonate
                that user. This is known as session hijacking.
            </p>

            <h2>3. Starting a PHP session</h2>

            <p>
                Call session_start() before sending output
                to the browser.
            </p>

            <div class="code-example">

                <pre><code>&lt;?php

session_start();

$_SESSION["user_id"] = 10;
$_SESSION["user_name"] = "Demo User";

?&gt;</code></pre>

            </div>

            <h2>4. Regenerate the session ID</h2>

            <p>
                After successful authentication, regenerate
                the session identifier to help prevent
                session fixation attacks.
            </p>

            <div class="code-example">

                <pre><code>session_start();

session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];</code></pre>

            </div>

            <h2>5. Protect private pages</h2>

            <p>
                Check whether the user has an authenticated
                session before allowing access to private pages.
            </p>

            <div class="code-example">

                <pre><code>session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: ../auth/login.php");
    exit;

}</code></pre>

            </div>

            <h2>6. Secure logout</h2>

            <p>
                When a user logs out, clear their session data
                and destroy the server-side session.
            </p>

            <div class="code-example">

                <pre><code>session_start();

$_SESSION = [];

session_destroy();</code></pre>

            </div>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Use HTTPS, secure session-cookie settings,
                session ID regeneration after authentication,
                and proper session expiration.

            </div>

            <a href="index.php" class="primary-button">
                Back to Learning Centre
            </a>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>