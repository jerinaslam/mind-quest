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
  <title>MIND QUEST - Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="app-shell">
    <header class="topbar">
      <div class="brand-box">
        <h1>MIND QUEST</h1>
        <p>Welcome back, <?php echo htmlspecialchars($user['name']); ?></p>
      </div>
      <nav class="nav-links">
        <a href="dashboard.php" class="nav-item active">Dashboard</a>
        <a href="mind_tools.php" class="nav-item">Mind Check &amp; Breathing</a>
        <a href="home_check.php" class="nav-item">Mental Health At Home</a>
        <a href="helpline.php" class="nav-item">Helplines</a>
        <a href="logout.php" class="btn-outline">Logout</a>
      </nav>
    </header>

    <div class="grid-layout">
      <!-- Mood & Menstrual Cycle Check-in -->
      <section class="panel">
        <h2>Mood &amp; Cycle Check-in</h2>
        <p class="sub-text">Tell us how you feel and your cycle phase to see if that feeling is common or relatable right now.</p>

        <form id="moodForm">
          <label for="moodSelect">How do you feel right now?</label>
          <select id="moodSelect" name="mood" required>
            <option value="">Select how you feel</option>
            <option value="Sad">Sad</option>
            <option value="Happy">Happy</option>
            <option value="Anxious">Anxious</option>
            <option value="Calm">Calm</option>
            <option value="Stressed">Stressed</option>
          </select>

          <label for="cycleSelect">Menstrual / Cycle Phase</label>
          <select id="cycleSelect" name="cycle_phase">
            <option value="None">None / Not applicable</option>
            <option value="Menstrual">Menstrual (Period days)</option>
            <option value="Follicular">Follicular (Post-period rise)</option>
            <option value="Ovulation">Ovulation (Mid-cycle)</option>
            <option value="Luteal">Luteal (Pre-period / PMS window)</option>
          </select>

          <div id="cycleGuidanceBox" class="cycle-guide-box"></div>

          <label for="moodNote">Short Note</label>
          <input type="text" id="moodNote" name="note" placeholder="Write a quick thought..." />

          <button type="submit" class="btn-primary">Save Mood</button>
        </form>

        <div id="moodStatus" class="msg-box"></div>
        <div class="disclaimer-note">Reminder: Online diagnosis is not 100% real. Consult a specialist if you need personal medical or mental health guidance.</div>
        <div id="moodHistory" class="history-box"></div>
      </section>

      <!-- Gratitude Note -->
      <section class="panel">
        <h2>Gratitude Note</h2>
        <p class="sub-text">Write one small thing you feel grateful for today.</p>

        <form id="gratitudeForm">
          <label for="gratitudeInput">One thing you feel grateful for</label>
          <input type="text" id="gratitudeInput" name="gratitude" placeholder="e.g. Quiet evening..." required />

          <button type="submit" class="btn-primary">Save Gratitude</button>
        </form>

        <div id="gratitudeStatus" class="msg-box"></div>
        <div id="gratitudeList" class="history-box"></div>
      </section>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>