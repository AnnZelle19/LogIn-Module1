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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($fullname === "" || $username === "" || $email === "" || $password === "" || $confirmPassword === "") {
        set_flash("Please fill in all required fields.");
        header("Location: register.php");
        exit();
    }

    if ($password !== $confirmPassword) {
        set_flash("Passwords do not match.");
        header("Location: register.php");
        exit();
    }

    if (!is_strong_password($password)) {
        set_flash("Password must be at least 8 characters and include uppercase, lowercase, number, and special character.");
        header("Location: register.php");
        exit();
    }

    $checkStmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();

    if ($checkStmt->get_result()->num_rows > 0) {
        set_flash("Username or email already exists.");
        header("Location: register.php");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $insertStmt = $conn->prepare("INSERT INTO users(fullname, username, email, password) VALUES(?,?,?,?)");
    $insertStmt->bind_param("ssss", $fullname, $username, $email, $hashedPassword);

    if ($insertStmt->execute()) {
        set_flash("Registration successful. Please log in.", "success");
        header("Location: login.php");
        exit();
    }

    set_flash("Registration failed. Please try again.");
    header("Location: register.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card auth-card">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Create Account</h3>

                        <?php if (!empty($message)) : ?>
                            <div class="alert alert-<?php echo $type; ?> text-center" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="fullname" placeholder="Enter full name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Choose a username" required maxlength="50">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter email address" required maxlength="100">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="password-toggle">
                                    <input type="password" class="form-control" name="password" placeholder="Create a strong password" required>
                                    <button type="button" class="toggle-password" aria-label="Show password">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 12A4 4 0 1 0 8 4a4 4 0 0 0 0 8zm0-1.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <div class="password-toggle">
                                    <input type="password" class="form-control" name="confirm_password" placeholder="Re-enter password" required>
                                    <button type="button" class="toggle-password" aria-label="Show password">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 12A4 4 0 1 0 8 4a4 4 0 0 0 0 8zm0-1.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                    </button>
                                </div>
                            </div>
                            <button class="btn btn-primary w-100" name="register">Register</button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="login.php">Already have an account? Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/password-toggle.js"></script>
</body>
</html>