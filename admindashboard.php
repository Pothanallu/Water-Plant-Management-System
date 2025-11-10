<?php
session_start();
include 'db.php'; // Database connection
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php"); // Redirect to login if not logged in
    exit();
}

$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];

// Handle order status and payment updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'])) {
    $orderId = $_POST['order_id'];
    $newStatus = $_POST['status'];
    $newPayment = $_POST['payment_status'];

    // Fetch current order details
    $orderQuery = "SELECT Status, PaymentStatus, OrderDate FROM `order` WHERE Id = ? ORDER BY OrderDate DESC";
    $stmt = mysqli_prepare($conn, $orderQuery);
    mysqli_stmt_bind_param($stmt, "i", $orderId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$order) {
        echo "<script>alert('Order not found!'); window.location.href='admindashboard.php';</script>";
        exit();
    }

    // Prevent marking "Completed" if Payment is "Pending"
    if ($newPayment != "paid" && $newStatus == "completed") {
        echo "<script>alert('Order cannot be marked as Completed unless Payment is Paid!'); window.location.href='admindashboard.php';</script>";
        exit();
    }

    // Only update if there are actual changes
    if ($order['Status'] != $newStatus || $order['PaymentStatus'] != $newPayment) {
        $updateQuery = "UPDATE `order` SET Status = ?, PaymentStatus = ? WHERE Id = ?";
        $stmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt, "ssi", $newStatus, $newPayment, $orderId);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($result) {
            echo "<script>alert('Order updated successfully!'); window.location.href='admindashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to update order. Try again!');</script>";
        }
    }
}

// Fetch order statistics
$orderStats = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN Status = 'pending' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN Status = 'completed' THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN PaymentStatus = 'paid' THEN TotalAmount ELSE 0 END) AS revenue
FROM `order`"));

$totalOrders = $orderStats['total'];
$pendingOrders = $orderStats['pending'];
$completedOrders = $orderStats['completed'];
$paidRevenue = $orderStats['revenue'] ? number_format($orderStats['revenue'], 2) : "0.00";

// Fetch orders
$ordersQuery = "SELECT Id, UserId, TotalAmount, Status, PaymentStatus, OrderDate FROM `order` ORDER BY OrderDate ASC";
$ordersResult = mysqli_query($conn, $ordersQuery);

// Get current page name
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        /* Button active underline effect */
        .card {
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            font-size: 16px;
            background: none;
            text-align: center;
            display: inline-block;
            transition: 0.3s;
        }

        .card:hover, .active-btn {
            border-bottom: 3px solid blue; /* Underline effect */
            font-weight: bold;
        }

        /* Disable completed option when payment is pending */
        .disabled-option {
            color: gray;
            pointer-events: none;
        }
    </style>
    <script>
        function confirmUpdate() {
            return confirm("Are you sure you want to update this order?");
        }
    </script>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admindashboard.php">Dashboard</a></li>
            <li><a href="adminorders.php">Orders</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="adminlogout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Profile Section -->
        <div class="profile">
    <div class="profile-info">
        <h3><?php echo htmlspecialchars($admin_name); ?></h3>
        <p><?php echo htmlspecialchars($admin_email); ?></p>
    </div>
    <img src="images/adminicon.png" alt="Profile Picture">
</div>

        <h1>Dashboard</h1>
        <div class="cards">
            <button class="card <?php echo ($currentPage == 'totalorders.php') ? 'active-btn' : ''; ?>" 
                onclick="location.href='totalorders.php'">
                Total Orders: <?php echo $totalOrders; ?>
            </button>
            <button class="card <?php echo ($currentPage == 'pendingorders.php') ? 'active-btn' : ''; ?>" 
                onclick="location.href='pendingorders.php'">
                Pending Orders: <?php echo $pendingOrders; ?>
            </button>
            <button class="card <?php echo ($currentPage == 'completedorders.php') ? 'active-btn' : ''; ?>" 
                onclick="location.href='completedorders.php'">
                Completed Orders: <?php echo $completedOrders; ?>
            </button>
            <button class="card <?php echo ($currentPage == 'revenue.php') ? 'active-btn' : ''; ?>" 
    onclick="location.href='revenue.php'">
    Total Revenue: ₹<?php echo $paidRevenue; ?>
</button>

        </div>

        <h2>Manage Orders</h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Payment Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($ordersResult)) { ?>
                <tr>
                    <form method="POST" action="admindashboard.php" onsubmit="return confirmUpdate();">
                        <td><?php echo $row['Id']; ?></td>
                        <td><?php echo $row['UserId']; ?></td>
                        <td>₹<?php echo number_format($row['TotalAmount'], 2); ?></td>
                        <td>
                            <select name="status">
                                <option value="pending" <?php echo ($row['Status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo ($row['Status'] == 'processing') ? 'selected' : ''; ?>>Processing</option>
                                <option value="completed" <?php echo ($row['Status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </td>
                        <td>
                            <select name="payment_status">
                                <option value="pending" <?php echo ($row['PaymentStatus'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="paid" <?php echo ($row['PaymentStatus'] == 'paid') ? 'selected' : ''; ?>>Paid</option>
                            </select>
                        </td>
                        <td><?php echo $row['OrderDate']; ?></td>
                        <td>
                            <input type="hidden" name="order_id" value="<?php echo $row['Id']; ?>">
                            <button type="submit">Update</button>
                        </td>
                    </form>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
