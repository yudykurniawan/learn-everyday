<?php
// Include session check
require_once "../includes/session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-header">
        <h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Welcome to the POS System.</h1>
    </div>
    <p>
        <a href="view_inventory.php" class="btn btn-primary">Manage Inventory</a>
        <a href="reports.php" class="btn btn-info" style="margin-left: 10px;">View Sales Reports</a>
        <a href="logout.php" class="btn btn-danger" style="margin-left: 10px;">Sign Out of Your Account</a>
    </p>
</body>
</html>
