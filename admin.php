<?php
session_start();

$adminPassSecret = 'admin123';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    $inputPass = (string) $_POST['admin_password'];
    if ($inputPass !== '' && hash_equals($adminPassSecret, $inputPass)) {
        $_SESSION['is_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = 'Invalid admin password.';
}

if (isset($_GET['admin_logout'])) {
    unset($_SESSION['is_admin']);
    header('Location: index.php');
    exit;
}

$isAdmin = !empty($_SESSION['is_admin']);

$usersFile = __DIR__ . '/data/users.json';
$logsFile  = __DIR__ . '/data/login_logs.json';

$users = file_exists($usersFile) ? json_decode((string) file_get_contents($usersFile), true) : [];
$logs  = file_exists($logsFile) ? json_decode((string) file_get_contents($logsFile), true) : [];
if (!is_array($users)) $users = [];
if (!is_array($logs)) $logs = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MIND QUEST - Admin Panel</title>
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <div class="app-shell">
    <?php if (!$isAdmin): ?>
      <section class="panel" style="max-width:420px; margin:40px auto;">
        <h2>Admin Panel Access</h2>
        <p class="sub-text">Enter your admin password to view logs and users.</p>
        <?php if (!empty($loginError)): ?>
          <div class="msg-box" style="color:#b91c1c; margin-bottom:10px;"><?php echo htmlspecialchars($loginError); ?></div>
        <?php endif; ?>
        <form method="POST">
          <label for="admPass">Admin Password</label>
          <input type="password" id="admPass" name="admin_password" placeholder="Enter admin password" required />
          <button type="submit" class="btn-primary">Access Dashboard</button>
        </form>
        <p style="margin-top:12px;"><a href="index.php">Back to MIND QUEST</a></p>
      </section>
    <?php else: ?>
      <header class="topbar">
        <div class="brand-box">
          <h1>MIND QUEST — Admin Panel</h1>
          <p>Activity Logs &amp; Registered Users</p>
        </div>
        <nav class="nav-links">
          <a href="index.php" class="nav-item">Home</a>
          <a href="admin.php?admin_logout=1" class="btn-outline">Admin Logout</a>
        </nav>
      </header>

      <section class="panel" style="margin-bottom:20px;">
        <h2>Login &amp; Activity History</h2>
        <div style="overflow-x:auto;">
          <table style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
              <tr>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">Name</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">Email</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">Event</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">Time</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">IP</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($logs)): ?>
                <tr><td colspan="5" style="padding:10px;">No activity recorded yet.</td></tr>
              <?php else: ?>
                <?php foreach ($logs as $row): ?>
                  <tr>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['name'] ?? ''); ?></td>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['event'] ?? ''); ?></td>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['time'] ?? ''); ?></td>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($row['ip'] ?? ''); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <section class="panel">
        <h2>Registered Users (<?php echo count($users); ?>)</h2>
        <div style="overflow-x:auto;">
          <table style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
              <tr>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">Name</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">Email</th>
                <th style="text-align:left; padding:8px; border-bottom:1px solid #cbd5e1;">Joined</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($users)): ?>
                <tr><td colspan="3" style="padding:10px;">No registered users yet.</td></tr>
              <?php else: ?>
                <?php foreach ($users as $u): ?>
                  <tr>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($u['name'] ?? ''); ?></td>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($u['email'] ?? ''); ?></td>
                    <td style="padding:8px; border-bottom:1px solid #e2e8f0;"><?php echo htmlspecialchars($u['created_at'] ?? ''); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    <?php endif; ?>
  </div>
</body>
</html>