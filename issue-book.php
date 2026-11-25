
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

$bookId = filter_var(
    $_POST["book_id"] ?? null,
    FILTER_VALIDATE_INT
);

$memberId = filter_var(
    $_POST["member_id"] ?? null,
    FILTER_VALIDATE_INT
);

$dueDateInput = $_POST["due_date"] ?? "";

$dueDate = DateTimeImmutable::createFromFormat(
    "!Y-m-d",
    $dueDateInput
);

$today = new DateTimeImmutable("today");

if (
    $bookId === false || $bookId === null || $bookId < 1 ||
    $memberId === false || $memberId === null || $memberId < 1 ||
    !$dueDate ||
    $dueDate->format("Y-m-d") !== $dueDateInput ||
    $dueDate <= $today
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Select a valid book, member and future due date."
    ]);
    exit;
}

try {
    $pdo->beginTransaction();

    // Lock the selected book while checking its availability.
    $stmt = $pdo->prepare(
        "SELECT id, available_copies
         FROM books
         WHERE id = :book_id
         FOR UPDATE"
    );

    $stmt->execute([":book_id" => $bookId]);
    $book = $stmt->fetch();

    if (!$book || (int) $book["available_copies"] < 1) {
        $pdo->rollBack();

        http_response_code(409);
        echo json_encode([
            "success" => false,
            "message" => "This book is not available."
        ]);
        exit;
    }

    // Confirm the member exists.
    $stmt = $pdo->prepare(
        "SELECT id FROM members WHERE id = :member_id"
    );

    $stmt->execute([":member_id" => $memberId]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();

        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Member not found."
        ]);
        exit;
    }

    // Record the borrowing transaction.
    $stmt = $pdo->prepare(
        "INSERT INTO loans
         (book_id, member_id, issue_date, due_date, status)
         VALUES
         (:book_id, :member_id, CURDATE(), :due_date, 'Borrowed')"
    );

    $stmt->execute([
        ":book_id" => $bookId,
        ":member_id" => $memberId,
        ":due_date" => $dueDate->format("Y-m-d")
    ]);

    // Reduce available copies.
    $stmt = $pdo->prepare(
        "UPDATE books
         SET available_copies = available_copies - 1
         WHERE id = :book_id AND available_copies > 0"
    );

    $stmt->execute([":book_id" => $bookId]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("Availability update failed.");
    }

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Book issued successfully."
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to issue the book."
    ]);
}
