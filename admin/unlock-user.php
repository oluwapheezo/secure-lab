<?php

require_once "../includes/session.php";
require_once "../config/database.php";

// Check login.
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

// Verify administrator role.
$roleStmt = $pdo->prepare(
    "SELECT role FROM users WHERE id = :id"
);

$roleStmt->execute([
    "id" => $_SESSION["user_id"]
]);

if ($roleStmt->fetchColumn() !== "admin") {
    header("Location: ../dashboard/index.php");
    exit;
}

// Accept POST requests only.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Verify CSRF token.
if (
    !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    exit("Invalid security token. Please return and try again.");
}

// Validate user ID.
$userId = filter_input(INPUT_POST, "user_id", FILTER_VALIDATE_INT);

if (!$userId || $userId < 1) {
    exit("Invalid user ID.");
}

// Unlock account and reset failed attempts.
$updateStmt = $pdo->prepare("
    UPDATE users
    SET failed_login_attempts = 0,
        locked_until = NULL
    WHERE id = :id
");

$updateStmt->execute([
    "id" => $userId
]);

if ($updateStmt->rowCount() > 0) {

    $logStmt = $pdo->prepare("
        INSERT INTO security_logs
        (user_id, event_type, description, ip_address)
        VALUES (:user_id, 'account_unlocked', :description, :ip_address)
    ");

    $logStmt->execute([
        "user_id" => $userId,
        "description" => "Account manually unlocked by administrator ID " . $_SESSION["user_id"],
        "ip_address" => $_SERVER["REMOTE_ADDR"] ?? null
    ]);
}

header("Location: index.php");
exit;