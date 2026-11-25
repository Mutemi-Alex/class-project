
<?php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/config/db.php";

try {
    $stmt = $pdo->query(
        "SELECT
            l.id,
            b.title,
            m.full_name,
            l.issue_date,
            l.due_date,
            l.return_date,
            l.status
         FROM loans AS l
         INNER JOIN books AS b ON l.book_id = b.id
         INNER JOIN members AS m ON l.member_id = m.id
         ORDER BY l.id DESC"
    );

    echo json_encode([
        "success" => true,
        "history" => $stmt->fetchAll()
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load loan history."
    ]);
}
