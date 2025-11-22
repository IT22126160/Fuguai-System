<?php
session_start();
include 'Mysqlconnection.php';

// Enable MySQLi error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (isset($_POST['login'])) {
    // Retrieve form data
    $employeeID = $_POST['EmployeeID'];
    $password = $_POST['Password'];

    // Prepare and bind SQL statement to prevent SQL injection
    $stmt = $connection->prepare("SELECT * FROM users WHERE EmployeeID = ? AND password = ?");
    $stmt->bind_param("ss", $employeeID, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the user exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); // Fetch the user data

        // Successful login
        $_SESSION['auth_token'] = md5(uniqid(rand(), true));
        $_SESSION['EmployeeID'] = $row['EmployeeID']; // Store EmployeeID in session
        $_SESSION['name'] = $row['name']; // Store name in session

        if ($employeeID === "Admin" && $password === "Admin@123") {
            header("Location: Adminredtags.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        // Invalid credentials
        echo "<script>
                alert('Invalid Employee ID or Password');
                window.location.href='Login.php';
              </script>";
    }

    // Close statement and connection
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
    <title>Login</title>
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
            height: 100vh;
            margin: 0;
            color: #333;
        }

        .loginform {
            background-color: rgba(255, 255, 255, 0.9);
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .loginform form {
            display: flex;
            flex-direction: column;
        }

        .inputContainer {
            margin-bottom: 1.5rem;
        }

        .inputContainer label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .inputContainer input[type="text"],
        .inputContainer input[type="password"] {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
            color: #333;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .inputContainer input:focus {
            border-color: #5d9cec;
        }

        .buttons {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .buttons .signupbtn,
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

        .buttons .signupbtn a {
            color: #ffffff;
            text-decoration: none;
        }

        .buttons .signupbtn {
            background-color: #6c757d;
        }

        .buttons .signupbtn:hover {
            background-color: #5a6268;
        }

        .buttons button[type="submit"] {
            background-color: #5d9cec;
        }

        .buttons button[type="submit"]:hover {
            background-color: #4a89dc;
        }

        .noacc {
            text-decoration: none;
            color: black;

        }
    </style>

    <script>
        window.history.forward();
        function noBack() { window.history.forward(); }
        window.onload = noBack;
        window.onpageshow = function (evt) { if (evt.persisted) noBack(); }
    </script>

</head>

<body>

    <!-- Content -->
    <div class="loginform">
        <form action="Login.php" method="post">
            <div class="inputContainer">
                <label for="EmployeeID">Employee ID</label>
                <input type="text" id="EmployeeID" name="EmployeeID" placeholder="Employee ID" required>
            </div>
            <div class="inputContainer">
                <label for="Password">Password</label>
                <input type="password" id="Password" name="Password" placeholder="*********" required>
            </div>
            <a href="Signup.php" class="noacc">Don't have an account?Sign up</a><br />
            <a href="Signup.php" class="noacc">Forgot Password</a><br />
            <div class="buttons">
                <button type="submit" name="login">Login</button>
            </div>
        </form>
    </div>
</body>

</html>