<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['status' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user']['id'];
$quizFile = '../data/quiz_results.json';

if (!file_exists($quizFile)) {
    file_put_contents($quizFile, json_encode([]));
}

$results = json_decode(file_get_contents($quizFile), true);
if (!is_array($results)) {
    $results = [];
}

$answers = ['q1', 'q2', 'q3', 'q4', 'q5'];
$score = 0;

foreach ($answers as $q) {
    if (!isset($_POST[$q]) || !is_numeric($_POST[$q])) {
        echo json_encode(['status' => false, 'message' => 'Please answer all 5 questions.']);
        exit;
    }
    $score += (int)$_POST[$q];
}

if ($score <= 3) {
    $level = "Calm & Balanced";
    $advice = "Your check-in suggests relatively steady energy right now. Keep up your routine and take small pauses when needed.";
} elseif ($score <= 7) {
    $level = "Moderate Stress / Strain";
    $advice = "You may be carrying some daily pressure or mild fatigue. Try a 4-4-4 breathing break, drink water, and prioritize one task at a time.";
} else {
    $level = "High Overload / Need Rest";
    $advice = "It looks like your mind could use extra care and rest today. Consider stepping back from non-urgent tasks, trying a calming exercise, or reaching out to someone you trust.";
}

$record = [
    'id' => uniqid('quiz_'),
    'user_id' => $userId,
    'score' => $score,
    'level' => $level,
    'created_at' => date('d M Y, h:i A')
];

array_unshift($results, $record);
file_put_contents($quizFile, json_encode($results, JSON_PRETTY_PRINT), LOCK_EX);

echo json_encode([
    'status' => true,
    'score' => $score,
    'max_score' => 10,
    'level' => $level,
    'advice' => $advice
]);