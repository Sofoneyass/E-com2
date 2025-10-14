<?php
/**
 * Safe Ecommerce Functions with Error Handling
 */

// Safe function calls with fallbacks
function getFeaturedProducts($limit = 8) {
    global $db;
    try {
        return $db->getFeaturedProducts($limit) ?: [];
    } catch (Exception $e) {
        error_log("getFeaturedProducts error: " . $e->getMessage());
        return [];
    }
}

function getActiveAds() {
    global $db;
    try {
        return $db->getActiveAds() ?: [];
    } catch (Exception $e) {
        error_log("getActiveAds error: " . $e->getMessage());
        return [];
    }
}

function getMainCategories() {
    global $db;
    try {
        return $db->getMainCategories() ?: [];
    } catch (Exception $e) {
        error_log("getMainCategories error: " . $e->getMessage());
        return [];
    }
}

function getCartItemsCount() {
    if (!isset($_SESSION['cart_id'])) return 0;
    global $db;
    try {
        $result = $db->fetch("SELECT SUM(quantity) as total FROM cart_items WHERE cart_id = ?", [$_SESSION['cart_id']]);
        return $result ? (int)$result['total'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}

function getCartTotal() {
    if (!isset($_SESSION['cart_id'])) return 0;
    global $db;
    try {
        $result = $db->fetch("SELECT SUM(price * quantity) as total FROM cart_items WHERE cart_id = ?", [$_SESSION['cart_id']]);
        return $result ? (float)$result['total'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}

function calculateDiscountPercentage($price, $comparePrice) {
    if ($comparePrice > $price && $comparePrice > 0) {
        return round((($comparePrice - $price) / $comparePrice) * 100);
    }
    return 0;
}

function truncateText($text, $length = 100) {
    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}

function getProductRating($productId) {
    global $db;
    try {
        $rating = $db->getProductRating($productId);
        return $rating ? floatval($rating['avg_rating']) : 0;
    } catch (Exception $e) {
        return 0;
    }
}

function getReviewCount($productId) {
    global $db;
    try {
        $rating = $db->getProductRating($productId);
        return $rating ? intval($rating['review_count']) : 0;
    } catch (Exception $e) {
        return 0;
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}
?>