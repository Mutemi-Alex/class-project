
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
   $sql = "SELECT id, book_code, title, author, isbn, category,
               quantity, available_copies
        FROM books
        ORDER BY id DESC";

    $stmt = $pdo->query($sql);
    $books = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "books" => $books
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve books."
    ]);
}
