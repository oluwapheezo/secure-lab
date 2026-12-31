
<?php

require_once "../includes/session.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$pageTitle = "Security Activity | Secure Lab";
$basePath = "../";

require_once "../config/database.php";

$filter = $_GET["filter"] ?? "all";

$allowedFilters = ["all", "success", "failed", "locked", "unlocked"];

if (!in_array($filter, $allowedFilters, true)) {
    $filter = "all";
}

if ($filter === "success") {

    $stmt = $pdo->prepare(
        "SELECT event_type, description, ip_address, created_at
         FROM security_logs
         WHERE user_id = :user_id
         AND event_type = 'login_success'
         ORDER BY created_at DESC
         LIMIT 200"
    );

} elseif ($filter === "failed") {

    $stmt = $pdo->prepare(
        "SELECT event_type, description, ip_address, created_at
         FROM security_logs
         WHERE user_id = :user_id
         AND event_type = 'login_failed'
         ORDER BY created_at DESC
         LIMIT 200"
    );

} elseif ($filter === "locked") {

    $stmt = $pdo->prepare(
        "SELECT event_type, description, ip_address, created_at
         FROM security_logs
         WHERE user_id = :user_id
         AND event_type = 'account_locked'
         ORDER BY created_at DESC
         LIMIT 200"
    );

} elseif ($filter === "unlocked") {

    $stmt = $pdo->prepare(
        "SELECT event_type, description, ip_address, created_at
         FROM security_logs
         WHERE user_id = :user_id
         AND event_type = 'account_unlocked'
         ORDER BY created_at DESC
         LIMIT 200"
    );

} else {

    $stmt = $pdo->prepare(
        "SELECT event_type, description, ip_address, created_at
         FROM security_logs
         WHERE user_id = :user_id
         ORDER BY created_at DESC
         LIMIT 200"
    );

}

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$activities = $stmt->fetchAll();



$summaryStmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_events,
        SUM(event_type = 'login_success') AS successful_logins,
        SUM(event_type = 'login_failed') AS failed_logins,
        SUM(event_type = 'account_unlocked') AS unlocked_accounts
    FROM security_logs
    WHERE user_id = :user_id
");

$summaryStmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$activitySummary = $summaryStmt->fetch();

require_once "../includes/header.php";

?>



<main class="dashboard-section">

    <div class="container">

    

        <div class="dashboard-welcome">
            <div>
                <p class="eyebrow">ACCOUNT SECURITY</p>
                <h1>Security Activity</h1>
                <p>Review recent security events associated with your account.</p>
            </div>

            <div class="activity-filters">

    <a href="activity.php?filter=all"
       class="<?php echo $filter === 'all' ? 'active' : ''; ?>">
        All Events
    </a>

    <a href="activity.php?filter=success"
       class="<?php echo $filter === 'success' ? 'active' : ''; ?>">
        Successful Logins
    </a>

    <a href="activity.php?filter=failed"
       class="<?php echo $filter === 'failed' ? 'active' : ''; ?>">
        Failed Logins
    </a>

    <a href="activity.php?filter=locked"
   class="<?php echo $filter === 'locked' ? 'active' : ''; ?>">
    Account Lockouts
</a>

<a href="activity.php?filter=unlocked"
   class="<?php echo $filter === 'unlocked' ? 'active' : ''; ?>">
    Account Unlocked
</a>

</div>

            <a href="index.php" class="logout-button">
                Back to Dashboard
            </a>
        </div>

        <div class="activity-container">

        <div class="dashboard-cards">

    <div class="dashboard-card">
        <h3>Total Events</h3>
        <h2><?php echo (int) $activitySummary["total_events"]; ?></h2>
    </div>

    <div class="dashboard-card">
        <h3>Successful Logins</h3>
        <h2 style="color: #15803d;">
            <?php echo (int) $activitySummary["successful_logins"]; ?>
        </h2>
    </div>

    <div class="dashboard-card">
        <h3>Failed Logins</h3>
        <h2 style="color: #dc2626;">
            <?php echo (int) $activitySummary["failed_logins"]; ?>
        </h2>
    </div>

    <div class="dashboard-card">
    <h3>Account Unlocks</h3>
    <h2 style="color: #2563eb;">
        <?php echo (int) ($activitySummary["unlocked_accounts"] ?? 0); ?>
    </h2>
</div>

</div>

            <?php if (empty($activities)): ?>

                <p>No security activity recorded yet.</p>

            <?php else: ?>

                <table class="activity-table">

                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($activities as $activity): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($activity["event_type"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($activity["description"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($activity["ip_address"] ?? "Unavailable"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($activity["created_at"]); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>
