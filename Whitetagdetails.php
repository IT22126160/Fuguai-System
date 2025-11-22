<?php
session_start();
include 'Mysqlconnection.php'; // Include the database connection file
include 'Whitesidebar.php';

if (!isset($_SESSION['auth_token'])) {
    header("Location: Login.php");
    exit();
}

// Set the detected date to today's date
$detectedDate = date('Y-m-d'); // Format: YYYY-MM-DD
$correctedDate = date('Y-m-d'); // Set correction date also to today's date by default

if (isset($_POST['submit'])) {
    // Retrieve form data
    $employeeID = $_SESSION['EmployeeID']; // Get EmployeeID from the session
    $detectedByName = $_POST['detectedname'];
    $fuguaiDetails = $_POST['Fuguai_details'];
    $lineNo = $_POST['lineNo'];
    $departmentMachine = $_POST['dept_machine'];
    $correctedDate = $_POST['correcteddate'];
    $solvedEPFNo = $_POST['Solved_E_P_F_No'];
    $solvedName = $_POST['Solved_name'];
    $rectification = $_POST['rectification'];
    $other = $_POST['other'];

    // Prepare an SQL statement to insert data into the tagdetails table
    $stmt = $connection->prepare("INSERT INTO whitetagdetails (EmployeeID, detectedname, detecteddate, correcteddate, Solved_E_P_F_No, Solved_name, Fuguai_details, lineNo, dept_machine, rectification, other) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    // Bind parameters to the SQL statement
    $stmt->bind_param("sssssssssss", $employeeID, $detectedByName, $detectedDate, $correctedDate, $solvedEPFNo, $solvedName, $fuguaiDetails, $lineNo, $departmentMachine, $rectification, $other);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>alert('Form submitted successfully!'); window.location.href='Whitetagdetails.php';</script>";
    } else {
        echo "<script>alert('Error submitting the form');</script>";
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
    <title>White Tag Details Form</title>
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
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            padding-left: 250px;
            /* Adjust for sidebar width */
            transition: padding-left 0.3s;
        }

        .sidebar.shrink+body {
            padding-left: 60px;
            /* Adjust when sidebar is collapsed */
        }

        .form-container {
            background-color: white;
            margin: 20px;
            max-width: 500px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.9);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #ffffff;
            /* White text */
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
            color: black;
            /* White text */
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
            /* Dark text for inputs */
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
            /* White text */
            background-color: #838485;
            /* Darker red for button */
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #383838;
            /* Even darker red on hover */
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
            margin-top: 10px;
        }

        .back-btn a {
            color: inherit;
            text-decoration: none;
            display: block;
        }

        .back-btn:hover {
            background-color: #009900;
        }
    </style>
    <script>
        // Function to update the department/machine options based on the selected line
        function updateMachines() {
            var lineNo = document.getElementById("lineNo").value;
            var machineSelect = document.getElementById("dept_machine");

            // Clear the previous options
            machineSelect.innerHTML = '';

            // Add the placeholder option
            var placeholderOption = document.createElement("option");
            placeholderOption.value = "";
            placeholderOption.disabled = true;
            placeholderOption.selected = true;
            placeholderOption.innerText = "-Select machine number(යන්ත්‍රය තෝරන්න)-";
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
        };

        // JavaScript to set the minimum date for date inputs
        window.addEventListener('DOMContentLoaded', () => {
            const today = new Date().toISOString().split('T')[0]; // Get today's date in 'YYYY-MM-DD' format
            
            // Set detected date to today and make it readonly
            const detectedDateInput = document.getElementById('detecteddate');
            detectedDateInput.value = today;
            detectedDateInput.readOnly = true;
            
            // Set corrected date to today
            const correctedDateInput = document.getElementById('correcteddate');
            correctedDateInput.value = today;
            correctedDateInput.readOnly = true;
        });
    </script>
</head>

<body>
    <div class="form-container">
        <h1>White Tag Details</h1>
        <form action="Whitetagdetails.php" method="post">
            <!-- Detected By Section -->
            <div class="section-title">Detected by(හදුනා ගත්තේ):</div>
            <div class="flxsection">
                <div class="form-group">
                    <label for="EmployeeID">Employee ID:</label>
                    <input type="text" id="EmployeeID" name="EmployeeID"
                        value="<?php echo htmlspecialchars($_SESSION['EmployeeID']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="detectedname">Name(නම):</label>
                    <input type="text" id="detectedname" name="detectedname"
                        value="<?php echo htmlspecialchars($_SESSION['name']); ?>" readonly>
                </div>
            </div>

            <!-- Detection Date Section -->
            <div class="section-title">Date of Detection(හදුනා ගත් දිනය):</div>
            <div class="form-group">
                <input type="date" id="detecteddate" name="detecteddate" required readonly>
            </div>

            <!-- Fuguai Details Section -->
            <div class="form-group">
                <label for="Fuguai details">Fuguai details(දෝෂ විස්තරය):</label>
                <select id="Fuguai_details" name="Fuguai_details" required>
                    <option value="" disabled selected>-Select fuguai details(දෝෂය තෝරන්න)-</option>
                    <option value="Pneumatic connectors and horse replacement">Pneumatic connectors and horse
                        replacement(වායු සම්බන්ධක සහ හෝස් ආදේශ කිරීම)</option>
                    <option value="Nut and bolt replacement">Nut and bolt replacement(නට් සහ බෝල්ට් ආදේශ කිරීම)</option>
                    <option value="O-ring replacement">O-ring replacement(O-ring ආදේශ කිරීම)</option>
                    <option value="Fillinng and Capping Monoblock machine filling nozzle silicon pad replacement">
                        Fillinng and Capping Monoblock machine filling nozzle silicon pad replacement(පිරවීම සහ ආවරණ
                        මොනොබ්ලොක් යන්ත්‍ර පිරවුම් නොසෙල් සිලිකන් පෑඩ් ප්‍රතිස්ථාපනය)</option>
                    <option value="Fillinng and Capping Monoblock machine main gear box belt replacement">Fillinng and
                        Capping Monoblock machine main gear box belt replacement(මොනොබ්ලොක් යන්ත්‍ර ප්‍රධාන ගියර් පෙට්ටි
                        පටිය ප්‍රතිස්ථාපනය කිරීම පිරවීම සහ ආවරණ කිරීම)</option>
                    <option value="19-liter machine timing adjustment">19-liter machine timing adjustment(19-ලීටර්
                        යන්ත්‍ර කාල ගැලපීම)</option>
                    <option value="Glass bottling brushing machine brush replacement">Glass bottling brushing machine
                        brush replacement(වීදුරු බෝතල් කිරීමේ බුරුසු යන්ත්‍ර බුරුසු ආදේශනය)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="lineNo">Line No(යන්ත්‍ර පෙළ අංකය):</label>
                <select id="lineNo" name="lineNo" onchange="updateMachines()" required>
                    <option value="" disabled selected>-Select line number(යන්ත්‍ර පෙළ තෝරන්න)-</option>
                    <option value="PET Bottle line">PET Bottle line(PET බෝතල් පෙළ)</option>
                    <option value="5-liter line">5-liter line(5-ලීටර් පෙළ)</option>
                    <option value="19-liter line">19-liter line(19-ලීටර් පෙළ)</option>
                    <option value="Glass Bottle line">Glass Bottle line(වීදුරු බෝතල් පෙළ)</option>
                    <option value="Pump room">Pump room(පොම්ප කාමර පෙළ)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="dept_machine">Department/Machine number(යන්ත්‍ර අංකය):</label>
                <select id="dept_machine" name="dept_machine" required>
                    <option value="" disabled selected>-Select machine number(යන්ත්‍රය තෝරන්න)-</option>
                </select>
            </div>

            <!-- New fields from update form -->
            <!-- Correction Completed Date Section -->
            <div class="section-title">Correction Completed Date<br>(දෝෂ නිවැරදි කළ දිනය):</div>
            <div class="form-group">
                <input type="date" id="correcteddate" name="correcteddate" required>
            </div>

            <!-- Fuguai Attended by Section -->
            <div class="section-title">Fuguai Attended by<br>(දෝෂ නිවැරදි කළේ):</div>
            <div class="flxsection">
                <div class="form-group">
                    <label for="Solved_E_P_F_No">E P F No:</label>
                    <input type="text" id="Solved_E_P_F_No" name="Solved_E_P_F_No"value="<?php echo htmlspecialchars($_SESSION['EmployeeID']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="Solved_name">Name(නම):</label>
                    <input type="text" id="Solved_name" name="Solved_name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" r>
                </div>
            </div>

            <!-- Rectification Details Section -->
            <div class="section-title">Fuguai Rectification Details<br>(දෝෂ නිවැරදි කළ ආකාරය):</div>
            <div class="form-group">
                <input type="text" id="rectification" name="rectification" placeholder="Enter rectification details" required>
            </div>

            <!-- Other Details Section -->
            <div class="section-title">Other Details(අමතර තොරතුරු):</div>
            <div class="form-group">
                <input type="text" id="other" name="other" placeholder="Enter other details">
            </div>

            <button type="submit" name="submit" class="submit-btn">Submit(තහවුරු කරන්න)</button>
        </form>
        <button class="back-btn">
            <a href="Createdwhitetags.php">Back</a>
        </button>
    </div>
</body>

</html>