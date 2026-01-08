<?php
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = "";
$database = "streamverse";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
