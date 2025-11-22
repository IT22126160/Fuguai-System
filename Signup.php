<?php
include 'Mysqlconnection.php';

// Enable MySQLi error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (isset($_POST['submit'])) {
    // Retrieve form data
    $employeeID = $_POST['EmployeeID'];
    $name = $_POST['name'];
    $phone = $_POST['Phone'];
    $email = $_POST['email'];
    $password = $_POST['Password'];
    $confirmPassword = $_POST['cPassword'];

    // Password confirmation check
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match!');</script>";
        exit();
    }

    // Check if EmployeeID already exists
    $checkQuery = "SELECT * FROM users WHERE EmployeeID = ?";
    $stmt = $connection->prepare($checkQuery);
    $stmt->bind_param("s", $employeeID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Employee ID already exists');</script>";
        exit();
    }

    $stmt = $connection->prepare("INSERT INTO users (EmployeeID, name, phone, email, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $employeeID, $name, $phone, $email, $password); // Save only the file name

    try {
        // Execute the statement
        if ($stmt->execute()) {
            echo '<script>
                        alert("Signup successful!");
                        window.location.href="Login.php";
                        </script>';
        } else {
            echo "<script>alert('Database error: Could not execute statement.');</script>";
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) { // 1062 is the MySQL error code for duplicate entry
            echo "<script>alert('Employee ID already exists');</script>";
        } else {
            echo "<script>alert('An error occurred: " . $e->getMessage() . "');</script>";
        }
    }

    // Close the statement and connection
    $stmt->close();
    $connection->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Images/logo.png">
    <title>Signup</title>
    <style>
        /* Reset some default styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: url("./Images/Signup_background.jpg") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            color: #333;
        }

        .addform {
            margin: 5em 0;
            background-color: rgba(255, 255, 255, 0.7);
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .addform form {
            display: flex;
            flex-direction: column;
        }

        .empInputContainer {
            margin-bottom: 1rem;
        }

        .empInputContainer label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .empInputContainer input[type="text"],
        .empInputContainer input[type="name"],
        .empInputContainer input[type="phone"],
        .empInputContainer input[type="email"],
        .empInputContainer input[type="password"],
        .empInputContainer input[type="file"] {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
            color: #333;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .empInputContainer input:focus {
            border-color: #5d9cec;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .buttons .backbtn,
        .buttons button[type="submit"] {
            padding: 0.8rem 1.2rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .buttons .backbtn a {
            color: #ffffff;
            text-decoration: none;
        }

        .buttons .backbtn {
            background-color: #6c757d;
        }

        .buttons .backbtn:hover {
            background-color: #5a6268;
        }

        .buttons button[type="submit"] {
            background-color: #5d9cec;
        }

        .buttons button[type="submit"]:hover {
            background-color: #4a89dc;
        }
    </style>

</head>

<body>

    <!-- Content -->
    <div class="addform">
        <form action="Signup.php" method="post" enctype="multipart/form-data">
            <div class="empInputContainer">
                <label for="">Employee ID</label>
                <input type="text" name="EmployeeID" placeholder="Employee ID" required><br>
            </div>
            <div class="empInputContainer">
                <label for="">Name</label>
                <input type="name" name="name" placeholder="Name" required><br>
            </div>
            <div class="empInputContainer">
                <label for="">Phone number</label>
                <input type="phone" name="Phone" placeholder="Phone number" required><br>
            </div>
            <div class="empInputContainer">
                <label for="">Email</label>
                <input type="email" name="email" placeholder="Email" required><br>
            </div>
            <div class="empInputContainer">
                <label for="">Password</label>
                <input type="password" name="Password" placeholder="*********" required><br>
            </div>
            <div class="empInputContainer">
                <label for="">Confirm Password</label>
                <input type="password" name="cPassword" placeholder="*********" required><br>
            </div>
            <div class="buttons">
                <button class="backbtn"><a href="Login.php">Back</a></button>
                <button type="submit" name="submit">Signup</button>
            </div>
        </form>
    </div>
</body>

</html>