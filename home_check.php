<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MIND QUEST - Know About Your Mental Health Sitting at Home</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="app-shell">
    <header class="topbar">
      <div class="brand-box">
        <h1>MIND QUEST</h1>
        <p>Know About Your Mental Health Sitting at Home — <?php echo htmlspecialchars($user['name']); ?></p>
      </div>
      <nav class="nav-links">
        <a href="dashboard.php" class="nav-item">Dashboard</a>
        <a href="mind_tools.php" class="nav-item">Mind Check &amp; Breathing</a>
        <a href="home_check.php" class="nav-item active">Mental Health At Home</a>
        <a href="helpline.php" class="nav-item">Helplines</a>
        <a href="logout.php" class="btn-outline">Logout</a>
      </nav>
    </header>

    <section class="panel">
      <h2>Know About Your Mental Health Sitting at Home</h2>
      <p class="sub-text">Choose one topic below to answer 10 focused questions for that area—and consult a specialist if needed.</p>

      <div class="topic-tabs" id="topicTabs">
        <button type="button" class="topic-tab active" data-topic="adhd">ADHD (10 Qs)</button>
        <button type="button" class="topic-tab" data-topic="ocd">OCD (10 Qs)</button>
        <button type="button" class="topic-tab" data-topic="anxiety">Anxiety (10 Qs)</button>
        <button type="button" class="topic-tab" data-topic="depression">Depression (10 Qs)</button>
      </div>

      <form id="singleTopicForm">
        <h3 id="activeTopicHeading" style="margin:0 0 6px;color:#22342b;">ADHD Self-Reflection (10 Questions)</h3>
        <div id="topicQuestionsContainer"></div>
        <button type="submit" class="btn-primary" id="submitTopicBtn">Get Result for This Topic</button>
      </form>

      <div id="topicResultBox" class="result-box"></div>
      <div class="disclaimer-note">Reminder: Online diagnosis is not 100% real. Only a qualified mental health specialist can diagnose ADHD, OCD, anxiety, or depression.</div>
    </section>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>