<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$servername = "localhost";
$username = "root";  // Mets ton utilisateur MySQL
$password = "";      // Mets ton mot de passe MySQL
$dbname = "medical_app";  // Mets ton nom de base de données

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["message" => "Échec de la connexion: " . $conn->connect_error]));
}

// Lire les données JSON envoyées
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['nom'], $data['prenom'], $data['date_naissance'], $data['telephone'], $data['gender'], $data['adresse'], $data['description'])) {
    echo json_encode(["message" => "Données manquantes"]);
    exit;
}

// Préparation des données
$nom = $conn->real_escape_string($data['nom']);
$prenom = $conn->real_escape_string($data['prenom']);
$date_naissance = $conn->real_escape_string($data['date_naissance']);
$telephone = $conn->real_escape_string($data['telephone']);
$gender = $conn->real_escape_string($data['gender']);
$adresse = $conn->real_escape_string($data['adresse']);
$description = $conn->real_escape_string($data['description']);

// Insérer les données avec la date d'inscription automatique
$sql = "INSERT INTO patients (nom, prenom, date_naissance, telephone, gender, adresse, description, date_inscription) 
        VALUES ('$nom', '$prenom', '$date_naissance', '$telephone', '$gender', '$adresse', '$description', NOW())";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "Patient ajouté avec succès"]);
} else {
    echo json_encode(["message" => "Erreur : " . $conn->error]);
}

$conn->close();
?>
