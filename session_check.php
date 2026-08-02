<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php?message=" . urlencode("Session expired. Please log in again."));
    exit();
}

$timeout = 1800;

if (isset($_SESSION["last_activity"]) && (time() - $_SESSION["last_activity"]) > $timeout) {
    session_unset();
    session_destroy();
    header("Location: login.php?message=" . urlencode("Session expired. Please log in again."));
    exit();
}

$_SESSION["last_activity"] = time();
?>