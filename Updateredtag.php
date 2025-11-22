<?php
session_start();
include 'Mysqlconnection.php';

if (!isset($_SESSION['auth_token'])) {
    header("Location: Login.php");
    exit();
}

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
    $employeeID = $_POST['EmployeeID'];
    $detectedName = $_POST['detectedname'];
    $detectedDate = !empty($_POST['detecteddate']) ? $_POST['detecteddate'] : null;
    $agreeDate = !empty($_POST['agreedate']) ? $_POST['agreedate'] : null;
    $correctedDate = !empty($_POST['correcteddate']) ? $_POST['correcteddate'] : null;
    $Solved_E_P_F_No = $_POST['Solved_E_P_F_No'];
    $Solved_name = $_POST['Solved_name'];
    $fuguaiDetails = $_POST['Fuguai_details'];
    $lineNo = $_POST['lineNo'];
    $deptMachine = $_POST['dept_machine'];
    $rectification = $_POST['rectification'];

    // Update the tag details in the database
    $updateQuery = "UPDATE redtagdetails SET EmployeeID = ?, detectedname = ?, detecteddate = ?, agreedate = ?, correcteddate = ?, Solved_E_P_F_No = ?, Solved_name = ?, Fuguai_details = ?, lineNo = ?, dept_machine = ?, rectification = ? WHERE tagid = ?";
    $stmt = $connection->prepare($updateQuery);
    $stmt->bind_param(
        "sssssssssssi",
        $employeeID,
        $detectedName,
        $detectedDate,
        $agreeDate,
        $correctedDate,
        $Solved_E_P_F_No,
        $Solved_name,
        $fuguaiDetails,
        $lineNo,
        $deptMachine,
        $rectification,
        $tagid
    );

    if ($stmt->execute()) {
        echo '<script>
        alert("Tag updated successfully!");
        window.location.href="Createdredtags.php";
    </script>';
    } else {
        echo "Error updating tag: " . $stmt->error;
    }

    $stmt->close();
    $connection->close();
    exit();
} else {
    // Fetch tag details for display in form
    $query = "SELECT * FROM redtagdetails WHERE tagid = ?";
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
    <title>Update Red Tag</title>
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
            background-color: #d32f2f;
            margin: 20px;
            max-width: 500px;
            width: 100%;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
        }

        h1,
        label,
        .section-title {
            color: #ffffff;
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
        .form-group select,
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
            background-color: #9e2c24;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #7a221c;
        }

        .back-btn {
            display: block;
            width: 100%;
            padding: 10px;
            font-size: 1rem;
            font-weight: bold;
            color: #ffffff;
            background-color: #33cc33;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .back-btn a {
            color: inherit; /* Use the button's text color */
            text-decoration: none; /* Remove underline */
            display: block; /* Make the anchor fill the button */
        }

        .back-btn:hover {
            background-color: #009900;
        }
    </style>
    <script>
        // JavaScript to set the minimum date for date inputs and prevent selecting previous days
        window.addEventListener('DOMContentLoaded', () => {
            const today = new Date().toISOString().split('T')[0]; // Get today's date in 'YYYY-MM-DD' format

            // Set the minimum date for 'correcteddate' and 'agreedate' inputs
            const correctedDateInput = document.getElementById('correcteddate');
            const agreeDateInput = document.getElementById('agreedate');

            if (correctedDateInput) {
                correctedDateInput.setAttribute('min', today); // Set min date to today
                correctedDateInput.addEventListener('input', (e) => {
                    if (e.target.value < today) {
                        e.target.value = today; // Reset to today if a previous date is selected
                    }
                });
            }

            if (agreeDateInput) {
                agreeDateInput.setAttribute('min', today); // Set min date to today
                agreeDateInput.addEventListener('input', (e) => {
                    if (e.target.value < today) {
                        e.target.value = today; // Reset to today if a previous date is selected
                    }
                });
            }

            let selectedLineNo = <?php echo json_encode($tag['lineNo']); ?>;
            let selectedMachine = <?php echo json_encode($tag['dept_machine']); ?>;

            // Call updateMachines with the selected values
            updateMachines(selectedLineNo, selectedMachine);
        });

        function updateMachines(selectedLineNo = null, selectedMachine = null) {
            var lineNo = selectedLineNo || document.getElementById("lineNo").value;
            var machineSelect = document.getElementById("dept_machine");

            // Clear the previous options
            machineSelect.innerHTML = '';

            // Add the placeholder option
            var placeholderOption = document.createElement("option");
            placeholderOption.value = "";
            placeholderOption.disabled = true;
            placeholderOption.innerText = "-Select machine number-";
            machineSelect.appendChild(placeholderOption);

            // Add options based on the selected line number
            if (lineNo == "PET Bottle line") {
                var option1 = document.createElement("option");
                option1.value = "Filling and Capping Monoblock machine breakdown";
                option1.innerText = "Filling and Capping Monoblock machine breakdown (ගොනු කිරීම සහ ආවරණ මොනොබ්ලොක් යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option1);

                var option2 = document.createElement("option");
                option2.value = "Labelling machine breakdown";
                option2.innerText = "Labelling machine breakdown (ලේබල් කිරීමේ යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option2);

                var option3 = document.createElement("option");
                option3.value = "Inkjet printer breakdown";
                option3.innerText = "Inkjet printer breakdown (ඉන්ක්ජෙට් මුද්‍රණ යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option3);

                var option4 = document.createElement("option");
                option4.value = "Cartoon sealer breakdown";
                option4.innerText = "Cartoon sealer breakdown (කාටූන් සීලර් යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option4);

                var option5 = document.createElement("option");
                option5.value = "Conveyor breakdown";
                option5.innerText = "Conveyor breakdown (වාහක බිඳවැටීම)";
                machineSelect.appendChild(option5);
            } else if (lineNo == "5-liter line") {
                var option6 = document.createElement("option");
                option6.value = "Inkjet printer breakdown";
                option6.innerText = "Inkjet printer breakdown (ඉන්ක්ජෙට් මුද්‍රණ යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option6);

                var option7 = document.createElement("option");
                option7.value = "Shrink tunnel breakdown";
                option7.innerText = "Shrink tunnel breakdown (හැකිලීමේ උමං බිඳවැටීම)";
                machineSelect.appendChild(option7);

                var option8 = document.createElement("option");
                option8.value = "Conveyor breakdown";
                option8.innerText = "Conveyor breakdown (වාහක බිඳවැටීම)";
                machineSelect.appendChild(option8);
            } else if (lineNo == "19-liter line") {
                var option9 = document.createElement("option");
                option9.value = "Bottle washing machine breakdown";
                option9.innerText = "Bottle washing machine breakdown (බෝතල් රෙදි සෝදන යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option9);

                var option10 = document.createElement("option");
                option10.value = "Caustic tank heaters breakdown";
                option10.innerText = "Caustic tank heaters breakdown (කෝස්ටික් ටැංකි හීටර් බිඳවැටීම)";
                machineSelect.appendChild(option10);

                var option11 = document.createElement("option");
                option11.value = "Filling machine breakdown";
                option11.innerText = "Filling machine breakdown (පිරවුම් යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option11);

                var option12 = document.createElement("option");
                option12.value = "Shrink tunnel breakdown";
                option12.innerText = "Shrink tunnel breakdown (හැකිලීමේ උමං බිඳවැටීම)";
                machineSelect.appendChild(option12);

                var option13 = document.createElement("option");
                option13.value = "Conveyor breakdown";
                option13.innerText = "Conveyor breakdown (වාහක බිඳවැටීම)";
                machineSelect.appendChild(option13);
            } else if (lineNo == "Glass Bottle line") {
                var option14 = document.createElement("option");
                option14.value = "Brushing machine breakdown";
                option14.innerText = "Brushing machine breakdown (බුරුසු යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option14);

                var option15 = document.createElement("option");
                option15.value = "Semi-auto rinsing machine breakdown";
                option15.innerText = "Semi-auto rinsing machine breakdown (අර්ධ ස්වයංක්‍රීය සේදුම් යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option15);

                var option16 = document.createElement("option");
                option16.value = "Oxonia machine breakdown";
                option16.innerText = "Oxonia machine breakdown (ඔක්සෝනියා යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option16);

                var option17 = document.createElement("option");
                option17.value = "Rinsing machine breakdown";
                option17.innerText = "Rinsing machine breakdown (සේදුම් යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option17);

                var option18 = document.createElement("option");
                option18.value = "Filling machine breakdown";
                option18.innerText = "Filling machine breakdown (පිරවුම් යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option18);

                var option19 = document.createElement("option");
                option19.value = "Capping machine breakdown";
                option19.innerText = "Capping machine breakdown (ආවරණ යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option19);

                var option20 = document.createElement("option");
                option20.value = "Inkjet printer breakdown";
                option20.innerText = "Inkjet printer breakdown (ඉන්ක්ජෙට් මුද්‍රණ යන්ත්‍ර බිඳවැටීම)";
                machineSelect.appendChild(option20);

                var option21 = document.createElement("option");
                option21.value = "Heat tunnel breakdown";
                option21.innerText = "Heat tunnel breakdown (තාප උමං බිඳවැටීම)";
                machineSelect.appendChild(option21);

                var option22 = document.createElement("option");
                option22.value = "Inspection light panel breakdown";
                option22.innerText = "Inspection light panel breakdown (පරීක්ෂණ ආලෝක පැනල බිඳවැටීම)";
                machineSelect.appendChild(option22);

                var option23 = document.createElement("option");
                option23.value = "Conveyor breakdown";
                option23.innerText = "Conveyor breakdown (වාහක බිඳවැටීම)";
                machineSelect.appendChild(option23);
            } else if (lineNo == "Pump room") {
                var option24 = document.createElement("option");
                option24.value = "Line 01 pump breakdown";
                option24.innerText = "Line 01 pump breakdown (පේළිය 01 පොම්ප බිඳවැටීම)";
                machineSelect.appendChild(option24);

                var option25 = document.createElement("option");
                option25.value = "Line 02 pump breakdown";
                option25.innerText = "Line 02 pump breakdown (පේළිය 02 පොම්ප බිඳවැටීම)";
                machineSelect.appendChild(option25);

                var option26 = document.createElement("option");
                option26.value = "Line 03 pump breakdown";
                option26.innerText = "Line 03 pump breakdown (පේළිය 03 පොම්ප බිඳවැටීම)";
                machineSelect.appendChild(option26);

                var option27 = document.createElement("option");
                option27.value = "Line 01 UV sterilizer breakdown";
                option27.innerText = "Line 01 UV sterilizer breakdown (පේළිය 01 UV විෂබීජහරණ බිඳවැටීම)";
                machineSelect.appendChild(option27);

                var option28 = document.createElement("option");
                option28.value = "Line 02 UV sterilizer breakdown";
                option28.innerText = "Line 02 UV sterilizer breakdown (පේළිය 02 UV විෂබීජහරණ බිඳවැටීම)";
                machineSelect.appendChild(option28);

                var option29 = document.createElement("option");
                option29.value = "Line 03 UV sterilizer breakdown";
                option29.innerText = "Line 03 UV sterilizer breakdown (පේළිය 03 UV විෂබීජහරණ බිඳවැටීම)";
                machineSelect.appendChild(option29);

                var option30 = document.createElement("option");
                option30.value = "Aeration tank pumps breakdown";
                option30.innerText = "Aeration tank pumps breakdown (වායු ටැංකි පොම්ප බිඳවැටීම)";
                machineSelect.appendChild(option30);
            }

            // Pre-select the machine number if provided
            if (selectedMachine) {
                machineSelect.value = selectedMachine;
            }
        };

        window.addEventListener('DOMContentLoaded', () => {
            const today = new Date().toISOString().split('T')[0]; // Get today's date in 'YYYY-MM-DD' format
            const dateInput = document.getElementById("correcteddate");
            dateInput.value = today;
            dateInput.readOnly = true;
        });
    </script>
</head>

<body>
    <div class="form-container">
        <h1>Update Red Tag<br>(Red tag වෙනස් කිරීම)</h1>
        <form action="Updateredtag.php" method="post">
            <input type="hidden" name="tagid" value="<?php echo $tag['tagid']; ?>">

            <!-- Detected by Section -->

            <div class="section-title">Detected by(හදුනා ගත්තේ):</div>
            <div class="flxsection">
                <div class="form-group">
                    <label for="EmployeeID">Employee ID:</label>
                    <input type="text" id="EmployeeID" name="EmployeeID"
                        value="<?php echo htmlspecialchars($_SESSION['EmployeeID']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="detectedname">Name(නම):</label>
                    <input type="text" id="detectedname" name="detectedname" placeholder="Enter Name"
                        value="<?php echo $tag['detectedname']; ?>" readonly>
                </div>
            </div>
            <!-- Detection Date Section -->
            <div class="section-title">Date of Detection(හදුනා ගත් දිනය):</div>
            <div class="form-group">
                <input type="date" id="detecteddate" name="detecteddate" value="<?php echo $tag['detecteddate']; ?>"
                    readonly>
            </div>
            <!-- Fuguai Details Section -->
            <div class="form-group">
                <label for="Fuguai details">Fuguai details(දෝෂ විස්තරය):</label>
                <select id="Fuguai_details" name="Fuguai_details" required>
                    <option value="" disabled>-Select fuguai details(දෝෂය තෝරන්න)-</option>
                    <option value="Conveyor gear box breakdown" <?php echo ($tag['Fuguai_details'] == 'Conveyor gear box breakdown') ? 'selected' : ''; ?>>
                        Conveyor gear box breakdown(වාහක ගියර් පෙට්ටිය බිඳවැටීම)
                    </option>
                    <option value="Pneumatic system breakdown" <?php echo ($tag['Fuguai_details'] == 'Pneumatic system breakdown') ? 'selected' : ''; ?>>
                        Pneumatic system breakdown(වායුමය පද්ධති බිඳවැටීම)
                    </option>
                    <option value="Inkjet printer breakdown" <?php echo ($tag['Fuguai_details'] == 'Inkjet printer breakdown') ? 'selected' : ''; ?>>
                        Inkjet printer breakdown(ඉන්ක්ජෙට් මුද්‍රණ යන්ත්‍ර බිඳවැටීම)
                    </option>
                    <option value="No power" <?php echo ($tag['Fuguai_details'] == 'No power') ? 'selected' : ''; ?>>
                        No power(බලය නැත)
                    </option>
                    <option value="Abnormal sounds" <?php echo ($tag['Fuguai_details'] == 'Abnormal sounds') ? 'selected' : ''; ?>>
                        Abnormal sounds(අසාමාන්ය ශබ්ද)
                    </option>
                    <option value="Bearing replacement" <?php echo ($tag['Fuguai_details'] == 'Bearing replacement') ? 'selected' : ''; ?>>
                        Bearing Replacement(බෙයාරිං ආදේශනය)
                    </option>
                    <option value="No heating" <?php echo ($tag['Fuguai_details'] == 'No heating') ? 'selected' : ''; ?>>
                        No heating(උණුසුම නැත)
                    </option>
                    <option value="Pump not working" <?php echo ($tag['Fuguai_details'] == 'Pump not working') ? 'selected' : ''; ?>>
                        Pump not working(පොම්පය ක්රියා නොකරයි)
                    </option>
                    <option value="Convoyer broken" <?php echo ($tag['Fuguai_details'] == 'Convoyer broken') ? 'selected' : ''; ?>>
                        Convoyer broken(වාහකය කැඩී ඇත)
                    </option>
                    <option value="Oil leaking" <?php echo ($tag['Fuguai_details'] == 'Oil leaking') ? 'selected' : ''; ?>>
                        Oil leaking(තෙල් කාන්දු වීම)
                    </option>
                    <option value="Air leaking" <?php echo ($tag['Fuguai_details'] == 'Air leaking') ? 'selected' : ''; ?>>
                        Air leaking(වාතය කාන්දු වීම)
                    </option>
                    <option value="Air pump not working" <?php echo ($tag['Fuguai_details'] == 'Air pump not working') ? 'selected' : ''; ?>>
                        Air pump not working(වායු පොම්පය ක්‍රියා නොකරයි)
                    </option>
                    <option value="Aeration tank UV not working" <?php echo ($tag['Fuguai_details'] == 'Aeration tank UV not working') ? 'selected' : ''; ?>>
                        Aeration tank UV not working(වායු ටැංකිය UV ක්‍රියා නොකරයි)
                    </option>
                </select>
            </div>


            <div class="form-group">
                <label for="lineNo">Line No(යන්ත්‍ර පෙළ අංකය):</label>
                <select id="lineNo" name="lineNo" onchange="updateMachines()" required>
                    <option value="" disabled>-Select line number(යන්ත්‍ර පෙළ තෝරන්න)-</option>
                    <option value="PET Bottle line" <?php echo ($tag['lineNo'] == 'PET Bottle line') ? 'selected' : ''; ?>>
                        PET Bottle line(PET බෝතල් පෙළ)
                    </option>
                    <option value="5-liter line" <?php echo ($tag['lineNo'] == '5-liter line') ? 'selected' : ''; ?>>
                        5-liter line(5-ලීටර් පෙළ)
                    </option>
                    <option value="19-liter line" <?php echo ($tag['lineNo'] == '19-liter line') ? 'selected' : ''; ?>>
                        19-liter line(19-ලීටර් පෙළ)
                    </option>
                    <option value="Glass Bottle line" <?php echo ($tag['lineNo'] == 'Glass Bottle line') ? 'selected' : ''; ?>>
                        Glass Bottle line(වීදුරු බෝතල් පෙළ)
                    </option>
                    <option value="Pump room" <?php echo ($tag['lineNo'] == 'Pump room') ? 'selected' : ''; ?>>
                        Pump room(පොම්ප කාමර පෙළ)
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="dept_machine">Department/Machine number(යන්ත්‍ර අංකය):</label>
                <select id="dept_machine" name="dept_machine" required>
                    <option value="" disabled selected>-Select machine number(යන්ත්‍රය තෝරන්න)-</option>
                </select>
            </div>

            <!-- Agreed Date Section -->
            <div class="section-title">Committed Date of Attending<br>(දෝෂ නිවැරදි කිරීමට එකඟ වූ දිනය):</div>
            <div class="form-group">
                <input type="date" id="agreedate" name="agreedate" value="<?php echo $tag['agreedate']; ?>" readonly>
            </div>

            <div class="section-title">Correction Completed Date<br>(දෝෂ නිවැරදි කළ දිනය):</div>
            <div class="form-group">
                <input type="date" id="correcteddate" name="correcteddate" value="<?php echo $tag['correcteddate']; ?>">
            </div>

            <div class="section-title">Fuguai Attended by<br>(දෝෂ නිවැරදි කළේ):</div>
            <div class="flxsection">
                <div class="form-group">
                    <label for="Solved_E_P_F_No">E P F No:</label>
                    <input type="text" id="Solved_E_P_F_No" name="Solved_E_P_F_No" placeholder="Enter EPF Number"
                        value="<?php echo $tag['Solved_E_P_F_No']; ?>">
                </div>
                <div class="form-group">
                    <label for="Solved_name">Name(නම):</label>
                    <input type="text" id="Solved_name" name="Solved_name" placeholder="Enter Name"
                        value="<?php echo $tag['Solved_name']; ?>">
                </div>
            </div>

            <!-- Rectification Details Section -->
            <div class="section-title">Fuguai Rectification Details<br>(දෝෂ නිවැරදි කළ ආකාරය):</div>
            <div class="form-group">
                <input type="text" id="rectification" name="rectification" value="<?php echo $tag['rectification']; ?>">
            </div>

            <button type="submit" name="submit" class="submit-btn">Update Tag(තහවුරු කරන්න)</button>
        </form>
        <br>
        <button class="back-btn">
            <a href="Createdredtags.php">Back</a>
        </button>
    </div>
</body>

</html>

<?php
$connection->close();
?>