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
  <title>MIND QUEST - Login &amp; Sign Up</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="auth-shell">
    <div class="auth-top-bar">
      Need Immediate Help? Call National Emergency: <strong>999</strong> or Kaan Pete Roi: <strong>09612-119911</strong>
    </div>

    <div class="auth-card">
      <div class="auth-header">
        <h1>MIND QUEST</h1>
        <p>Your personal space for mental wellness &amp; mood tracking</p>
      </div>

      <div class="auth-switch">
        <button type="button" class="btn-primary" id="showLoginBtn">Login</button>
        <button type="button" class="btn-outline" id="showSignupBtn">Sign Up</button>
      </div>

      <!-- Login Form -->
      <form id="loginForm">
        <label for="loginEmail">Email</label>
        <input type="email" id="loginEmail" name="email" placeholder="you@example.com" required />

        <label for="loginPassword">Password</label>
        <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required />

        <button type="submit" class="btn-primary" style="width:100%;">Login</button>
      </form>

      <!-- Sign Up Form -->
      <form id="signupForm" style="display:none;">
        <label for="signupName">Full Name</label>
        <input type="text" id="signupName" name="name" placeholder="Your name" required />

        <label for="signupEmail">Email</label>
        <input type="email" id="signupEmail" name="email" placeholder="you@example.com" required />

        <label for="signupPassword">Password</label>
        <input type="password" id="signupPassword" name="password" placeholder="Create a password" required />

        <button type="submit" class="btn-primary" style="width:100%;">Create Account</button>
      </form>

      <div id="authMessage" class="msg-box"></div>
      <div class="disclaimer-note">Reminder: Online diagnosis is not 100% real. Consult a qualified specialist when needed.</div>
    </div>
  </div>

  <script>
    $(document).ready(function () {
      $("#showLoginBtn").on("click", function () {
        $("#loginForm").show();
        $("#signupForm").hide();
        $("#showLoginBtn").removeClass("btn-outline").addClass("btn-primary");
        $("#showSignupBtn").removeClass("btn-primary").addClass("btn-outline");
        $("#authMessage").text("");
      });

      $("#showSignupBtn").on("click", function () {
        $("#signupForm").show();
        $("#loginForm").hide();
        $("#showSignupBtn").removeClass("btn-outline").addClass("btn-primary");
        $("#showLoginBtn").removeClass("btn-primary").addClass("btn-outline");
        $("#authMessage").text("");
      });

      $("#loginForm").on("submit", function (e) {
        e.preventDefault();
        $.ajax({
          url: "api/auth_handler.php?action=login",
          type: "POST",
          data: $(this).serialize(),
          dataType: "json",
          success: function (res) {
            if (res.status) {
              window.location.href = "dashboard.php";
            } else {
              $("#authMessage").text(res.message || "Invalid email or password.");
            }
          },
          error: function () {
            $("#authMessage").text("Could not connect to server.");
          }
        });
      });

      $("#signupForm").on("submit", function (e) {
        e.preventDefault();
        $.ajax({
          url: "api/auth_handler.php?action=signup",
          type: "POST",
          data: $(this).serialize(),
          dataType: "json",
          success: function (res) {
            if (res.status) {
              window.location.href = "dashboard.php";
            } else {
              $("#authMessage").text(res.message || "Could not sign up.");
            }
          },
          error: function () {
            $("#authMessage").text("Could not connect to server.");
          }
        });
      });
    });
  </script>
</body>
</html>