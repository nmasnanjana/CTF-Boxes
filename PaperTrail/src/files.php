<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// BROKEN ACCESS CONTROL: This check is intentionally weak
// The role check relies on session data that can be manipulated
// A security-savvy player should be able to bypass this
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // This is the broken access control - the check is insufficient
    // Players can manipulate the session or directly access this page
    die('Access denied. Admin privileges required.');
}

$output = '';
$dir = $_GET['dir'] ?? '/var/www/html';

// Define allowed directories for security
$allowed_dirs = [
    '/var/www/html',
    '/var/www/html/uploads',
    '/var/www/html/temp',
    '/tmp/uploads'
];

// Check if the requested directory is allowed
$is_allowed = false;
foreach ($allowed_dirs as $allowed_dir) {
    if (strpos($dir, $allowed_dir) === 0) {
        $is_allowed = true;
        break;
    }
}

if ($dir && $is_allowed) {
    // VULNERABLE: Command Injection via shell_exec
    // This is intentionally vulnerable for CTF learning
    // The dir parameter is passed directly to shell_exec without sanitization
    $command = "ls " . $dir;
    $output = shell_exec($command);
} elseif ($dir && !$is_allowed) {
    $output = "Error: Access denied. You can only browse web application directories.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PaperTrail - File Manager</title>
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
        .file-manager-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .file-manager-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }
        .path-input {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .path-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-browse {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-browse:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .output-container {
            background: #1e1e1e;
            border-radius: 10px;
            padding: 1.5rem;
            color: #f8f9fa;
            font-family: 'Courier New', monospace;
            border: 1px solid #333;
        }
        .output-header {
            background: #2d2d2d;
            border-radius: 8px 8px 0 0;
            padding: 0.75rem 1rem;
            margin: -1.5rem -1.5rem 1rem -1.5rem;
            border-bottom: 1px solid #333;
        }
        .output-content {
            white-space: pre-wrap;
            word-break: break-all;
            line-height: 1.5;
        }
        .quick-paths {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
        }
        .path-btn {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            margin: 0.25rem;
            text-decoration: none;
            color: #495057;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .path-btn:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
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
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    <span class="user-badge ms-2"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
                </span>
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card file-manager-card">
                    <div class="card-header file-manager-header">
                        <h4 class="mb-0">
                            <i class="fas fa-folder-open me-2"></i>File Manager
                        </h4>
                        <p class="mb-0 opacity-90">Browse and manage system directories</p>
                    </div>
                    <div class="card-body p-4">
                        <!-- Quick Paths -->
                        <div class="quick-paths">
                            <h6 class="mb-3">
                                <i class="fas fa-bookmark me-2"></i>Quick Access
                            </h6>
                            <a href="?dir=/var/www/html" class="path-btn">
                                <i class="fas fa-globe me-1"></i>Web Root
                            </a>
                            <a href="?dir=/var/www/html/uploads" class="path-btn">
                                <i class="fas fa-upload me-1"></i>Uploads
                            </a>
                            <a href="?dir=/var/www/html/temp" class="path-btn">
                                <i class="fas fa-temp me-1"></i>Temp Files
                            </a>
                            <a href="?dir=/tmp/uploads" class="path-btn">
                                <i class="fas fa-folder me-1"></i>System Temp
                            </a>
                        </div>

                        <!-- Directory Input -->
                        <form method="GET" class="mb-4">
                            <div class="row">
                                <div class="col-md-10">
                                    <label for="dir" class="form-label fw-semibold">
                                        <i class="fas fa-folder me-2"></i>Directory Path
                                    </label>
                                    <input type="text" class="form-control path-input" id="dir" name="dir" 
                                           value="<?php echo htmlspecialchars($dir); ?>" 
                                           placeholder="Enter web directory path (e.g., /var/www/html)">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button class="btn btn-primary btn-browse w-100" type="submit">
                                        <i class="fas fa-search me-2"></i>Browse
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Command Output -->
                        <?php if ($output): ?>
                            <div class="output-container">
                                <div class="output-header">
                                    <i class="fas fa-terminal me-2"></i>
                                    <strong>Directory Listing</strong>
                                    <span class="float-end text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo date('Y-m-d H:i:s'); ?>
                                    </span>
                                </div>
                                <div class="output-content"><?php echo htmlspecialchars($output); ?></div>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Select a directory to browse</h5>
                                <p class="text-muted">Use the quick access buttons above or enter a custom path</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
