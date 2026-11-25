
<?php
require_once __DIR__ . "/config/db.php";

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
     JOIN books AS b ON l.book_id = b.id
     JOIN members AS m ON l.member_id = m.id
     ORDER BY l.id DESC"
);

$loans = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Loan History Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #222;
        }

        h1, h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #888;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #e5eaf0;
        }

        .print-button {
            padding: 10px 20px;
            cursor: pointer;
        }

        @media print {
            .print-button {
                display: none;
            }

            thead {
                display: table-header-group;
            }
        }
    </style>
</head>
<body>

<h1>Library Management System</h1>
<h2>Loan History Report</h2>

<p>Generated: <?= e(date("Y-m-d H:i:s")) ?></p>

<button class="print-button" onclick="window.print()">
    Print Report
</button>

<table>
    <thead>
        <tr>
            <th>Loan ID</th>
            <th>Book</th>
            <th>Borrower</th>
            <th>Issue Date</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($loans as $loan): ?>
        <tr>
            <td><?= e($loan["id"]) ?></td>
            <td><?= e($loan["title"]) ?></td>
            <td><?= e($loan["full_name"]) ?></td>
            <td><?= e($loan["issue_date"]) ?></td>
            <td><?= e($loan["due_date"]) ?></td>
            <td><?= e($loan["return_date"] ?? "Not returned") ?></td>
            <td><?= e($loan["status"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
