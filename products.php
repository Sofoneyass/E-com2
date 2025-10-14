<?php
include 'includes/db.php';
include 'includes/functions.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);
include 'includes/header.php';
?>

<div class="product-detail">
    <img src="uploads/products/<?php echo $product['image']; ?>" alt="">
    <div class="product-info">
        <h2><?php echo $product['name']; ?></h2>
        <p><?php echo formatPrice($product['price']); ?></p>
        <p><?php echo $product['description']; ?></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
