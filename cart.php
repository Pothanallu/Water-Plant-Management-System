<?php
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle adding to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'] ?? '';
    if ($product_id !== '') {
        $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;
    }
    echo json_encode($_SESSION['cart']);
    exit();
}

// Handle removing from cart
if (isset($_POST['remove_from_cart'])) {
    $product_id = $_POST['product_id'] ?? '';
    if ($product_id !== '' && isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    echo json_encode($_SESSION['cart']);
    exit();
}

// Handle fetching cart data
if (isset($_POST['get_cart'])) {
    echo json_encode($_SESSION['cart']);
    exit();
}
?>
