<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ensure the session cart is initialized
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    // Add item to cart
    if (isset($_POST["add_to_cart"])) {
        $product_id = isset($_POST["product_id"]) ? (int) $_POST["product_id"] : null;

        if ($product_id === null) {
            echo json_encode(["success" => false, "message" => "Invalid product ID"]);
            exit;
        }

        // Check if the item is already in the cart, update quantity if it is
        if (isset($_SESSION["cart"][$product_id])) {
            $_SESSION["cart"][$product_id] += 1;
        } else {
            $_SESSION["cart"][$product_id] = 1;  // Default quantity
        }

        echo json_encode(["success" => true, "cart" => $_SESSION["cart"]]);
        exit;
    }

    // Remove item from cart
    if (isset($_POST["remove_from_cart"])) {
        $product_id = isset($_POST["product_id"]) ? (int) $_POST["product_id"] : null;

        if ($product_id === null || !isset($_SESSION["cart"][$product_id])) {
            echo json_encode(["success" => false, "message" => "Product not found in cart"]);
            exit;
        }

        unset($_SESSION["cart"][$product_id]);

        echo json_encode(["success" => true, "cart" => $_SESSION["cart"]]);
        exit;
    }

    // Update item quantity in cart
    if (isset($_POST["update_quantity"])) {
        $product_id = isset($_POST["product_id"]) ? (int) $_POST["product_id"] : null;
        $quantity = isset($_POST["quantity"]) ? max(1, intval($_POST["quantity"])) : 1;

        if ($product_id === null || !isset($_SESSION["cart"][$product_id])) {
            echo json_encode(["success" => false, "message" => "Product not found in cart"]);
            exit;
        }

        $_SESSION["cart"][$product_id] = $quantity;

        echo json_encode(["success" => true, "cart" => $_SESSION["cart"]]);
        exit;
    }
}

// Return an error if the request is not a POST request
echo json_encode(["success" => false, "message" => "Invalid request method"]);
exit;
?>
