<?php
session_start();
include 'db.php'; // Database connection

// Handle order updates
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = $_POST['order_id'];
    $newStatus = $_POST['status'];
    $newPayment = $_POST['payment_status'];

    // Prevent marking "Completed" if payment is "Pending"
    if ($newPayment != "paid" && $newStatus == "completed") {
        echo "<script>alert('Order cannot be marked as Completed unless Payment is Paid!'); window.location.href='adminorders.php';</script>";
        exit();
    }

    // Force status to "Pending" if payment is "Pending"
    if ($newPayment == "pending") {
        $newStatus = "pending";
    }

    // Update order
    $updateQuery = "UPDATE `order` SET Status = ?, PaymentStatus = ? WHERE Id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, "ssi", $newStatus, $newPayment, $orderId);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($result) {
        echo "<script>alert('Order updated successfully!'); window.location.href='adminorders.php';</script>";
    } else {
        echo "<script>alert('Failed to update order. Try again!');</script>";
    }
}

// Fetch orders with filtering
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$whereClause = ($filter != 'all') ? "WHERE Status = '$filter'" : "";
$ordersQuery = "SELECT Id, UserId, TotalAmount, Status, PaymentStatus, OrderDate 
                FROM `order` 
                $whereClause 
                ORDER BY 
                    CASE 
                        WHEN Status = 'completed' AND PaymentStatus = 'paid' THEN 1 
                        ELSE 0 
                    END, 
                    OrderDate ASC";
$ordersResult = mysqli_query($conn, $ordersQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .filter-buttons button {
            padding: 10px;
            margin: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .active-filter {
            font-weight: bold;
            border-bottom: 2px solid blue;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admindashboard.php">Dashboard</a></li>
            <li><a href="adminorders.php" class="active">Orders</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="adminlogout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <h1>Manage Orders</h1>

        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <button onclick="window.location.href='adminorders.php?filter=all'" class="<?php echo ($filter == 'all') ? 'active-filter' : ''; ?>">All</button>
            <button onclick="window.location.href='adminorders.php?filter=pending'" class="<?php echo ($filter == 'pending') ? 'active-filter' : ''; ?>">Pending</button>
            <button onclick="window.location.href='adminorders.php?filter=processing'" class="<?php echo ($filter == 'processing') ? 'active-filter' : ''; ?>">Processing</button>
            <button onclick="window.location.href='adminorders.php?filter=completed'" class="<?php echo ($filter == 'completed') ? 'active-filter' : ''; ?>">Completed</button>
        </div>

        <!-- Orders Table -->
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
                    <form method="POST" action="adminorders.php">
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
