<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Allow access from Flutter

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "medical_app";
$port = 3306; // Change if needed

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$sql = "SELECT nom, prenom FROM patients";  // Check table name
$result = $conn->query($sql);

$patients = [];

while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}

echo json_encode($patients);

$conn->close();
?>
 