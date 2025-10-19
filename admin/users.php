<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Admin.php';

// Redirect if user is not logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../login.php');
    exit();
}

$admin = new Admin();
$users = $admin->getAllUsers();

// Handle user activation/deactivation
if (isset($_GET['toggle_status']) && is_numeric($_GET['toggle_status'])) {
    $user_id = intval($_GET['toggle_status']);
    $new_status = isset($_GET['status']) ? $_GET['status'] : '';
    
    if ($new_status === 'activate' || $new_status === 'deactivate') {
        if ($admin->toggleUserStatus($user_id, $new_status === 'activate')) {
            $success_message = 'User ' . ($new_status === 'activate' ? 'activated' : 'deactivated') . ' successfully!';
            $users = $admin->getAllUsers(); // Refresh the list
        } else {
            $error_message = 'Failed to update user status. Cannot modify admin user.';
        }
    }
}

$success_message = isset($success_message) ? $success_message : '';
$error_message = isset($error_message) ? $error_message : '';

$page_title = 'Manage Users';
include 'includes/header.php';
?>
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2><i class="fas fa-users me-2"></i>Manage Users</h2>
                    <div>
                        <span class="badge bg-primary fs-6">Total Users: <?php echo count($users); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Users Table -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Users</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Avatar</th>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Member Since</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No users found.</p>
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <div class="user-avatar">
                                                <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h6>
                                                <small class="text-muted">ID: <?php echo $user['id']; ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($user['username']); ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <small><?php echo date('M j, Y', strtotime($user['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <?php if ($user['id'] == 1): ?>
                                                <span class="badge bg-danger">Admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">User</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($user['id'] == 1): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <?php if ($user['is_active']): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Inactive</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <?php if ($user['id'] != 1): ?>
                                                    <?php if ($user['is_active']): ?>
                                                        <a href="?toggle_status=<?php echo $user['id']; ?>&status=deactivate" 
                                                           class="btn btn-sm btn-warning" 
                                                           title="Deactivate User"
                                                           onclick="return confirm('Are you sure you want to deactivate this user?')">
                                                            <i class="fas fa-user-slash"></i> Deactivate
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="?toggle_status=<?php echo $user['id']; ?>&status=activate" 
                                                           class="btn btn-sm btn-success" 
                                                           title="Activate User"
                                                           onclick="return confirm('Are you sure you want to activate this user?')">
                                                            <i class="fas fa-user-check"></i> Activate
                                                        </a>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted small">Protected</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Cards View -->
        <div class="row mt-4">
            <div class="col-lg-12">
                <h5><i class="fas fa-th me-2"></i>User Cards View</h5>
            </div>
            <?php foreach ($users as $user): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card user-card h-100">
                    <div class="card-body text-center">
                        <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 1.5rem;">
                            <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                        </div>
                        <h6 class="card-title"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h6>
                        <p class="card-text">
                            <small class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></small><br>
                            <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <?php if ($user['id'] == 1): ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-success">User</span>
                            <?php endif; ?>
                            <small class="text-muted">ID: <?php echo $user['id']; ?></small>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            Joined <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                        </small>
                    </div>
                    <div class="card-footer bg-transparent">
                        <?php if ($user['id'] != 1): ?>
                            <?php if ($user['is_active']): ?>
                                <a href="?toggle_status=<?php echo $user['id']; ?>&status=deactivate" 
                                   class="btn btn-sm btn-warning w-100"
                                   onclick="return confirm('Are you sure you want to deactivate this user?')">
                                    <i class="fas fa-user-slash me-1"></i>Deactivate User
                                </a>
                            <?php else: ?>
                                <a href="?toggle_status=<?php echo $user['id']; ?>&status=activate" 
                                   class="btn btn-sm btn-success w-100"
                                   onclick="return confirm('Are you sure you want to activate this user?')">
                                    <i class="fas fa-user-check me-1"></i>Activate User
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted small">Admin Account - Protected</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>
