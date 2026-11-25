
<?php
require_once __DIR__ . "/includes/auth.php";
requireLogin();

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "POST requests only."]);
    exit;
}

$title = trim($_POST["title"] ?? "");
$author = trim($_POST["author"] ?? "");
$isbn = trim($_POST["isbn"] ?? "");
$category = trim($_POST["category"] ?? "");
$quantity = filter_var(
    $_POST["quantity"] ?? null,
    FILTER_VALIDATE_INT
);

$allowedCategories = [
    "ICT", "Business", "Science", "Literature", "Other"
];

if (
    $title === "" ||
    $author === "" ||
    !in_array($category, $allowedCategories, true) ||
    $quantity === false ||
    $quantity < 1 ||
    $quantity > 1000
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Enter a valid title, author, category and quantity."
    ]);
    exit;
}

if (strlen($title) > 100 || strlen($author) > 100 || strlen($isbn) > 30) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "One or more fields are too long."
    ]);
    exit;
}
//Generating Book Code
$stmt = $pdo->query(
    "SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM books"
);

$nextId = (int) $stmt->fetch()["next_id"];

$bookCode = "BK" . str_pad(
    $nextId,
    3,
    "0",
    STR_PAD_LEFT
);

try {
    $sql = "INSERT INTO books
            (book_code, title, author, isbn, category,
             quantity, available_copies)
            VALUES
            (:book_code, :title, :author, :isbn, :category,
             :quantity, :available_copies)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":book_code" => $bookCode,
        ":title" => $title,
        ":author" => $author,
        ":isbn" => $isbn === "" ? null : $isbn,
        ":category" => $category,
        ":quantity" => $quantity,
        ":available_copies" => $quantity
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Book saved successfully.",
        "book" => [
            "book_code" => $bookCode,
            "title" => $title,
            "author" => $author,
            "isbn" => $isbn,
            "category" => $category,
            "quantity" => $quantity,
            "available_copies" => $quantity
        ]
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "The book could not be saved. Please try again."
    ]);
}
