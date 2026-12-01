<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MIND QUEST - Sign In</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="app-shell">
    <section class="panel" style="max-width:460px; margin:40px auto;">
      <h2>MIND QUEST</h2>
      <p class="sub-text">Choose User Login / Sign Up or Admin Login.</p>

      <div style="display:flex; gap:10px; margin-bottom:16px;">
        <button type="button" id="btnTabUser" class="btn-primary">User Login</button>
        <button type="button" id="btnTabAdmin" class="btn-outline">Admin Login</button>
      </div>

      <!-- USER LOGIN & SIGN UP -->
      <div id="userAuthPanel">
        <div style="display:flex; gap:12px; margin-bottom:14px;">
          <button type="button" id="btnShowLogin" class="btn-primary">Log In</button>
          <button type="button" id="btnShowSignup" class="btn-outline">Sign Up</button>
        </div>

        <form id="userLoginForm">
          <label for="loginEmail">Email</label>
          <input type="email" id="loginEmail" name="email" placeholder="Enter your email" required />

          <label for="loginPassword">Password</label>
          <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required />

          <button type="submit" class="btn-primary">Log In</button>
        </form>

        <form id="userSignupForm" style="display:none;">
          <label for="signupName">Full Name</label>
          <input type="text" id="signupName" name="name" placeholder="Enter your full name" required />

          <label for="signupEmail">Email</label>
          <input type="email" id="signupEmail" name="email" placeholder="Enter your email" required />

          <label for="signupPassword">Password</label>
          <input type="password" id="signupPassword" name="password" placeholder="Create a password" required />

          <button type="submit" class="btn-primary">Sign Up</button>
        </form>
      </div>

      <!-- ADMIN LOGIN -->
      <div id="adminAuthPanel" style="display:none;">
        <form id="adminLoginForm">
          <label for="adminPassword">Admin Password</label>
          <input type="password" id="adminPassword" name="admin_password" placeholder="Enter admin password" required />

          <button type="submit" class="btn-primary">Admin Login</button>
        </form>
      </div>

      <div id="authMessage" class="msg-box" style="margin-top:12px;"></div>
    </section>
  </div>

  <script>
  (function () {
    const msgBox = document.getElementById('authMessage');
    function showMsg(text, isErr) {
      msgBox.style.color = isErr ? '#b91c1c' : '#15803d';
      msgBox.textContent = text;
    }

    const btnTabUser = document.getElementById('btnTabUser');
    const btnTabAdmin = document.getElementById('btnTabAdmin');
    const userAuthPanel = document.getElementById('userAuthPanel');
    const adminAuthPanel = document.getElementById('adminAuthPanel');

    btnTabUser.addEventListener('click', function () {
      userAuthPanel.style.display = 'block';
      adminAuthPanel.style.display = 'none';
      showMsg('', false);
    });

    btnTabAdmin.addEventListener('click', function () {
      adminAuthPanel.style.display = 'block';
      userAuthPanel.style.display = 'none';
      showMsg('', false);
    });

    const btnShowLogin = document.getElementById('btnShowLogin');
    const btnShowSignup = document.getElementById('btnShowSignup');
    const userLoginForm = document.getElementById('userLoginForm');
    const userSignupForm = document.getElementById('userSignupForm');

    btnShowLogin.addEventListener('click', function () {
      userLoginForm.style.display = 'block';
      userSignupForm.style.display = 'none';
      showMsg('', false);
    });

    btnShowSignup.addEventListener('click', function () {
      userSignupForm.style.display = 'block';
      userLoginForm.style.display = 'none';
      showMsg('', false);
    });

    async function sendAuth(action, formEl) {
      showMsg('Please wait...', false);
      const fd = new FormData(formEl);
      fd.append('action', action);
      const res = await fetch('api/auth_handler.php', { method: 'POST', body: fd });
      return await res.json();
    }

    userLoginForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const data = await sendAuth('login', userLoginForm);
      showMsg(data.message || 'Done', !data.status);
      if (data.status) {
        window.location.href = 'dashboard.php';
      }
    });

    userSignupForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const data = await sendAuth('signup', userSignupForm);
      showMsg(data.message || 'Done', !data.status);
      if (data.status) {
        window.location.href = 'dashboard.php';
      }
    });

    const adminLoginForm = document.getElementById('adminLoginForm');
    adminLoginForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const data = await sendAuth('admin_login', adminLoginForm);
      showMsg(data.message || 'Done', !data.status);
      if (data.status) {
        window.location.href = data.redirect || 'admin.php';
      }
    });
  })();
  </script>
</body>
</html>