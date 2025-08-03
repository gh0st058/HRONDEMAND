<?php
require '../includes/header.php';
require '../includes/db.php';

// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../' . $_SESSION['lang'] . '/login.php');
    exit();
}

// Get all service requests
$stmt = $pdo->query("SELECT sr.*, u.name as user_name FROM service_requests sr LEFT JOIN users u ON sr.user_id = u.id ORDER BY sr.created_at DESC");
$requests = $stmt->fetchAll();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE service_requests SET status = ? WHERE id = ?");
    $stmt->execute([$status, $request_id]);
    
    header('Location: requests.php');
    exit();
}
?>

<div class="container my-5">
    <h1 class="mb-4">Service Requests</h1>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Service Type</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                        <tr>
                            <td><?php echo $request['id']; ?></td>
                            <td><?php echo $request['user_name'] ?? 'N/A'; ?></td>
                            <td><?php echo ucfirst(str_replace('_', ' ', $request['service_type'])); ?></td>
                            <td><?php echo strlen($request['description']) > 50 ? substr($request['description'], 0, 50) . '...' : $request['description']; ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $request['status'] == 'completed' ? 'success' : 
                                         ($request['status'] == 'in_progress' ? 'warning' : 'secondary'); 
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $request['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($request['created_at'])); ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                    <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $request['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="in_progress" <?php echo $request['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="completed" <?php echo $request['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                                <a href="#" class="btn btn-sm btn-outline-primary ms-1">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require '../includes/footer.php';
?>