<?php

require_once "../../includes/session.php";

$pageTitle = "Session Security Testing | Secure Lab";
$basePath = "../../";

if (!isset($_SESSION["demo_user"])) {
    $_SESSION["demo_user"] = "Secure Lab Demo User";
    session_regenerate_id(true);
}

require_once "../../includes/header.php";

?>


<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">PRACTICAL SECURITY LAB 04</p>

            <h1>Session Security Testing</h1>

            <p>
                Learn how PHP sessions work and how to
                protect pages using session authentication.
            </p>

        </div>

        <div class="lesson-content">

    <h2>Session Security Demonstration</h2>

    <?php
    if (session_status() === PHP_SESSION_NONE) {
        
    }

    
    ?>

    <div class="safe-results">

        <h3>Session Status</h3>

        <p>
            <strong>Status:</strong> Active
        </p>

        <p>
            <strong>Demo User:</strong>
            <?php echo htmlspecialchars($_SESSION["demo_user"]); ?>
        </p>

        <p>
            <strong>Session Token:</strong>
            Hidden for security reasons.
        </p>

    </div>

    <p>
        Refresh this page. Your session should remain active
        while your browser keeps the session cookie.
    </p>

    <form method="POST">
        <button type="submit" name="destroy_session" class="auth-button">
            End Demo Session
        </button>
    </form>

    <?php
    if (isset($_POST["destroy_session"])) {
    unset($_SESSION["demo_user"]);

    echo "<p class='success-message'>Demo session ended. Refresh the page to start a new demo session.</p>";
}
    ?>

    <div class="lesson-note">

        <strong>Security reminder:</strong>

        Regenerate session IDs after authentication,
        protect restricted pages, and destroy sessions
        properly during logout.

    </div>

    <a href="../index.php" class="primary-button">
        Back to Testing Lab
    </a>

</div>

    </div>

</main>

<?php require_once "../../includes/footer.php"; ?>