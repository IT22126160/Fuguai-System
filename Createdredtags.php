<?php
session_start();
include 'Mysqlconnection.php'; // Include database connection file
include 'Redsidebar.php'; // Include Sidebar file with filter functionality

if (!isset($_SESSION['auth_token'])) {
    header("Location: Login.php");
    exit();
}

// Get current month and year from the query string (these should come from the sidebar filter)
$currentMonth = isset($_GET['month']) ? $_GET['month'] : date('m'); // Using 'm' format to match sidebar
$currentYear = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Format date for MySQL query (YYYY-MM-DD)
$startDate = date('Y-m-d', strtotime("$currentYear-$currentMonth-01"));
$endDate = date('Y-m-t', strtotime("$currentYear-$currentMonth-01"));

// Modify the query to filter by the selected month
$query = "SELECT * FROM redtagdetails WHERE DATE_FORMAT(detecteddate, '%Y-%m') = ?";
$stmt = $connection->prepare($query);
$dateFilter = "$currentYear-$currentMonth";
$stmt->bind_param("s", $dateFilter);
$stmt->execute();
$result = $stmt->get_result();

// Get the selected month name for display
$selectedMonthName = date('F Y', strtotime("$currentYear-$currentMonth-01"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Images/logo.png">
    <title>Created Red Tags</title>
    <style>
        /* Basic styles for body layout */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .content {
            flex: 1;
            padding: 20px;
            margin-left: 250px; /* Match the sidebar width */
            width: calc(100% - 250px);
            transition: margin-left 0.3s ease;
        }

        /* Adjust content when sidebar is collapsed */
        .sidebar.shrink + .content {
            margin-left: 60px;
            width: calc(100% - 60px);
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
            color: #d32f2f;
            margin-bottom: 20px;
        }

        .month-subtitle {
            text-align: center;
            color: #555;
            margin-bottom: 20px;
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
            background-color: #d32f2f;
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .update-btn,
        .delete-btn {
            padding: 8px 12px;
            background-color: #d32f2f;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .update-btn:hover,
        .delete-btn:hover {
            background-color: #9e2c24;
        }

        .null-value {
            background-color: red;
            color: white;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
        }
    </style>
    <script>
        // Function to handle sidebar toggle and adjust content margin
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.querySelector('.content');
            
            // Initial check
            if (sidebar && content) {
                if (sidebar.classList.contains('shrink')) {
                    content.style.marginLeft = '60px';
                    content.style.width = 'calc(100% - 60px)';
                }
            }
            
            // Listen for sidebar toggle events
            document.addEventListener('sidebarToggled', function() {
                if (sidebar.classList.contains('shrink')) {
                    content.style.marginLeft = '60px';
                    content.style.width = 'calc(100% - 60px)';
                } else {
                    content.style.marginLeft = '250px';
                    content.style.width = 'calc(100% - 250px)';
                }
            });
        });
    </script>
</head>

<body>
    <div class="content">
        <div class="table-container">
            <h1>Created Red Tags</h1>
            <h3 class="month-subtitle"><?php echo $selectedMonthName; ?></h3>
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
                            <th>Fuguai Image<br>(දෝෂයේ ඡායාරූපය)</th>
                            <th>Agreed Date<br>(දෝෂය නිවැරදි කිරීමට එකඟ වූ දිනය)</th>
                            <th>Corrected Date<br>(දෝෂ නිවැරදි කළ දිනය)</th>
                            <th>Solved_E_P_F_No<br>(දෝෂ නිවැරදි කළ පුද්ගලයාගේ E_P_F අංකය)</th>
                            <th>Solved_name<br>(දෝෂ නිවැරදි කළ පුද්ගලයාගේ නම)</th>
                            <th>Rectification<br>(නිවැරදි කළ ආකාරය)</th>
                            <th>Status<br>(තත්ත්වය)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php
                            // Check if 'correcteddate' is not empty and update the status to 'Completed' if necessary
                            if (!empty($row['correcteddate'])) {
                                $updateStatusQuery = "UPDATE redtagdetails SET status = 'Completed' WHERE tagid = ?";
                                $updateStmt = $connection->prepare($updateStatusQuery);
                                $updateStmt->bind_param("i", $row['tagid']);
                                $updateStmt->execute();
                                $updateStmt->close();

                                // Reflect the updated status in the current $row
                                $row['status'] = 'Completed';
                            } else if (empty($row['correcteddate'])) {
                                $updateStatusQuery = "UPDATE redtagdetails SET status = 'pending' WHERE tagid = ?";
                                $updateStmt = $connection->prepare($updateStatusQuery);
                                $updateStmt->bind_param("i", $row['tagid']);
                                $updateStmt->execute();
                                $updateStmt->close();

                                $row['status'] = 'pending';
                            }
                            
                            $file_path = "FuguaiImages/" . $row['fuguaiImage'];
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
                                <td><a href="<?php echo $file_path; ?>" class="btn btn-primary" download>Download</a></td>
                                <td><?php echo empty($row['agreedate']) ? '<span class="null-value">NULL</span>' : $row['agreedate']; ?>
                                </td>
                                <td><?php echo empty($row['correcteddate']) ? '<span class="null-value">NULL</span>' : $row['correcteddate']; ?>
                                </td>
                                <td><?php echo empty($row['Solved_E_P_F_No']) ? '<span class="null-value">NULL</span>' : $row['Solved_E_P_F_No']; ?>
                                </td>
                                <td><?php echo empty($row['Solved_name']) ? '<span class="null-value">NULL</span>' : $row['Solved_name']; ?>
                                </td>
                                <td><?php echo empty($row['rectification']) ? '<span class="null-value">NULL</span>' : $row['rectification']; ?>
                                </td>
                                <td><?php echo $row['status']; ?></td>
                                <td>
                                    <form action="Updateredtag.php" method="get">
                                        <input type="hidden" name="tagid" value="<?php echo $row['tagid']; ?>">
                                        <button type="submit" class="update-btn">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 20px;">
                    <p style="font-size: 18px; color: #d32f2f;">No red tags found for <?php echo $selectedMonthName; ?>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Add an event emitter for sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("shrink");
            
            // Create and dispatch a custom event
            const event = new CustomEvent('sidebarToggled');
            document.dispatchEvent(event);
            
            // Update the visibility of the tag counts when sidebar is toggled
            const tagCounts = document.querySelectorAll('.tag-count');
            tagCounts.forEach(count => {
                if (sidebar.classList.contains('shrink')) {
                    count.style.display = 'inline-block';
                }
            });
        }
    </script>
</body>

</html>