<?php
$host = "localhost";
$user = "root";     // default user in XAMPP
$password = "";     // leave empty
$dbname = "inventory_system"; // database name

// connect to MySQL
$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected successfully!";
}
?>
