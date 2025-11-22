<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "vendor/autoload.php";

if ($_SERVER['REQUEST_METHOD'] =="POST"){
    $employeeID = $_SESSION['EmployeeID'];
    $detectedByEpf = $_POST['E_P_F_No'];
    $detectedByName = $_POST['detectedname'];
    $detectedDate = $_POST['detecteddate'];
    $agreedDate = $_POST['agreedate'];
    $fuguaiDetails = $_POST['Fuguai_details'];
    $lineNo = $_POST['lineNo'];
    $departmentMachine = $_POST['dept_machine'];

    $mail = new PHPMailer(true);

    try{
        $mail -> isSMTP();
        $mail -> Host = "smtp.gmail.com";
        $mail -> SMTPAuth = true;
        $mail -> Username = "akindulochitha@gmail.com";
        $mail -> Password = "utuu txkb dzsu qlpm";
        $mail -> SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail -> Port = 587;

        $mail -> setFrom("akindulochitha@gmail.com", "Plant Maintenance");
        $mail -> addAddress("alwickramasooriya@gmail.com", "Tester");

        $mail -> Subject = "New Red Tag Details Submitted";
        $mail -> Body = "A new red tag entry has been recorded.\n\n"
                   . "Detected By: $detectedByName (EPF No: $detectedByEpf)\n"
                   . "Detected Date: $detectedDate\n"
                   . "Agreed Date: $agreedDate\n"
                   . "Fuguai Details: $fuguaiDetails\n"
                   . "Line No: $lineNo\n"
                   . "Department Machine: $departmentMachine";

        if($mail -> send()){
            echo "<script>alert('Form submitted successfully! Email sent.'); window.location.href='Redtagdetails.php';</script>";
        }else{
            echo "<script>alert('Form submitted, but email could not be sent. Error: {$mail->ErrorInfo}');</script>";
        }
    }catch(Exception $e){
        echo "<script>alert('Message could not be sent, Error: " . $mail->ErrorInfo;
    }
}
?>