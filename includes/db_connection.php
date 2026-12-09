<!-- This file will hold all the info for a database connection. -->
<?php
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "recipe_website";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>