<?php
session_start();
include "config/database.php";

if (isset($_SESSION["user_id"])) {
    $stmt = $conn->prepare("UPDATE users SET remember_token=NULL WHERE id=?");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
}

setcookie("remember_me", "", time() - 3600, "/");
session_unset();
session_destroy();

header("Location: login.php?message=" . urlencode("You have been logged out successfully."));
exit();

?>