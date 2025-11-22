<?php
session_start();
include 'Mysqlconnection.php';

// Check if tagid is provided in GET or POST request
$tagid = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['tagid'])) {
    $tagid = $_GET['tagid'];
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tagid'])) {
    $tagid = $_POST['tagid'];
}

// If tagid is not set, show error and exit
if (!$tagid) {
    echo "Tag ID not provided.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $epfNo = $_POST['E_P_F_No'];
    $detectedName = $_POST['detectedname'];
    $detectedDate = !empty($_POST['detecteddate']) ? $_POST['detecteddate'] : null;
    $correctedDate = !empty($_POST['correcteddate']) ? $_POST['correcteddate'] : null;
    $Solved_E_P_F_No = $_POST['Solved_E_P_F_No'];
    $Solved_name = $_POST['Solved_name'];
    $fuguaiDetails = $_POST['Fuguai_details'];
    $deptMachine = $_POST['dept_machine'];
    $rectification = $_POST['rectification'];
    $other = $_POST['other'];

    // Update the tag details in the database
    $updateQuery = "UPDATE whitetagdetails SET E_P_F_No = ?, detectedname = ?, detecteddate = ?, correcteddate = ?, Solved_E_P_F_No = ?, Solved_name = ?, Fuguai_details = ?, dept_machine = ?, rectification = ?, other = ? WHERE tagid = ?";
    $stmt = $connection->prepare($updateQuery);
    $stmt->bind_param(
        "ssssssssssi",
        $epfNo,
        $detectedName,
        $detectedDate,
        $correctedDate,
        $Solved_E_P_F_No,
        $Solved_name,
        $fuguaiDetails,
        $deptMachine,
        $rectification,
        $other,
        $tagid
    );

    if ($stmt->execute()) {
        echo '<script>
        alert("Tag updated successfully!");
        window.location.href="Adminwhitetags.php";
    </script>';
    } else {
        echo "Error updating tag: " . $stmt->error;
    }

    $stmt->close();
    $connection->close();
    exit();
} else {
    // Fetch tag details for display in form
    $query = "SELECT * FROM whitetagdetails WHERE tagid = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $tagid);
    $stmt->execute();
    $result = $stmt->get_result();
    $tag = $result->fetch_assoc();

    if (!$tag) {
        echo "Tag not found.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Images/logo.png">
    <title>Update White Tag</title>
    <style>
        /* Reset some default styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            transition: padding-left 0.3s;
            margin-left: 0;
        }

        .form-container {
            background-color:#ffffff;
            margin: 20px;
            max-width: 500px;
            width: 100%;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
        }

        h1,
        label,
        .section-title {
            color: black;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .form-group input[type="text"],
        .form-group input[type="date"] {
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            transition: border-color 0.3s;
            color: #333;
        }

        .form-group input:focus {
            border-color: #ffebee;
        }

        .form-group .subgroup {
            display: flex;
            gap: 10px;
        }

        .form-group .subgroup input {
            flex: 1;
        }

        .flxsection {
            display: flex;
            gap: 1em;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .submit-btn {
            display: block;
            width: 100%;
            padding: 10px;
            font-size: 1rem;
            font-weight: bold;
            color: #ffffff;
            background-color: #838485;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #383838;
        }
    </style>
    <script>
        // JavaScript to set the minimum date for date inputs
        // window.addEventListener('DOMContentLoaded', () => {
        //     const today = new Date().toISOString().split('T')[0];
        //     document.getElementById('detecteddate').setAttribute('min', today);
        //     document.getElementById('agreedate').setAttribute('min', today);
        // });
    </script>
</head>

<body>
    <div class="form-container">
        <h1>Update White Tag</h1>
        <form action="Adminupdatewhitetag.php" method="post">
            <input type="hidden" name="tagid" value="<?php echo $tag['tagid']; ?>">

            <!-- Detected by Section -->

            <div class="section-title">Detected by:</div>
            <div class="flxsection">
                <div class="form-group">
                    <label for="E_P_F_No">E P F No:</label>
                    <input type="text" id="E_P_F_No" name="E_P_F_No" placeholder="Enter EPF Number"
                        value="<?php echo $tag['E_P_F_No']; ?>">
                </div>
                <div class="form-group">
                    <label for="detectedname">Name:</label>
                    <input type="text" id="detectedname" name="detectedname" placeholder="Enter Name"
                        value="<?php echo $tag['detectedname']; ?>">
                </div>
            </div>
            <!-- Detection Date Section -->
            <div class="section-title">Date of Detection:</div>
            <div class="form-group">
                <input type="date" id="detecteddate" name="detecteddate" value="<?php echo $tag['detecteddate']; ?>">
            </div>

            <div class="section-title">Correction Completed Date:</div>
            <div class="form-group">
                <input type="date" id="correcteddate" name="correcteddate" value="<?php echo $tag['correcteddate']; ?>">
            </div>

            <div class="section-title">Fuguai Attended by:</div>
            <div class="flxsection">
                <div class="form-group">
                    <label for="Solved_E_P_F_No">E P F No:</label>
                    <input type="text" id="Solved_E_P_F_No" name="Solved_E_P_F_No" placeholder="Enter EPF Number"
                        value="<?php echo $tag['Solved_E_P_F_No']; ?>">
                </div>
                <div class="form-group">
                    <label for="Solved_name">Name:</label>
                    <input type="text" id="Solved_name" name="Solved_name" placeholder="Enter Name"
                        value="<?php echo $tag['Solved_name']; ?>">
                </div>
            </div>
            <!-- Fuguai Details Section -->
            <div class="section-title">Fuguai Details:</div>
            <div class="form-group">
                <input type="text" id="Fuguai_details" name="Fuguai_details"
                    value="<?php echo $tag['Fuguai_details']; ?>">
            </div>

            <!-- Department/Machine Section -->
            <div class="section-title">Department/Machine Number:</div>
            <div class="form-group">
                <input type="text" id="dept_machine" name="dept_machine" value="<?php echo $tag['dept_machine']; ?>">
            </div>

            <!-- Rectification Details Section -->
            <div class="section-title">Fuguai Rectification Details:</div>
            <div class="form-group">
                <input type="text" id="rectification" name="rectification" value="<?php echo $tag['rectification']; ?>">
            </div>

            <div class="section-title">Other Details:</div>
            <div class="form-group">
                <input type="text" id="other" name="other"
                    value="<?php echo $tag['other']; ?>">
            </div>
            <button type="submit" name="submit" class="submit-btn">Update Tag</button>
        </form>
    </div>
</body>

</html>

<?php
$connection->close();
?>