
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

$loanId = filter_var(
    $_POST["loan_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$loanId || $loanId < 1) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid loan ID."
    ]);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id, book_id, status, return_date
         FROM loans
         WHERE id = :id
         FOR UPDATE"
    );

    $stmt->execute([":id" => $loanId]);
    $loan = $stmt->fetch();

    if (!$loan) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Loan not found."
        ]);
        exit;
    }

    if (
        $loan["status"] !== "Borrowed" ||
        $loan["return_date"] !== null
    ) {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode([
            "success" => false,
            "message" => "This book has already been returned."
        ]);
        exit;
    }

    $stmt = $pdo->prepare(
        "UPDATE loans
         SET status = 'Returned',
             return_date = CURDATE()
         WHERE id = :id"
    );
    $stmt->execute([":id" => $loanId]);

    $stmt = $pdo->prepare(
        "UPDATE books
         SET available_copies = available_copies + 1
         WHERE id = :book_id
           AND available_copies < quantity"
    );
    $stmt->execute([":book_id" => $loan["book_id"]]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException(
            "Unable to restore the available copy."
        );
    }

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Book returned successfully."
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to return the book."
    ]);
}
