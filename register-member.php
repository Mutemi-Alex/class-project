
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

$name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$type = trim($_POST["member_type"] ?? "");

$allowedTypes = ["Student", "Trainer", "Staff"];

if (
    $name === "" ||
    strlen($name) > 100 ||
    strlen($email) > 100 ||
    strlen($phone) > 20 ||
    !in_array($type, $allowedTypes, true) ||
    ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL))
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter valid member details."
    ]);
    exit;
}

// Generate a short unique membership code


try {
    $pdo->beginTransaction();

    // Insert member without a membership code first
    $sql = "INSERT INTO members
            (full_name, email, phone, member_type)
            VALUES
            (:name, :email, :phone, :type)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email === "" ? null : $email,
        ":phone" => $phone === "" ? null : $phone,
        ":type" => $type
    ]);

    // Retrieve the newly generated numeric ID
    $memberId = (int) $pdo->lastInsertId();

    // Format the ID: 4 -> MB004
    $memberCode = "MB" . str_pad(
        $memberId,
        3,
        "0",
        STR_PAD_LEFT
    );

    // Update the member's code
    $update = $pdo->prepare(
        "UPDATE members
         SET member_code = :code
         WHERE id = :id"
    );

    $update->execute([
        ":code" => $memberCode,
        ":id" => $memberId
    ]);

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Member registered successfully.",
        "member_code" => $memberCode
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to register member."
    ]);
}

