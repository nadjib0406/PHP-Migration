<?php
header('Content-Type: application/json'); // Réponse en JSON
$host = "localhost"; 
$user = "root"; 
$password = ""; 
$database = "medical_app";

$conn = new mysqli($host, $user, $password, $database);

// Vérifier la connexion
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Erreur de connexion : " . $conn->connect_error]));
}

// Récupérer les données envoyées depuis Flutter
$data = json_decode(file_get_contents("php://input"), true);

// Vérification des données reçues
if (
    !isset($data["patients_nom"], $data["patients_prenom"], $data["date_rdv"], $data["description"],
    $data["utilisateur_nom"], $data["utilisateur_prenom"], $data["cas_obligatoire"])
) {
    echo json_encode(["success" => false, "message" => "Données manquantes"]);
    exit();
}

// Extraction des données
$patients_nom = $data["patients_nom"];
$patients_prenom = $data["patients_prenom"];
$date_rdv = $data["date_rdv"];
$description = $data["description"];
$utilisateur_nom = $data["utilisateur_nom"];
$utilisateur_prenom = $data["utilisateur_prenom"];
$cas_obligatoire = $data["cas_obligatoire"];
$statut = ""; // Toujours vide au moment de la création

// Préparation de la requête SQL
$sql = "INSERT INTO rendez_vous 
(patients_nom, patients_prenom, date_rdv, description, utilisateur_nom, utilisateur_prenom, statut, cas_obligatoire) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Erreur SQL : " . $conn->error]);
    exit();
}

// Lier les paramètres
$stmt->bind_param("ssssssss", $patients_nom, $patients_prenom, $date_rdv, $description, $utilisateur_nom, $utilisateur_prenom, $statut, $cas_obligatoire);

// Exécuter la requête
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Rendez-vous ajouté avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Échec de l'ajout : " . $stmt->error]);
}

// Fermer la connexion
$stmt->close();
$conn->close();
?>
