<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pothan";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in or register first.'); window.location.href='signup.html';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $conn->prepare("SELECT Name, Email, PhoneNo FROM user WHERE Id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch cart details
$cart = $_SESSION['cart'] ?? [];
$total_price = 0;
$products = [];

if (!empty($cart)) {
    $ids = implode(",", array_keys($cart));
    $sql = "SELECT * FROM product WHERE Id IN ($ids)";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $products[$row['Id']] = $row;
        $total_price += $row['Price'] * $cart[$row['Id']];
    }
}

// Process order on form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['payment_option'])) {
    $payment_option = $_POST['payment_option'];
    $_SESSION['payment_option'] = $payment_option;
    
    // Set payment status
    $payment_status = ($payment_option === 'pay_now') ? 'paid' : 'pending';
    
    // Insert order details
    $stmt = $conn->prepare("INSERT INTO `order` (UserId, TotalAmount, PaymentMethod, PaymentStatus, Status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("idss", $user_id, $total_price, $payment_option, $payment_status);
    
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Insert ordered products into 'order_item'
        foreach ($cart as $product_id => $quantity) {
            $product_price = $products[$product_id]['Price'];
            $total_product_price = $product_price * $quantity; // Corrected price calculation
            
            $stmt = $conn->prepare("INSERT INTO order_item (OrderId, ProductId, Quantity, Price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $total_product_price);
            $stmt->execute();
        }

        // Clear the cart after successful order placement
        unset($_SESSION['cart']);

        // Redirect to thank-you page
        echo "<script>alert('Order placed successfully!'); window.location.href='thankyou.html';</script>";
    } else {
        echo "<script>alert('Order placement failed!');</script>";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="checkout.css" />
</head>
<body>
    <div class="container">
        <button class="cancel-btn" onclick="window.location.href='cartv.php'; return false;">✖</button>
        <h2>Checkout</h2>

        <div class="user-details">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['Name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?></p>
            <p><strong>Phone No:</strong> <?php echo htmlspecialchars($user['PhoneNo']); ?></p>
            <button class="edit-btn" onclick="window.location.href='profile.php'">Edit Details</button>
        </div>

        <div class="cart-summary">
            <h3>Order Summary</h3>
            <?php if (!empty($cart)): ?>
                <ul>
                    <?php foreach ($cart as $product_id => $quantity): ?>
                        <li>
                            <span><?php echo htmlspecialchars($products[$product_id]['Name']); ?></span>
                            <span>₹<?php echo $products[$product_id]['Price']; ?> x <?php echo $quantity; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-price"><strong>Total:</strong> ₹<?php echo number_format($total_price, 2); ?></p>
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
        </div>

        <div class="payment-section">
            <h2>Choose Payment Method</h2>
            <form method="POST">
                <div class="payment-options">
                    <label class="payment-label">
                        <input type="radio" name="payment_option" value="cash_on_delivery" onclick="handlePaymentSelection()" required />
                        Cash on Delivery
                    </label>
                    <label class="payment-label">
                        <input type="radio" name="payment_option" value="pay_now" onclick="handlePaymentSelection()" required />
                        Pay Now (UPI, Razorpay, PayPal)
                    </label>
                </div>

                <p id="codMessage" class="payment-message" style="display: none;">
                    You can pay upon receiving the order.
                </p>

                <div id="qrCodeContainer" style="display: none; text-align: center; margin-top: 15px;">
                    <p><strong>Scan to Pay:</strong></p>
                    <img src="images/qr_code.png" alt="Scan QR Code" id="qrCode" width="200px" style="max-width: 100%; height: auto; display: block; margin: auto;" />
                </div>

                <div class="button-container">
                    <button type="button" id="doneButton" onclick="handleDoneClick()" disabled>Done</button>
                    <div id="checkmark" class="checkmark-animation" style="display: none;">✔️</div>
                </div>

                <button type="submit" id="proceedButton" style="display: none;">Proceed</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Packed Drinking Water. All rights reserved.</p>
    </footer>
    <script src="checkout.js"></script>

</body>
</html>

<?php $conn->close(); ?>
