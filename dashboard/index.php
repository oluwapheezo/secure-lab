
<?php

require_once "../includes/session.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

$pageTitle = "Dashboard | Secure Lab";
$basePath = "../";

require_once "../config/database.php";

// Count successful logins
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM security_logs
    WHERE user_id = :user_id
    AND event_type = 'login_success'
");
$stmt->execute(["user_id" => $_SESSION["user_id"]]);
$successfulLogins = $stmt->fetchColumn();

// Count failed logins
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM security_logs
    WHERE user_id = :user_id
    AND event_type = 'login_failed'
    AND created_at >= NOW() - INTERVAL 15 MINUTE
");

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$failedLogins = (int) $stmt->fetchColumn();
// Detect repeated failed login attempts
$securityAlert = "";
$securityLevel = "normal";

if ($failedLogins >= 3) {
    $securityLevel = "critical";
    $securityAlert = "Critical Security Alert: Multiple failed login attempts have been recorded on your account.";
} elseif ($failedLogins >= 1) {
    $securityLevel = "warning";
    $securityAlert = "Security Warning: Failed login attempts have been recorded on your account.";
} else {
    $securityAlert = "Normal: No failed login attempts have been recorded.";
}

// Count all recorded security events
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM security_logs
    WHERE user_id = :user_id
");
$stmt->execute(["user_id" => $_SESSION["user_id"]]);
$totalEvents = $stmt->fetchColumn();

// Retrieve the most recent successful login
$stmt = $pdo->prepare("
    SELECT created_at
    FROM security_logs
    WHERE user_id = :user_id
    AND event_type = 'login_success'
    ORDER BY created_at DESC
    LIMIT 1
");

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$lastLogin = $stmt->fetchColumn();

// Retrieve the five most recent security events
$stmt = $pdo->prepare("
    SELECT event_type, description, ip_address, created_at
    FROM security_logs
    WHERE user_id = :user_id
    ORDER BY created_at DESC
    LIMIT 5
");

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$recentEvents = $stmt->fetchAll();

// Retrieve current account information
$stmt = $pdo->prepare("
    SELECT full_name, email, created_at
    FROM users
    WHERE id = :user_id
    LIMIT 1
");

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$accountInfo = $stmt->fetch();

require_once "../includes/header.php";

?>

<main class="dashboard-section">

    <div class="container">

        <div class="dashboard-welcome">

            <div>
                <p class="eyebrow">SECURE LAB MEMBER AREA</p>

                <h1>
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
                </h1>

                <p>
                    Your personal security learning environment is ready.
                </p>
            </div>

            <a href="../auth/logout.php" class="logout-button">
                Logout
            </a>

        </div>

        <?php if ($securityAlert !== ""): ?>

    <div style="
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-weight: bold;
        background-color: <?php
            echo $securityLevel === "critical"
                ? "#fee2e2"
                : ($securityLevel === "warning" ? "#fef3c7" : "#dcfce7");
        ?>;
        color: <?php
            echo $securityLevel === "critical"
                ? "#991b1b"
                : ($securityLevel === "warning" ? "#92400e" : "#166534");
        ?>;
    ">
        <?php echo htmlspecialchars($securityAlert); ?>
    </div>

<?php endif; ?>

        <div class="dashboard-cards">

    <div class="dashboard-card">
        <h3>Total Security Events</h3>
        <p><?php echo htmlspecialchars((string)$totalEvents); ?></p>
        <span>Recorded events</span>
    </div>

    <div class="dashboard-card">
        <h3>Successful Logins</h3>
        <p><?php echo htmlspecialchars((string)$successfulLogins); ?></p>
        <span>Successful authentication</span>
    </div>

    <div class="dashboard-card">
        <h3>Failed Login Attempts</h3>
        <p><?php echo htmlspecialchars((string)$failedLogins); ?></p>
        <span>Unsuccessful authentication</span>
    </div>

        <div class="dashboard-card">
        <h3>Last Successful Login</h3>

        <p>
        <?php
        echo $lastLogin
            ? htmlspecialchars($lastLogin)
            : "No login recorded";
        ?>
         </p>

    <span>Most recent authentication</span>
</div>



</div>
        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h3>My Account</h3>
                <p>Manage and view your account information.</p>
                <span>Account active</span>
            </div>

            <div class="dashboard-card">
                <h3>Security Learning</h3>
                <p>Explore web security concepts and practical lessons.</p>
                <a href="../learning/index.php">Explore Learning →</a>
            </div>

            <div class="dashboard-card">
    <h3>Security Activity</h3>
    <p>Monitor security events associated with your account.</p>
    <a href="activity.php">View Security Activity →</a>
</div>

<div class="dashboard-card">

    <h3>Security Testing Lab</h3>

    <p>
        Practise identifying vulnerabilities and
        testing security protections in a controlled environment.
    </p>

    <a href="../testing/index.php" class="primary-button">
        Open Testing Lab
    </a>

</div>

        </div>

        <div class="dashboard-card">

    <h2>Recent Security Activity</h2>

    <?php if (!empty($recentEvents)): ?>

        <?php foreach ($recentEvents as $event): ?>

            <div class="activity-item">
                <?php
$eventTime = strtotime($event["created_at"]);
$timeAgo = time() - $eventTime;

if ($timeAgo < 60) {
    $timeLabel = "Just now";
} elseif ($timeAgo < 3600) {
    $timeLabel = floor($timeAgo / 60) . " minutes ago";
} elseif ($timeAgo < 86400) {
    $timeLabel = floor($timeAgo / 3600) . " hours ago";
} else {
    $timeLabel = floor($timeAgo / 86400) . " days ago";
}
?>

                <?php
$eventSeverity = "INFO";
$eventColor = "#2563eb";

if ($event["event_type"] === "login_success") {
    $eventSeverity = "SUCCESS";
    $eventColor = "#15803d";
} elseif (
    $event["event_type"] === "login_failed" ||
    $event["event_type"] === "account_locked"
) {
    $eventSeverity = "CRITICAL";
    $eventColor = "#dc2626";
}
?>

<h4 style="color: <?php echo $eventColor; ?>; font-weight: 700;">
    <?php echo htmlspecialchars($event["event_type"]); ?>
    — <?php echo $eventSeverity; ?>
</h4>

                <p>
                    <?php echo htmlspecialchars($event["description"] ?? "No description available"); ?>
                </p>

        <small>
            IP: <?php echo htmlspecialchars($event["ip_address"] ?? "Unavailable"); ?>
            |
            <?php echo htmlspecialchars($event["created_at"]); ?>
            |
            <strong><?php echo htmlspecialchars($timeLabel); ?></strong>
        </small>

            </div>

            

        <?php endforeach; ?>

    <?php else: ?>

        <p>No security events recorded yet.</p>

    <?php endif; ?>

    <a href="activity.php">View All Activity →</a>

</div>

        <div class="dashboard-card">

    <h2>Account Security Overview</h2>

    <div class="activity-item">

        <h4>Account Name</h4>

        <p>
            <?php echo htmlspecialchars($accountInfo["full_name"]); ?>
        </p>

    </div>

    <div class="activity-item">

        <h4>Email Address</h4>

        <p>
            <?php echo htmlspecialchars($accountInfo["email"]); ?>
        </p>

    </div>

    <div class="activity-item">

        <h4>Account Created</h4>

        <p>
            <?php echo htmlspecialchars($accountInfo["created_at"]); ?>
        </p>

    </div>

    <div class="activity-item">

        <h4>Account Status</h4>

        <p class="event-success">Active</p>

    </div>

</div>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>
