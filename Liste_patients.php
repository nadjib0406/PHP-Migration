<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Connexion à la base de données
$host = "localhost"; 
$user = "root"; 
$password = ""; 
$dbname = "medical_app"; 

$conn = new mysqli($host, $user, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Erreur de connexion : " . $conn->connect_error]));
}

// Requête pour récupérer les patients avec toutes les colonnes demandées
$query = "SELECT id, nom, prenom, date_naissance, telephone, gender, adresse, description, date_inscription 
          FROM patients 
          ORDER BY nom ASC";

$result = $conn->query($query);

if ($result) {
    $patients = [];

    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }

    echo json_encode(["success" => true, "patients" => $patients], JSON_PRETTY_PRINT);
} else {
    echo json_encode(["success" => false, "message" => "Erreur dans la requête SQL : " . $conn->error]);
}

// Fermer la connexion
$conn->close();
?>
