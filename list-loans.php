
<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/config/db.php";

try {
    $stmt = $pdo->query(
        "SELECT
            l.id,
            b.book_code,
            b.title,
            m.member_code,
            m.full_name,
            l.issue_date,
            l.due_date,
            l.status
         FROM loans AS l
         INNER JOIN books AS b ON l.book_id = b.id
         INNER JOIN members AS m ON l.member_id = m.id
         WHERE l.status = 'Borrowed'
           AND l.return_date IS NULL
         ORDER BY l.due_date ASC, l.id ASC"
    );

    $loans = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "loans" => $loans
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve loans."
    ]);
}
