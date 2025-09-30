<?php
header("Content-Type: application/json");

// Connect to database
$host = "localhost";
$dbname = "medical_app";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Get raw POST data
$input = json_decode(file_get_contents("php://input"), true);

// Check input
if (!isset($input['nom']) || !isset($input['prenom'])) {
    echo json_encode(["success" => false, "message" => "Nom et prénom requis"]);
    exit();
}
$nom = $conn->real_escape_string($input['nom']);
$prenom = $conn->real_escape_string($input['prenom']);

// Perform delete
$sql = "DELETE FROM utilisateurs WHERE nom='$nom' AND prenom='$prenom'";
if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Utilisateur supprimé"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur: " . $conn->error]);
}

$conn->close();
?>
