<?php
$serverName = "localhost";
$userName = "root";
$password = "";

// CONNECT TO MYSQL SERVER
$conDB = mysqli_connect($serverName, $userName, $password);
if (!$conDB) {
    die("Connection Error: " . mysqli_connect_error());
}

// CREATE DATABASE football_agent_system
$dbForm = "CREATE DATABASE IF NOT EXISTS football_agent_system";
if (mysqli_query($conDB, $dbForm)) {
    echo "Database Created Successfully<br>";
} else {
    echo "Error Creating the Database: " . mysqli_error($conDB);
}

mysqli_close($conDB);

// RECONNECT WITH DATABASE
$conDB = mysqli_connect($serverName, $userName, $password, "football_agent_system");

// CREATE **ADMIN** TABLE
$adminTable = "
CREATE TABLE IF NOT EXISTS admin (
    adminID INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(50),
    email VARCHAR(50),
    password VARCHAR(100)
)";
mysqli_query($conDB, $adminTable);

// CREATE **AGENT** TABLE
$agentTable = "
CREATE TABLE IF NOT EXISTS agents (
    agentID INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(50),
    email VARCHAR(50),
    phone VARCHAR(20)
)";
mysqli_query($conDB, $agentTable);

// CREATE **PLAYER** TABLE
$playerTable = "
CREATE TABLE IF NOT EXISTS players (
    playerID INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(50),
    nationality VARCHAR(50),
    position VARCHAR(30),
    agentID INT,
    FOREIGN KEY (agentID) REFERENCES agents(agentID)
)";
mysqli_query($conDB, $playerTable);

// CREATE **CLUB MANAGER** TABLE
$clubManagerTable = "
CREATE TABLE IF NOT EXISTS club_manager (
    managerID INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(50),
    clubName VARCHAR(50),
    email VARCHAR(50)
)";
mysqli_query($conDB, $clubManagerTable);

// INSERT SAMPLE DATA
mysqli_query($conDB, "INSERT INTO admin(fullName,email,password) VALUES
('System Admin','admin@fas.com','12345')");

mysqli_query($conDB, "INSERT INTO agents(fullName,email,phone) VALUES
('James Cole','jcole@agent.com','+232888000'),
('Mark Benson','mbenson@agent.com','+232773300')");

mysqli_query($conDB, "INSERT INTO players(fullName,nationality,position,agentID) VALUES
('John Kamara','Sierra Leone','Midfielder',1),
('Samuel Conteh','Sierra Leone','Striker',2)");

mysqli_query($conDB, "INSERT INTO club_manager(fullName,clubName,email) VALUES
('Peter Johnson','Leone Stars FC','peter@leonestars.com'),
('Alex Bryan','Kallon FC','alex@kallonfc.com')");

echo "Tables & Sample Data Created Successfully.";
?>
