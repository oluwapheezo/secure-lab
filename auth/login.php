
<?php

require_once "../includes/session.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$pageTitle = "Login | Secure Lab";
$basePath = "../";

require_once "../config/database.php";

function logSecurityEvent($pdo, $userId, $eventType, $description) {

    $stmt = $pdo->prepare(
        "INSERT INTO security_logs
        (user_id, event_type, description, ip_address)
        VALUES (:user_id, :event_type, :description, :ip_address)"
    );

    $stmt->execute([
        "user_id" => $userId,
        "event_type" => $eventType,
        "description" => $description,
        "ip_address" => $_SERVER["REMOTE_ADDR"] ?? null
    ]);
}


$errors = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
    !isset($_POST["csrf_token"]) ||
    !is_string($_POST["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
        $errors[] = "Invalid form submission. Please refresh and try again.";

    } else {

        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($email === "" || $password === "") {

    $errors[] = "Please enter your email and password.";

} elseif (
    strlen($email) > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    $errors[] = "Invalid email address or password.";

} elseif (strlen($password) > 4096) {

    $errors[] = "Invalid email address or password.";

} else {

            $stmt = $pdo->prepare(
                "SELECT id, full_name, email, password,
                        failed_login_attempts, locked_until
                 FROM users
                 WHERE email = :email"
            );

            $stmt->execute([
                "email" => $email
            ]);

            $user = $stmt->fetch();

            if (!$user) {

                logSecurityEvent(
                    $pdo,
                    null,
                    "login_failed",
                    "Failed login attempt."
                );

                $errors[] = "Invalid email address or password.";

            } else {

                $failedAttempts = (int) $user["failed_login_attempts"];

                if (
                    !empty($user["locked_until"]) &&
                    strtotime($user["locked_until"]) > time()
                ) {

                    $errors[] = "Your account is temporarily locked. Please try again later.";

                } else {

                    if (!empty($user["locked_until"])) {

                        $resetStmt = $pdo->prepare(
                            "UPDATE users
                             SET failed_login_attempts = 0,
                                 locked_until = NULL
                             WHERE id = :id"
                        );

                        $resetStmt->execute([
                            "id" => $user["id"]
                        ]);

                        $failedAttempts = 0;
                    }

                    if (password_verify($password, $user["password"])) {

                        $resetStmt = $pdo->prepare(
                            "UPDATE users
                             SET failed_login_attempts = 0,
                                 locked_until = NULL
                             WHERE id = :id"
                        );

                        $resetStmt->execute([
                            "id" => $user["id"]
                        ]);

                        logSecurityEvent(
                            $pdo,
                            $user["id"],
                            "login_success",
                            "User logged in successfully."
                        );

                        session_regenerate_id(true);

                        $_SESSION["user_id"] = $user["id"];
                        $_SESSION["user_name"] = $user["full_name"];
                        $_SESSION["user_email"] = $user["email"];

                        header("Location: ../dashboard/index.php");
                        exit;

                    } else {

                        $failedAttempts++;

                        if ($failedAttempts >= 5) {

    $lockStmt = $pdo->prepare(
        "UPDATE users
         SET failed_login_attempts = :attempts,
             locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE)
         WHERE id = :id"
    );

    

} else {

    $lockStmt = $pdo->prepare(
        "UPDATE users
         SET failed_login_attempts = :attempts
         WHERE id = :id"
    );

    $lockStmt->execute([
        "attempts" => $failedAttempts,
        "id" => $user["id"]
    ]);

    $errors[] = "Invalid email address or password.";
}

logSecurityEvent(
    $pdo,
    $user["id"],
    "login_failed",
    "Failed login attempt."
);

                        $lockStmt->execute([
                            "attempts" => $failedAttempts,
                            "id" => $user["id"]
                        ]);

                        logSecurityEvent(
                            $pdo,
                            $user["id"],
                            "login_failed",
                            "Failed login attempt."
                        );
                    }
                }
            }
        }
    }
}


?>

<?php require_once "../includes/header.php"; ?>

<main class="auth-section">

    <div class="auth-container">

        <h1>Welcome Back</h1>

        <p class="auth-description">
            Login to continue your Secure Lab journey.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="message error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

        <input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Login
            </button>

        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>
