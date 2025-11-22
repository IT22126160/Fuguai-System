<?php
// Make sure we have a database connection
if (!isset($connection)) {
    include 'Mysqlconnection.php';
}

// Get current month and year if not specified
$currentMonth = isset($_GET['month']) ? $_GET['month'] : date('m');
$currentYear = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Format date for MySQL query (YYYY-MM)
$dateFilter = "$currentYear-$currentMonth";

// First, let's check what date columns are available
$checkColumnsQuery = "SHOW COLUMNS FROM redtagdetails";
$columnsResult = $connection->query($checkColumnsQuery);
$dateColumnRedTags = 'date'; // Default column name to try
$dateColumnCompletedRedTags = 'date'; // Default column name to try

// Look for appropriate date columns in redtagdetails
if ($columnsResult) {
    while ($column = $columnsResult->fetch_assoc()) {
        $columnName = $column['Field'];
        // Check for various possible date column names
        if (stripos($columnName, 'date') !== false) {
            $dateColumnRedTags = $columnName;
            $dateColumnCompletedRedTags = $columnName;
            break;
        }
    }
}

// Count pending red tags for the selected month
$pendingRedTagsQuery = "SELECT COUNT(*) as count FROM redtagdetails 
                        WHERE status = 'pending' 
                        AND DATE_FORMAT($dateColumnRedTags, '%Y-%m') = '$dateFilter'";
$pendingRedTagsResult = $connection->query($pendingRedTagsQuery);
$pendingRedTagsCount = 0;
if ($pendingRedTagsResult && $row = $pendingRedTagsResult->fetch_assoc()) {
    $pendingRedTagsCount = $row['count'];
}

// Count completed red tags for the selected month
$completedRedTagsQuery = "SELECT COUNT(*) as count FROM redtagdetails 
                          WHERE status = 'Completed' 
                          AND DATE_FORMAT($dateColumnCompletedRedTags, '%Y-%m') = '$dateFilter'";
$completedRedTagsResult = $connection->query($completedRedTagsQuery);
$completedRedTagsCount = 0;
if ($completedRedTagsResult && $row = $completedRedTagsResult->fetch_assoc()) {
    $completedRedTagsCount = $row['count'];
}

// Get list of months for dropdown
$months = [
    '01' => 'January',
    '02' => 'February',
    '03' => 'March',
    '04' => 'April',
    '05' => 'May',
    '06' => 'June',
    '07' => 'July',
    '08' => 'August',
    '09' => 'September',
    '10' => 'October',
    '11' => 'November',
    '12' => 'December'
];

// Get all years that have data (assuming the oldest data is from 2020)
$years = range(2024, date('Y'));
?>

<!-- Sidebar.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background-color: #d32f2f;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            transition: width 0.3s;
            overflow-x: hidden;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar.shrink {
            width: 60px;
        }

        .sidebar a {
            padding: 10px 20px;
            text-decoration: none;
            font-size: 18px;
            color: #ffffff;
            display: block;
            transition: color 0.3s, background-color 0.3s;
        }

        .sidebar a:hover {
            color: #ffebee;
            background-color: #ff9999;
        }

        .sidebar .toggle-btn {
            padding: 10px 20px;
            text-align:right;
            cursor: pointer;
            color: #ffffff;
            font-size: 18px;
            background-color: #9e2c24;
        }

        .sidebar.shrink a {
            font-size: 0;
        }

        .sidebar.shrink .toggle-btn {
            font-size: 18px;
        }
        
        .bottom-links {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            padding-bottom: 20px;
        }

        .bottom-links .home {
            padding: 10px 20px;
            text-align: center;
            font-size: 18px;
            color: #ffffff;
            background-color: #505152;
            text-decoration: none;
            display: block;
            margin: 5px 10px;
            transition: background-color 0.3s, color 0.3s;
        }

        .bottom-links .home:hover {
            background-color: #707172;
            color: #ffebee;
        }

        .bottom-links .whitetag {
            padding: 10px 20px;
            text-align: center;
            font-size: 18px;
            color: #ffffff;
            background-color: #ff1a1a;
            text-decoration: none;
            display: block;
            margin: 5px 10px;
            transition: background-color 0.3s, color 0.3s;
        }

        .bottom-links .whitetag:hover {
            background-color: #ff9999;
            color: #ffebee;
        }

        .tag-count {
            background-color: #d32f2f;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 14px;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }        .sidebar.shrink .tag-count {
            right: 10px;
            font-size: 12px;
            padding: 2px 6px;
        }
        
        /* Dashboard card styles */
        .dashboard-cards {
            padding: 10px;
            margin-bottom: 10px;
        }
        .dashboard-card {
            background-color: #1e3438;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }
        .card-pending {
            border-left: 4px solid #d32f2f;
        }
        .card-completed {
            border-left: 4px solid #4caf50;
        }
        .card-title {
            font-size: 14px;
            color: #ffffff;
            margin-bottom: 5px;
        }
        .card-count {
            font-size: 24px;
            font-weight: bold;
            color: #ffffff;
        }
        .sidebar.shrink .dashboard-cards {
            display: none;
        }
        
        /* Date filter styles */
        .date-filter {
            padding: 10px 20px;
            background-color: #1e3438;
            margin-bottom: 10px;
            border-radius: 8px;
        }
        .date-filter label {
            color: #ffffff;
            font-size: 14px;
            margin-right: 5px;
        }
        .date-filter select {
            background-color: #18292e;
            color: #ffffff;
            border: 1px solid #2c4046;
            padding: 5px;
            border-radius: 4px;
            margin-right: 10px;
            margin-bottom: 5px;
        }
        .date-filter button {
            background-color: #d32f2f;
            color: #ffffff;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .date-filter button:hover {
            background-color: #b71c1c;
        }
        .sidebar.shrink .date-filter {
            display: none;
        }
    </style>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="toggle-btn" onclick="toggleSidebar()">☰</div>
        
        <a href="Redtagdetails.php">Red Tag Creation<br>(Red tag සැදීම)</a>
        <a href="CreatedRedTags.php">Created Red Tags<br>(හදුනා ගත් red tag)</a>
        <br><br>
        <!-- Date Filter -->
        <div class="date-filter">
            <form method="GET" action="">
                <label for="month">Month:</label>
                <select name="month" id="month">
                    <?php foreach ($months as $value => $name): ?>
                    <option value="<?php echo $value; ?>" <?php echo ($value == $currentMonth) ? 'selected' : ''; ?>>
                        <?php echo $name; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <br>
                
                <label for="year">Year:</label>
                <select name="year" id="year">
                    <?php foreach ($years as $year): ?>
                    <option value="<?php echo $year; ?>" <?php echo ($year == $currentYear) ? 'selected' : ''; ?>>
                        <?php echo $year; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                
                <button type="submit">Filter</button>
            </form>
        </div>
        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <div class="dashboard-card card-pending">
                <div class="card-title">Pending Red Tags (<?php echo $months[$currentMonth] . ' ' . $currentYear; ?>)</div>
                <div class="card-count"><?php echo $pendingRedTagsCount; ?></div>
            </div>
            <div class="dashboard-card card-completed">
                <div class="card-title">Completed Red Tags (<?php echo $months[$currentMonth] . ' ' . $currentYear; ?>)</div>
                <div class="card-count"><?php echo $completedRedTagsCount; ?></div>
            </div>
        </div>
        <div class="bottom-links">
            <a href="index.php" class="home">Home(මුල් පිටුව)</a>
            <a href="Whitetagdetails.php" class="whitetag">White Tag Creation<br>(White tag සැදීම)</a>
        </div>
    </div>

    <script>
        // JavaScript function to toggle sidebar width
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("shrink");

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
