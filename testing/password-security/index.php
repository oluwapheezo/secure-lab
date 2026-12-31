<?php

$pageTitle = "Password Security Testing | Secure Lab";
$basePath = "../../";

$hashedPassword = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";
    $action = $_POST["action"] ?? "";

    if ($password === "") {

        $message = "Please enter a demonstration password.";

    } elseif ($action === "hash") {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $message = "Password hash generated successfully.";

    } elseif ($action === "verify") {

        $storedHash = $_POST["stored_hash"] ?? "";

        if (password_verify($password, $storedHash)) {

            $message = "Password verification successful!";

        } else {

            $message = "Password verification failed.";

        }

        $hashedPassword = $storedHash;
    }
}

require_once "../../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">PRACTICAL SECURITY LAB 02</p>

            <h1>Password Security Testing</h1>

            <p>
                Experiment with password hashing and verification
                using PHP's built-in password security functions.
            </p>

        </div>

        <div class="lesson-content">

            <h2>Generate a Password Hash</h2>

            <form method="POST">

                <div class="form-group">

                    <label for="password">
                        Demonstration Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter a sample password"
                        required
                    >

                </div>

                <button
                    type="submit"
                    name="action"
                    value="hash"
                    class="auth-button"
                >
                    Generate Hash
                </button>

            </form>

            <?php if ($message): ?>

                <div class="lesson-note">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>

            <?php if ($hashedPassword): ?>

                <h2>Generated Password Hash</h2>

                <div class="code-example">

                    <pre><?php echo htmlspecialchars($hashedPassword); ?></pre>

                </div>

                <h2>Verify Password</h2>

                <form method="POST">

                    <input
                        type="hidden"
                        name="stored_hash"
                        value="<?php echo htmlspecialchars($hashedPassword); ?>"
                    >

                    <div class="form-group">

                        <label for="verify-password">
                            Enter Password Again
                        </label>

                        <input
                            type="password"
                            id="verify-password"
                            name="password"
                            placeholder="Enter password to verify"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        name="action"
                        value="verify"
                        class="auth-button"
                    >
                        Verify Password
                    </button>

                </form>

            <?php endif; ?>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Never store plain-text passwords.
                Use password_hash() to generate hashes
                and password_verify() to verify passwords.

            </div>

            <a href="../index.php" class="primary-button">
                Back to Testing Lab
            </a>

        </div>

    </div>

</main>

<?php require_once "../../includes/footer.php"; ?>