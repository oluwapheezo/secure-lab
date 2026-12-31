<?php

$pageTitle = "Database Security Testing | Secure Lab";
$basePath = "../../";

require_once "../../includes/session.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require_once "../../config/database.php";

$search = "";
$results = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {

        $message = "Invalid form submission. Please refresh and try again.";

    } else {

        $search = trim($_POST["email"] ?? "");

        if ($search === "") {

            $message = "Please enter an email address.";

        } elseif (
            strlen($search) > 150 ||
            !filter_var($search, FILTER_VALIDATE_EMAIL)
        ) {

            $message = "Please enter a valid email address (maximum 150 characters).";

        } else {

            try {

                // Secure database query using a prepared statement
                $stmt = $pdo->prepare(
                    "SELECT id, full_name, email, created_at
                     FROM users
                     WHERE email = :email"
                );

                $stmt->execute([
                    "email" => $search
                ]);

                $results = $stmt->fetchAll();

                if (empty($results)) {
                    $message = "No matching account was found.";
                }

            } catch (PDOException $e) {

                error_log("Database security lab error: " . $e->getMessage());

                $message = "The database request could not be completed.";

            }
        }
    }
}

require_once "../../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">PRACTICAL SECURITY LAB 06</p>

            <h1>Database Security Testing</h1>

            <p>
                Learn how prepared statements and secure
                database queries protect web applications.
            </p>

        </div>

        <div class="lesson-content">

            <h2>Secure Database Search</h2>

            <p>
                Enter an email address from your Secure Lab
                registration records to test a secure database query.
            </p>

            <?php if ($message !== ""): ?>

                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>

            <form method="POST">

            <input
    type="hidden"
    name="csrf_token"
    value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
>

                <div class="form-group">

                    <label for="email">Registered Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($search); ?>"
                        required
                    >

                </div>

                <button type="submit" class="auth-button">
                    Search Database
                </button>

            </form>

            <?php if (!empty($results)): ?>

                <div class="safe-results">

                    <h3>Database Results</h3>

                    <?php foreach ($results as $user): ?>

                        <p>
                            <strong>Account ID:</strong>
                            <?php echo htmlspecialchars((string)$user["id"]); ?>
                        </p>

                        <p>
                            <strong>Full Name:</strong>
                            <?php echo htmlspecialchars($user["full_name"]); ?>
                        </p>

                        <p>
                            <strong>Email:</strong>
                            <?php echo htmlspecialchars($user["email"]); ?>
                        </p>

                        <p>
                            <strong>Registration Date:</strong>
                            <?php echo htmlspecialchars($user["created_at"]); ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="lesson-note">

                <strong>Security reminder:</strong>

                Always use prepared statements for database queries.
                Never build SQL queries by directly inserting
                untrusted user input.

            </div>

            <a href="../index.php" class="primary-button">
                Back to Testing Lab
            </a>

        </div>

    </div>

</main>

<?php require_once "../../includes/footer.php"; ?>