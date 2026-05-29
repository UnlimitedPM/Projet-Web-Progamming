<?php
// actions/online_count.php
require_once '../config/db.php';

try {
    // On compte le nombre d'utilisateurs uniques connectés récemment
    $stmt = $pdo->query("SELECT COUNT(DISTINCT user_id) as online_users FROM login_history");
    $result = $stmt->fetch();
    
    echo json_encode(['count' => $result['online_users']]);
} catch (PDOException $e) {
    echo json_encode(['count' => 1]); // Valeur par défaut en cas de pépin
}