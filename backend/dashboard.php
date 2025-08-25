<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Roboto', sans-serif;
      background: url('../image/tech1.jpeg') no-repeat center center/cover;
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      text-align: center;
      padding: 60px 20px 30px;
      background-color: rgba(0,0,0,0.5);
    }

    header h1 {
      font-size: 42px;
      margin-bottom: 15px;
    }

    header p {
      font-size: 20px;
      max-width: 800px;
      margin: 0 auto;
    }

    .carousel {
      max-width: 900px;
      margin: 40px auto;
      overflow: hidden;
      border-radius: 20px;
      position: relative;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }

    .slides {
      display: flex;
      width: 500%;
      animation: slide 20s infinite;
    }

    .slide {
      width: 100%;
      flex-shrink: 0;
      position: relative;
    }

    .slide img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      border-radius: 20px;
    }

    .slide-text {
      position: absolute;
      bottom: 30px;
      left: 30px;
      color: #fff;
      background-color: rgba(0,0,0,0.5);
      padding: 15px;
      border-radius: 10px;
    }

    @keyframes slide {
      0% { margin-left: 0; }
      20% { margin-left: 0; }
      25% { margin-left: -100%; }
      45% { margin-left: -100%; }
      50% { margin-left: -200%; }
      70% { margin-left: -200%; }
      75% { margin-left: -300%; }
      95% { margin-left: -300%; }
      100% { margin-left: -400%; }
    }

    footer {
      text-align: center;
      margin-top: auto;
      background-color: rgba(0, 0, 0, 0.7);
      padding: 20px;
      font-size: 18px;
    }

    footer a {
      color: #00d8ff;
      margin: 0 15px;
      text-decoration: none;
      transition: color 0.3s;
    }

    footer a:hover {
      color: #fff;
    }

    @media (max-width: 768px) {
      header h1 { font-size: 28px; }
      .slide-text { font-size: 14px; }
      footer { font-size: 16px; }
    }
  </style>
</head>
<body>

  <header>
    <h1>Welcome,  <?php echo $_SESSION['user']['fullname']; ?>!</h1>
    <p>Welcome to Fonex Dashboard - Here you manage your content and track updates easily.</p>
  </header>

  <div class="carousel">
    <div class="slides">
      <div class="slide">
        <img src="../image/tech5.jpeg" alt="Slide 1">
        <div class="slide-text">
          <h2>Welcome to Tech World</h2>
          <p>We bring innovation to your fingertips.</p>
        </div>
      </div>
      <div class="slide">
        <img src="../image/tech6.jpeg" alt="Slide 2">
        <div class="slide-text">
          <h2>Creative Design</h2>
          <p>Experience the power of modern graphics and visuals.</p>
        </div>
      </div>
      <div class="slide">
        <img src="../image/tech7.jpeg" alt="Slide 3">
        <div class="slide-text">
          <h2>Web & App Development</h2>
          <p>Smart solutions crafted for your digital journey.</p>
        </div>
      </div>
      <div class="slide">
        <img src="../image/tech8.jpeg" alt="Slide 4">
        <div class="slide-text">
          <h2>Reliable Services</h2>
          <p>Always at your service with full dedication.</p>
        </div>
      </div>
      <div class="slide">
        <img src="../image/tech5.jpeg" alt="Slide 5">
        <div class="slide-text">
          <h2>Fonex Future</h2>
          <p>Let's build your future, today.</p>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <a href="#">View Page</a>
    <a href="#">Change Password</a>
    <a href="#">Settings</a>
    <a href="logout.php">Logout</a>
  </footer>

</body>
</html>
