<?php

$pageTitle = "Cross-Site Scripting | Secure Lab";
$basePath = "../";

require_once "../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">SECURITY LESSON 02</p>

            <h1>Cross-Site Scripting (XSS)</h1>

            <p>
                Learn how malicious scripts can enter web pages
                and how to protect applications from XSS attacks.
            </p>

        </div>

        <div class="lesson-content">

            <h2>1. What is Cross-Site Scripting?</h2>

            <p>
                Cross-Site Scripting (XSS) is a web security
                vulnerability that allows untrusted content
                to execute as script in another user's browser.
            </p>

            <h2>2. Why is XSS dangerous?</h2>

            <p>
                XSS can allow attackers to manipulate page content,
                perform actions in a user's session, or trick
                visitors into interacting with malicious content.
            </p>

            <h2>3. An unsafe PHP example</h2>

            <p>
                The following code displays user input without
                escaping it. This is unsafe when the input is
                interpreted as HTML.
            </p>

            <div class="code-example">

                <pre><code>$name = $_POST["name"];

echo $name;</code></pre>

            </div>

            <h2>4. How to prevent XSS in PHP</h2>

            <p>
                Use htmlspecialchars() when displaying untrusted
                text in an HTML context. It converts special
                characters into HTML entities.
            </p>

            <div class="code-example">

                <h3>Safer PHP example</h3>

                <pre><code>$name = $_POST["name"] ?? "";

echo htmlspecialchars(
    $name,
    ENT_QUOTES,
    "UTF-8"
);</code></pre>

            </div>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Validate input where appropriate and escape
                untrusted output for its intended context.
                htmlspecialchars() is useful for HTML text
                and quoted HTML attributes, but other contexts
                require different protections.

            </div>

            <a href="index.php" class="primary-button">
                Back to Learning Centre
            </a>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>