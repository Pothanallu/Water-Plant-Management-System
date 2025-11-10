<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'], $_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];

    if ($_POST['action'] === "increase") {
        $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;
    } elseif ($_POST['action'] === "decrease" && isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]--;
        if ($_SESSION['cart'][$product_id] <= 0) {
            unset($_SESSION['cart'][$product_id]);
        }
    } elseif ($_POST['action'] === "remove") {
        unset($_SESSION['cart'][$product_id]);
    }
}
echo json_encode(["success" => true]);
