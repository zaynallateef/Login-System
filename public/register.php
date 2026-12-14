<?php

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$username = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if (
        empty($username) ||
        empty($email) ||
        empty($password)
    ) {
        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";

    } elseif (strlen($username) > 100 || strlen($email) > 255) {
        $error = "Username or email is too long.";

    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = "Password must be between 8 and 72 bytes.";

    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";

    } else {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
                (username, email, password)
                VALUES (?, ?, ?)";

        try {
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $username,
                $email,
                $hashedPassword
            ]);

            header("Location: login.php?registered=1");
            exit;

        } catch (PDOException $e) {

            if (($e->errorInfo[1] ?? 0) == 1062) {
                $error = "Email is already registered.";
            } else {
                $error = "Registration failed. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Account</title>

    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <main class="auth-card">

        

        <h1>Create account.</h1>
        <p class="subtitle">Start your journey today.</p>

        <?php if ($error): ?>
            <div class="error">
                <?= escape($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <label>Username</label>
            <input type="text"
                   name="username"
                   placeholder="Your username"
                   maxlength="100"
                   autocomplete="username"
                   value="<?= escape($username) ?>"
                   required>

            <label>Email address</label>
            <input type="email"
                   name="email"
                   placeholder="name@example.com"
                   maxlength="255"
                   autocomplete="email"
                   value="<?= escape($email) ?>"
                   required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="At least 8 characters"
                   autocomplete="new-password"
                   minlength="8"
                   required>

            <label>Confirm password</label>
            <input type="password"
                   name="confirm_password"
                   placeholder="Repeat your password"
                   autocomplete="new-password"
                   required>

            <button type="submit">
                Create account
            </button>

        </form>

        <p class="footer-text">
            Already have an account?
            <a href="login.php">Sign in</a>
        </p>

    </main>

</body>
</html>