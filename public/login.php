<?php

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (
        $user &&
        password_verify($password, $user["password"])
    ) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        unset($_SESSION["csrf_token"]);

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Incorrect email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <main class="auth-card">

       

        <h1>Welcome back.</h1>
        <p class="subtitle">
            Sign in to your account.
        </p>

        <?php if ($error): ?>
            <div class="error">
                <?= escape($error) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET["registered"])): ?>
            <div class="success">
                Account created! You can now sign in.
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <label>Email address</label>
            <input type="email"
                   name="email"
                   placeholder="name@example.com"
                   autocomplete="username"
                   value="<?= escape($email) ?>"
                   required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   placeholder="Enter your password"
                   autocomplete="current-password"
                   required>

            <button type="submit">
                Sign in
            </button>

        </form>

        <p class="footer-text">
            Don't have an account?
            <a href="register.php">Create account</a>
        </p>

    </main>

</body>
</html>