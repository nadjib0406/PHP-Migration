<?php
header('Content-Type: application/json'); // Always JSON

$host     = "localhost";
$user     = "root";
$password = "";
$database = "medical_app";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Erreur de connexion : " . $conn->connect_error]);
    exit();
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
if (!isset(
    $data["patients_nom"],
    $data["patients_prenom"],
    $data["date_rdv"],
    $data["description"],
    $data["utilisateurs_role"],
    $data["diagnostic"],
    $data["utilisateur_nom_complet"]
)) {
    echo json_encode(["success" => false, "message" => "Données manquantes"]);
    exit();
}

// Extract fields
$patients_nom      = trim($data["patients_nom"]);
$patients_prenom   = trim($data["patients_prenom"]);
$date_rdv          = trim($data["date_rdv"]);
$description       = trim($data["description"]);
$utilisateurs_role = trim($data["utilisateurs_role"]);
$diagnostic        = trim($data["diagnostic"]);
$statut            = ""; // default

// Split full user name
$full = trim($data["utilisateur_nom_complet"]);
$parts = explode(' ', $full, 2);
$utilisateurs_nom    = $parts[0];
$utilisateurs_prenom = $parts[1] ?? '';

// 1) Check patient existence
$check = $conn->prepare("
    SELECT id FROM patients 
    WHERE LOWER(TRIM(nom))    = LOWER(TRIM(?))
      AND LOWER(TRIM(prenom)) = LOWER(TRIM(?))
    LIMIT 1
");
$check->bind_param("ss", $patients_nom, $patients_prenom);
$check->execute();
$res = $check->get_result();
$check->close();

if ($res->num_rows === 0) {
    // Patient not found → ask client to add first
    echo json_encode([
        "success" => false,
        "message" => "Patient non trouvé — veuillez l’ajouter d’abord."
    ]);
    exit();
}

// 2) Insert rendez-vous
$stmt = $conn->prepare("
    INSERT INTO rendez_vous (
      patients_nom,
      patients_prenom,
      date_rdv,
      description,
      utilisateurs_nom,
      utilisateurs_prenom,
      utilisateurs_role,
      diagnostic,
      statut
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Erreur SQL : " . $conn->error]);
    exit();
}
$stmt->bind_param(
    "sssssssss",
    $patients_nom,
    $patients_prenom,
    $date_rdv,
    $description,
    $utilisateurs_nom,
    $utilisateurs_prenom,
    $utilisateurs_role,
    $diagnostic,
    $statut
);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Rendez-vous ajouté avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Échec : " . $stmt->error]);
}

$stmt->close();
$conn->close();
