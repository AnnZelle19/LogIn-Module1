<?php
session_start();

if (isset($_SESSION["user"])) {
    header("Location: dashboard.php");
    exit();
}

include "config/database.php";

$message = "";
$type = "danger";

if (isset($_GET["message"])) {
    $message = htmlspecialchars($_GET["message"]);
    $type = "warning";
}

if (!empty($_SESSION["flash_message"])) {
    $message = $_SESSION["flash_message"];
    $type = $_SESSION["flash_type"] ?? "danger";
    unset($_SESSION["flash_message"], $_SESSION["flash_type"]);
}

if (empty($_SESSION["user"]) && isset($_COOKIE["remember_me"])) {
    $cookieParts = explode(":", $_COOKIE["remember_me"], 2);
    if (count($cookieParts) === 2) {
        $userId = (int) $cookieParts[0];
        $token = $cookieParts[1];
        $stmt = $conn->prepare("SELECT id, fullname, remember_token FROM users WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (!empty($user["remember_token"]) && password_verify($token, $user["remember_token"])) {
                $_SESSION["user"] = $user["fullname"];
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["last_activity"] = time();
                header("Location: dashboard.php");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card auth-card">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Secure Login</h3>

                        <?php if (!empty($message)) : ?>
                            <div class="alert alert-<?php echo $type; ?> text-center" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form action="process_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username or Email</label>
                                <input type="text" class="form-control" name="username" placeholder="Enter username or email" required maxlength="100">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="password-toggle">
                                    <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                                    <button type="button" class="toggle-password" aria-label="Show password">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM8 12A4 4 0 1 0 8 4a4 4 0 0 0 0 8zm0-1.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" name="remember" value="1" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">Remember Me</label>
                            </div>
                            <button class="btn btn-primary w-100">Login</button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="forgot_password.php">Forgot Password?</a>
                        </div>
                        <div class="mt-2 text-center">
                            <a href="register.php">Create an account</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/password-toggle.js"></script>
</body>
</html>