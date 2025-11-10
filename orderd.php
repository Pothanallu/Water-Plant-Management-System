<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Order History</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 20px;
    }
    h2 {
      text-align: center;
    }
    .order-container {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      cursor: default;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    .order-details {
      display: flex;
      flex-direction: column;
    }
    .order-items {
      display: none;
      background: #fff;
      padding: 10px;
      border-radius: 8px;
      margin-top: 5px;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
    }
    .order-items table {
      width: 100%;
      border-collapse: collapse;
    }
    .order-items th, .order-items td {
      padding: 8px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    .toggle-btn {
      padding: 8px 14px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      height: fit-content;
      transition: all 0.3s ease;
    }
    .toggle-btn.active {
      background: red;
    }
    .toggle-btn:hover {
      opacity: 0.9;
    }
    .cancel-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      background: none;
      border: none;
      font-size: 20px;
      cursor: pointer;
      color: red;
      padding: 5px;
    }
    .cancel-btn:hover {
      background: rgba(255, 0, 0, 0.1);
      border-radius: 6px;
      color: darkred;
    }
    .status-pending { color: black; font-weight: bold; }
    .status-completed { color: green; font-weight: bold; }
    .status-cancelled { color: red; font-weight: bold; }
    .payment-pending { color: black; font-weight: bold; }
    .payment-paid { color: green; font-weight: bold; }
  </style>
</head>
<body>

  <h2>Your Orders</h2>
  <button class="cancel-btn" onclick="window.location.href='home.php'; return false;">✖</button>

  <div id="orders">
    <?php
    session_start();
    $conn = new mysqli("localhost", "root", "", "pothan");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (!isset($_SESSION['user_id'])) {
        echo "<p>Please log in to view your orders.</p>";
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM `order` WHERE UserId = ? ORDER BY OrderDate DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($order = $result->fetch_assoc()) {
            $statusClass = "status-" . strtolower($order['Status']);
            $paymentStatusClass = "payment-" . strtolower($order['PaymentStatus']);

            echo "<div class='order-container'>";
            echo "<div class='order-details'>";
            echo "<div>Order ID: {$order['Id']}<br>Total: ₹" . number_format($order['TotalAmount'], 2) . "<br>Date: {$order['OrderDate']}<br>";
            echo "Payment Method: <span>{$order['PaymentMethod']}</span><br>";
            echo "Payment Status: <span class='$paymentStatusClass'>{$order['PaymentStatus']}</span><br>";
            echo "Status: <span class='$statusClass status-text'>{$order['Status']}</span>";
            echo "</div></div>";
            echo "<button class='toggle-btn' data-order-id='{$order['Id']}'>View Items</button>";
            echo "</div>";

            echo "<div class='order-items'>";
            echo "<table><tr><th>Product</th><th>Quantity</th><th>Total Price</th></tr>";

            $order_id = $order['Id'];
            $item_sql = "SELECT p.Name, oi.Quantity, oi.Price FROM order_item oi JOIN product p ON oi.ProductId = p.Id WHERE oi.OrderId = ?";
            $item_stmt = $conn->prepare($item_sql);
            $item_stmt->bind_param("i", $order_id);
            $item_stmt->execute();
            $items = $item_stmt->get_result();

            $grandTotal = 0;
            while ($item = $items->fetch_assoc()) {
                $grandTotal += $item['Price'];
                echo "<tr>
                        <td>{$item['Name']}</td>
                        <td>{$item['Quantity']}</td>
                        <td>₹" . number_format($item['Price'], 2) . "</td>
                      </tr>";
            }

            echo "<tr><td colspan='2'><strong>Total</strong></td><td><strong>₹" . number_format($grandTotal, 2) . "</strong></td></tr>";
            echo "</table></div>";
        }
    } else {
        echo "<p>No orders found.</p>";
    }

    $stmt->close();
    $conn->close();
    ?>
  </div>

  <script>
    $(document).ready(function () {
      $(document).on("click", ".toggle-btn", function () {
        let $btn = $(this);
        let $items = $btn.closest(".order-container").next(".order-items");

        $items.slideToggle();
        $btn.toggleClass("active");

        if ($btn.hasClass("active")) {
          $btn.text("Cancel");
        } else {
          $btn.text("View Items");
        }
      });
    });
  </script>
</body>
</html>
