<?php
session_start();
include "config/database.php";

function set_flash($message, $type = "danger") {
    $_SESSION["flash_message"] = $message;
    $_SESSION["flash_type"] = $type;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$remember = isset($_POST["remember"]);

if ($username === "" || $password === "") {
    set_flash("Please enter both username and password.");
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT id, fullname, password, failed_attempts, lock_until, is_active FROM users WHERE (username=? OR email=?) LIMIT 1");
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    set_flash("Invalid username or password.");
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

if ((int) $user["is_active"] !== 1) {
    set_flash("Your account is not active. Please contact support.");
    header("Location: login.php");
    exit();
}

if (!empty($user["lock_until"]) && strtotime($user["lock_until"]) > time()) {
    set_flash("Your account has been locked due to multiple failed login attempts.");
    header("Location: login.php");
    exit();
}

if (password_verify($password, $user["password"])) {
    $stmt = $conn->prepare("UPDATE users SET failed_attempts=0, lock_until=NULL WHERE id=?");
    $stmt->bind_param("i", $user["id"]);
    $stmt->execute();

    session_regenerate_id(true);
    $_SESSION["user"] = $user["fullname"];
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["last_activity"] = time();

    if ($remember) {
        $token = bin2hex(random_bytes(32));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET remember_token=? WHERE id=?");
        $stmt->bind_param("si", $tokenHash, $user["id"]);
        $stmt->execute();
        setcookie("remember_me", $user["id"] . ":" . $token, time() + 60 * 60 * 24 * 30, "/");
    } else {
        $stmt = $conn->prepare("UPDATE users SET remember_token=NULL WHERE id=?");
        $stmt->bind_param("i", $user["id"]);
        $stmt->execute();
        setcookie("remember_me", "", time() - 3600, "/");
    }

    header("Location: dashboard.php");
    exit();
}

$attempts = (int) $user["failed_attempts"] + 1;

if ($attempts >= 5) {
    $lockUntil = date("Y-m-d H:i:s", strtotime("+15 minutes"));
    $stmt = $conn->prepare("UPDATE users SET failed_attempts=?, lock_until=? WHERE id=?");
    $stmt->bind_param("isi", $attempts, $lockUntil, $user["id"]);
    $stmt->execute();
    set_flash("Your account has been locked due to multiple failed login attempts.");
} else {
    $stmt = $conn->prepare("UPDATE users SET failed_attempts=? WHERE id=?");
    $stmt->bind_param("ii", $attempts, $user["id"]);
    $stmt->execute();
    set_flash("Invalid username or password.");
}

header("Location: login.php");
exit();
?>