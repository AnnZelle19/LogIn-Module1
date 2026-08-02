<?php
session_start();
include "config/database.php";

$message = "";
$type = "danger";

if (!empty($_SESSION["flash_message"])) {
    $message = $_SESSION["flash_message"];
    $type = $_SESSION["flash_type"] ?? "danger";
    unset($_SESSION["flash_message"], $_SESSION["flash_type"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card auth-card">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Reset Password</h3>

                        <?php if (!empty($message)) : ?>
                            <div class="alert alert-<?php echo $type; ?> text-center" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form action="reset_password.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Registered Email Address</label>
                                <input type="email" class="form-control" name="email" placeholder="Enter your registered email" required maxlength="100">
                            </div>
                            <button class="btn btn-primary w-100">Continue</button>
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