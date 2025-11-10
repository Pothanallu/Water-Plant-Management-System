<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pothan";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure 'cart' session exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Fetch products from the database
$sql = "SELECT * FROM product";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[$row['Id']] = [
            "name" => $row['Name'],
            "description" => $row['Description'],
            "price" => $row['Price'],
            "image" => $row['Image']
        ];
    }
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>

<div class="cart-container">
    <div class="cart-header">
        <h2>My Cart <span class="item-count"><?php echo count($_SESSION['cart']); ?> Item(s)</span></h2>
        <button id="clear-cart-btn">Delete All Products</button>
    </div>

    <button class="cancel-btn" onclick="window.location.href='home.php'; return false;">✖</button>

    <div class="cart-content">
        <?php if (empty($_SESSION['cart'])): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
            <div class="cart-items">
                <?php foreach ($_SESSION['cart'] as $product_id => $quantity): 
                    if (isset($products[$product_id])): 
                        $product = $products[$product_id];
                        $subtotal = $product["price"] * $quantity;
                        $total += $subtotal;
                ?>
                <div class="cart-item" data-id="<?php echo $product_id; ?>">
                    <img src="images/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="product-image" 
                         onerror="this.onerror=null; this.src='images/placeholder.jpg';">
                    
                    <div class="product-details">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                        <p class="product-price">₹<?php echo number_format($product["price"], 2); ?> / per case</p>
                        <p class="discount">Discount: ₹0</p>
                        <p class="delivery-charge">Delivery Charges: ₹0</p>
                    </div>

                    <div class="quantity-control">
                        <button class="quantity-btn decrease">-</button>
                        <span class="quantity"><?php echo (int)$quantity; ?></span>
                        <button class="quantity-btn increase">+</button>
                    </div>

                    <p class="total-price">₹<?php echo number_format($subtotal, 2); ?></p>
                    <button class="delete-btn" data-id="<?php echo $product_id; ?>">Delete</button>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Price Summary -->
            <div class="price-summary">
                <h3>Price Summary</h3>
                <p>Price: <span>₹<?php echo number_format($total, 2); ?></span></p>
                <p>Delivery Charges: <span>+ ₹0</span></p>
                <p>Refundable deposit: <span>+ ₹0</span></p>
                <hr>
                <p class="total-amount">Total: <span>₹<?php echo number_format($total, 2); ?></span></p>
                <button class="checkout-btn">Checkout</button>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="cart.js"></script>
</body>
</html>

<?php
$conn->close();
?>