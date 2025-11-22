<?php
session_start();
include 'Mysqlconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tagid'])) {
    $tagid = $_POST['tagid'];

    $deleteQuery = "DELETE FROM redtagdetails WHERE tagid = ?";
    $stmt = $connection->prepare($deleteQuery);
    $stmt->bind_param("i", $tagid);

    if ($stmt->execute()) {
        echo "<script>alert('Record deleted successfully'); window.location.href='Createdredtags.php';</script>";
    } else {
        echo "<script>alert('Error deleting record'); window.location.href='Createdredtags.php';</script>";
    }
    $stmt->close();
}
$connection->close();
?>
