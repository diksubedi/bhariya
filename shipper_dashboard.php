<?php
session_start();
require_once 'config.php';

// Require shipper role
requireRole('shipper');

$conn = getDBConnection();
$success = '';
$error = '';

// Handle load posting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_load'])) {
    $load_type = sanitizeInput($_POST['load_type']);
    $material = sanitizeInput($_POST['material']);
    $origin = sanitizeInput($_POST['origin']);
    $destination = sanitizeInput($_POST['destination']);
    $weight = sanitizeInput($_POST['weight']);
    $budget = sanitizeInput($_POST['budget']);
    $pickup_date = sanitizeInput($_POST['pickup_date']);
    $description = sanitizeInput($_POST['description']);
    
    $route = $origin . ' to ' . $destination;
    $shipper_id = $_SESSION['user_id'];
    
    // Validate inputs
    if (empty($load_type) || empty($material) || empty($origin) || empty($destination) || 
        empty($weight) || empty($budget) || empty($pickup_date)) {
        $error = 'All required fields must be filled';
    } elseif (!is_numeric($weight) || $weight <= 0) {
        $error = 'Invalid weight value';
    } elseif (!is_numeric($budget) || $budget <= 0) {
        $error = 'Invalid budget value';
    } else {
        $stmt = $conn->prepare("INSERT INTO loads (shipper_id, load_type, material, origin, destination, route, weight, budget, pickup_date, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssddss", $shipper_id, $load_type, $material, $origin, $destination, $route, $weight, $budget, $pickup_date, $description);
        
        if ($stmt->execute()) {
            $success = 'Load posted successfully!';
        } else {
            $error = 'Failed to post load. Please try again.';
        }
        $stmt->close();
    }
}

$shipper_id = $_SESSION['user_id'];

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_loads,
    SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_loads,
    SUM(CASE WHEN status = 'assigned' THEN 1 ELSE 0 END) as assigned_loads,
    COALESCE(SUM(budget), 0) as total_budget
    FROM loads WHERE shipper_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $shipper_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

// Get shipper's posted loads
$loads_query = "SELECT * FROM loads WHERE shipper_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($loads_query);
$stmt->bind_param("i", $shipper_id);
$stmt->execute();
$loads_result = $stmt->get_result();

// Get recent bids on shipper's loads
$bids_query = "SELECT b.*, l.route, l.material, u.full_name as driver_name, u.phone as driver_phone
               FROM bids b
               JOIN loads l ON b.load_id = l.id
               JOIN users u ON b.driver_id = u.id
               WHERE l.shipper_id = ?
               ORDER BY b.created_at DESC
               LIMIT 10";
$stmt = $conn->prepare($bids_query);
$stmt->bind_param("i", $shipper_id);
$stmt->execute();
$bids_result = $stmt->get_result();

$user_initials = strtoupper(substr($_SESSION['full_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipper Dashboard - Bhariya</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Ensuring the new logo fits nicely in the sidebar */
        .logo img {
            height: 40px;
            width: auto;
            margin-right: 10px;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <button class="mobile-menu-toggle">
        <span></span><span></span><span></span>
    </button>
    
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <img src="logo.png" alt="Bhariya Logo">
                    <span>Bhariya</span>
                </div>
            </div>
            
            <nav>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <span class="nav-icon">📊</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#post-load" class="nav-link">
                            <span class="nav-icon">📦</span>
                            <span>Post Load</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#my-loads" class="nav-link">
                            <span class="nav-icon">📋</span>
                            <span>My Loads</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#bids" class="nav-link">
                            <span class="nav-icon">💰</span>
                            <span>Received Bids</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-avatar"><?php echo htmlspecialchars($user_initials); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($_SESSION['full_name']); ?></h4>
                        <p>Shipper Account</p>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-outline btn-small" style="width: 100%; margin-top: 10px; display: block; text-align: center;">Logout</a>
            </div>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Bhariya Shipper Dashboard</h1>
                    <p>Manage your freight loads and connect with drivers</p>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div>
                        <div class="stat-label">Total Loads</div>
                        <div class="stat-value"><?php echo $stats['total_loads']; ?></div>
                    </div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-icon">🔓</div>
                    <div>
                        <div class="stat-label">Available</div>
                        <div class="stat-value"><?php echo $stats['available_loads']; ?></div>
                    </div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">✅</div>
                    <div>
                        <div class="stat-label">Assigned</div>
                        <div class="stat-value"><?php echo $stats['assigned_loads']; ?></div>
                    </div>
                </div>
            </div>
            
            <div class="card" id="post-load">
                <div class="card-header">
                    <h2 class="card-title">Post a New Load to Bhariya</h2>
                </div>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="load_type" class="form-label required">Load Type</label>
                            <select id="load_type" name="load_type" class="form-select" required>
                                <option value="">Select type</option>
                                <option value="Full Truck Load (FTL)">Full Truck Load (FTL)</option>
                                <option value="Partial Truck Load (PTL)">Partial Truck Load (PTL)</option>
                                <option value="Container">Container</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="material" class="form-label required">Material/Cargo</label>
                            <input type="text" id="material" name="material" class="form-input" placeholder="e.g., Rice, Cement" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="origin" class="form-label required">Origin City</label>
                            <input type="text" name="origin" class="form-input" placeholder="Origin" required>
                        </div>
                        <div class="form-group">
                            <label for="destination" class="form-label required">Destination City</label>
                            <input type="text" name="destination" class="form-input" placeholder="Destination" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="weight" class="form-label required">Weight (kg)</label>
                            <input type="number" id="weight" name="weight" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="budget" class="form-label required">Budget (NPR)</label>
                            <input type="number" id="budget" name="budget" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="pickup_date" class="form-label required">Pickup Date</label>
                            <input type="date" id="pickup_date" name="pickup_date" class="form-input" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <button type="submit" name="post_load" class="btn btn-primary">📦 Post Load</button>
                </form>
            </div>

            <div class="card" id="my-loads">
                <div class="card-header"><h2 class="card-title">My Posted Loads</h2></div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Material</th>
                                <th>Weight</th>
                                <th>Budget</th>
                                <th>Status</th>
                                <th>Pickup Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($loads_result->num_rows > 0): ?>
                                <?php while ($load = $loads_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($load['route']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($load['material']); ?></td>
                                        <td><?php echo number_format($load['weight'], 1); ?> kg</td>
                                        <td>NPR <?php echo number_format($load['budget']); ?></td>
                                        <td><span class="badge badge-<?php echo $load['status']; ?>"><?php echo ucfirst($load['status']); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($load['pickup_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">No loads posted yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="validation.js"></script>
</body>
</html>
<?php closeDBConnection($conn); ?>