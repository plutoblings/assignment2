<?php
include 'dbConnect.php';

$fullName = $_POST['fullName'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$sqlInsert = "INSERT INTO agents(fullName,email,phone)
              VALUES('$fullName','$email','$phone')";

if (mysqli_query($conDB, $sqlInsert)) {
    echo "Agent Registered Successfully!";
} else {
    echo "Error Adding Agent: " . mysqli_error($conDB);
}
?>
