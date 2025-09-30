<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

// Database configuration
$host = "localhost";
$dbname = "medical_app";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

  $stmt = $pdo->prepare("
    SELECT 
        id, 
        nom, 
        prenom, 
        email, 
        role, 
        telephone, 
        DATE_FORMAT(date_creation, '%Y-%m-%d %H:%i:%s') as date_creation
    FROM utilisateurs
    WHERE role IN ('Enseignant', 'Resident 1', 'Resident 2', 'Resident 3', 'Resident 4', 'interne')
    ORDER BY nom, prenom
");
    
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'count' => count($users),
        'users' => $users
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Application error: ' . $e->getMessage()
    ]);
}
?>
