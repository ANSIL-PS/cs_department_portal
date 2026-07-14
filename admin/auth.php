<?php

session_start();

function require_admin(): void
{
    if (!isset($_SESSION['admin'])) {
        header('Location: login.php');
        exit();
    }
}

function admin_login(mysqli $conn, string $username, string $password): bool
{
    $username = trim($username);
    if ($username === '' || $password === '') {
        return false;
    }

    $stmt = mysqli_prepare($conn, "SELECT password FROM admins WHERE username = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $hash);
    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if (!$found) {
        return false;
    }

    if (password_verify($password, $hash)) {
        $_SESSION['admin'] = $username;
        session_regenerate_id(true);
        return true;
    }

    if (md5($password) === $hash) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        if ($newHash !== false) {
            $stmt = mysqli_prepare($conn, "UPDATE admins SET password = ? WHERE username = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ss', $newHash, $username);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }

        $_SESSION['admin'] = $username;
        session_regenerate_id(true);
        return true;
    }

    return false;
}

function admin_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
