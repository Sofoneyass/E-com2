<?php
include '../includes/db.php';
include '../includes/functions.php';

$totalProducts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM products"))['count'];
$totalCategories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM categories"))['count'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h1>Admin Dashboard</h1>
<div class="stats">
    <div class="card">Products: <?php echo $totalProducts; ?></div>
    <div class="card">Categories: <?php echo $totalCategories; ?></div>
</div>
</body>
</html>
