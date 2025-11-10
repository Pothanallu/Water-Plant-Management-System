<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to proceed.'); window.location.href='login.php';</script>";
    exit();
}

// Include database connection
include 'db.php'; // Include the database connection file

// Get POST data from the form
$user_id = $_SESSION['user_id'];
$payment_method = $_POST['payment_method'];

// Insert order into the database
$sql = "INSERT INTO orders (UserID, TotalAmount, PaymentMethod, OrderDate) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ids", $user_id, $total_amount, $payment_method);

$total_amount = 0;
$order_items = [];
$cart_sql = "SELECT p.ProductID, c.Quantity, p.Price, (c.Quantity * p.Price) as TotalPrice 
             FROM cart c 
             JOIN products p ON c.ProductID = p.ProductID
             WHERE c.UserID = ?";
$cart_stmt = $conn->prepare($cart_sql);
$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();

while ($row = $cart_result->fetch_assoc()) {
    $order_items[] = $row;
    $total_amount += $row['TotalPrice'];
}

// Insert order items into order_items table
foreach ($order_items as $item) {
    $order_item_sql = "INSERT INTO order_items (OrderID, ProductID, Quantity, TotalPrice) VALUES (?, ?, ?, ?)";
    $order_item_stmt = $conn->prepare($order_item_sql);
    $order_item_stmt->bind_param("iiii", $order_id, $item['ProductID'], $item['Quantity'], $item['TotalPrice']);
    $order_item_stmt->execute();
    $order_item_stmt->close();
}

// Close the statements and connection
$cart_stmt->close();
$stmt->close();
$conn->close();

// Redirect to thank-you page
echo "<script>alert('Order placed successfully.'); window.location.href='thank_you.php';</script>";
?>
