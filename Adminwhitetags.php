<?php
session_start();
include 'Mysqlconnection.php'; // Include database connection file
include 'Adminsidebar.php'; // Include Sidebar file

if (!isset($_SESSION['auth_token']) || $_SESSION['EmployeeID'] !== "Admin") {
    header("Location: Login.php");
    exit();
}

// Get current month and year
$currentMonth = isset($_GET['month']) ? $_GET['month'] : date('n'); // Current month number (1-12)
$currentYear = isset($_GET['year']) ? $_GET['year'] : date('Y'); // Current year (e.g., 2025)

// Create date boundaries for the selected month
$startDate = date('Y-m-d', strtotime("$currentYear-$currentMonth-01"));
$endDate = date('Y-m-t', strtotime("$currentYear-$currentMonth-01"));

// Generate a list of past 12 months for the dropdown
$months = [];
for ($i = 0; $i < 12; $i++) {
    $timestamp = strtotime("-$i months");
    $monthNumber = date('n', $timestamp);
    $yearNumber = date('Y', $timestamp);
    $monthName = date('F Y', $timestamp);
    $months[] = [
        'month' => $monthNumber,
        'year' => $yearNumber,
        'name' => $monthName
    ];
}

// Prepare the base query with date filter
$baseQuery = "FROM whitetagdetails WHERE detecteddate BETWEEN '$startDate' AND '$endDate'";

// Fetch all records for the selected month
$query = "SELECT * $baseQuery ORDER BY tagid ASC";
$result = $connection->query($query);

// Count queries for status summary
$totalQuery = "SELECT COUNT(*) as total_count $baseQuery";

$totalResult = $connection->query($totalQuery);

$totalCount = $totalResult->fetch_assoc()['total_count'];

// Get the selected month name for display
$selectedMonthName = date('F Y', strtotime("$currentYear-$currentMonth-01"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Images/logo.png">
    <title>Created White Tags</title>
    <style>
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
        /* Basic styles for body layout */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .content {
            flex: 1;
            padding: 20px;
            width: 100%;
            max-width: 1200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: margin-left 0.3s ease;
        }

        /* Month selector styling */
        .month-selector {
            margin-bottom: 20px;
            text-align: center;
        }

        .month-selector select {
            padding: 8px 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            background-color: white;
            cursor: pointer;
        }

        /* Status summary box styling */
        .status-summary {
            display: flex;
            justify-content: space-around;
            width: 100%;
            margin-bottom: 20px;
            max-width: 800px;
        }

        .status-box {
            padding: 15px 25px;
            border-radius: 8px;
            text-align: center;
            width: 28%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 0 10px;
        }

        .status-box h3 {
            margin-top: 0;
            margin-bottom: 5px;
            font-size: 18px;
        }

        .status-box .count {
            font-size: 28px;
            font-weight: bold;
        }

        .total {
            background-color: #e2e3e5;
            color: #383838;
            border: 1px solid #d6d8db;
        }

        .completed {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        /* Table styling with horizontal scroll */
        .table-container {
            width: 100%;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            overflow-x: auto;
        }

        h1 {
            text-align: center;
            color: black;
            margin-bottom: 10px;
        }

        .month-subtitle {
            text-align: center;
            color: #555;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
            /* Minimum width to allow horizontal scrolling */
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            white-space: nowrap;
            /* Prevents text from wrapping */
        }

        th {
            background-color: #838485;
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .update-btn {
            padding: 8px 12px;
            background-color: #838485;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .update-btn:hover {
            background-color: #383838;
        }

        .null-value {
            background-color: red;
            color: white;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
            display: inline-block;
            text-align: center;
        }

        /* Filter controls */
        .filter-controls {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
            gap: 10px;
        }

        .filter-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s, opacity 0.3s;
        }

        .filter-btn:hover {
            opacity: 0.9;
        }

        .filter-btn.active {
            box-shadow: 0 0 0 2px #000;
        }

        .btn-all {
            background-color: #e2e3e5;
            color: #383838;
        }

        .btn-completed {
            background-color: #d4edda;
            color: #155724;
        }

        .btn-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        /* No records found message */
        .no-records {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            color: #666;
        }

        /* Responsive styling for smaller screens */
        @media (max-width: 768px) {
            .content {
                padding: 10px;
            }

            h1 {
                font-size: 1.5em;
            }

            .status-summary {
                flex-direction: column;
                align-items: center;
            }

            .status-box {
                width: 80%;
                margin-bottom: 10px;
            }

            /* Make the table scroll horizontally on small screens */
            .table-container {
                padding: 10px;
                box-shadow: none;
            }

            table {
                min-width: 100%;
                /* Let the table expand to fit the screen */
                font-size: 0.9em;
                /* Adjust font size for smaller screens */
            }

            th,
            td {
                padding: 8px;
            }

            .update-btn {
                padding: 6px 10px;
                font-size: 0.8em;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.2em;
                margin-bottom: 10px;
            }

            /* Stack columns on very small screens */
            .table-container {
                padding: 5px;
            }

            table {
                font-size: 0.8em;
            }

            th,
            td {
                padding: 5px;
            }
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

        // Function to change month
        function changeMonth() {
            const select = document.getElementById('monthSelector');
            const [month, year] = select.value.split('-');
            window.location.href = '?month=' + month + '&year=' + year;
        }

        // Function to filter table rows
        function filterTable(status) {
            const table = document.querySelector('table');
            const rows = table.querySelectorAll('tbody tr');
            const allBtn = document.getElementById('filterAll');
            const completedBtn = document.getElementById('filterCompleted');
            const pendingBtn = document.getElementById('filterPending');
            
            // Remove active class from all buttons
            allBtn.classList.remove('active');
            completedBtn.classList.remove('active');
            pendingBtn.classList.remove('active');

            if (status === 'all') {
                rows.forEach(row => {
                    row.style.display = '';
                });
                allBtn.classList.add('active');
            } else {
                rows.forEach(row => {
                    const statusCell = row.cells[11].textContent.trim();
                    if (statusCell === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        }
    </script>
    <!-- Sidebar is included here from Sidebar.php -->
    <div class="content">
        <h1>Created White Tags</h1>
        
        <h3 class="month-subtitle"><?php echo $selectedMonthName; ?></h3>

        <div class="table-container">
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Tag ID</th>
                            <th>Employee ID</th>
                            <th>Detected Name</th>
                            <th>Detected Date</th>
                            <th>Fuguai Details</th>
                            <th>Department/Machine</th>
                            <th>Corrected Date</th>
                            <th>Solved_E_P_F_No</th>
                            <th>Solved_name</th>
                            <th>Rectification</th>
                            <th>Other</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php
                            // Check if 'correcteddate' is not empty and update the status to 'Completed' if necessary
                            if (!empty($row['correcteddate'])) {
                                $updateStatusQuery = "UPDATE whitetagdetails SET status = 'Completed' WHERE tagid = ?";
                                $stmt = $connection->prepare($updateStatusQuery);
                                $stmt->bind_param("i", $row['tagid']);
                                $stmt->execute();
                                $stmt->close();

                                // Reflect the updated status in the current $row
                                $row['status'] = 'Completed';
                            } else if (empty($row['correcteddate'])) {
                                $updateStatusQuery = "UPDATE whitetagdetails SET status = 'pending' WHERE tagid = ?";
                                $stmt = $connection->prepare($updateStatusQuery);
                                $stmt->bind_param("i", $row['tagid']);
                                $stmt->execute();
                                $stmt->close();

                                $row['status'] = 'pending';
                            }
                            ?>
                            <tr>
                                <td><?php echo $row['tagid']; ?></td>
                                <td><?php echo empty($row['EmployeeID']) ? '<span class="null-value">NULL</span>' : $row['EmployeeID']; ?>
                                </td>
                                <td><?php echo empty($row['detectedname']) ? '<span class="null-value">NULL</span>' : $row['detectedname']; ?>
                                </td>
                                <td><?php echo empty($row['detecteddate']) ? '<span class="null-value">NULL</span>' : $row['detecteddate']; ?>
                                </td>
                                <td><?php echo empty($row['Fuguai_details']) ? '<span class="null-value">NULL</span>' : $row['Fuguai_details']; ?>
                                </td>
                                <td><?php echo empty($row['dept_machine']) ? '<span class="null-value">NULL</span>' : $row['dept_machine']; ?>
                                </td>
                                <td><?php echo empty($row['correcteddate']) ? '<span class="null-value">NULL</span>' : $row['correcteddate']; ?>
                                </td>
                                <td><?php echo empty($row['Solved_E_P_F_No']) ? '<span class="null-value">NULL</span>' : $row['Solved_E_P_F_No']; ?>
                                </td>
                                <td><?php echo empty($row['Solved_name']) ? '<span class="null-value">NULL</span>' : $row['Solved_name']; ?>
                                </td>
                                <td><?php echo empty($row['rectification']) ? '<span class="null-value">NULL</span>' : $row['rectification']; ?>
                                </td>
                                <td><?php echo empty($row['other']) ? '<span class="null-value">NULL</span>' : $row['other']; ?>
                                </td>
                                <td><?php echo empty($row['status']) ? '<span class="null-value">NULL</span>' : $row['status']; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-records">
                    <p>No white tags found for <?php echo $selectedMonthName; ?>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
    $connection->close();
    ?>
</body>

</html>