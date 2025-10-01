<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PaperTrail - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 600;
            font-size: 1.5rem;
        }
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        .stats-icon.documents { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stats-icon.users { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stats-icon.storage { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stats-icon.security { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .quick-actions {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: none;
        }
        .action-btn {
            border: none;
            border-radius: 10px;
            padding: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }
        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            color: inherit;
        }
        .action-btn.admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .action-btn.profile {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .action-btn.settings {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .user-badge {
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 0.25rem 0.75rem;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-file-alt me-2"></i>PaperTrail
            </a>
            <div class="navbar-nav ms-auto d-flex align-items-center">
                <span class="navbar-text me-3">
                    <i class="fas fa-user-circle me-2"></i>
                    Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
                    <span class="user-badge ms-2"><?php echo htmlspecialchars($role); ?></span>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card welcome-card">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">
                                    <i class="fas fa-tachometer-alt me-2"></i>
                                    Welcome back, <?php echo htmlspecialchars($username); ?>!
                                </h2>
                                <p class="mb-0 opacity-90">
                                    Manage your documents securely with PaperTrail's advanced document management system.
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <i class="fas fa-shield-alt" style="font-size: 4rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <div class="stats-icon documents mx-auto mb-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4 class="mb-1">1,247</h4>
                        <p class="text-muted mb-0">Documents</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <div class="stats-icon users mx-auto mb-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="mb-1"><?php echo $role === 'admin' ? '156' : '2'; ?></h4>
                        <p class="text-muted mb-0">Users</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <div class="stats-icon storage mx-auto mb-3">
                            <i class="fas fa-hdd"></i>
                        </div>
                        <h4 class="mb-1">2.4 GB</h4>
                        <p class="text-muted mb-0">Storage Used</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card h-100">
                    <div class="card-body text-center">
                        <div class="stats-icon security mx-auto mb-3">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="mb-1">99.9%</h4>
                        <p class="text-muted mb-0">Security Score</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card quick-actions">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php if ($role === 'admin'): ?>
                                <div class="col-md-4 mb-3">
                                    <a href="files.php" class="action-btn admin d-block text-center">
                                        <i class="fas fa-folder-open fa-2x mb-2"></i>
                                        <h6 class="mb-1">File Manager</h6>
                                        <small>Manage system files</small>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="col-md-4 mb-3">
                                <a href="#" class="action-btn profile d-block text-center">
                                    <i class="fas fa-user fa-2x mb-2"></i>
                                    <h6 class="mb-1">Profile</h6>
                                    <small>Update your profile</small>
                                </a>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="#" class="action-btn settings d-block text-center">
                                    <i class="fas fa-cog fa-2x mb-2"></i>
                                    <h6 class="mb-1">Settings</h6>
                                    <small>System preferences</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
