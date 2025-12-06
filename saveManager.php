<?php
include 'dbConnect.php';

$fullName = $_POST['fullName'];
$clubName = $_POST['clubName'];
$email = $_POST['email'];

$sql = "INSERT INTO club_manager (fullName, clubName, email)
        VALUES ('$fullName', '$clubName', '$email')";

if (mysqli_query($conDB, $sql)) {
    echo "Club Manager Registered Successfully!";
} else {
    echo "Error: " . mysqli_error($conDB);
}
?>
