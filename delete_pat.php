<?php
// CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// DB config
$host     = "localhost";
$db_name  = "medical_app";
$username = "root";
$password = "";

try {
    // 1) Connexion à la base
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db_name;charset=utf8",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $e->getMessage()
    ]);
    exit();
}

// 2) Lire le JSON envoyé
$data = json_decode(file_get_contents("php://input"), true);
$nom    = isset($data['nom'])    ? trim($data['nom'])    : null;
$prenom = isset($data['prenom']) ? trim($data['prenom']) : null;

if (!$nom || !$prenom) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Both 'nom' and 'prenom' are required."
    ]);
    exit();
}

try {
    // 3) Démarrer la transaction
    $pdo->beginTransaction();

    // 4) Supprimer d'abord les rendez-vous du patient
    $delRdv = $pdo->prepare("
        DELETE FROM rendez_vous
        WHERE LOWER(TRIM(patients_nom))    = LOWER(TRIM(:nom))
          AND LOWER(TRIM(patients_prenom)) = LOWER(TRIM(:prenom))
    ");
    $delRdv->execute([
        ':nom'    => $nom,
        ':prenom' => $prenom,
    ]);

    // 5) Puis supprimer le patient
    $delPatient = $pdo->prepare("
        DELETE FROM patients
        WHERE LOWER(TRIM(nom))    = LOWER(TRIM(:nom))
          AND LOWER(TRIM(prenom)) = LOWER(TRIM(:prenom))
    ");
    $delPatient->execute([
        ':nom'    => $nom,
        ':prenom' => $prenom,
    ]);

    if ($delPatient->rowCount() > 0) {
        // 6) Valider la transaction
        $pdo->commit();
        echo json_encode([
            "success" => true,
            "message" => "Patient and their appointments deleted successfully."
        ]);
    } else {
        // 7) Rien supprimé → rollback
        $pdo->rollBack();
        echo json_encode([
            "success" => false,
            "message" => "Patient not found or already deleted."
        ]);
    }

} catch (PDOException $e) {
    // 8) En cas d’erreur, rollback et renvoyer l’erreur
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error during deletion: " . $e->getMessage()
    ]);
}
