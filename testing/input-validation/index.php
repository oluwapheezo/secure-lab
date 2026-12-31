<?php

$pageTitle = "Input Validation Testing | Secure Lab";
$basePath = "../../";

require_once "../../includes/session.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$errors = [];
$success = "";
$name = "";
$email = "";
$age = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $age = trim($_POST["age"] ?? "");

    // Validate name
    if ($name === "") {
    $errors[] = "Name is required.";
} elseif (strlen($name) < 2 || strlen($name) > 50) {
    $errors[] = "Name must contain between 2 and 50 characters.";
} elseif (!preg_match("/^[\p{L}\p{M} .'-]+$/u", $name)) {
    $errors[] = "Name contains invalid characters.";
}

    // Validate email
    if ($email === "") {
    $errors[] = "Email is required.";
} elseif (strlen($email) > 07 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address (maximum 150 characters).";
}
    }

    // Validate age
    if ($age === "") {
        $errors[] = "Age is required.";
    } elseif (
        filter_var($age, FILTER_VALIDATE_INT) === false ||
        (int)$age < 18 ||
        (int)$age > 100
    ) {
        $errors[] = "Age must be a whole number between 18 and 100.";
    }

    if (empty($errors)) {
        $success = "All inputs passed server-side validation!";
    }

require_once "../../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">PRACTICAL SECURITY LAB 05</p>

            <h1>Input Validation Testing</h1>

            <p>
                Learn how to validate user input on the server
                before accepting submitted information.
            </p>

        </div>

        <div class="lesson-content">

            <h2>Test Your Input</h2>

            <?php if (!empty($errors)): ?>

                <div class="error-message">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            <?php endif; ?>

            <?php if ($success !== ""): ?>

                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($name); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="text"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="age">Age</label>
                    <input
                        type="number"
                        id="age"
                        name="age"
                        min="18"
                        max="100"
                        value="<?php echo htmlspecialchars($age); ?>"
                        required
                    >
                </div>

                <button type="submit" class="auth-button">
                    Validate Input
                </button>

            </form>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Browser-side validation improves usability,
                but server-side validation is essential because
                browser checks can be bypassed.

            </div>

            <a href="../index.php" class="primary-button">
                Back to Testing Lab
            </a>

        </div>

    </div>

</main>

<?php require_once "../../includes/footer.php"; ?>