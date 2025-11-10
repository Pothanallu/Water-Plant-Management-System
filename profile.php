<?php
session_start();
include 'db.php'; // Include your database connection file

// Fetch user details
$user = null;
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM user WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
}

// Update user details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $landmark = $_POST['landmark'];
    
    $stmt = $conn->prepare("UPDATE user SET Name = ?, PhoneNo = ?, Email = ?, Address = ?, Landmark = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $name, $phone, $email, $address, $landmark, $userId);
    $stmt->execute();
    $stmt->close();
    
    // Refresh user data
    header("Location: profile.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
        function toggleUpdateForm() {
            var profileContainer = document.querySelector(".profile-container");
            var updateContainer = document.querySelector(".update-container");
            var button = document.getElementById("toggleButton");
            var container = document.querySelector(".container");
            
            if (updateContainer.style.display === "none" || updateContainer.style.display === "") {
                updateContainer.style.display = "block";
                profileContainer.style.width = "50%";
                updateContainer.style.width = "50%";
                container.style.justifyContent = "space-between";
                button.innerHTML = "<i class='fas fa-times'></i> Cancel";
            } else {
                updateContainer.style.display = "none";
                profileContainer.style.width = "100%";
                container.style.justifyContent = "center";
                button.innerHTML = "<i class='fas fa-edit'></i> Update Details";
            }
        }
    </script>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
            margin: 0;
        }
        .container {
            display: flex;
            background: white;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            width: 100%;
            justify-content: center;
        }
        .profile-container, .update-container {
            padding: 30px;
            border-radius: 10px;
            background: #fff;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .profile-container {
            width: 100%;
        }
        .update-container {
            display: none;
            width: 50%;
        }
        .profile-details p {
            text-align: left;
            background: #f1f1f1;
            padding: 12px;
            border-radius: 6px;
            margin: 8px 0;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 14px 18px;
            cursor: pointer;
            border-radius: 6px;
            margin-top: 10px;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        label {
            display: block;
            text-align: left;
            font-weight: bold;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        .update-container button {
            background-color: #28a745;
        }
        .update-container button:hover {
            background-color: #218838;
        }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: center;
            }
            .profile-container, .update-container {
                width: 100%;
            }
        }
    
        .cancel-btn {
  position: absolute;
  top: 10px;
  right: 10px;
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
  color: red;
  transition: color 0.3s ease-in-out;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  width: fit-content;
  padding: 5px;
}

.cancel-btn:hover {
  background: rgba(255, 0, 0, 0.1);
  border-radius: 6px;
  color: darkred;
}
    </style>
</head>
<body>
<div class="container">
    <div class="profile-container">
        <button class="cancel-btn" onclick="window.location.href='home.php'; return false;">✖</button>
        <h2><i class="fas fa-user-circle"></i> Your Profile</h2>
        <?php if ($user): ?>
            <div class="profile-details">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['Name']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['PhoneNo']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($user['Address']); ?></p>
                <p><strong>Landmark:</strong> <?php echo htmlspecialchars($user['Landmark']); ?></p>
            </div>
            <button id="toggleButton" onclick="toggleUpdateForm()"><i class="fas fa-edit"></i> Update Details</button>
        <?php else: ?>
            <p class="error-message">User details could not be retrieved.</p>
        <?php endif; ?>
    </div>
    <div class="update-container">
        <form method="POST">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['Name']); ?>" required>
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['PhoneNo']); ?>" required>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['Address']); ?>" required>
            <label for="landmark">Landmark</label>
            <input type="text" id="landmark" name="landmark" value="<?php echo htmlspecialchars($user['Landmark']); ?>" required>
            <button type="submit" name="update"><i class="fas fa-save"></i> Save Changes</button>
        </form>
    </div>
</div>

</body>
</html>
