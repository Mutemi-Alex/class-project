
<?php
require_once __DIR__ . "/role-check.php";

requireRole(["Admin"]);

require_once __DIR__ . "/config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["full_name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if (
        $fullName === "" ||
        $username === "" ||
        strlen($password) < 8 ||
        !in_array($role, ["Admin", "Librarian"], true)
    ) {

        $message = "Please provide valid user details. Password must have at least 8 characters.";

    } else {

        try {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare("
                INSERT INTO users
                (full_name, username, password, role)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $fullName,
                $username,
                $hashedPassword,
                $role
            ]);

            $message = "User account created successfully.";

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $message = "That username already exists.";
            } else {
                error_log($e->getMessage());
                $message = "Unable to create user account.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add System User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="login-container">

    <h1>Manage System Users</h1>

    <?php if ($message !== ""): ?>
        <p role="status">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="add-user.php">

        <label for="full-name">Full Name</label>
        <input
            type="text"
            id="full-name"
            name="full_name"
            required
        >

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            required
        >

        <label for="role">User Role</label>
        <select id="role" name="role" required>
            <option value="">Select Role</option>
            <option value="Admin">Administrator</option>
            <option value="Librarian">Librarian</option>
        </select>

        <button type="submit">Create User</button>

    </form>

    <p>
        <a href="index.php">Back to Dashboard</a>
    </p>

</main>

</body>
</html>
