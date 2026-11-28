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
  <title>MIND QUEST - Mind Check &amp; Breathing</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="app-shell">
    <header class="topbar">
      <div class="brand-box">
        <h1>MIND QUEST</h1>
        <p>Mind Check, Medication Context &amp; Breathing — <?php echo htmlspecialchars($user['name']); ?></p>
      </div>
      <nav class="nav-links">
        <a href="dashboard.php" class="nav-item">Dashboard</a>
        <a href="mind_tools.php" class="nav-item active">Mind Check &amp; Breathing</a>
        <a href="home_check.php" class="nav-item">Mental Health At Home</a>
        <a href="helpline.php" class="nav-item">Helplines</a>
        <a href="logout.php" class="btn-outline">Logout</a>
      </nav>
    </header>

    <div class="grid-layout">
      <!-- Mind Check Quiz (6 Questions + Medicine Check) -->
      <section class="panel">
        <h2>Mind Check Quiz</h2>
        <p class="sub-text">Answer 6 questions, share any medicine you take, and see if feeling that way can relate to it.</p>

        <form id="quizForm">
          <p class="q-title">1. Felt overwhelmed or mentally drained in the past few days?</p>
          <div class="radio-row">
            <label><input type="radio" name="q1" value="0" required /> Rarely</label>
            <label><input type="radio" name="q1" value="1" /> Sometimes</label>
            <label><input type="radio" name="q1" value="2" /> Often</label>
          </div>

          <p class="q-title">2. How has your sleep quality been recently?</p>
          <div class="radio-row">
            <label><input type="radio" name="q2" value="0" required /> Restful</label>
            <label><input type="radio" name="q2" value="1" /> Okay</label>
            <label><input type="radio" name="q2" value="2" /> Disturbed</label>
          </div>

          <p class="q-title">3. How easy is it to stay focused on daily tasks or study?</p>
          <div class="radio-row">
            <label><input type="radio" name="q3" value="0" required /> Easy</label>
            <label><input type="radio" name="q3" value="1" /> Somewhat hard</label>
            <label><input type="radio" name="q3" value="2" /> Very hard</label>
          </div>

          <p class="q-title">4. How is your physical and mental energy level?</p>
          <div class="radio-row">
            <label><input type="radio" name="q4" value="0" required /> Energized</label>
            <label><input type="radio" name="q4" value="1" /> Moderate</label>
            <label><input type="radio" name="q4" value="2" /> Exhausted</label>
          </div>

          <p class="q-title">5. Have you felt irritable, anxious, or on edge?</p>
          <div class="radio-row">
            <label><input type="radio" name="q5" value="0" required /> Rarely</label>
            <label><input type="radio" name="q5" value="1" /> Sometimes</label>
            <label><input type="radio" name="q5" value="2" /> Frequently</label>
          </div>

          <p class="q-title">6. Have you taken any intentional break for yourself today?</p>
          <div class="radio-row">
            <label><input type="radio" name="q6" value="0" required /> Yes</label>
            <label><input type="radio" name="q6" value="1" /> A brief one</label>
            <label><input type="radio" name="q6" value="2" /> Not at all</label>
          </div>

          <label for="medicineCategory">Are you taking any medicine right now (physical or mental cause)?</label>
          <select id="medicineCategory" name="medicine_category">
            <option value="none">No medicine right now</option>
            <option value="mental">Mental health medicine (e.g. antidepressant, anxiety/sleep/ADHD med)</option>
            <option value="physical">Physical illness medicine (e.g. hormonal, thyroid, pain/fever, allergy, antibiotic)</option>
            <option value="both">Both physical and mental health medicine</option>
          </select>

          <label for="medicineNameInput">Medicine name(s) (optional)</label>
          <input type="text" id="medicineNameInput" name="medicine_name" placeholder="Write medicine name if you want to note it..." />

          <button type="submit" class="btn-primary">Check My Result</button>
        </form>

        <div id="quizResult" class="result-box"></div>
        <div class="disclaimer-note">Reminder: Online diagnosis is not 100% real. Consult a doctor or psychiatrist before changing or stopping any medicine.</div>
      </section>

      <!-- 4-4-4 Breathing Circle Timer + Gentle Reset Reminders -->
      <section class="panel">
        <h2>4-4-4 Breathing Exercise</h2>
        <p class="sub-text">Follow the circle rhythm: Inhale 4s, Hold 4s, Exhale 4s.</p>

        <div class="breath-stage">
          <div id="breathCircle" class="breath-circle">
            <span id="breathCount" class="breath-sec">4s</span>
            <small id="breathPhase" class="breath-phase">Ready</small>
          </div>
        </div>

        <div id="breathRound" class="round-info">Completed Rounds: 0</div>

        <div class="btn-row center-row">
          <button type="button" id="startBreath" class="btn-primary">Start</button>
          <button type="button" id="stopBreath" class="btn-outline">Stop</button>
        </div>

        <div class="daily-reset-box">
          <strong>Gentle Reset Reminders:</strong>
          <div class="reset-chips">
            <button type="button" class="reset-chip" data-tip="Drink a glass of water to refresh your body and focus.">💧 Water Intake</button>
            <button type="button" class="reset-chip" data-tip="Get a little natural sunlight near a window or outdoors.">☀️ Sunlight</button>
            <button type="button" class="reset-chip" data-tip="Take a few slow steps to stretch and release tension.">🚶 Few Steps Walk</button>
            <button type="button" class="reset-chip" data-tip="Reach out and chat with a friend you feel comfortable with.">💬 Chat with a Friend</button>
          </div>
          <p id="resetTipText" class="reset-tip">Tap any reminder to mark it done and see a quick nudge.</p>
        </div>
      </section>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>