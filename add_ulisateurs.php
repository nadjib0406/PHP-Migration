<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$dbname = "medical_app";
$username = "root";
$password = ""; // Update if needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (
    isset($data["nom"], $data["prenom"], $data["email"], $data["mot_de_passe"], 
          $data["role"], $data["telephone"])
) {
    $nom = $data["nom"];
    $prenom = $data["prenom"];
    $email = $data["email"];
    $mot_de_passe = password_hash($data["mot_de_passe"], PASSWORD_DEFAULT);
    $date_creation = date("Y-m-d");
    $role = $data["role"];
    $telephone = $data["telephone"];
    $resident_niveau = isset($data["resident_niveau"]) ? $data["resident_niveau"] : null;

    $query = "INSERT INTO utilisateurs 
        (nom, prenom, email, mot_de_passe, date_creation, role, telephone, resident_niveau) 
        VALUES (:nom, :prenom, :email, :mot_de_passe, :date_creation, :role, :telephone, :resident_niveau)";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':mot_de_passe', $mot_de_passe);
    $stmt->bindParam(':date_creation', $date_creation);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':resident_niveau', $resident_niveau);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Utilisateur ajouté avec succès"]);
    } else {
        echo json_encode(["success" => false, "error" => "Erreur lors de l'insertion"]);
    }

} else {
    echo json_encode(["success" => false, "error" => "Champs requis manquants"]);
}
?>
