<?php
session_start();
require_once 'config.php';

// Require driver role
requireRole('driver');

$conn = getDBConnection();
$success = '';
$error = '';

// Handle bid placement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_bid'])) {
    $load_id = (int)$_POST['load_id'];
    $bid_amount = sanitizeInput($_POST['bid_amount']);
    $delivery_time = sanitizeInput($_POST['delivery_time']);
    $message = sanitizeInput($_POST['message']);
    $driver_id = $_SESSION['user_id'];
    
    // Validate inputs
    if (empty($bid_amount) || empty($delivery_time)) {
        $error = 'Bid amount and delivery time are required';
    } elseif (!is_numeric($bid_amount) || $bid_amount <= 0) {
        $error = 'Invalid bid amount';
    } elseif (!is_numeric($delivery_time) || $delivery_time <= 0) {
        $error = 'Invalid delivery time';
    } else {
        // Check if bid already exists
        $check_stmt = $conn->prepare("SELECT id FROM bids WHERE load_id = ? AND driver_id = ?");
        $check_stmt->bind_param("ii", $load_id, $driver_id);
        $check_stmt->execute();
        $existing_bid = $check_stmt->get_result();
        
        if ($existing_bid->num_rows > 0) {
            $error = 'You have already placed a bid on this load';
        } else {
            $stmt = $conn->prepare("INSERT INTO bids (load_id, driver_id, bid_amount, estimated_delivery_time, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iidis", $load_id, $driver_id, $bid_amount, $delivery_time, $message);
            
            if ($stmt->execute()) {
                $success = 'Bid placed successfully!';
            } else {
                $error = 'Failed to place bid. Please try again.';
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}

// Get available loads
$loads_query = "SELECT l.*, u.full_name as shipper_name, u.phone as shipper_phone 
                FROM loads l
                JOIN users u ON l.shipper_id = u.id
                WHERE l.status = 'available'
                ORDER BY l.created_at DESC";
$loads_result = $conn->query($loads_query);

// Get driver's bids
$driver_id = $_SESSION['user_id'];
$bids_query = "SELECT b.*, l.route, l.material, l.weight, l.budget, u.full_name as shipper_name 
               FROM bids b
               JOIN loads l ON b.load_id = l.id
               JOIN users u ON l.shipper_id = u.id
               WHERE b.driver_id = ?
               ORDER BY b.created_at DESC";
$stmt = $conn->prepare($bids_query);
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$bids_result = $stmt->get_result();

// Get statistics
$stats_query = "SELECT 
    COUNT(*) as total_bids,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_bids,
    SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) as accepted_bids,
    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_bids
    FROM bids WHERE driver_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

$user_initials = strtoupper(substr($_SESSION['full_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Dashboard - Bhariya</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* BRANDING UPDATE: Logo Styling */
        .logo img {
            height: 40px;
            width: auto;
            margin-right: 10px;
            object-fit: contain;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 1rem;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--bg-main);
        }
        
        .modal-header h3 {
            font-family: var(--font-main);
            color: var(--text-primary);
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-secondary);
        }
        
        .close-modal:hover {
            color: var(--accent-red);
        }
        
        .load-details {
            background: var(--bg-main);
            padding: 1rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
        }
        
        .load-details p {
            margin: 0.5rem 0;
            color: var(--text-secondary);
        }
        
        .load-details strong {
            color: var(--text-primary);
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
                        <a href="driver_dashboard.php" class="nav-link active">
                            <span class="nav-icon">📊</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#available-loads" class="nav-link">
                            <span class="nav-icon">🔍</span>
                            <span>Available Loads</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#my-bids" class="nav-link">
                            <span class="nav-icon">💰</span>
                            <span>My Bids</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-avatar"><?php echo htmlspecialchars($user_initials); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($_SESSION['full_name']); ?></h4>
                        <p>Driver Account</p>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-outline btn-small" style="width: 100%; margin-top: 10px; display: block; text-align: center;">Logout</a>
            </div>
        </aside>
        
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Bhariya Driver Dashboard</h1>
                    <p>Find loads and manage your bids</p>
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
                    <div class="stat-icon">💰</div>
                    <div>
                        <div class="stat-label">Total Bids</div>
                        <div class="stat-value"><?php echo $stats['total_bids']; ?></div>
                    </div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-icon">⏳</div>
                    <div>
                        <div class="stat-label">Pending Bids</div>
                        <div class="stat-value"><?php echo $stats['pending_bids']; ?></div>
                    </div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">✅</div>
                    <div>
                        <div class="stat-label">Accepted Bids</div>
                        <div class="stat-value"><?php echo $stats['accepted_bids']; ?></div>
                    </div>
                </div>
            </div>
            
            <div class="card" id="available-loads">
                <div class="card-header">
                    <h2 class="card-title">Available Loads on Bhariya</h2>
                    <span class="badge badge-available"><?php echo $loads_result->num_rows; ?> Loads Available</span>
                </div>
                
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Material</th>
                                <th>Weight</th>
                                <th>Budget</th>
                                <th>Pickup Date</th>
                                <th>Shipper</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($loads_result->num_rows > 0): ?>
                                <?php while ($load = $loads_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($load['route']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($load['material']); ?></td>
                                        <td><?php echo number_format($load['weight'], 2); ?> kg</td>
                                        <td>NPR <?php echo number_format($load['budget']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($load['pickup_date'])); ?></td>
                                        <td><?php echo htmlspecialchars($load['shipper_name']); ?></td>
                                        <td>
                                            <button class="btn btn-success btn-small" 
                                                    onclick="openBidModal(<?php echo $load['id']; ?>, '<?php echo htmlspecialchars($load['route'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($load['material'], ENT_QUOTES); ?>', <?php echo $load['weight']; ?>, <?php echo $load['budget']; ?>)">
                                                Place Bid
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">🔍</div>
                                            <h3>No loads available</h3>
                                            <p>Check back later for new load postings</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card" id="my-bids">
                <div class="card-header">
                    <h2 class="card-title">My Bids</h2>
                </div>
                
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Material</th>
                                <th>Weight</th>
                                <th>Shipper Budget</th>
                                <th>My Bid</th>
                                <th>Delivery Time</th>
                                <th>Status</th>
                                <th>Bid Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($bids_result->num_rows > 0): ?>
                                <?php while ($bid = $bids_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($bid['route']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($bid['material']); ?></td>
                                        <td><?php echo number_format($bid['weight'], 2); ?> kg</td>
                                        <td>NPR <?php echo number_format($bid['budget']); ?></td>
                                        <td><strong>NPR <?php echo number_format($bid['bid_amount']); ?></strong></td>
                                        <td><?php echo $bid['estimated_delivery_time']; ?> hours</td>
                                        <td>
                                            <span class="badge badge-<?php echo $bid['status']; ?>">
                                                <?php echo ucfirst($bid['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($bid['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">💰</div>
                                            <h3>No bids placed yet</h3>
                                            <p>Browse available loads above and place your first bid</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <div id="bidModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Place Your Bid</h3>
                <button class="close-modal" onclick="closeBidModal()">&times;</button>
            </div>
            
            <div class="load-details" id="loadDetails">
                </div>
            
            <form method="POST" action="" onsubmit="return validatePlaceBidForm()">
                <input type="hidden" id="modal_load_id" name="load_id">
                
                <div class="form-group">
                    <label for="bid_amount" class="form-label required">Your Bid Amount (NPR)</label>
                    <input type="number" id="bid_amount" name="bid_amount" class="form-input" 
                           placeholder="Enter your bid amount" required>
                    <small style="color: var(--text-secondary);">Suggested: Competitive with shipper's budget</small>
                </div>
                
                <div class="form-group">
                    <label for="delivery_time" class="form-label required">Estimated Delivery Time (Hours)</label>
                    <input type="number" id="delivery_time" name="delivery_time" class="form-input" 
                           placeholder="Enter estimated hours" required>
                </div>
                
                <div class="form-group">
                    <label for="message" class="form-label">Message to Shipper (Optional)</label>
                    <textarea id="message" name="message" class="form-textarea" 
                              placeholder="Any additional information or special offers..."></textarea>
                </div>
                
                <div class="flex gap-1">
                    <button type="button" class="btn btn-outline" onclick="closeBidModal()" style="flex: 1;">
                        Cancel
                    </button>
                    <button type="submit" name="place_bid" class="btn btn-success" style="flex: 1;">
                        💰 Submit Bid
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="validation.js"></script>
    <script>
        function openBidModal(loadId, route, material, weight, budget) {
            const modal = document.getElementById('bidModal');
            const loadDetails = document.getElementById('loadDetails');
            const loadIdInput = document.getElementById('modal_load_id');
            
            loadIdInput.value = loadId;
            
            loadDetails.innerHTML = `
                <p><strong>Route:</strong> ${route}</p>
                <p><strong>Material:</strong> ${material}</p>
                <p><strong>Weight:</strong> ${weight.toFixed(2)} kg</p>
                <p><strong>Shipper's Budget:</strong> NPR ${budget.toLocaleString('en-NP')}</p>
            `;
            
            modal.classList.add('active');
        }
        
        function closeBidModal() {
            const modal = document.getElementById('bidModal');
            modal.classList.remove('active');
            
            // Clear form
            document.getElementById('bid_amount').value = '';
            document.getElementById('delivery_time').value = '';
            document.getElementById('message').value = '';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('bidModal');
            if (event.target === modal) {
                closeBidModal();
            }
        }
    </script>
</body>
</html>
<?php closeDBConnection($conn); ?>