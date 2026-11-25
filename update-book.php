
<?php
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
$title = trim($_POST["title"] ?? "");
$author = trim($_POST["author"] ?? "");
$isbn = trim($_POST["isbn"] ?? "");
$category = trim($_POST["category"] ?? "");
$quantity = filter_var(
    $_POST["quantity"] ?? null,
    FILTER_VALIDATE_INT
);

$categories = ["ICT", "Business", "Science", "Literature", "Other"];

if (
    !$id || $id < 1 ||
    $title === "" || strlen($title) > 100 ||
    $author === "" || strlen($author) > 100 ||
    strlen($isbn) > 30 ||
    !in_array($category, $categories, true) ||
    $quantity === false || $quantity < 1 || $quantity > 1000
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter valid book details."
    ]);
    exit;
}

try {
    // Do not allow the total quantity to fall below
    // the number of copies already on loan.
    $stmt = $pdo->prepare(
        "SELECT quantity, available_copies
         FROM books
         WHERE id = :id"
    );
    $stmt->execute([":id" => $id]);
    $existing = $stmt->fetch();

    if (!$existing) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Book not found."
        ]);
        exit;
    }

    $borrowed = (int) $existing["quantity"]
              - (int) $existing["available_copies"];

    if ($quantity < $borrowed) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Quantity cannot be less than copies on loan."
        ]);
        exit;
    }

    // Preserve the number of borrowed copies.
    $available = $quantity - $borrowed;

    $stmt = $pdo->prepare(
        "UPDATE books
         SET title = :title,
             author = :author,
             isbn = :isbn,
             category = :category,
             quantity = :quantity,
             available_copies = :available
         WHERE id = :id"
    );

    $stmt->execute([
        ":title" => $title,
        ":author" => $author,
        ":isbn" => $isbn === "" ? null : $isbn,
        ":category" => $category,
        ":quantity" => $quantity,
        ":available" => $available,
        ":id" => $id
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Book updated successfully."
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to update the book."
    ]);
}
