<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Connexion à la base de données
$host = "localhost";
$dbname = "medical_app";
$username = "root"; // change if needed
$password = "";     // change if needed

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Connexion échouée: " . $e->getMessage()]);
    exit;
}

// Récupération des données JSON
$data = json_decode(file_get_contents("php://input"), true);

// Vérification des champs obligatoires
$required = ['nom', 'prenom', 'email', 'mot_de_passe', 'telephone', 'role'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        echo json_encode(["success" => false, "message" => "Champ manquant: $field"]);
        exit;
    }
}

// Préparation et exécution de la requête
$sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, role, date_creation) 
        VALUES (:nom, :prenom, :email, :mot_de_passe, :telephone, :role, NOW())";

$stmt = $conn->prepare($sql);
$success = $stmt->execute([
    ':nom' => $data['nom'],
    ':prenom' => $data['prenom'],
    ':email' => $data['email'],
    ':mot_de_passe' => $data['mot_de_passe'],
    ':telephone' => $data['telephone'],
    ':role' => $data['role']
]);

if ($success) {
    echo json_encode(["success" => true, "message" => "Utilisateur ajouté avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de l'ajout"]);
}
?>
