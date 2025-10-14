<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Your existing code...
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luminova - Premium Ecommerce</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dark-theme">
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Your page content -->
        <div style="min-height: 60vh; padding: 2rem;">
            <h1>Welcome to Luminova</h1>
            <p>Your stunning ecommerce experience starts here!</p>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>