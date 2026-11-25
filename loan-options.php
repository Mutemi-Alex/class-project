
<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "GET requests only."
    ]);
    exit;
}

try {
    $members = $pdo->query(
        "SELECT id, member_code, full_name
         FROM members
         ORDER BY full_name ASC"
    )->fetchAll();

    $books = $pdo->query(
        "SELECT id, book_code, title, available_copies
         FROM books
         WHERE available_copies > 0
         ORDER BY title ASC"
    )->fetchAll();

    echo json_encode([
        "success" => true,
        "members" => $members,
        "books" => $books
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to load loan options."
    ]);
}
