
<?php

require_once "../includes/session.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$pageTitle = "Create Account | Secure Lab";
$basePath = "../";

require_once "../config/database.php";

$errors = [];
$success = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {

        $errors[] = "Invalid form submission. Please refresh and try again.";

    } else {

        $fullName = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        // Validate full name
        if ($fullName === "") {
            $errors[] = "Full name is required.";
        } elseif (strlen($fullName) < 2 || strlen($fullName) > 100) {
            $errors[] = "Full name must be between 2 and 100 characters.";
        }

        // Validate email
        if ($email === "") {
            $errors[] = "Email address is required.";
        } elseif (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = "Please enter a valid email address (maximum 150 characters).";
        }

        // Validate password
        if ($password === "") {
            $errors[] = "Password is required.";
        } elseif (strlen($password) < 8) {
            $errors[] = "Password must contain at least 8 characters.";
        } elseif (strlen($password) > 4096) {
            $errors[] = "Password is too long.";
        }

        if (empty($errors)) {

            try {

                $checkEmail = $pdo->prepare(
                    "SELECT id FROM users WHERE email = :email"
                );

                $checkEmail->execute([
                    "email" => $email
                ]);

                if ($checkEmail->fetch()) {

                    $errors[] = "This email address is already registered.";

                } else {

                    $hashedPassword = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $insertUser = $pdo->prepare(
                        "INSERT INTO users (full_name, email, password)
                         VALUES (:full_name, :email, :password)"
                    );

                    $insertUser->execute([
                        "full_name" => $fullName,
                        "email" => $email,
                        "password" => $hashedPassword
                    ]);

                    $success = "Account created successfully!";

                }

            } catch (PDOException $e) {

                if ($e->getCode() === "23000") {
                    $errors[] = "This email address is already registered.";
                } else {
                    error_log("Registration error: " . $e->getMessage());
                    $errors[] = "Unable to create your account. Please try again.";
                }

            }
        }
    }
}

require_once "../includes/header.php";

?>

<main class="auth-section">

    <div class="auth-container">

        <h1>Create Your Account</h1>

        <p class="auth-description">
            Join Secure Lab and start learning web security.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="message error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success-message">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">

        <input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name"
                       name="full_name"
                       placeholder="Enter your full name"
                       value="<?php echo htmlspecialchars($_POST["full_name"] ?? ""); ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email"
                       name="email"
                       placeholder="Enter your email address"
                       value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password"
                       name="password"
                       placeholder="Create a password"
                       required>
            </div>

            <button type="submit" class="auth-button">
                Create Account
            </button>

        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>