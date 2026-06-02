<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "product_traceability";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Σφάλμα σύνδεσης με τη βάση δεδομένων: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>