<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$password = "";
$database = "medical_app";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Erreur de connexion : " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["role"])) {
    echo json_encode(["success" => false, "message" => "Role non fourni"]);
    exit();
}

$role = $data["role"];

$sql = "SELECT nom, prenom FROM utilisateurs WHERE role = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $role);
$stmt->execute();

$result = $stmt->get_result();
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode(["success" => true, "users" => $users]);

$stmt->close();
$conn->close();
?>
