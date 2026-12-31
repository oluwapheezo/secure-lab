<?php

require_once "../includes/session.php";

$pageTitle = "Admin Dashboard | Secure Lab";
$basePath = "../";

require_once "../config/database.php";

// Protect admin dashboard.
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$roleStmt = $pdo->prepare(
    "SELECT role FROM users WHERE id = :id"
);

$roleStmt->execute([
    "id" => $_SESSION["user_id"]
]);

$userRole = $roleStmt->fetchColumn();

// Generate CSRF token for admin actions.
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Get total registered users.
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$totalUsers = (int) $stmt->fetchColumn();

// Get total security events.
$stmt = $pdo->query("SELECT COUNT(*) FROM security_logs");
$totalEvents = (int) $stmt->fetchColumn();

// Get failed login attempts.
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM security_logs
    WHERE event_type = 'login_failed'
");
$failedLogins = (int) $stmt->fetchColumn();

// Get total account unlock events.
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM security_logs
    WHERE event_type = 'account_unlocked'
");

$accountUnlocks = (int) $stmt->fetchColumn();

// Get locked accounts.
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM users
    WHERE locked_until > NOW()
");
$lockedAccounts = (int) $stmt->fetchColumn();

// Retrieve all registered users.
$userStmt = $pdo->query("
    SELECT id, full_name, email, role, created_at,
           failed_login_attempts, locked_until
    FROM users
    ORDER BY created_at DESC
");

$users = $userStmt->fetchAll();

// Retrieve recent security events across all users.
$eventStmt = $pdo->query("
    SELECT
        security_logs.event_type,
        security_logs.description,
        security_logs.ip_address,
        security_logs.created_at,
        users.full_name,
        users.email
    FROM security_logs
    LEFT JOIN users
        ON security_logs.user_id = users.id
    ORDER BY security_logs.created_at DESC
    LIMIT 20
");

$adminEvents = $eventStmt->fetchAll();

require_once "../includes/header.php";

?>

<main class="dashboard-section">

    <div class="container">

        <h1>Admin Dashboard</h1>

        <p>Secure Lab administration and security overview.</p>

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Total Users</h3>
                <p><?php echo $totalUsers; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Total Security Events</h3>
                <p><?php echo $totalEvents; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Failed Login Attempts</h3>
                <p><?php echo $failedLogins; ?></p>
            </div>

            <div class="dashboard-card">
                <h3>Currently Locked Accounts</h3>
                <p><?php echo $lockedAccounts; ?></p>
            </div>

            <div class="dashboard-card">
    <h3>Account Unlocks</h3>
    <h2 style="color: #2563eb;">
        <?php echo $accountUnlocks; ?>
    </h2>
</div>

        </div>

    </div>

    <section class="activity-container">

    <h2>Registered Users</h2>

    <div class="activity-table">

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Failed Attempts</th>
                    <th>Account Status</th>
                    <th>Registered</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($users as $user): ?>

                    <tr>
                        <td>
                            <?php echo htmlspecialchars($user["full_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["role"]); ?>
                        </td>

                        <td>
                            <?php echo (int) $user["failed_login_attempts"]; ?>
                        </td>

                        <td>
                            <?php
                            echo (
                                !empty($user["locked_until"]) &&
                                strtotime($user["locked_until"]) > time()
                            ) ? "Locked" : "Active";
                            ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["created_at"]); ?>
                        </td>

                        <td>
    <?php if (
        !empty($user["locked_until"]) &&
        strtotime($user["locked_until"]) > time()
    ): ?>

        <form method="POST" action="unlock-user.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
            >

            <input
                type="hidden"
                name="user_id"
                value="<?php echo (int) $user["id"]; ?>"
            >

            <button type="submit">Unlock Account</button>

        </form>

    <?php else: ?>
        —
    <?php endif; ?>
</td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>

</section>

<section class="activity-container">

    <h2>Recent Security Events</h2>

    <div class="activity-table">

        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Event</th>
                    <th>Description</th>
                    <th>IP Address</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($adminEvents as $event): ?>

                    <tr>
                        <td>
                            <?php echo htmlspecialchars($event["full_name"] ?? "Unknown User"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($event["email"] ?? "Unavailable"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($event["event_type"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($event["description"] ?? ""); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($event["ip_address"] ?? "Unavailable"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($event["created_at"]); ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>

</section>

</main>

<?php require_once "../includes/footer.php"; ?>