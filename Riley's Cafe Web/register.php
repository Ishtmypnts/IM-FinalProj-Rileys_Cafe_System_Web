<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register — Riley's Cafe</title>
  <meta name="description" content="Create an account at Riley's Cafe." />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/register.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet">
</head>

<body>

  <!-- HEADER / NAVIGATION -->
  <header class="header">
    <div class="container header-inner">
      <a href="index.html" class="logo">
        <img src="image/logo2.png" alt="Riley's Cafe Logo" width="180" height="60">
      </a>

      <nav class="nav">
        <ul class="nav-list">
          <li><a href="index.php" class="nav-link">Home</a></li>
          <li><a href="menu.php" class="nav-link">Menu</a></li>
          <li><a href="reviews.php" class="nav-link">Reviews</a></li>
          <li><a href="login.php" class="nav-link">Login</a></li>
          <li>
            <a href="order.php" class="nav-link btn-order">Order Now</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- PAGE HERO -->
  <section class="page-header section-padding">
    <div class="container">
      <h1 class="page-title">Register</h1>
      <p class="section-subtitle">Join our community and enjoy exclusive perks</p>
    </div>
  </section>

  <!-- REGISTER SECTION -->
  <section class="register-section">
    <div class="container">
      <div class="register-box">
        <form action="php/register.php" method="POST" class="register-form">
          <div class="form-row">
            <div class="form-group half">
              <label for="firstname">First Name</label>
              <input type="text" id="firstname" name="firstname" placeholder="" required>
            </div>
            <div class="form-group half">
              <label for="middlename">Middle Name</label>
              <input type="text" id="middlename" name="middlename" placeholder="Optional">
            </div>
            <div class="form-group half">
              <label for="lastname">Last Name</label>
              <input type="text" id="lastname" name="lastname" placeholder="" required>
            </div>
          </div>

          <div class="form-group">
            <label>Gender</label>
            <div class="radio-group">
              <label class="radio-label">
                <input type="radio" name="gender" value="Male"> Male
              </label>
              <label class="radio-label">
                <input type="radio" name="gender" value="Female"> Female
              </label>
            </div>
          </div>

          <div class="form-group">
            <label>Birthdate</label>
            <div class="birthdate-group">
              <select name="birth_month" id="birth_month" required>
                <option value="" disabled selected>MM</option>
                <option value="01">January</option>
                <option value="02">February</option>
                <option value="03">March</option>
                <option value="04">April</option>
                <option value="05">May</option>
                <option value="06">June</option>
                <option value="07">July</option>
                <option value="08">August</option>
                <option value="09">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
              </select>
              <select name="birth_day" id="birth_day" required>
                <option value="" disabled selected>DD</option>
                <!-- Generating simplified 1-31 options for brevity, usually JS handles this better but hardcoded is ok for static -->
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
                <option value="13">13</option>
                <option value="14">14</option>
                <option value="15">15</option>
                <option value="16">16</option>
                <option value="17">17</option>
                <option value="18">18</option>
                <option value="19">19</option>
                <option value="20">20</option>
                <option value="21">21</option>
                <option value="22">22</option>
                <option value="23">23</option>
                <option value="24">24</option>
                <option value="25">25</option>
                <option value="26">26</option>
                <option value="27">27</option>
                <option value="28">28</option>
                <option value="29">29</option>
                <option value="30">30</option>
                <option value="31">31</option>
              </select>
              <select name="birth_year" id="birth_year" required>
                <option value="" disabled selected>YYYY</option>
                <!-- Simple range -->
                <option value="2010">2010</option>
                <option value="2009">2009</option>
                <option value="2008">2008</option>
                <option value="2007">2007</option>
                <option value="2006">2006</option>
                <option value="2005">2005</option>
                <option value="2004">2004</option>
                <option value="2003">2003</option>
                <option value="2002">2002</option>
                <option value="2001">2001</option>
                <option value="2000">2000</option>
                <option value="1999">1999</option>
                <option value="1998">1998</option>
                <option value="1997">1997</option>
                <option value="1996">1996</option>
                <option value="1995">1995</option>
                <option value="1994">1994</option>
                <option value="1993">1993</option>
                <option value="1992">1992</option>
                <option value="1991">1991</option>
                <option value="1990">1990</option>
                <option value="1989">1989</option>
                <option value="1988">1988</option>
                <option value="1987">1987</option>
                <option value="1986">1986</option>
                <option value="1985">1985</option>
                <option value="1980">1980</option>
                <option value="1970">1970</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="e.g. 0917 123 4567" required>
          </div>

          <div class="form-group">
            <label for="email">Email Address <span class="optional">(Important)</span></label>
            <input type="email" id="email" name="email" placeholder="Enter your email">
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Create a password" required>
          </div>

          <div class="form-group">
            <label for="confirm-password">Confirm Password</label>
            <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password"
              required>
          </div>

          <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <div class="login-link">
          <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-grid">

      <div class="footer-col">
        <h4>Visit Us</h4>
        <p>Purok-5, Parang<br>Jose Panganiban, Camarines Norte</p>
      </div>

      <div class="footer-col">
        <h4>Contact Us</h4>
        <p>0926 029 4642</p>
        <p>rileycafe@gmail.com</p>
      </div>

      <div class="footer-col">
        <h4>Hours</h4>
        <p>Monday – Friday: 7:00 AM – 9:00 PM</p>
        <p>Saturday – Sunday: 8:00 AM – 10:00 PM</p>
      </div>

      <div class="footer-col">
        <h4>Follow Us</h4>
        <div class="social-icons">
          <a href="#" aria-label="Facebook">
            <svg xmlns="https://www.facebook.com/profile.php?id=100089683431533" viewBox="0 0 24 24">
              <path
                d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10.05 10.05 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z" />
            </svg>
          </a>
          <a href="#" aria-label="Instagram">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path
                d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 3.6 7.6v8.8C3.6 18.4 5.6 20 7.6 20h8.8a3.6 3.6 0 0 0 4-3.6V7.6C20.4 5.6 18.8 4 16.8 4H7.6m4.4 3.6a4.4 4.4 0 1 1 0 8.8 4.4 4.4 0 0 1 0-8.8m0 1.6a2.8 2.8 0 1 0 0 5.6 2.8 2.8 0 0 0 0-5.6m5.8-5.6a1.4 1.4 0 1 1 0 2.8 1.4 1.4 0 0 1 0-2.8" />
            </svg>
          </a>
          <a href="#" aria-label="TikTok">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path
                d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>© 2026 Riley's Cafe. All rights reserved.</p>
    </div>
  </footer>

  <script src="js/auth.js?v=2"></script>
</body>

</html>