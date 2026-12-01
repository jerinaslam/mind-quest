<?php
session_start();
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/mailer.php';

$dataDir   = __DIR__ . '/../data';
$usersFile = $dataDir . '/users.json';
$logsFile  = $dataDir . '/login_logs.json';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0777, true);
}

if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT), LOCK_EX);
}

if (!file_exists($logsFile)) {
    file_put_contents($logsFile, json_encode([], JSON_PRETTY_PRINT), LOCK_EX);
}

$users = json_decode((string) file_get_contents($usersFile), true);
if (!is_array($users)) {
    $users = [];
}

function saveActivityLog(string $logsFile, string $name, string $email, string $event): void
{
    $logs = json_decode((string) @file_get_contents($logsFile), true);
    if (!is_array($logs)) {
        $logs = [];
    }

    array_unshift($logs, [
        'name'  => $name,
        'email' => $email,
        'event' => $event,
        'time'  => date('Y-m-d h:i:s A'),
        'ip'    => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
    ]);

    file_put_contents($logsFile, json_encode($logs, JSON_PRETTY_PRINT), LOCK_EX);
}

$action = trim((string) ($_POST['action'] ?? $_GET['action'] ?? ''));

// SIGN UP
if ($action === 'signup') {
    $name     = trim((string) ($_POST['name'] ?? ''));
    $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        echo json_encode(['status' => false, 'message' => 'All fields are required.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => false, 'message' => 'Please enter a valid email address.']);
        exit;
    }

    foreach ($users as $existingUser) {
        if (strtolower((string) ($existingUser['email'] ?? '')) === $email) {
            echo json_encode(['status' => false, 'message' => 'An account with this email already exists.']);
            exit;
        }
    }

    $newUser = [
        'id'         => uniqid('usr_', true),
        'name'       => $name,
        'email'      => $email,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d h:i:s A')
    ];

    $users[] = $newUser;
    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX);

    $_SESSION['user'] = [
        'id'    => $newUser['id'],
        'name'  => $newUser['name'],
        'email' => $newUser['email']
    ];

    saveActivityLog($logsFile, $name, $email, 'Sign Up');

    $subject = 'Welcome to MIND QUEST!';
    $body    = "Hi {$name},\r\n\r\n"
             . "Welcome to MIND QUEST! Your account has been successfully created.\r\n\r\n"
             . "Regards,\r\nMIND QUEST Team";
    sendNotificationEmail($email, $name, $subject, $body);

    echo json_encode([
        'status'  => true,
        'message' => 'Account created! Confirmation email sent.',
        'user'    => $_SESSION['user']
    ]);
    exit;
}

// LOG IN
if ($action === 'login') {
    $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        echo json_encode(['status' => false, 'message' => 'Email and password are required.']);
        exit;
    }

    foreach ($users as $user) {
        $userEmail = strtolower((string) ($user['email'] ?? ''));
        $storedPwd = (string) ($user['password'] ?? '');

        if ($userEmail === $email && password_verify($password, $storedPwd)) {
            $userName = $user['name'] ?? 'User';

            $_SESSION['user'] = [
                'id'    => $user['id'] ?? '',
                'name'  => $userName,
                'email' => $user['email']
            ];

            saveActivityLog($logsFile, $userName, $user['email'], 'Log In');

            $time    = date('Y-m-d h:i A');
            $subject = 'Login Confirmation - MIND QUEST';
            $body    = "Hi {$userName},\r\n\r\n"
                     . "You have successfully logged in to your MIND QUEST account on {$time}.\r\n\r\n"
                     . "Regards,\r\nMIND QUEST Team";
            sendNotificationEmail($user['email'], $userName, $subject, $body);

            echo json_encode([
                'status'  => true,
                'message' => 'Login successful! Confirmation email sent.',
                'user'    => $_SESSION['user']
            ]);
            exit;
        }
    }

    echo json_encode(['status' => false, 'message' => 'Invalid email or password.']);
    exit;
}

// ADMIN LOG IN
if ($action === 'admin_login') {
    $adminPassInput  = (string) ($_POST['admin_password'] ?? '');
    $adminPassSecret = 'admin123';

    if ($adminPassInput !== '' && hash_equals($adminPassSecret, $adminPassInput)) {
        $_SESSION['is_admin'] = true;
        echo json_encode([
            'status'   => true,
            'message'  => 'Admin login successful.',
            'redirect' => 'admin.php'
        ]);
        exit;
    }

    echo json_encode(['status' => false, 'message' => 'Invalid admin password.']);
    exit;
}

// LOG OUT
if ($action === 'logout') {
    $userEmail = $_SESSION['user']['email'] ?? '';
    $userName  = $_SESSION['user']['name'] ?? 'User';

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();

    if ($userEmail !== '') {
        saveActivityLog($logsFile, $userName, $userEmail, 'Log Out');

        $time    = date('Y-m-d h:i A');
        $subject = 'Logout Confirmation - MIND QUEST';
        $body    = "Hi {$userName},\r\n\r\n"
                 . "You have safely logged out of your MIND QUEST account on {$time}.\r\n\r\n"
                 . "Regards,\r\nMIND QUEST Team";
        sendNotificationEmail($userEmail, $userName, $subject, $body);
    }

    echo json_encode(['status' => true, 'message' => 'Logged out successfully.']);
    exit;
}

echo json_encode(['status' => false, 'message' => 'Invalid request action.']);