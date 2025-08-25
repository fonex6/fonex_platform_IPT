<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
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
  <title>User Login</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    body {
      background-color: #101820;
      font-family: Arial, sans-serif;
      color: #fff;
      margin: 0;
      padding: 0;
    }

    .form1 {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .form-container {
      background-color: #1e2a38;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      margin-bottom: 5px;
    }

    .form-group input[type="email"],
    .form-group input[type="password"] {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: none;
    }

    .login-btn {
      background-color: #4CAF50;
      color: white;
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .login-btn:hover {
      background-color: #45a049;
    }

    p {
      text-align: center;
      margin-top: 10px;
    }

    a {
      color: #4CAF50;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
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
        <li><a href="/platform/index.html"> Home</a></li>
        <li><a href="../about.html"> About</a></li>
        <li><a href="../contact.html"> Contact</a></li>
        <li class="dropdown">
        <a href="../services.html" class="active">Services &#x25BC;</a>
        <ul class="dropdown-menu">
          <li><a href="../services_pages/graphics.html">Graphics Design</a></li>
          <li><a href="../services_pages/video.html">Video Editing</a></li>
          <li><a href="../services_pages/webdev.html">Web Development</a></li>
          <li><a href="../services_pages/uiux.html">App UI Design</a></li>
          <li><a href="../services_pages/database.html">Database Systems</a></li>
          <li><a href="../services_pages/automation.html">Automation Scripts</a></li>
          <li><a href="../services_pages/cloud.html">Cloud Integration</a></li>
          <li><a href="../services_pages/animation.html">UI Animation</a></li>
        </ul>
      </li>
      </ul>
    </nav>
  </header>


  <div class="form">
    <div class="form-container">
      <h2>User Login</h2>
      <?php if (!empty($error)) { echo "<div class='error'>$error</div>"; } ?>
      <form method="POST" action="login.php">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" placeholder="example@example.com" required />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required />
        </div>
        <div class="form-group">
          <button type="submit" class="login-btn">Login</button>
        </div>
        <p>Don't have an account? <a href="../register.php">Register</a></p>
      </form>
    </div>
  </div>

<!-- foooter -->
  <footer class="footer">
        <div class="footer-section">
            <h3><i class="fa-solid fa-address-card"></i> About Us</h3>
            <p>We create cool websites.</p>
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

</body>
</html>
