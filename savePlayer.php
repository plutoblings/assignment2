<?php
include 'dbConnect.php';

$fullName = $_POST['fullName'];
$nationality = $_POST['nationality'];
$position = $_POST['position'];
$agentID = $_POST['agentID'];

$sql = "INSERT INTO players (fullName, nationality, position, agentID)
        VALUES ('$fullName', '$nationality', '$position', '$agentID')";

if (mysqli_query($conDB, $sql)) {
    echo "Player Registered Successfully!";
} else {
    echo "Error: " . mysqli_error($conDB);
}
?>
