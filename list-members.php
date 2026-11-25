
<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/config/db.php";

try {
    $stmt = $pdo->query(
        "SELECT id, member_code, full_name,
                email, phone, member_type
         FROM members
         ORDER BY id DESC"
    );

    echo json_encode([
        "success" => true,
        "members" => $stmt->fetchAll()
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve members."
    ]);
}
