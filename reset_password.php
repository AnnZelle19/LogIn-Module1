<?php
session_start();
include "config/database.php";

function set_flash($message, $type = "danger") {
    $_SESSION["flash_message"] = $message;
    $_SESSION["flash_type"] = $type;
}

function is_strong_password($password) {
    return strlen($password) >= 8
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password)
        && preg_match('/[^A-Za-z0-9]/', $password);
}

$message = "";
$type = "danger";

if (!empty($_SESSION["flash_message"])) {
    $message = $_SESSION["flash_message"];
    $type = $_SESSION["flash_type"] ?? "danger";
    unset($_SESSION["flash_message"], $_SESSION["flash_type"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["new_password"])) {
    $email = trim($_POST["email"] ?? "");
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash("Please provide a valid email address.");
        header("Location: forgot_password.php");
        exit();
    }

    if ($newPassword === "" || $confirmPassword === "") {
        set_flash("Please enter and confirm your new password.");
        header("Location: forgot_password.php");
        exit();
    }

    if ($newPassword !== $confirmPassword) {
        set_flash("Passwords do not match.");
        header("Location: forgot_password.php");
        exit();
    }

    if (!is_strong_password($newPassword)) {
        set_flash("Password must be at least 8 characters and include uppercase, lowercase, number, and special character.");
        header("Location: forgot_password.php");
        exit();
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password=?, failed_attempts=0, lock_until=NULL WHERE email=?");
    $stmt->bind_param("ss", $hashedPassword, $email);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        set_flash("Password updated successfully. You can now log in.", "success");
        header("Location: login.php");
        exit();
    }

    set_flash("No account was found with that email address.");
    header("Location: forgot_password.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["email"])) {
    $email = trim($_POST["email"] ?? "");
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    if ($stmt->get_result()->num_rows === 1) {
        $message = "Identity verified. Please create a new password.";
        $type = "success";
    } else {
        $message = "No account was found with that email address.";
        $type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card auth-card">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Create New Password</h3>

                        <?php if (!empty($message)) : ?>
                            <div class="alert alert-<?php echo $type; ?> text-center" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ""; ?>">
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="new_password" placeholder="Enter new password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" name="confirm_password" placeholder="Confirm new password" required>
                            </div>
                            <button class="btn btn-primary w-100" name="new_password">Update Password</button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="login.php">Back to Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>