<?php
include 'includes/functions.php';
$categoryId = $_GET['id'];
$products = getProductsByCategory($categoryId);
include 'includes/header.php';
?>

<h2>Category Products</h2>
<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <img src="uploads/products/<?php echo $product['image']; ?>" alt="">
            <h3><?php echo $product['name']; ?></h3>
            <p><?php echo formatPrice($product['price']); ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
