<?php
// admin/login.php
require_once __DIR__ . '/includes/config.php'; // config.php must create $conn and start session

// If already logged in, redirect
if (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($identifier === '' || $password === '') {
        $error = 'Please enter username (or email) and password.';
    } else {
        // Allow login by username OR email
        $stmt = $conn->prepare("SELECT id, username, password, email, full_name, role, status FROM admins WHERE username = ? OR email = ? LIMIT 1");
        if ($stmt === false) {
            $error = 'Server error. Try again later.';
        } else {
            $stmt->bind_param('ss', $identifier, $identifier);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                // Check account status
                if (isset($row['status']) && $row['status'] !== 'active') {
                    $error = 'Account is not active. Contact the system administrator.';
                } else {
                    $hash = isset($row['password']) ? $row['password'] : '';
                    if ($hash !== '' && password_verify($password, $hash)) {
                        // Successful login: set session variables
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id'] = (int)$row['id'];
                        $_SESSION['admin_username'] = $row['username'];
                        $_SESSION['admin_email'] = isset($row['email']) ? $row['email'] : '';
                        $_SESSION['admin_name'] = isset($row['full_name']) ? $row['full_name'] : '';
                        $_SESSION['admin_role'] = isset($row['role']) ? $row['role'] : 'admin';

                        // regenerate session id
                        session_regenerate_id(true);

                        // update last_login
                        $upd = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
                        if ($upd) {
                            $upd->bind_param('i', $_SESSION['admin_id']);
                            $upd->execute();
                            $upd->close();
                        }

                        header('Location: dashboard.php');
                        exit;
                    } else {
                        $error = 'Invalid username/email or password.';
                    }
                }
            } else {
                $error = 'Invalid username/email or password.';
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>We Feast - Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body { background: linear-gradient(135deg,#1a1a1a 0%,#2a2a2a 100%); min-height:100vh; display:flex; align-items:center; }
    .login-container{ max-width:420px; width:100%; padding:28px; background:#fff; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,.45); margin:0 auto; }
    .logo span{ font-size:28px; color:#ff6b35; }
    .btn-primary{ background:#ff6b35; border-color:#ff6b35; }
    .btn-primary:hover{ background:#e55a2b; border-color:#e55a2b; }
    .input-group-text{ background:#f8f9fa; }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center py-5">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="login-container">
        <div class="text-center mb-3">
          <span class="d-inline-block mb-2">⬤</span>
          <h3>We Feast Admin</h3>
          <p class="text-muted">Access your restaurant dashboard</p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="">
          <div class="mb-3">
            <label for="username" class="form-label">Username or Email</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" id="username" name="username" class="form-control" required autofocus />
            </div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
              <input type="password" id="password" name="password" class="form-control" required />
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
        </form>

        <div class="text-center mt-3">
          <p class="text-muted mb-0">Use your admin credentials</p>
          <small class="text-muted d-block mt-1">Demo only — use HTTPS and extra protections in production.</small>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
