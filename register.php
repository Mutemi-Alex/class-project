
<?php
session_start();

require_once __DIR__ . "/config/db.php";

// Allow registration only when no account exists.
$userCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

if ($userCount > 0) {
    http_response_code(403);
    exit("Administrator account already exists. Registration is closed.");
} 

// Create a CSRF token.
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    $fullName = trim($_POST["full_name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $fullName === "" ||
        $username === "" ||
        strlen($password) < 8
    ) {
        $message = "Complete all fields. Password must be at least 8 characters.";
    } else {
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users
                 (full_name, username, password, role)
                 VALUES (:full_name, :username, :password, 'Admin')"
            );

            $stmt->execute([
                ":full_name" => $fullName,
                ":username" => $username,
                ":password" => $hashedPassword
            ]);

            unset($_SESSION["csrf_token"]);

            header("Location: login.php?registered=1");
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $message = "Registration failed. Check whether the username is already used.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Registration</title>
</head>
<body>

    <h1>Create Administrator Account</h1>

    <p><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>

    <form method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>"
        >

        <label for="full_name">Full Name</label>
        <input
            type="text"
            id="full_name"
            name="full_name"
            maxlength="100"
            required
        >

        <br><br>

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            maxlength="50"
            required
        >

        <br><br>

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            required
        >

        <br><br>

        <button type="submit">Create Administrator</button>
    </form>

</body>
</html>
