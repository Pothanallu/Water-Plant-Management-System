<?php
session_start();
$_SESSION['cart'] = [];  // Clear the cart
echo json_encode(["success" => true]);  // Return success response
?>
