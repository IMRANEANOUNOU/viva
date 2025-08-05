<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Viva Organics</title>
  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
      font-family: ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
      scroll-behavior: smooth;
    }

    body {
      background-color: #faf7f0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    h1 {
      color: #2c2c2c;
      text-align: center;
    }

    h1 span {
      -webkit-text-fill-color: transparent;
      background: linear-gradient(136deg, rgb(255, 115, 0), rgb(198, 93, 7), rgb(45, 80, 22)) text;
    }

    .container {
      background-color: white;
      height: 470px;
      border-radius: 20px;
      min-width: 400px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
      gap: 70px;
      padding: 32px 40px;
    }

    .container form {
      display: flex;
      flex-direction: column;
    }

    form label {
      font-weight: 500;
      color: #2c2c2c;
      font-size: 14px;
    }

    form input {
      padding: 15px 20px;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      font-size: 16px;
      font-family: inherit;
      transition: all 0.3s ease;
      background-color: #fafafa;
      margin-top: 10px;
    }

    form input:focus {
      background-color: white;
      outline: none;
      border-color: rgb(255, 115, 0);
      transform: scale(1.01);
    }

    form button {
      background: linear-gradient(270deg, rgb(198, 93, 7), rgb(255, 115, 0), rgb(198, 93, 7), rgb(255, 115, 0));
      background-size: 400% 400%;
      color: white;
      border: none;
      padding: 16px 30px;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.5s ease;
      margin-top: 40px;

    }

    form button:hover {
      background-position: right center;
    }

    .return-link {
      text-align: center;
      color: rgb(198, 93, 7);
      text-decoration: none;
      transition: all .3s ease;
      font-weight: 500;
      font-size: 14px;
      text-align: center;
    }

    .return-link:hover {
      text-decoration: underline;
      color: rgb(45, 80, 22);
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Forgot <span>Password ?</span></h1>
    <form action="">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="Enter your email address" required>
      <button type="submit" class="login-btn" id="login-btn">
        Send Verification
      </button>
    </form>
    <a href="login.php" class="return-link">return to login</a>

  </div>



  <script>
    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('nav');

    menuToggle.addEventListener('click', () => {
      menuToggle.classList.toggle('active');
      nav.classList.toggle('active');
    });

    // Close mobile menu when clicking on a link
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        menuToggle.classList.remove('active');
        nav.classList.remove('active');
      });
    });

  </script>
</body>

</html>