<?php
session_start();
include 'db.php'; // Database connection

// Fetch pending orders
$pendingOrdersQuery = "SELECT Id, UserId, TotalAmount, Status, PaymentStatus, OrderDate FROM `order` WHERE Status = 'pending' ORDER BY OrderDate DESC";
$pendingOrdersResult = mysqli_query($conn, $pendingOrdersQuery);

// Fetch order counts and revenue
$totalOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM `order`"))['total'];
$pendingOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS pending FROM `order` WHERE Status = 'pending'"))['pending'];
$completedOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS completed FROM `order` WHERE Status = 'completed'"))['completed'];
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(TotalAmount) AS revenue FROM `order` WHERE Status = 'completed'"))['revenue'];
$revenue = $revenue ? number_format($revenue, 2) : "0.00";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Orders</title>
    <link rel="stylesheet" href="admin.css">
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
        <h1>Pending Orders</h1>

        <!-- Order Summary Buttons -->
        <div class="order-summary">
            <a href="totalorders.php" class="order-box">Total Orders: <span><?php echo $totalOrders; ?></span></a>
            <a href="pendingorders.php" class="order-box active">Pending Orders: <span><?php echo $pendingOrders; ?></span></a>
            <a href="completedorders.php" class="order-box">Completed Orders: <span><?php echo $completedOrders; ?></span></a>
            <a href="revenue.php" class="order-box">Total Revenue: ₹<span><?php echo $revenue; ?></span></a>
        </div>

        <h2>Pending Orders List</h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Payment Status</th>
                <th>Order Date</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($pendingOrdersResult)) { ?>
                <tr>
                    <td><?php echo $row['Id']; ?></td>
                    <td><?php echo $row['UserId']; ?></td>
                    <td>₹<?php echo number_format($row['TotalAmount'], 2); ?></td>
                    <td><?php echo ucfirst($row['Status']); ?></td>
                    <td><?php echo ucfirst($row['PaymentStatus']); ?></td>
                    <td><?php echo $row['OrderDate']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
