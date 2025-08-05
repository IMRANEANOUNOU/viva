<?php
require_once 'config.php'; // Database connection

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $firstName = trim($_POST['firstName'] ?? '');
  $lastName = trim($_POST['lastName'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $confirmPassword = trim($_POST['confirmPassword'] ?? '');
  $terms = isset($_POST['terms']) ? true : false;

  // Validation
  if (empty($firstName) || empty($lastName) || empty($email) || empty($phone) || empty($password) || empty($confirmPassword)) {
    $error = "Please fill all required fields";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format";
  } elseif (strlen($password) < 8) {
    $error = "Password must be at least 8 characters long";
  } elseif ($password !== $confirmPassword) {
    $error = "Passwords do not match";
  } elseif (!$terms) {
    $error = "You must agree to the Terms of Service and Privacy Policy";
  } else {
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
      $error = "Email already exists";
    } else {
      // Hash password
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $full_name = $firstName . ' ' . $lastName;

      // Insert user
      $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone) VALUES (?, ?, ?, ?)");
      if ($stmt->execute([$full_name, $email, $hashed_password, $phone])) {
        header("Location: login.php?registered=1");
        exit;
      } else {
        $error = "Registration failed. Please try again.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Viva Organics</title>
  <link rel="stylesheet" href="Css/register.css">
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
    <div class="register-container">
      <div class="register-header">
        <h1>Join <span>Viva Organics</span></h1>
        <p>Create your account to discover authentic Moroccan beauty</p>
      </div>

      <div class="success-message" id="success-message">
        <?php echo htmlspecialchars($success); ?>
      </div>

      <div class="error-message" id="error-message">
        <?php echo htmlspecialchars($error); ?>
      </div>

      <form class="register-form" id="register-form" method="POST" action="">
        <div class="form-row">
          <div class="form-group">
            <label for="firstName">First Name *</label>
            <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required
              value="<?php echo isset($_POST['firstName']) ? htmlspecialchars($_POST['firstName']) : ''; ?>">
            <div class="field-error" id="firstName-error">First name is required</div>
          </div>
          <div class="form-group">
            <label for="lastName">Last Name *</label>
            <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required
              value="<?php echo isset($_POST['lastName']) ? htmlspecialchars($_POST['lastName']) : ''; ?>">
            <div class="field-error" id="lastName-error">Last name is required</div>
          </div>
        </div>

        <div class="form-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" placeholder="Enter your email address" required
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          <div class="field-error" id="email-error">Please enter a valid email address</div>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number *</label>
          <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required
            value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
          <div class="field-error" id="phone-error">Please enter a valid phone number</div>
        </div>

        <div class="form-group">
          <label for="password">Password *</label>
          <input type="password" id="password" name="password" placeholder="Create a strong password" required>
          <span class="password-toggle" onclick="togglePassword()">
            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </span>
          <div class="password-strength" id="password-strength">
            <span id="strength-text">Password strength</span>
            <div class="strength-bar">
              <div class="strength-fill" id="strength-fill"></div>
            </div>
          </div>
          <div class="field-error" id="password-error">Password must be at least 8 characters long</div>
        </div>

        <div class="form-group">
          <label for="confirmPassword">Confirm Password *</label>
          <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password"
            required>
          <div class="field-error" id="confirmPassword-error">Passwords do not match</div>
        </div>

        <div class="terms-checkbox">
          <input type="checkbox" id="terms" name="terms" required <?php echo isset($_POST['terms']) ? 'checked' : ''; ?>>
          <label for="terms">
            I agree to the <a href="#" target="_blank">Terms of Service</a> and <a href="#" target="_blank">Privacy
              Policy</a>.
            I also consent to receive marketing communications about Viva Organics products and offers.
          </label>
        </div>

        <button type="submit" class="register-btn" id="register-btn">
          Create Account
        </button>
      </form>





      <div class="login-link">
        <p>Already have an account? <a href="login.php">Sign in here</a></p>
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

    // Password strength checker
    function checkPasswordStrength(password) {
      const strengthText = document.getElementById('strength-text');
      const strengthFill = document.getElementById('strength-fill');

      let strength = 0;
      let feedback = '';

      if (password.length >= 8) strength++;
      if (/[a-z]/.test(password)) strength++;
      if (/[A-Z]/.test(password)) strength++;
      if (/[0-9]/.test(password)) strength++;
      if (/[^A-Za-z0-9]/.test(password)) strength++;

      strengthFill.className = 'strength-fill';

      if (password.length === 0) {
        feedback = 'Password strength';
        strengthFill.style.width = '0%';
      } else if (strength <= 2) {
        feedback = 'Weak password';
        strengthFill.classList.add('strength-weak');
      } else if (strength <= 3) {
        feedback = 'Medium password';
        strengthFill.classList.add('strength-medium');
      } else {
        feedback = 'Strong password';
        strengthFill.classList.add('strength-strong');
      }

      strengthText.textContent = feedback;
    }

    // Form validation
    function validateField(fieldId, errorId, validationFn, errorMessage) {
      const field = document.getElementById(fieldId);
      const error = document.getElementById(errorId);

      if (validationFn(field.value)) {
        field.style.borderColor = '#e0e0e0';
        error.style.display = 'none';
        return true;
      } else {
        field.style.borderColor = '#dc3545';
        error.textContent = errorMessage;
        error.style.display = 'block';
        return false;
      }
    }

    // Validation functions
    const validations = {
      firstName: (value) => value.trim().length >= 2,
      lastName: (value) => value.trim().length >= 2,
      email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
      phone: (value) => /^[\+]?[1-9][\d]{0,15}$/.test(value.replace(/\s/g, '')),
      password: (value) => value.length >= 8,
      confirmPassword: (value) => value === document.getElementById('password').value
    };

    // Real-time validation
    document.getElementById('firstName').addEventListener('blur', () => {
      validateField('firstName', 'firstName-error', validations.firstName, 'First name must be at least 2 characters');
    });

    document.getElementById('lastName').addEventListener('blur', () => {
      validateField('lastName', 'lastName-error', validations.lastName, 'Last name must be at least 2 characters');
    });

    document.getElementById('email').addEventListener('blur', () => {
      validateField('email', 'email-error', validations.email, 'Please enter a valid email address');
    });

    document.getElementById('phone').addEventListener('blur', () => {
      validateField('phone', 'phone-error', validations.phone, 'Please enter a valid phone number');
    });

    document.getElementById('password').addEventListener('input', (e) => {
      checkPasswordStrength(e.target.value);
    });

    document.getElementById('password').addEventListener('blur', () => {
      validateField('password', 'password-error', validations.password, 'Password must be at least 8 characters long');
    });

    document.getElementById('confirmPassword').addEventListener('blur', () => {
      validateField('confirmPassword', 'confirmPassword-error', validations.confirmPassword, 'Passwords do not match');
    });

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