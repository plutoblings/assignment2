<?php
$serverName = "localhost";
$userName = "root";
$password = "";
$dbName = "football_agent_system";

$conDB = mysqli_connect($serverName, $userName, $password, $dbName);

if (!$conDB) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
