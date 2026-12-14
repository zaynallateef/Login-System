<?php

session_start([
    "use_strict_mode" => true,
    "cookie_httponly" => true,
    "cookie_samesite" => "Lax",
    "cookie_secure" => !empty($_SERVER["HTTPS"])
        && $_SERVER["HTTPS"] !== "off"
]);

function isLoggedIn(): bool
{
    return isset($_SESSION["user_id"]);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function escape(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function csrfToken(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION["csrf_token"];
}

function verifyCsrf(): void
{
    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) ||
        !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        exit("Invalid request.");
    }
}