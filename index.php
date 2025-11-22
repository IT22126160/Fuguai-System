<?php
    session_start();

    if(!isset($_SESSION['auth_token'])){
        header("Location: login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Images/logo.png">
    <title>Card Layout with Profile Dropdown</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
        }
        .header {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            position: absolute;
            top: 10px;
            right: 20px;
        }
        .profile-container {
            position: relative;
            display: inline-block;
        }
        .profile-container img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
        }
        .dropdown {
            display: none;
            position: absolute;
            top: 50px;
            right: 0;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            z-index: 100;
        }
        .dropdown a {
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            color: #333;
            font-size: 16px;
            background-color: white;
            transition: background-color 0.3s;
        }
        .dropdown a:hover {
            background-color: #f0f0f0;
        }
        .container {
            display: flex;
            gap: 20px;
        }
        .card {
            width: 200px;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            color: white;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .red-tag {
            background-color: #ff4c4c;
        }
        .white-tag {
            background-color: #ffffff;
            color: #333;
            border: 2px solid #ddd;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="profile-container">
            <img src="Images/image.png" alt="Profile" id="profileImg">
            <div class="dropdown" id="dropdownMenu">
                <a href="Profile.php">Profile</a>
                <a href="Logout.php">Logout</a>
            </div>
        </div>
    </div>
    <div class="container">
        <a href="Redtagdetails.php"><div class="card red-tag">Red Tag</div></a>
        <a href="Whitetagdetails.php"><div class="card white-tag">White Tag</div></a>
    </div>
    
    <script>
        const profileImg = document.getElementById('profileImg');
        const dropdownMenu = document.getElementById('dropdownMenu');

        profileImg.addEventListener('click', () => {
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', (event) => {
            if (!profileImg.contains(event.target) && !dropdownMenu.contains(event.target)) {
                dropdownMenu.style.display = 'none';
            }
        });
    </script>
</body>
</html>
