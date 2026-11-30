<?php
// Database connection for Mama Njeri's Kitchen
// These are the default XAMPP settings (user "root", no password).

$host = "localhost";
$user = "root";
$password = "";
$database = "mama_njeri_kitchen";

mysqli_report(MYSQLI_REPORT_OFF); // we check errors ourselves below

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Could not connect to the database. Make sure MySQL is running in XAMPP and "
        . "the database/mama_njeri_kitchen.sql file has been imported.");
}

$conn->set_charset("utf8mb4");
?>
