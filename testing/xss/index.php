<?php

$pageTitle = "XSS Testing | Secure Lab";
$basePath = "../../";

$input = "";
$safeOutput = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $input = $_POST["user_input"] ?? "";

    $safeOutput = htmlspecialchars(
        $input,
        ENT_QUOTES,
        "UTF-8"
    );
}

require_once "../../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">PRACTICAL SECURITY LAB 03</p>

            <h1>Cross-Site Scripting Testing</h1>

            <p>
                Compare unsafe HTML output with safely
                escaped output in a controlled environment.
            </p>

        </div>

        <div class="lesson-content">

            <h2>Enter Demonstration Input</h2>

            <form method="POST">

                <div class="form-group">

                    <label for="user_input">
                        Sample Text
                    </label>

                    <textarea
                        id="user_input"
                        name="user_input"
                        rows="4"
                        placeholder="Enter sample text..."
                        required
                    ><?php echo htmlspecialchars($input, ENT_QUOTES, "UTF-8"); ?></textarea>

                </div>

                <button type="submit" class="auth-button">
                    Test Input
                </button>

            </form>

            <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

                <div class="unsafe-results">

                    <h2>Unsafe Output — Demonstration Only</h2>

                    <p>
                         This section explains how unescaped
user input can create XSS vulnerabilities.
For safety, submitted input is escaped
even in this demonstration..
                    </p>

                    <pre><?php echo htmlspecialchars($input, ENT_QUOTES, "UTF-8"); ?></pre>

                </div>

                <div class="safe-results">

                    <h2>Safe Output — HTML Escaping Applied</h2>

                    <p>
                        <?php echo $safeOutput; ?>
                    </p>

                </div>

            <?php endif; ?>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Always escape untrusted content before displaying
                it in an HTML page. Use the appropriate encoding
                for the context in which the data is displayed.

            </div>

            <a href="../index.php" class="primary-button">
                Back to Testing Lab
            </a>

        </div>

    </div>

</main>

<?php require_once "../../includes/footer.php"; ?>