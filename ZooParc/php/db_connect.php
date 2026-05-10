<?php
$servername = "localhost";
$username = "root";
$password = ""; // default WAMP MySQL password is empty
$dbname = "zooparc";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
