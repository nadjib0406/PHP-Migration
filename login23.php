<?php
// Database credentials
$servername = "localhost"; // Your database server name
$username = "medical_app";     // Your database username
$password = "";             // Your database password (you mentioned no password)
$dbname = "medical_app";         // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get data from the Flutter app
$email = $_POST['email'] ?? '';
$mot_de_passe = $_POST['mot_de_passe'] ?? '';

// Basic input validation
if (empty($email) || empty($mot_de_passe)) {
  echo json_encode(array("message" => "Please enter both email and password."));
  $conn->close();
  exit();
}

// SQL query to check if the user exists
$sql = "SELECT * FROM utilisateurs WHERE email = ?";

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  // User found, now verify the password
  $row = $result->fetch_assoc();
  // In a real application, you should use password_verify() to check a hashed password
  if ($mot_de_passe == $row['mot_de_passe']) {
    echo json_encode(array("message" => "Login successful!"));
    // You might want to set session variables or return user data here
  } else {
    echo json_encode(array("message" => "Incorrect password."));
  }
} else {
  echo json_encode(array("message" => "User not found."));
}

$stmt->close();
$conn->close();

?>