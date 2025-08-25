
<?php
include 'backend/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $phone = '+255' . $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    // Prepare and insert
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, gender, phone, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fullname, $email, $gender, $phone, $password);

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<title>Registration Form</title>
<link rel="stylesheet" href="style.css">

<style>
.password-wrapper {
    position: relative;
  }

  .password-wrapper input[type="password"],
  .password-wrapper input[type="text"] {
    width: 100%;
    padding-right: 40px; /* space for the icon */
  }

  .toggle-password {
    position: absolute;
    top: 70%;
    right: 10px;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    font-size: 18px;
  }
</style>

</head>
<body>
<header class="header fadeInDown">
    <div class="logo fadeInLeft">
<h1 class="fnx-logo">FP</h1>
<h2 class="fnx-title">Fonex Platform</h2>
    </div>

    <!-- Hidden checkbox to toggle menu -->
    <input type="checkbox" id="menu-toggle" />

    <!-- Label for hamburger icon -->
    <label for="menu-toggle" class="menu-icon">&#9776;</label>

    <!-- Navigation Menu -->
    <nav class="nav fadeInRight">
      <ul>
        <li><a href="index.php"> Home</a></li>
        <li><a href="about.html"> About</a></li>
        <li><a href="contact.html"> Contact</a></li>
        <li class="dropdown">
        <a href="services.html" class="active">Services &#x25BC;</a>
        <ul class="dropdown-menu">
          <li><a href="services_pages/graphics.html">Graphics Design</a></li>
          <li><a href="services_pages/video.html">Video Editing</a></li>
          <li><a href="services_pages/webdev.html">Web Development</a></li>
          <li><a href="services_pages/uiux.html">App UI Design</a></li>
          <li><a href="services_pages/database.html">Database Systems</a></li>
          <li><a href="services_pages/automation.html">Automation Scripts</a></li>
          <li><a href="services_pages/cloud.html">Cloud Integration</a></li>
          <li><a href="services_pages/animation.html">UI Animation</a></li>
        </ul>
      </li>
      </ul>
    </nav>
  </header>

    <div class="form">
  <div class="form-container">
    <h2>User Registration</h2>

    <form method="POST" action="register.php">
      <!-- Full Name -->
      <div class="form-group">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required />
      </div>

      <!-- Email -->
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="example@example.com" required />
      </div>

      <div class="form-group">
        <label>Gender</label>
        <div class="gender-options">
          <label><input type="radio" name="gender" value="M" required /> Male</label>
          <label><input type="radio" name="gender" value="F" required /> Female</label>
        </div>
      </div>

      <div class="form-group phone-group">
        <label for="phone">Phone Number</label>
        <span>+255</span>
        <input type="tel" id="phone" name="phone" placeholder="7xxxxxxxx" pattern="[0-9]{9}" required />
      </div>
<div class="form-group password-wrapper">
  <label for="password">Password</label>
  <input type="password" id="password" name="password" required
    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$"
    title="Password must be at least 8 characters long and include uppercase, lowercase, number, and special character." />
  <button type="button" class="toggle-password" onclick="togglePasswordVisibility()">
    👁️
  </button>
</div>
      <div class="form-group">
        <button type="submit" class="register-btn">Register</button>
        <p class="olede" style="text-align: center; margin-top: 15px;">Already have an account?
      <a  href="backend/login.php">Login</a> 
            
      </p>
      </div>
    </form>
  </div>
  </div>

  <!-- foooter -->
  <footer class="footer">
        <div class="footer-section">
            <h3><i class="fa-solid fa-address-card"></i> About Us</h3>
                <p>We create modern, responsive, and user-friendly websites that combine creativity with cutting-edge technology.</p>
        </div>

        <div class="footer-section">
            <h3>Contact</h3>
            <p><i class="fa-solid fa-envelope"></i> fonex@gmail.com</p>
            <p><i class="fa-solid fa-phone"></i> +255 123 456 789</p>
        </div>

        <div class="footer-section">
            <h3>Follow Us</h3>
            <a href="https://www.facebook.com"><i class="fab fa-facebook"></i> Facebook</a><br>
            <a href="https://www.instagram.com"><i class="fab fa-instagram"></i> Instagram</a><br>
            <a href="https://www.twitter.com"><i class="fab fa-twitter"></i> Twitter</a>
        </div>
    </footer>

<script>
  function togglePasswordVisibility() {
    const passwordInput = document.getElementById("password");
    const toggleBtn = document.querySelector(".toggle-password");

    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      toggleBtn.textContent = "❌"; // switch to hide icon
    } else {
      passwordInput.type = "password";
      toggleBtn.textContent = "👁️"; // switch to show icon
    }
  }
</script>

</body>
</html>

