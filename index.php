<?php
if (!empty($_POST["honeypot"])) {
    // It's a bot, ignore submission
    http_response_code(200);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Viva Organics - Pure Argan Oil</title>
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

    .logo {
      width: 30px;
    }

    .left {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .left p,
    .about-text h1 span,
    #benefits h1 span{
      -webkit-text-fill-color: transparent;
      background: linear-gradient(135deg, rgb(45, 80, 22), rgb(198, 93, 7)) text;
      font-weight: 700;
      font-size: 20px;
    }

    .text-primary {
      color: #2d5016;
    }

    section {
      min-height: 100vh;
      position: relative;
      padding: 100px 30px 30px;
    }

    #home {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: relative;
      gap: 30px;
      text-align: center;
    }

    .bg-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('viva_organics_hero.png');
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      filter: blur(6px) brightness(90%);
      z-index: -1;
    }

    #home h1 {
      font-size: 60px;
      color: white;
    }

    #home pre {
      font-size: 24px;
      color: white;
      font-family: inherit;
      white-space: pre-wrap;
    }

    .learn-more,
    .explore {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 7px;
      width: 140px;
      font-size: 15px;
      background-color: #f4e4bc;
      border: none;
      border-radius: 8px;
      flex-shrink: 0;
      color: #2c2c2c;
      height: 40px;
      font-weight: 500;
      gap: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .learn-more:hover,
    .explore:hover {
      opacity: .8;
    }

    #about {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 40px;
    }

    .hammam {
      max-width: 100%;
      width: 550px;
      border-radius: 30px;
      transition: all 0.5s ease;
    }

    .hammam:hover {
      transform: scale(1.03);
      box-shadow: 0 0 20px #2d5016;
    }

    .about-text {
      display: flex;
      flex-direction: column;
      align-items: start;
      gap: 10px;
      padding-left: 0;
      max-width: 600px;
    }

    .about-text p {
      line-height: 1.6;
      font-size: 18px;
      color: #2c2c2c;
    }

    .about-text h1,
    .about-text h1 span {
      font-size: 30px;
      color: #2c2c2c;
    }

    

    .svgs {
      width: 45px;
      filter: contrast(100%) saturate(100%) brightness(0%);
    }

    .explore {
      background-color: rgb(198, 93, 7);
      color: white;
    }

    .explore:hover {
      background-image: linear-gradient(135deg, rgb(45, 80, 22), rgb(198, 93, 7));
    }

    #benefits {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 20px;
      text-align: center;
    }

    #benefits h1,
    #benefits h1 span {
      font-size: 40px;
    }

    .Benifits-divs {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      margin-top: 30px;
    }

    .benef {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 300px;
      height: 300px;
      border: 1px solid rgb(202, 202, 202);
      background-color: rgb(235, 235, 235);
      border-radius: 30px;
      gap: 10px;
      transition: all .5s ease;
      padding: 20px;
    }

    .benef:hover {
      box-shadow: 0 20px 30px rgb(201, 201, 201);
      transform: translateY(-8px);
    }

    #contact {
      min-height: 100vh;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 40px;
    }

    .map {
      width: 100%;
      max-width: 400px;
      height: 200px;
    }

    .contact-box {
      background-color: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
      max-width: 500px;
      width: 100%;
    }

    .form h2 {
      text-align: center;
      -webkit-text-fill-color: transparent;
      background: linear-gradient(135deg, rgb(45, 80, 22), rgb(198, 93, 7)) text;
      margin-bottom: 20px;
    }

    .form label {
      display: block;
      margin-bottom: 8px;
      color: #2c2c2c;
      font-weight: 500;
    }

    .form input,
    .form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 14px;
      font-family: inherit;
      background-color: #fafafa;
    }

    .form input:focus,
    .form textarea:focus {
      border-color: rgb(198, 93, 7);
      box-shadow: 0 0 0 3px rgba(198, 93, 7, 0.1);
      outline: none;
    }

    .form button {
      background-color: rgb(198, 93, 7);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      cursor: pointer;
      width: 100%;
      max-width: 150px;
      margin: 0 auto;
      display: block;
      transition: background-image 0.3s ease;
    }

    .form button:hover {
      background-image: linear-gradient(135deg, rgb(45, 80, 22), rgb(198, 93, 7));
    }

    #contact h1 {
      text-align: center;
      width: 100%;
    }

    .contact-info {
      display: flex;
      align-items: flex-start;
      justify-content: start;
      gap: 20px;
      margin-bottom: 20px;
    }

    .contact-icon {
      width: 24px;
      height: 24px;
      color: rgb(198, 93, 7);
      flex-shrink: 0;
    }

    .contact-outile {
      font-weight: 700;
      color: rgb(45, 80, 22);
      margin-bottom: 10px;
    }

    .outile {
      margin-bottom: 10px;
    }

    /* Mobile Menu */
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
    @media (max-width: 1024px) {
      #home h1 {
        font-size: 48px;
      }

      #home pre {
        font-size: 20px;
      }

      .Benifits-divs {
        gap: 20px;
      }

      .benef {
        width: 280px;
        height: 280px;
      }
    }

    @media (max-width: 768px) {
      header {
        padding: 0 20px;
      }

      #home h1 {
        font-size: 36px;
      }

      #home pre {
        font-size: 18px;
      }
      #about {
        flex-wrap: wrap;
      }
      .about-text h1,
      .about-text h1 span {
        font-size: 26px;
      }

      .about-text p {
        font-size: 16px;
      }

      #benefits h1,
      #benefits h1 span {
        font-size: 32px;
      }

      .benef {
        width: 100%;
        max-width: 350px;
      }

      .contact-info {
        flex-direction: column;
        gap: 10px;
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

    @media (max-width: 480px) {
      section {
        padding: 100px 20px 20px;
      }

      #home h1 {
        font-size: 28px;
      }

      #home pre {
        font-size: 16px;
      }
      #about {
        flex-wrap: wrap;
      }
      .about-text h1,
      .about-text h1 span {
        font-size: 22px;
      }

      #benefits h1,
      #benefits h1 span {
        font-size: 26px;
      }

      #contact h1 {
        font-size: 32px;
      }

      .contact-box {
        padding: 30px 20px;
      }

      .form button {
        width: 100%;
        max-width: none;
      }
    }

    /* Footer Styles */
    footer {
      background-color: #2d5016;
      color: white;
      padding: 40px 30px 20px;
      font-size: 14px;
      line-height: 1.6;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-section {
      flex: 1;
      min-width: 220px;
    }

    .footer-section h3,
    .footer-section h4 {
      color: #f4e4bc;
      margin-bottom: 15px;
    }

    .footer-section ul {
      list-style: none;
      padding: 0;
    }

    .footer-section a {
      color: white;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .footer-section a:hover {
      color: #f4e4bc;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      border-top: 1px solid rgba(255, 255, 255, 0.2);
      padding-top: 15px;
    }

    @media (max-width: 768px) {
      .footer-section {
        min-width: 100%;
      }
    }
  </style>
</head>

<body>
  <header>
    <div class="left">
      <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        class="lucide lucide-leaf w-8 h-8 text-primary mr-2" aria-hidden="true">
        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
      </svg>
      <p>Viva Organics</p>
    </div>
    <div class="menu-toggle">
      <div class="hamburger"></div>
    </div>
    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#benefits">Benefits</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      </ul>
    </nav>
  </header>
  <section id="home">
    <div class="bg-image"></div>
    <h1>
      Pure Argan Oil, Naturally Yours
    </h1>
    <pre>
      Discover the nourishing power of 100% organic
      argan oil for radiant skin and hair.
    </pre>
    <button class="learn-more">
      <p>Learn More</p>
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        class="lucide lucide-arrow-right ml-2 w-5 h-5" aria-hidden="true">
        <path d="M5 12h14"></path>
        <path d="m12 5 7 7-7 7"></path>
      </svg>
    </button>
  </section>
  <section id="about">
    <div>
      <div class="about-text">
        <h1>Our Heritage,Your <span>Beauty Ritual</span></h1>
        <p>
          Welcome to <strong> Viva Organics</strong>, where ancient Moroccan traditions meet modern wellness.
        </p>
        <p>
          Our story begins in 2007 in the heart of Marrakech, with the founding of our parent company, <strong>ORIENTAL
            GROUP</strong>. What started with a passion for one of nature's most precious gifts—<strong>100%
            pure</strong>, organic argan oil—has grown into a mission to share Morocco's rich beauty secrets with the
          world.
        </p>
        <p>
          As a leader in the Moroccan market, ORIENTAL GROUP has built its reputation on a foundation of purity,
          quality, and trust. We specialize in exporting premium cosmetic and essential products, with our argan oil
          celebrated in over 100 countries.
        </p>
      </div>
      <button class="explore">
        Explore more
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-arrow-right ml-2 w-5 h-5" aria-hidden="true">
          <path d="M5 12h14"></path>
          <path d="m12 5 7 7-7 7"></path>
        </svg>
      </button>
    </div>
    <div class="hammam-div">
      <img src="Beauté et Hygiène _ Astuces de Grand-Mère et soins cosmétiques naturels - Remèdes de Grand-Mere.jpeg"
        alt="Moroccan beauty products" class="hammam">
    </div>
  </section>
  <section id="benefits">
    <h1>Why Choose <span>Viva Organics</span></h1>
    <p class="why">Revitalize your beauty routine with the hydrating and anti-aging benefits of our ethically sourced
      argan oil.</p>
    <div class="Benifits-divs">
      <div class="benef">
        <img src="check-verified-03-svgrepo-com.svg" alt="Authenticity icon" class="svgs">
        <p style="font-weight: 700;">Authenticity</p>
        <p style="text-align: center;">We source our ingredients, like argan oil and ghassoul clay, directly from Morocco.</p>
      </div>

      <div class="benef">
        <img src="clean-hands-svgrepo-com.svg" alt="Purity icon" class="svgs">
        <p style="font-weight: 700;">Purity</p>
        <p style="text-align: center;">We offer a curated range of natural products, from nourishing oils to traditional black soap, crafted for purity and effectiveness.</p>
      </div>

      <div class="benef">
        <img src="engagement.png" alt="Dedication icon" class="svgs">
        <p style="font-weight: 700;">Dedication</p>
        <p style="text-align: center;">Your satisfaction is our driving force. We are committed to providing high-quality, natural products that you can trust.</p>
      </div>
    </div>
  </section>
  <!-- <section id="contact">
    <h1>Contact Us</h1>
    <div style="display: flex;flex-direction: column;gap: 20px; max-width: 400px; width: 100%;">
      <div class="contact-info">
        <svg class="contact-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path
            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
          </path>
        </svg>
        <div>
          <h3 class="contact-outile">Phone</h3>
          <p class="outile">+212 614-955626</p>
          <p class="outile">+212 614-952345</p>
        </div>
      </div>

      <div class="contact-info">
        <svg class="contact-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
          <polyline points="22,6 12,13 2,6"></polyline>
        </svg>
        <div>
          <h3 class="contact-outile">Email</h3>
          <p class="outile">imraneanounou37@gmail.com</p>
          <p class="outile">i.anounou0014@uca.ac.ma</p>
        </div>
      </div>

      <div class="map">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1015.9699360347821!2d-8.034426406489803!3d31.67654449498231!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdafed0049e3a905%3A0xdc4dbc1290075863!2sViva%20Marketing!5e0!3m2!1sen!2sma!4v1753529784016!5m2!1sen!2sma"
          width="100%" height="210" style="border:1px solid rgb(210, 210, 210);border-radius: 30px;box-shadow: 0 0 10px rgb(188, 188, 188);" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>

    <div class="contact-box">
      <form class="form" action="#" method="post">
        <h2>Contact Us</h2>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>
        <button type="submit">Send</button>
      </form>
    </div>
  </section>
   -->
  <section id="contact">

    <div style="display: flex;flex-direction: column;gap: 20px;">


      <div class="contact-info">
        <svg class="contact-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path
            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
          </path>
        </svg>
        <div>
          <h3 class="contact-outile">Phone</h3>
          <p class="outile">+212 614-955626</p>
          <p class="outile">+212 614-952345</p>
        </div>
      </div>


      <div class="contact-info">
        <svg class="contact-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
            <polyline points="22,6 12,13 2,6"></polyline>
          </svg>
        <div>
          <h3 class="contact-outile">Email</h3>
          <p class="outile">imraneanounou37@gmail.com</p>
          <p class="outile">i.anounou0014@uca.ac.ma</p>
        </div>
      </div>





      <div class="map">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1015.9699360347821!2d-8.034426406489803!3d31.67654449498231!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdafed0049e3a905%3A0xdc4dbc1290075863!2sViva%20Marketing!5e0!3m2!1sen!2sma!4v1753529784016!5m2!1sen!2sma"
          width="300" height="210" style="border:1px solid rgb(210, 210, 210);border-radius: 30px;box-shadow: 0 0 10px rgb(188, 188, 188);" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>


    </div>


    <div class="contact-box">
  <form class="form" action="process_form.php" method="POST">
    <h2>Contact Us</h2>
    
    
    
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
    
    
    <label for="message">Message</label>
    <textarea id="message" name="message" rows="5" required></textarea>
    
    <button type="submit">Send</button>
    <label for="honeypot" style="display: none;">Leave this field empty</label>
<input type="text" id="honeypot" name="honeypot" style="display: none;">
  </form>
</div>
  </section>
  <footer>
    <div class="footer-container">
      <!-- Company Info -->
      <div class="footer-section">
        <h3>Viva Organics</h3>
        <p>We bring you the finest in Moroccan beauty and wellness. Discover our 100% organic argan oil and more.</p>
      </div>

      <!-- Quick Links -->
      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#">Home</a></li>
          <li><a href="#about">About Us</a></li>
          <li><a href="#benefits">Benefits</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Details -->
      <div class="footer-section">
        <h4>Contact</h4>
        <p><strong>Phone:</strong> +212 614-955626</p>
        <p><strong>Email:</strong> vivaorganics.ma@gmail.com</p>
        <p><strong>Address:</strong> El Massar, Marrakech, Morocco</p>
      </div>

      <!-- Social Media -->
      <div class="footer-section">
        <h4>Follow Us</h4>
        <p>
          <a href="https://www.instagram.com/group_oriental/">Instagram</a> |
          <a href="https://www.facebook.com/grouporiental">Facebook</a> |
          <a href="#">LinkedIn</a>
        </p>
      </div>
    </div>

    <div class="footer-bottom">
      &copy; 2025 Viva Organics. All rights reserved.
    </div>
  </footer>

  <script>
    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('nav');
    
    menuToggle.addEventListener('click', () => {
      menuToggle.classList.toggle('active');
      nav.classList.toggle('active');
    });
    
    // Close menu when clicking on a link
    const navLinks = document.querySelectorAll('nav ul li a');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        menuToggle.classList.remove('active');
        nav.classList.remove('active');
      });
    });

    // Contact form submission
const contactForm = document.querySelector('.form');
if (contactForm) {
  contactForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(contactForm);
    const submitButton = contactForm.querySelector('button[type="submit"]');
    const originalButtonText = submitButton.textContent;
    
    try {
      submitButton.textContent = 'Sending...';
      submitButton.disabled = true;
      
      const response = await fetch(contactForm.action, {
        method: 'POST',
        body: formData
      });
      
      const result = await response.text();
      
      if (response.ok) {
        // Show success message
        alert(result);
        contactForm.reset();
      } else {
        // Show error message
        alert(result);
      }
    } catch (error) {
      alert('Network error. Please try again later.');
    } finally {
      submitButton.textContent = originalButtonText;
      submitButton.disabled = false;
    }
  });
}
  </script>
</body>
</html>