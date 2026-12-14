<?php

require_once __DIR__ . "/../includes/auth.php";

requireLogin();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="dashboard-body">

    <nav class="navbar">

        <div class="brand">Auth.</div>

        <form method="POST" action="logout.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <button class="logout-button">
                Logout
            </button>

        </form>

    </nav>

    <main class="dashboard">

        <span class="status">Account active</span>

        <h1>
            Hello, <?= escape($_SESSION["username"]) ?>.
        </h1>

        <p class="subtitle">
            Welcome to your personal dashboard.
        </p>

        <div class="dashboard-grid">

            <div class="info-card">
                <p>User ID</p>

                <h2>
                    #<?= (int) $_SESSION["user_id"] ?>
                </h2>
            </div>

            <div class="info-card">
                <p>Account status</p>
                <h2>Active</h2>
            </div>

            <div class="info-card">
                <p>Authentication</p>
                <h2>Verified session</h2>
            </div>

        </div>

    </main>

</body>
</html>