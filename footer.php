<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>footer</title>
  <style>
    /* Footer Styles */
    footer {
      background: linear-gradient(135deg, #2d5016, #1a340d);
      color: white;
      padding: 60px 30px 20px;
      font-size: 15px;
      line-height: 1.6;
      position: relative;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 40px;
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
      margin-bottom: 20px;
      font-size: 18px;
      position: relative;
      padding-bottom: 10px;
    }

    .footer-section h3::after,
    .footer-section h4::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 50px;
      height: 2px;
      background: #f4e4bc;
    }

    .logo {
      width: 30px;
    }

    .footer-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .footer-logo svg {
      flex-shrink: 0;
    }

    .footer-logo h3 {
      font-size: 22px;
      margin: 0;
      padding: 0;
    }

    .footer-logo h3::after {
      display: none;
    }

    .footer-section p {
      margin-bottom: 20px;
    }

    .footer-section ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-section li {
      margin-bottom: 12px;
    }

    .footer-section a {
      color: white;
      text-decoration: none;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .footer-section a:hover {
      color: #f4e4bc;
      transform: translateX(5px);
    }

    .footer-contact-item {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 15px;
    }

    .footer-contact-item svg {
      flex-shrink: 0;
    }

    .footer-social {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .footer-social a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(244, 228, 188, 0.1);
      transition: all 0.3s ease;
    }

    .footer-social a:hover {
      background: rgba(244, 228, 188, 0.2);
      transform: translateY(-3px);
    }




    .footer-newsletter a {
      background: #f4e4bc;
      color: #2d5016;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      justify-content: center;
      width: 100%;
    }

    .footer-newsletter a:hover {
      background: white;
    }

    .footer-payment {
      margin-top: 30px;
    }

    .payment-icons {
      display: flex;
      gap: 23px;
      margin-top: 10px;
    }

    .payment-icons img {
      opacity: 0.8;
      transition: all 0.3s ease;
    }

    .payment-icons img:hover {
      opacity: 1;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 50px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-legal {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 15px;
    }

    .footer-legal a {
      color: rgba(255, 255, 255, 0.7);
      font-size: 13px;
      transition: all 0.3s ease;
    }

    .footer-legal a:hover {
      color: #f4e4bc;
    }

    .footer-bottom p {
      color: rgba(255, 255, 255, 0.7);
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
    }

    .footer-bottom svg {
      color: #f4e4bc;
    }

    @media (max-width: 768px) {
      .footer-section {
        min-width: 100%;
      }

      .footer-container {
        gap: 30px;
      }

      .footer-legal {
        flex-direction: column;
        gap: 8px;
      }
    }
  </style>
</head>

<body>
  <footer>


    <div class="footer-container">
      <!-- Company Info -->
      <div class="footer-section">
        <div class="footer-logo">
          <img src="images/bio.png" alt="bioprogreen" class="logo">
          <h3>Viva Organics</h3>
        </div>
        <p>Bringing you the finest in Moroccan beauty and wellness with our 100% organic argan oil.</p>
        <div class="footer-newsletter">
          <a href="register.php">Subscribe</a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                fill="none" stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-chevron-right">
                <path d="m9 18 6-6-6-6" />
              </svg> Home</a></li>
          <li><a href="about.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                fill="none" stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-chevron-right">
                <path d="m9 18 6-6-6-6" />
              </svg> About Us</a></li>
          <li><a href="our-product.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                viewBox="0 0 24 24" fill="none" stroke="#f4e4bc" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" class="lucide lucide-chevron-right">
                <path d="m9 18 6-6-6-6" />
              </svg> Products</a></li>
          <li><a href="benefits.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                fill="none" stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-chevron-right">
                <path d="m9 18 6-6-6-6" />
              </svg> Benefits</a></li>
          <li><a href="contact.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                fill="none" stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-chevron-right">
                <path d="m9 18 6-6-6-6" />
              </svg> Contact</a></li>
        </ul>
      </div>

      <!-- Contact Details -->
      <div class="footer-section">
        <h4>Contact Us</h4>
        <div class="footer-contact-item">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-map-pin">
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
            <circle cx="12" cy="10" r="3" />
          </svg>
          <span>El Massar, Marrakech, Morocco</span>
        </div>
        <div class="footer-contact-item">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-phone">
            <path
              d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
          </svg>
          <span>+212 614-955626</span>
        </div>
        <div class="footer-contact-item">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail">
            <rect width="20" height="16" x="2" y="4" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
          </svg>
          <span>vivaorganics.ma@gmail.com</span>
        </div>
      </div>

      <!-- Social Media -->
      <div class="footer-section">
        <h4>Follow Us</h4>
        <div class="footer-social">
          <a href="https://www.facebook.com/grouporiental" aria-label="Facebook">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-facebook">
              <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
            </svg>
          </a>
          <a href="https://www.instagram.com/group_oriental/" aria-label="Instagram">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-instagram">
              <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
            </svg>
          </a>
          <a href="#" aria-label="Twitter">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-twitter">
              <path
                d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z" />
            </svg>
          </a>
          <a href="#" aria-label="LinkedIn">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="#f4e4bc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-linkedin">
              <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
              <rect width="4" height="12" x="2" y="9" />
              <circle cx="4" cy="4" r="2" />
            </svg>
          </a>
        </div>
        <div class="footer-payment">
          <h4>Payment Methods</h4>
          <div class="payment-icons">
            <img src="https://cdn-icons-png.flaticon.com/512/196/196578.png" alt="Visa" width="40">
            <img src="https://cdn-icons-png.flaticon.com/512/196/196561.png" alt="Mastercard" width="40">
            <img src="https://cdn-icons-png.flaticon.com/512/825/825454.png" alt="PayPal" width="40">
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-legal">
        <a href="policy.php">Privacy Policy</a>
        <a href="terms.php">Terms of Service</a>
        <a href="shipping.php">Shipping Policy</a>
        <a href="Returns&Refunds.php">Returns & Refunds</a>
      </div>
      <p>&copy; 2025 Viva Organics. All rights reserved.</p>
    </div>
  </footer>
</body>

</html>