<?php
$page_title = "Admin Users";
require_once dirname(__DIR__) . '/includes/header.php';

// Check if user is superadmin
if ($_SESSION['admin_role'] != 'superadmin') {
    header("Location: ../dashboard.php");
    exit();
}

// Get all admin users
$users = $conn->query("SELECT * FROM admins ORDER BY created_at DESC");

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Prevent deleting own account
    if ($id != $_SESSION['admin_id']) {
        $conn->query("DELETE FROM admins WHERE id = $id");
        header("Location: index.php?deleted=1");
        exit();
    } else {
        header("Location: index.php?error=cannot_delete_self");
        exit();
    }
}

// Show messages
if (isset($_GET['deleted'])) {
    echo '<div class="alert alert-success">User deleted successfully!</div>';
}

if (isset($_GET['error']) && $_GET['error'] == 'cannot_delete_self') {
    echo '<div class="alert alert-danger">You cannot delete your own account!</div>';
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Admin Users Management</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Add New User
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Admin Users</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                switch($user['role']) {
                                    case 'superadmin': echo 'danger'; break;
                                    case 'admin': echo 'primary'; break;
                                    case 'manager': echo 'info'; break;
                                }
                            ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $user['last_login'] ? date('M j, Y g:i A', strtotime($user['last_login'])) : 'Never'; ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <?php if ($user['id'] != $_SESSION['admin_id']): ?>
                                <a href="index.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>