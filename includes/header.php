
<?php

require_once __DIR__ . "/session.php";

if (!isset($pageTitle)) {
    $pageTitle = "Secure Lab";
}

$basePath = $basePath ?? "";

$isAdmin = false;

if (isset($_SESSION["user_id"])) {

    require_once __DIR__ . "/../config/database.php";

    $navRoleStmt = $pdo->prepare(
        "SELECT role FROM users WHERE id = :id"
    );

    $navRoleStmt->execute([
        "id" => $_SESSION["user_id"]
    ]);

    $isAdmin = $navRoleStmt->fetchColumn() === "admin";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>

<body>

<header class="site-header">
    <div class="container">

        <a href="<?php echo $basePath; ?>index.php" class="logo">
            SECURE<span>LAB</span>
        </a>

        <nav>
    <a href="<?php echo $basePath; ?>index.php">Home</a>

    <a href="<?php echo $basePath; ?>learning/index.php">Learning</a>

    <?php if (isset($_SESSION["user_id"])): ?>

        <a href="<?php echo $basePath; ?>dashboard/index.php">
            Dashboard
        </a>

        <?php if ($isAdmin): ?>
            <a href="<?php echo $basePath; ?>admin/index.php">
                Admin Dashboard
            </a>
        <?php endif; ?>

        <a href="<?php echo $basePath; ?>auth/logout.php">
            Logout
        </a>

    <?php else: ?>

        <a href="<?php echo $basePath; ?>auth/login.php">
            Login
        </a>

        <a href="<?php echo $basePath; ?>auth/register.php" class="nav-button">
            Get Started
        </a>

    <?php endif; ?>
</nav>

    </div>
</header>
