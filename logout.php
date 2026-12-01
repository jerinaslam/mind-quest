<?php
session_start();
require_once __DIR__ . '/api/mailer.php';

if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    $userName  = (string) ($_SESSION['user']['name'] ?? 'User');
    $userEmail = strtolower(trim((string) ($_SESSION['user']['email'] ?? '')));

    if ($userEmail !== '') {
        $dataDir  = __DIR__ . '/data';
        $logsFile = $dataDir . '/login_logs.json';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0777, true);
        }
        $logs = file_exists($logsFile) ? json_decode((string) file_get_contents($logsFile), true) : [];
        if (!is_array($logs)) {
            $logs = [];
        }
        array_unshift($logs, [
            'name'  => $userName,
            'email' => $userEmail,
            'event' => 'Log Out',
            'time'  => date('Y-m-d h:i:s A'),
            'ip'    => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
        ]);
        file_put_contents($logsFile, json_encode($logs, JSON_PRETTY_PRINT), LOCK_EX);

        $time    = date('Y-m-d h:i A');
        $subject = 'Logout Confirmation - MIND QUEST';
        $body    = "Hi {$userName},\r\n\r\n"
                 . "You have safely logged out of your MIND QUEST account on {$time}.\r\n\r\n"
                 . "Regards,\r\nMIND QUEST Team";
        sendNotificationEmail($userEmail, $userName, $subject, $body);
    }
}

session_unset();
session_destroy();
header('Location: index.php');
exit;