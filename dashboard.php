<?php
include "session_check.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-shell">
        <nav class="dashboard-nav">
            <div class="brand">JP Dashboard</div>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Home</a>
                <a href="#">Reports</a>
                <a href="#">Settings</a>
            </div>
            <div class="profile-pill">
                <div class="avatar"><?php echo strtoupper(substr(htmlspecialchars($_SESSION["user"]), 0, 1)); ?></div>
                <div>
                    <strong><?php echo htmlspecialchars($_SESSION["user"]); ?></strong>
                    <div class="small-text">Administrator</div>
                </div>
            </div>
        </nav>

        <main class="dashboard-main">
            <header class="dashboard-header">
                <div>
                    <p class="eyebrow">Welcome back</p>
                    <h2><?php echo htmlspecialchars($_SESSION["user"]); ?></h2>
                    <p class="text-muted mb-0">Your account is secure and your session is active.</p>
                </div>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </header>

            <div class="row g-4 mt-2">
                <div class="col-lg-8">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h4 class="mb-3">Overview</h4>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="summary-box">
                                        <h6>Account Status</h6>
                                        <p class="mb-0">Active</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="summary-box">
                                        <h6>Session</h6>
                                        <p class="mb-0">30 min timeout</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="summary-box">
                                        <h6>Security</h6>
                                        <p class="mb-0">Protected</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card dashboard-card profile-card">
                        <div class="card-body">
                            <h4 class="mb-3">Profile</h4>
                            <div class="profile-avatar-large"><?php echo strtoupper(substr(htmlspecialchars($_SESSION["user"]), 0, 1)); ?></div>
                            <h5 class="mt-3 mb-1"><?php echo htmlspecialchars($_SESSION["user"]); ?></h5>
                            <p class="text-muted mb-3">System Administrator</p>
                            <ul class="list-unstyled small-text mb-0">
                                <li><strong>Email:</strong> admin@example.com</li>
                                <li><strong>Role:</strong> Full Access</li>
                                <li><strong>Status:</strong> Verified</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>