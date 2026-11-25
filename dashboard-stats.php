
<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/config/db.php";

try {
    $books = $pdo->query(
        "SELECT COUNT(*) FROM books"
    )->fetchColumn();

    $members = $pdo->query(
        "SELECT COUNT(*) FROM members"
    )->fetchColumn();

    $activeLoans = $pdo->query(
        "SELECT COUNT(*)
         FROM loans
         WHERE status = 'Borrowed'
           AND return_date IS NULL"
    )->fetchColumn();

    $overdueBooks = $pdo->query(
        "SELECT COUNT(*)
         FROM loans
         WHERE status = 'Borrowed'
           AND return_date IS NULL
           AND due_date < CURDATE()"
    )->fetchColumn();

    echo json_encode([
        "success" => true,
        "total_books" => (int) $books,
        "total_members" => (int) $members,
        "active_loans" => (int) $activeLoans,
        "overdue_books" => (int) $overdueBooks
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load dashboard statistics."
    ]);
}
