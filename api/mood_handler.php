<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user']['id'];
$moodsFile = '../data/moods.json';
$gratitudeFile = '../data/gratitude.json';

if (!file_exists($moodsFile)) {
    file_put_contents($moodsFile, json_encode([]));
}
if (!file_exists($gratitudeFile)) {
    file_put_contents($gratitudeFile, json_encode([]));
}

$moods = json_decode(file_get_contents($moodsFile), true);
if (!is_array($moods)) {
    $moods = [];
}

$gratitude = json_decode(file_get_contents($gratitudeFile), true);
if (!is_array($gratitude)) {
    $gratitude = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'save_mood') {
    $mood = trim(htmlspecialchars($_POST['mood'] ?? ''));
    $cyclePhase = trim(htmlspecialchars($_POST['cycle_phase'] ?? ''));
    $note = trim(htmlspecialchars($_POST['note'] ?? ''));

    if ($mood === '') {
        echo json_encode(['status' => false, 'message' => 'Please select a mood.']);
        exit;
    }

    $entry = [
        'id' => uniqid('mood_'),
        'user_id' => $userId,
        'mood' => $mood,
        'cycle_phase' => $cyclePhase,
        'note' => $note,
        'created_at' => date('d M Y, h:i A')
    ];

    array_unshift($moods, $entry);
    file_put_contents($moodsFile, json_encode($moods, JSON_PRETTY_PRINT), LOCK_EX);

    $userMoods = array_values(array_filter($moods, function ($item) use ($userId) {
        return $item['user_id'] === $userId;
    }));

    echo json_encode([
        'status' => true,
        'message' => 'Mood entry saved!',
        'entries' => array_slice($userMoods, 0, 15)
    ]);
    exit;
}

if ($action === 'get_moods') {
    $userMoods = array_values(array_filter($moods, function ($item) use ($userId) {
        return $item['user_id'] === $userId;
    }));

    echo json_encode([
        'status' => true,
        'entries' => array_slice($userMoods, 0, 15)
    ]);
    exit;
}

if ($action === 'save_gratitude') {
    $note = trim(htmlspecialchars($_POST['note'] ?? ''));
    if ($note === '') {
        echo json_encode(['status' => false, 'message' => 'Please write a short note.']);
        exit;
    }

    $gEntry = [
        'id' => uniqid('grat_'),
        'user_id' => $userId,
        'note' => $note,
        'created_at' => date('d M Y')
    ];

    array_unshift($gratitude, $gEntry);
    file_put_contents($gratitudeFile, json_encode($gratitude, JSON_PRETTY_PRINT), LOCK_EX);

    $userGrat = array_values(array_filter($gratitude, function ($item) use ($userId) {
        return $item['user_id'] === $userId;
    }));

    echo json_encode([
        'status' => true,
        'message' => 'Gratitude note saved!',
        'notes' => array_slice($userGrat, 0, 5)
    ]);
    exit;
}

if ($action === 'get_gratitude') {
    $userGrat = array_values(array_filter($gratitude, function ($item) use ($userId) {
        return $item['user_id'] === $userId;
    }));

    echo json_encode([
        'status' => true,
        'notes' => array_slice($userGrat, 0, 5)
    ]);
    exit;
}

echo json_encode(['status' => false, 'message' => 'Invalid action']);