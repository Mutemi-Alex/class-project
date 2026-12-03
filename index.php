
<?php
session_start();

require_once __DIR__ . "/config/db.php";

// Prevent already logged-in users from seeing the login page.
if (isset($_SESSION["user_id"])) {
    header("Location: home.php");
    exit;
}

if (empty($_SESSION["login_csrf"])) {
    $_SESSION["login_csrf"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["login_csrf"], $token)) {
        http_response_code(403);
        exit("Invalid form submission.");
    }

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT id, full_name, username, password, role
         FROM users
         WHERE username = :username
         LIMIT 1"
    );

    $stmt->execute([":username" => $username]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        unset($_SESSION["login_csrf"]);

        header("Location: home.php");
        exit;

    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="login-container">
     <div class="login-header">
            <div class="icon">📚</div>

            <h1>Library Management System</h1>

            <h2>Librarian Login</h2>
        </div>

    <?php if (isset($_GET["registered"])): ?>
        <p>Administrator account created. Please log in.</p>
    <?php endif; ?>

    <p role="alert">
        <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
    </p>

    <form method="POST" class="login-form">
    <div class="form-login">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["login_csrf"], ENT_QUOTES, "UTF-8") ?>"
        >

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            autocomplete="username"
            required
        >
    </div>
        <br><br>
     <div class="form-login">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="current-password"
            required
        >
    </div>
        <br><br>

        <button type="submit" class="login-button">
            Login
        </button>

    </form>
    <div class="login-footer">
            Library Management System
      </div>
</div>
</body>
</html>
