<?php
session_start();
include 'Mysqlconnection.php'; // Include database connection file
include 'Whitesidebar.php'; // Include Sidebar file with filter variables

if (!isset($_SESSION['auth_token'])) {
    header("Location: Login.php");
    exit();
}

// Get filter variables from URL or use current month/year
$currentMonth = isset($_GET['month']) ? $_GET['month'] : date('m');
$currentYear = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Format date for MySQL query (YYYY-MM)
$dateFilter = "$currentYear-$currentMonth";

// Check for date column in whitetagdetails
$checkColumnsQuery = "SHOW COLUMNS FROM whitetagdetails";
$columnsResult = $connection->query($checkColumnsQuery);
$dateColumnToFilter = 'detecteddate'; // Default column name to filter by

// Look for appropriate date columns
if ($columnsResult) {
    while ($column = $columnsResult->fetch_assoc()) {
        $columnName = $column['Field'];
        // Check for the main date column we want to filter by
        if ($columnName === 'detecteddate') {
            $dateColumnToFilter = $columnName;
            break;
        }
    }
}

// Query with date filter applied
$query = "SELECT * FROM whitetagdetails 
          WHERE DATE_FORMAT($dateColumnToFilter, '%Y-%m') = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("s", $dateFilter);
$stmt->execute();
$result = $stmt->get_result();

// Get current month and year names for display
$months = [
    '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
    '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
    '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
];
$currentMonthName = $months[$currentMonth];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Images/logo.png">
    <title>Created White Tags</title>
    <style>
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
            justify-content: center;
            align-items: center;
            transition: margin-left 0.3s ease;
            margin-left: 250px; /* Add this to account for the sidebar width */
        }

        /* Adjust content margin when sidebar is collapsed */
        .sidebar.shrink + .content {
            margin-left: 60px;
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
            margin-bottom: 20px;
        }

        /* Month display style */
        .current-filter {
            text-align: center;
            font-size: 1.2em;
            margin-bottom: 15px;
            color: #383838;
            font-weight: bold;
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

        /* No records message */
        .no-records {
            text-align: center;
            padding: 20px;
            font-size: 1.2em;
            color: #666;
        }

        /* Responsive styling for smaller screens */
        @media (max-width: 768px) {
            .content {
                padding: 10px;
                margin-left: 60px; /* Smaller margin for collapsed sidebar */
            }

            h1 {
                font-size: 1.5em;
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
                margin: 5em;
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
                margin: 5em;
            }

            th,
            td {
                padding: 5px;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar is included here from Whitesidebar.php -->
    <div class="content">
        <div class="table-container">
            <h1>Created White Tags</h1>
            <div class="current-filter">Showing data for: <?php echo $currentMonthName . ' ' . $currentYear; ?></div>
            
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Tag ID<br>(ටැග් අංකය)</th>
                            <th>Employee ID<br>(සේවක අංකය)</th>
                            <th>Detected Name<br>(හදුනා ගත් සේවකයාගේ නම)</th>
                            <th>Detected Date<br>(හදුනා ගත් දිනය)</th>
                            <th>Fuguai Details<br>(දෝෂ විස්තරය)</th>
                            <th>Line No<br>(යන්ත්‍ර පෙළ අංකය)</th>
                            <th>Department/Machine<br>(යන්ත්‍ර අංකය)</th>
                            <th>Corrected Date<br>(දෝෂ නිවැරදි කළ දිනය)</th>
                            <th>Solved_E_P_F_No<br>(දෝෂ නිවැරදි කළ පුද්ගලයාගේ E_P_F අංකය)</th>
                            <th>Solved_name<br>(දෝෂ නිවැරදි කළ පුද්ගලයාගේ නම)</th>
                            <th>Rectification<br>(නිවැරදි  කළ ආකාරය)</th>
                            <th>Other<br>(අමතර තොරතුරු)</th>
                            <th>Status<br>(තත්ත්වය)</th>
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
                                <td><?php echo empty($row['lineNo']) ? '<span class="null-value">NULL</span>' : $row['lineNo']; ?>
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
                <div class="no-records">No white tags found for <?php echo $currentMonthName . ' ' . $currentYear; ?>.</div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Add event listener to sync sidebar toggle with content margin
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.querySelector('.content');
            
            const toggleBtn = document.querySelector('.toggle-btn');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    if (sidebar.classList.contains('shrink')) {
                        content.style.marginLeft = '60px';
                    } else {
                        content.style.marginLeft = '250px';
                    }
                });
            }
        });
    </script>

    <?php
    // // Close the database connection
    // $stmt->close();
    // $connection->close();
    ?>
</body>

</html>