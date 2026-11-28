<?php
session_start();

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$usersFile = __DIR__ . '/../data/users.json';

if ($action === 'logout') {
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

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['status' => true, 'message' => 'Logged out.']);
    } else {
        header('Location: ../index.php');
    }
    exit;
}

header('Content-Type: application/json');

$dataDir = dirname($usersFile);
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0777, true);
}
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([], JSON_PRETTY_PRINT));
}

$users = json_decode((string) file_get_contents($usersFile), true);
if (!is_array($users)) {
    $users = [];
}

if ($action === 'signup') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        echo json_encode(['status' => false, 'message' => 'Please fill in all fields.']);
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

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $newUser = [
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $users[] = $newUser;
    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

    $_SESSION['user'] = [
        'name' => $newUser['name'],
        'email' => $newUser['email']
    ];

    echo json_encode(['status' => true, 'message' => 'Account created successfully.']);
    exit;
}

if ($action === 'login') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        echo json_encode(['status' => false, 'message' => 'Email and password are required.']);
        exit;
    }

    foreach ($users as $u) {
        $storedEmail = strtolower((string) ($u['email'] ?? ''));
        $storedHash = (string) ($u['password'] ?? '');

        if ($storedEmail === $email && $storedHash !== '' && password_verify($password, $storedHash)) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'name' => (string) ($u['name'] ?? 'User'),
                'email' => $storedEmail
            ];
            echo json_encode(['status' => true, 'message' => 'Login successful.']);
            exit;
        }
    }

    echo json_encode(['status' => false, 'message' => 'Invalid email or password.']);
    exit;
}

echo json_encode(['status' => false, 'message' => 'Invalid request.']);