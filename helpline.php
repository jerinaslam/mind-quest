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
  <title>MIND QUEST - Helplines</title>
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <div class="app-shell">
    <header class="topbar">
      <div class="brand-box">
        <h1>MIND QUEST</h1>
        <p>Mental Health &amp; Psychiatrist Helplines — <?php echo htmlspecialchars($user['name']); ?></p>
      </div>
      <nav class="nav-links">
        <a href="dashboard.php" class="nav-item">Dashboard</a>
        <a href="mind_tools.php" class="nav-item">Mind Check &amp; Breathing</a>
        <a href="home_check.php" class="nav-item">Mental Health At Home</a>
        <a href="helpline.php" class="nav-item active">Helplines</a>
        <a href="logout.php" class="btn-outline">Logout</a>
      </nav>
    </header>

    <section class="panel">
      <h2>Mental Health &amp; Psychiatrist Helplines</h2>
      <p class="sub-text">Direct contacts in Bangladesh if you want to consult a specialist or support line:</p>

      <div class="helpline-cards">
        <div class="h-card">
          <strong>Kaan Pete Roi</strong>
          <span class="h-num">09612-119911</span>
          <small>Emotional Support Helpline (3:00 PM – 3:00 AM)</small>
        </div>

        <div class="h-card">
          <strong>National Institute of Mental Health (NIMH)</strong>
          <span class="h-num">02-223374409</span>
          <small>Dhaka Mental Health &amp; Psychiatrist Service</small>
        </div>

        <div class="h-card">
          <strong>Moner Bondhu</strong>
          <span class="h-num">01776-632344</span>
          <small>Online Counseling (monerbondhu.org)</small>
        </div>

        <div class="h-card">
          <strong>PHWC</strong>
          <span class="h-num">01777-772764</span>
          <small>Online &amp; In-Person Psychiatrist / Psychologist</small>
        </div>

        <div class="h-card emergency-card">
          <strong>National Emergency Service</strong>
          <span class="h-num">999</span>
          <small>24/7 Emergency Support</small>
        </div>
      </div>

      <div class="disclaimer-note">Reminder: Online diagnosis is not 100% real. Consult a qualified specialist whenever you need real medical or mental health guidance.</div>
    </section>
  </div>
</body>
</html>