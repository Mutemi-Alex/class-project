<?php
require_once __DIR__ . "/role-check.php";

requireRole(["Admin"]);

header("Content-Type: application/json; charset=utf-8");

// Keep your existing deletion code below.
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "POST requests only."
    ]);
    exit;
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid book ID."
    ]);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT quantity, available_copies
         FROM books
         WHERE id = :id
         FOR UPDATE"
    );
    $stmt->execute([":id" => $id]);
    $book = $stmt->fetch();

    if (!$book) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Book not found."
        ]);
        exit;
    }

    $borrowed = (int) $book["quantity"]
              - (int) $book["available_copies"];

    if ($borrowed > 0) {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode([
            "success" => false,
            "message" => "Cannot delete a book with copies on loan."
        ]);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM books WHERE id = :id");
    $stmt->execute([":id" => $id]);

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Book deleted successfully."
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to delete the book."
    ]);
}
