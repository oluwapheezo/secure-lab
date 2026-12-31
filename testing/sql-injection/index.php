<?php

$pageTitle = "SQL Injection Testing Lab | Secure Lab";
$basePath = "../../";

// Restrict this intentionally vulnerable demonstration to localhost.
$allowedHosts = ["localhost", "127.0.0.1"];

if (!in_array($_SERVER["HTTP_HOST"] ?? "", $allowedHosts, true)) {
    http_response_code(403);
    exit("This security demonstration is only available locally.");
}

require_once "../../config/database.php";

// SQL Injection demonstration

$search = "";
$unsafeResults = [];
$safeResults = [];
$unsafeError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $search = trim($_POST["search"] ?? "");

    // Conceptual demonstration: unsafe SQL construction is not executed.
$unsafeError = "Unsafe SQL construction is disabled in this public version.";

    // Protected query using a prepared statement.
    $stmt = $pdo->prepare(
        "SELECT id, full_name, email
         FROM sql_demo_users
         WHERE full_name = :name"
    );

    $stmt->execute([
        "name" => $search
    ]);

    $safeResults = $stmt->fetchAll();
}

require_once "../../includes/header.php";

?>

<main class="learning-section">

    <div class="container">

        <div class="learning-hero">

            <p class="eyebrow">PRACTICAL SECURITY LAB 01</p>

            <h1>SQL Injection Testing</h1>

            <p>
                Experiment with database queries in a controlled
                environment and learn how prepared statements
                protect applications.
            </p>

        </div>

        <div class="lesson-content">

        <h2>Search Demo Users</h2>

<p>
    Enter a name or email address to search the
    fictional demonstration database.
</p>

<form method="POST" action="">

    <div class="form-group">

        <label for="search">Search users</label>

        <input
            type="text"
            id="search"
            name="search"
            placeholder="Enter name or email"
            required
        >

    </div>

    <button type="submit" class="auth-button">
        Search Users
    </button>

</form>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

    <div class="testing-results">

        <div class="unsafe-results">

            <h2>Unsafe Query Results</h2>

            <?php if ($unsafeError): ?>

                <p><?php echo htmlspecialchars($unsafeError); ?></p>

            <?php elseif (count($unsafeResults) > 0): ?>

                <?php foreach ($unsafeResults as $user): ?>

                    <p>
                        <?php echo htmlspecialchars($user["full_name"]); ?>
                        -
                        <?php echo htmlspecialchars($user["email"]); ?>
                    </p>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No matching users found.</p>

            <?php endif; ?>

        </div>

        <div class="safe-results">

            <h2>Protected Query Results</h2>

            <?php if (count($safeResults) > 0): ?>

                <?php foreach ($safeResults as $user): ?>

                    <p>
                        <?php echo htmlspecialchars($user["full_name"]); ?>
                        -
                        <?php echo htmlspecialchars($user["email"]); ?>
                    </p>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No matching users found.</p>

            <?php endif; ?>

        </div>

    </div>

    <div class="lesson-content">

    <h2>Security Analysis</h2>

    <p>
        Our experiment demonstrates the difference between
        directly inserting user input into an SQL query
        and using prepared statements.
    </p>

    <div class="unsafe-results">

        <h3>Unsafe Query</h3>

        <p>
            The unsafe query combines user input directly
            with SQL instructions. Special characters in
            the input can change how the query is interpreted.
        </p>

        <strong>Risk: SQL Injection</strong>

    </div>

    <div class="safe-results">

        <h3>Protected Query</h3>

        <p>
            The prepared statement separates SQL instructions
            from submitted values. The database treats the
            search value as data.
        </p>

        <strong>Protection: Parameterized Queries</strong>

    </div>

    <div class="lesson-note">

        <strong>What we learned:</strong>

        Always use PDO prepared statements when handling
        user input in database queries.

    </div>

</div>

<?php endif; ?>

            <h2>Demo User Database</h2>

            <p>
                The following fictional accounts are available
                for our security demonstration.
            </p>

            <?php

            $stmt = $pdo->query(
                "SELECT id, full_name, email
                 FROM sql_demo_users
                 ORDER BY id ASC"
            );

            $demoUsers = $stmt->fetchAll();

            ?>

            <div class="activity-table">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($demoUsers as $demoUser): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($demoUser["id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($demoUser["full_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($demoUser["email"]); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="lesson-note">

                <strong>Important:</strong>

                These are fictional records created specifically
                for this local testing exercise.

            </div>

            <a href="../../dashboard/index.php" class="primary-button">
                Back to Dashboard
            </a>

        </div>

    </div>

</main>

<?php require_once "../../includes/footer.php"; ?>