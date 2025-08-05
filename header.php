<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>header</title>
</head>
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
  }

  header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 70px;
    padding: 0 30px;
    position: fixed;
    width: 100%;
    z-index: 1000;
    backdrop-filter: blur(10px);
    background: #faf7f0cc;
    border: 1px solid #fff3;
  }

  nav ul {
    display: flex;
    align-items: center;
    gap: 40px;
  }

  nav ul li {
    list-style: none;
  }

  nav ul li a {
    text-decoration: none;
    color: #2c2c2c;
    font-weight: 500;
  }

  nav ul li a:hover {
    color: #2d5016;
  }

  .log {
    color: rgba(240, 108, 0, 1);
    /* Text color matching your gradient start */
    border: 2px solid rgba(240, 108, 0, 1);
    /* Outline */
    padding: 6px 15px;
    /* Smaller padding */
    border-radius: 15px;
    /* Slightly less rounded */
    transition: all 0.3s ease;
    font-weight: 600;
    /* A bit bolder */
  }

  .log:hover {
    background-color: rgba(240, 108, 0, 0.1);
    /* Slight background on hover */
    color: rgba(240, 108, 0, 1);
    /* Keep text color same */
  }

  /* Revised .reg style - more subtle */
  .reg {
    color: #2d5016;
    /* Text color matching your green */
    border: 2px solid #2d5016;
    /* Outline */
    padding: 6px 15px;
    /* Smaller padding */
    border-radius: 15px;
    /* Slightly less rounded */
    transition: all 0.3s ease;
    font-weight: 600;
    /* A bit bolder */
  }

  .reg:hover {
    background-color: rgba(45, 80, 22, 0.1);
    /* Slight background on hover */
    color: #2d5016;
    /* Keep text color same */
  }

  .logo {
    width: 30px;
  }

  .left {
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .left p {
    -webkit-text-fill-color: transparent;
    background: linear-gradient(135deg, rgb(255, 115, 0), rgba(159, 71, 0, 1), rgb(45, 80, 22)) text;
    font-weight: 700;
    font-size: 20px;
  }

  .text-primary {
    color: #2d5016;
  }

  .menu-toggle {
    display: none;
    cursor: pointer;
    padding: 10px;
  }

  .hamburger {
    width: 25px;
    height: 3px;
    background-color: #2c2c2c;
    position: relative;
    transition: all 0.3s ease;
  }

  .hamburger:before,
  .hamburger:after {
    content: '';
    position: absolute;
    width: 25px;
    height: 3px;
    background-color: #2c2c2c;
    transition: all 0.3s ease;
  }

  .hamburger:before {
    top: -8px;
  }

  .hamburger:after {
    top: 8px;
  }

  /* Responsive Styles */
  @media (max-width: 768px) {
    header {
      padding: 0 20px;
    }


    /* Mobile Menu */
    nav {
      position: fixed;
      top: 70px;
      left: -100%;
      width: 80%;
      height: calc(100vh - 70px);
      background-color: #faf7f0;
      transition: all 0.3s ease;
      border-right: 1px solid #fff3;
    }

    nav.active {
      left: 0;
    }

    nav ul {
      flex-direction: column;
      gap: 20px;
      padding: 30px;
      align-items: flex-start;
    }

    .menu-toggle {
      display: block;
    }

    .menu-toggle.active .hamburger {
      background-color: transparent;
    }

    .menu-toggle.active .hamburger:before {
      transform: rotate(45deg);
      top: 0;
    }

    .menu-toggle.active .hamburger:after {
      transform: rotate(-45deg);
      top: 0;
    }
  }
</style>

<body>
  <header>
    <div class="left">
      <img src="images/bio.png" alt="bioprogreen" class="logo">

      <p>Viva Organics</p>
    </div>
    <div class="menu-toggle">
      <div class="hamburger"></div>
    </div>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="our-product.php">Products</a></li>
        <li><a href="benefits.php">Benefits</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="login.php" class="log">Login</a></li>
        <li><a href="register.php" class="reg">Register</a></li>
      </ul>
    </nav>
  </header>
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