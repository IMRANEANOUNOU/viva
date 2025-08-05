<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['full_name'];

    // Add this line to set admin status
    $_SESSION['is_admin'] = $user['is_admin'] ?? 0;
    // Set remember me cookie if checked
    if (isset($_POST['remember'])) {
      $cookie_value = base64_encode($user['id'] . ':' . hash('sha256', $user['password']));
      setcookie('remember_me', $cookie_value, time() + (30 * 24 * 60 * 60), '/');
    }

    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Invalid email or password";
  }
}

// Check for registration success message
if (isset($_GET['registered'])) {
  $success = "Registration successful! Please login.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Viva Organics</title>
  <link rel="stylesheet" href="Css/login.css">
  <style>
    .success-message {
      background-color: #d4edda;
      color: #155724;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
      display:
        <?php echo $success ? 'block' : 'none'; ?>
      ;
    }

    .error-message {
      background-color: #f8d7da;
      color: #721c24;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 20px;
      display:
        <?php echo $error ? 'block' : 'none'; ?>
      ;
    }
  </style>
</head>

<body>
  <?php include "header.php" ?>

  <main>
    <div class="login-container">
      <div class="login-header">
        <h1>Welcome <span>Back</span></h1>
        <p>Sign in to your Viva Organics account</p>
      </div>

      <div class="success-message" id="success-message">
        <?php echo htmlspecialchars($success); ?>
      </div>

      <div class="error-message" id="error-message">
        <?php echo htmlspecialchars($error); ?>
      </div>

      <form class="login-form" id="login-form" method="POST" action="">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="Enter your email address" required>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
          <span class="password-toggle" onclick="togglePassword()">
            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </span>
        </div>

        <div class="form-options">
          <div class="remember-me">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me</label>
          </div>
          <a href="forget-password.php" class="forgot-password">Forgot password?</a>
        </div>

        <button type="submit" class="login-btn" id="login-btn">
          Sign In
        </button>
      </form>





      <div class="register-link">
        <p>Don't have an account? <a href="register.php">Create one here</a></p>
      </div>
    </div>
  </main>

  <?php include "footer.php" ?>


  <script>

    // Password toggle functionality
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eye-icon');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.innerHTML = `
          <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
          <line x1="1" y1="1" x2="23" y2="23"/>
        `;
      } else {
        passwordInput.type = 'password';
        eyeIcon.innerHTML = `
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
          <circle cx="12" cy="12" r="3"/>
        `;
      }
    }

    // Form field animations
    const formInputs = document.querySelectorAll('input');
    formInputs.forEach(input => {
      input.addEventListener('focus', function () {
        this.parentElement.style.transform = 'scale(1.02)';
        this.parentElement.style.transition = 'transform 0.2s ease';
      });

      input.addEventListener('blur', function () {
        this.parentElement.style.transform = 'scale(1)';
      });
    });

    // Add CSS for spin animation
    const style = document.createElement('style');
    style.textContent = `
      @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
      }
    `;
    document.head.appendChild(style);
  </script>
</body>

</html>