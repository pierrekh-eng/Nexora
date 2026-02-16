<?php
/**
 * NEXORA Property Management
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

// Handle property actions
$message = '';
$error = '';

// Handle add/edit property
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid request. Please try again.';
    } else {
        $action = sanitizeInput($_POST['action']);
        
        if ($action === 'add' || $action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $type = sanitizeInput($_POST['type']);
            $title = sanitizeInput($_POST['title']);
            $description = sanitizeInput($_POST['description']);
            $price = sanitizeInput($_POST['price']);
            
            // Validate data
            $validationErrors = validatePropertyData($type, $title, $description, $price);
            
            if (!empty($validationErrors)) {
                $error = implode(', ', $validationErrors);
            } else {
                // Handle file uploads
                $imagePaths = [];
                $videoPaths = [];
                
                // Handle existing files if editing
                if ($action === 'edit' && $id > 0) {
                    $existingProperty = getProperty($id);
                    if ($existingProperty) {
                        $imagePaths = $existingProperty['image_paths'];
                        $videoPaths = $existingProperty['video_paths'];
                    }
                }
                
                // Handle new image uploads
                if (!empty($_FILES['images']['name'][0])) {
                    foreach ($_FILES['images']['name'] as $key => $name) {
                        if (!empty($name)) {
                            $file = [
                                'name' => $name,
                                'type' => $_FILES['images']['type'][$key],
                                'tmp_name' => $_FILES['images']['tmp_name'][$key],
                                'error' => $_FILES['images']['error'][$key],
                                'size' => $_FILES['images']['size'][$key]
                            ];
                            
                            $uploadResult = handleFileUpload($file, 'image');
                            if ($uploadResult['success']) {
                                $imagePaths[] = $uploadResult['path'];
                            } else {
                                $error = $uploadResult['message'];
                                break;
                            }
                        }
                    }
                }
                
                // Handle new video uploads
                if (!empty($_FILES['videos']['name'][0])) {
                    foreach ($_FILES['videos']['name'] as $key => $name) {
                        if (!empty($name)) {
                            $file = [
                                'name' => $name,
                                'type' => $_FILES['videos']['type'][$key],
                                'tmp_name' => $_FILES['videos']['tmp_name'][$key],
                                'error' => $_FILES['videos']['error'][$key],
                                'size' => $_FILES['videos']['size'][$key]
                            ];
                            
                            $uploadResult = handleFileUpload($file, 'video');
                            if ($uploadResult['success']) {
                                $videoPaths[] = $uploadResult['path'];
                            } else {
                                $error = $uploadResult['message'];
                                break;
                            }
                        }
                    }
                }
                
                // Save property
                if (empty($error)) {
                    if ($action === 'add') {
                        $result = addProperty($type, $title, $description, $price, $imagePaths, $videoPaths);
                    } else {
                        $result = updateProperty($id, $type, $title, $description, $price, $imagePaths, $videoPaths);
                    }
                    
                    if ($result['success']) {
                        $message = $action === 'add' ? 'Property added successfully!' : 'Property updated successfully!';
                    } else {
                        $error = $result['message'];
                    }
                }
            }
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            $result = deleteProperty($id);
            
            if ($result['success']) {
                $message = 'Property deleted successfully!';
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Get property for editing
$editingProperty = null;
if (isset($_GET['edit'])) {
    $editingProperty = getProperty((int)$_GET['edit']);
}

// Get all properties
$properties = getProperties();

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties - NEXORA Admin</title>
    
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
        
        .navbar-admin {
            background: linear-gradient(135deg, #D1001F, #9B00FF);
        }
        
        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
        }
        
        .page-header {
            background: linear-gradient(135deg, #2E2E2E, #1a1a1a);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 2.5rem;
            margin: 0;
            text-shadow: 0 0 10px rgba(209, 0, 31, 0.5);
        }
        
        .property-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .property-type-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .type-sale {
            background: linear-gradient(45deg, #D1001F, #FF6B6B);
            color: white;
        }
        
        .type-rent {
            background: linear-gradient(45deg, #00FFFF, #4DD0E1);
            color: white;
        }
        
        .type-decoration {
            background: linear-gradient(45deg, #9B00FF, #BA68C8);
            color: white;
        }
        
        .property-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .property-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #D1001F;
            margin-bottom: 0.5rem;
        }
        
        .form-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .file-upload-area {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-upload-area:hover {
            border-color: #D1001F;
            background: rgba(209, 0, 31, 0.05);
        }
        
        .file-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .file-preview-item {
            position: relative;
            width: 100px;
            height: 100px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .file-preview-item img,
        .file-preview-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .file-preview-item .remove-file {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(209, 0, 31, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
        }
        
        .btn-primary-custom {
            background: linear-gradient(45deg, #D1001F, #9B00FF);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(209, 0, 31, 0.3);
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
                        <li><a class="dropdown-item" href="dashboard.php">
                            <i class="fas fa-chart-line me-2"></i>Dashboard
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="page-title">
                <i class="fas fa-building me-3"></i>Manage Properties
            </h1>
            <p class="mb-0">Add, edit, and delete properties</p>
        </div>
    </div>

    <div class="container">
        <!-- Success/Error Messages -->
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Property Form -->
        <div class="form-section">
            <h4 class="mb-4">
                <i class="fas fa-plus-circle me-2"></i>
                <?php echo $editingProperty ? 'Edit Property' : 'Add New Property'; ?>
            </h4>
            
            <form method="POST" enctype="multipart/form-data" id="propertyForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="action" value="<?php echo $editingProperty ? 'edit' : 'add'; ?>">
                <?php if ($editingProperty): ?>
                    <input type="hidden" name="id" value="<?php echo $editingProperty['id']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="type" class="form-label">Property Type *</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="">Select Type</option>
                            <?php foreach (PROPERTY_TYPES as $type): ?>
                                <option value="<?php echo $type; ?>" <?php echo $editingProperty && $editingProperty['type'] === $type ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($type); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price *</label>
                        <input type="text" class="form-control" id="price" name="price" 
                               value="<?php echo $editingProperty ? htmlspecialchars($editingProperty['price']) : ''; ?>" 
                               placeholder="e.g., $500,000 or $2,500/month" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="title" class="form-label">Title *</label>
                    <input type="text" class="form-control" id="title" name="title" 
                           value="<?php echo $editingProperty ? htmlspecialchars($editingProperty['title']) : ''; ?>" 
                           placeholder="Enter property title" required>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description *</label>
                    <textarea class="form-control" id="description" name="description" rows="4" 
                              placeholder="Enter property description" required><?php echo $editingProperty ? htmlspecialchars($editingProperty['description']) : ''; ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Images</label>
                    <div class="file-upload-area" onclick="document.getElementById('images').click()">
                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                        <p class="mb-0">Click to upload images or drag and drop</p>
                        <small class="text-muted">PNG, JPG, GIF up to 10MB each</small>
                    </div>
                    <input type="file" class="form-control d-none" id="images" name="images[]" multiple accept="image/*">
                    
                    <?php if ($editingProperty && !empty($editingProperty['image_paths'])): ?>
                        <div class="file-preview">
                            <?php foreach ($editingProperty['image_paths'] as $index => $image): ?>
                                <div class="file-preview-item">
                                    <img src="<?php echo htmlspecialchars($image); ?>" alt="Property image">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Videos (Optional)</label>
                    <div class="file-upload-area" onclick="document.getElementById('videos').click()">
                        <i class="fas fa-video fa-3x text-muted mb-2"></i>
                        <p class="mb-0">Click to upload videos or drag and drop</p>
                        <small class="text-muted">MP4, AVI, MOV up to 10MB each</small>
                    </div>
                    <input type="file" class="form-control d-none" id="videos" name="videos[]" multiple accept="video/*">
                    
                    <?php if ($editingProperty && !empty($editingProperty['video_paths'])): ?>
                        <div class="file-preview">
                            <?php foreach ($editingProperty['video_paths'] as $video): ?>
                                <div class="file-preview-item">
                                    <video controls>
                                        <source src="<?php echo htmlspecialchars($video); ?>" type="video/mp4">
                                    </video>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-save me-2"></i>
                        <?php echo $editingProperty ? 'Update Property' : 'Add Property'; ?>
                    </button>
                    <?php if ($editingProperty): ?>
                        <a href="manage_properties.php" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Properties List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>
                    All Properties (<?php echo count($properties); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($properties)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-building fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No properties found. Add your first property above.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($properties as $property): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="property-card">
                                    <?php if (!empty($property['image_paths'])): ?>
                                        <img src="<?php echo htmlspecialchars($property['image_paths'][0]); ?>" 
                                             alt="<?php echo htmlspecialchars($property['title']); ?>" 
                                             class="property-image">
                                    <?php else: ?>
                                        <div class="property-image d-flex align-items-center justify-content-center bg-light">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="property-type-badge type-<?php echo $property['type']; ?> mb-2">
                                        <?php echo ucfirst($property['type']); ?>
                                    </div>
                                    
                                    <h5 class="mb-2"><?php echo htmlspecialchars($property['title']); ?></h5>
                                    
                                    <div class="property-price mb-2"><?php echo htmlspecialchars($property['price']); ?></div>
                                    
                                    <p class="text-muted mb-3">
                                        <?php echo htmlspecialchars(substr($property['description'], 0, 100)); ?>...
                                    </p>
                                    
                                    <div class="d-flex gap-2">
                                        <a href="?edit=<?php echo $property['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </a>
                                        
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this property?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $property['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-images me-1"></i><?php echo count($property['image_paths']); ?> images
                                            <?php if (!empty($property['video_paths'])): ?>
                                                | <i class="fas fa-video me-1"></i><?php echo count($property['video_paths']); ?> videos
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // File upload preview
        document.getElementById('images').addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            const preview = document.querySelector('.file-preview');
            
            if (!preview) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'file-preview';
                e.target.parentElement.appendChild(previewDiv);
            }
            
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewItem = document.createElement('div');
                        previewItem.className = 'file-preview-item';
                        previewItem.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                        document.querySelector('.file-preview').appendChild(previewItem);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
        
        document.getElementById('videos').addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            const preview = this.parentElement.querySelector('.file-preview');
            
            if (!preview) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'file-preview';
                this.parentElement.appendChild(previewDiv);
            }
            
            files.forEach(file => {
                if (file.type.startsWith('video/')) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'file-preview-item';
                    previewItem.innerHTML = `
                        <video controls>
                            <source src="${URL.createObjectURL(file)}" type="${file.type}">
                        </video>
                    `;
                    document.querySelector('.file-preview').appendChild(previewItem);
                }
            });
        });
    </script>
</body>
</html>
