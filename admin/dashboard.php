<?php

/**
 * NEXORA Admin Dashboard
 */

require_once '../config.php';
require_once '../functions.php';

// Require authentication
requireAuth();

// Check if session is expired
if (isSessionExpired()) {
    logoutAdmin();
    redirect('login.php');
}

// Handle registration status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $registrationId = (int)$_POST['registration_id'];
    $newStatus = sanitizeInput($_POST['status']);

    if (in_array($newStatus, REGISTRATION_STATUS)) {
        $result = updateRegistrationStatus($registrationId, $newStatus);
        if ($result['success']) {
            $_SESSION['success'] = 'Status updated successfully';
        } else {
            $_SESSION['error'] = $result['message'];
        }
    }

    redirect('dashboard.php');
}

// Handle registration deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_registration') {
    $registrationId = (int)$_POST['registration_id'];

    $result = deleteRegistration($registrationId);
    if ($result['success']) {
        $_SESSION['success'] = 'Registration deleted successfully';
    } else {
        $_SESSION['error'] = $result['message'];
    }

    redirect('dashboard.php');
}

// Get dashboard statistics
$stats = getDashboardStats();

// Get all registrations with optional filtering
$status = sanitizeInput($_GET['status'] ?? '');
$propertyId = sanitizeInput($_GET['property_id'] ?? '');
$registrations = getRegistrations($status ?: null, $propertyId ?: null);

// Get all properties for filter dropdown
$properties = getProperties();

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NEXORA</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@800&family=Open+Sans:wght@600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Open Sans', sans-serif;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #2E2E2E, #1a1a1a);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }

        .dashboard-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 2.5rem;
            margin: 0;
            text-shadow: 0 0 10px rgba(209, 0, 31, 0.5);
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid #D1001F;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(209, 0, 31, 0.2);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #D1001F;
            margin: 0;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .registration-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .registration-card:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-contacted {
            background: #cce5ff;
            color: #004085;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
            border-radius: 5px;
        }

        .navbar-admin {
            background: linear-gradient(135deg, #D1001F, #9B00FF);
        }

        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
        }

        .filter-section {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .property-badge {
            background: linear-gradient(45deg, #00FFFF, #4DD0E1);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 5px;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-home me-2"></i>NEXORA Admin
            </a>

            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="manage_properties.php">
                                <i class="fas fa-building me-2"></i>Manage Properties
                            </a></li>
                        <li><a class="dropdown-item" href="change_password.php">
                                <i class="fas fa-key me-2"></i>Change Password
                            </a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <h1 class="dashboard-title">
                <i class="fas fa-chart-line me-3"></i>Dashboard
            </h1>
            <p class="mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
        </div>
    </div>

    <div class="container">
        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($_SESSION['success']);
                unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($_SESSION['error']);
                unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $stats['total_registrations']; ?></h3>
                    <p class="stat-label">Total Registrations</p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $stats['registrations_by_status']['pending'] ?? 0; ?></h3>
                    <p class="stat-label">Pending</p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $stats['registrations_by_status']['contacted'] ?? 0; ?></h3>
                    <p class="stat-label">Contacted</p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $stats['registrations_by_status']['completed'] ?? 0; ?></h3>
                    <p class="stat-label">Completed</p>
                </div>
            </div>
        </div>

        <!-- Properties Statistics -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $stats['properties_by_type']['sale'] ?? 0; ?></h3>
                    <p class="stat-label">Properties for Sale</p>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $stats['properties_by_type']['rent'] ?? 0; ?></h3>
                    <p class="stat-label">Rental Properties</p>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <h3 class="stat-number"><?php echo $stats['properties_by_type']['decoration'] ?? 0; ?></h3>
                    <p class="stat-label">Decoration Items</p>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-section">
            <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Filter Registrations</h5>
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <?php foreach (REGISTRATION_STATUS as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $status === $s ? 'selected' : ''; ?>>
                                <?php echo ucfirst($s); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="property_id" class="form-label">Property</label>
                    <select class="form-select" id="property_id" name="property_id">
                        <option value="">All Properties</option>
                        <?php foreach ($properties as $property): ?>
                            <option value="<?php echo $property['id']; ?>" <?php echo $propertyId == $property['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($property['title']); ?> (<?php echo ucfirst($property['type']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Registrations List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    Registrations (<?php echo count($registrations); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($registrations)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No registrations found.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($registrations as $registration): ?>
                        <div class="registration-card">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($registration['fullname']); ?></h6>
                                    <p class="mb-1 text-muted">
                                        <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($registration['email']); ?>
                                    </p>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-phone me-2"></i><?php echo htmlspecialchars($registration['phone']); ?>
                                    </p>
                                </div>

                                <div class="col-md-3">
                                    <?php if ($registration['property_title']): ?>
                                        <p class="mb-1">
                                            <span class="property-badge">
                                                <?php echo ucfirst($registration['property_type']); ?>
                                            </span>
                                        </p>
                                        <p class="mb-0 fw-bold"><?php echo htmlspecialchars($registration['property_title']); ?></p>
                                    <?php else: ?>
                                        <p class="mb-0 text-muted">General Inquiry</p>
                                    <?php endif; ?>

                                    <?php if ($registration['message']): ?>
                                        <small class="text-muted d-block mt-2">
                                            "<?php echo htmlspecialchars(substr($registration['message'], 0, 100)); ?>..."
                                        </small>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-2">
                                    <span class="status-badge status-<?php echo $registration['status']; ?>">
                                        <?php echo ucfirst($registration['status']); ?>
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <?php echo date('M j, Y', strtotime($registration['created_at'])); ?>
                                    </small>
                                </div>

                                <div class="col-md-3 text-end">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="fas fa-edit me-1"></i>Status
                                        </button>
                                        <ul class="dropdown-menu">
                                            <?php foreach (REGISTRATION_STATUS as $s): ?>
                                                <?php if ($s !== $registration['status']): ?>
                                                    <li>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="registration_id" value="<?php echo $registration['id']; ?>">
                                                            <input type="hidden" name="status" value="<?php echo $s; ?>">
                                                            <button type="submit" class="dropdown-item">
                                                                Mark as <?php echo ucfirst($s); ?>
                                                            </button>
                                                        </form>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>

                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this registration?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                        <input type="hidden" name="action" value="delete_registration">
                                        <input type="hidden" name="registration_id" value="<?php echo $registration['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>