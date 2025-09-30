<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// turn off PHP errors in output
error_reporting(0);

// Database credentials
$host     = "localhost";
$username = "root";
$password = "";
$dbname   = "medical_app";

// connect
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode([
      "success" => false,
      "message" => "Connection failed: " . $conn->connect_error
    ]);
    exit;
}

// require email param
if (!isset($_GET['email']) || empty($_GET['email'])) {
    echo json_encode([
      "success" => false,
      "message" => "Missing email parameter"
    ]);
    exit;
}

$email = $conn->real_escape_string($_GET['email']);

// fetch name/prenom/role by email
$sql  = "
  SELECT nom, prenom, role
  FROM utilisateurs
  WHERE email = '$email'
  LIMIT 1
";
$res = $conn->query($sql);
if (!$res) {
    echo json_encode([
      "success" => false,
      "message" => "Query error: " . $conn->error
    ]);
    exit;
}

if ($res->num_rows === 0) {
    echo json_encode([
      "success" => false,
      "message" => "No user found for that email"
    ]);
    exit;
}

// wrap into a single-element array so your Dart `users` List works unchanged
$user = $res->fetch_assoc();
echo json_encode([
  "success" => true,
  "users"   => [$user]
], JSON_PRETTY_PRINT);

$conn->close();
?>
