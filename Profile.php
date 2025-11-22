<?php
session_start();
include 'Mysqlconnection.php';

// Check if the user is logged in
if (!isset($_SESSION['EmployeeID'])) {
    // If not logged in, redirect to the login page
    header("Location: login.php");
    exit();
}

// Assuming the user's EmployeeID is stored in the session
$employeeID = $_SESSION['EmployeeID'];

if (!$employeeID) {
    die("Employee ID not provided.");
}

// Fetch user details
$sql = "SELECT * FROM users WHERE EmployeeID = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $employeeID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

// Handle form submission for profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateProfile'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    // Update query
    $update_sql = "UPDATE users SET name = ?, phone = ?, email = ? WHERE EmployeeID = ?";
    $update_stmt = $connection->prepare($update_sql);
    $update_stmt->bind_param("ssss", $name, $phone, $email, $employeeID);

    if ($update_stmt->execute()) {
        echo "<p>Profile updated successfully.</p>";
        header("Location: profile.php");
        exit;
    } else {
        echo "<p>Error updating profile: " . $connection->error . "</p>";
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updatePassword'])) {
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];

    // Verify current password
    if ($currentPassword === $user['password']) {
        $update_password_sql = "UPDATE users SET password = ? WHERE EmployeeID = ?";
        $update_password_stmt = $connection->prepare($update_password_sql);
        $update_password_stmt->bind_param("ss", $newPassword, $employeeID);

        if ($update_password_stmt->execute()) {
            echo "<p>Password updated successfully.</p>";
            header("Location: profile.php");
            exit;
        } else {
            echo "<p>Error updating password: " . $connection->error . "</p>";
        }
    } else {
        echo "<script>
                alert('Current password is incorrect.');
                window.location.href='profile.php';
              </script>";
    }
}

$connection->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Images/logo.png">
    <title>Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 5em;
            padding: 0;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 400px;
            text-align: center;
        }

        img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        form {
            display: none;
            flex-direction: column;
            gap: 15px;
        }

        form.active {
            display: flex;
        }

        label {
            font-weight: bold;
            text-align: left;
            display: block;
            margin-bottom: 5px;
        }

        input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 100%;
        }

        button {
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        p {
            color: #777;
        }

        a {
            text-decoration: none;
            color: black;
        }
    </style>
    <script>
        function toggleForms(formToShow) {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => form.classList.remove('active'));
            document.getElementById(formToShow).classList.add('active');
        }

        window.onload = function () {
            toggleForms('profileForm'); // Show profile form by default
        };
    </script>
</head>
<body>
    <div class="container">
        <h1>Profile</h1>
        <!-- Profile Form -->
        <form id="profileForm" method="POST" class="active">
            <input type="hidden" name="updateProfile" value="1">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <!-- <a href="javascript:void(0);" onclick="toggleForms('passwordForm')">Do you want to change password?</a> -->

            <button type="submit">Update</button>
        </form>

        <!-- Password Form -->
        <form id="passwordForm" method="POST">
            <input type="hidden" name="updatePassword" value="1">
            <label for="currentPassword">Current Password:</label>
            <input type="password" id="currentPassword" name="currentPassword" required>

            <label for="newPassword">New Password:</label>
            <input type="password" id="newPassword" name="newPassword" required>

            <button type="submit">Update Password</button>
            <a href="javascript:void(0);" onclick="toggleForms('profileForm')">Back to Profile Form</a>
        </form>
    </div>
</body>
</html>
