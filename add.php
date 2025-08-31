<?php
session_start();
$username = isset($_SESSION['user']) ? $_SESSION['user'] : 'Guest';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>About Us - ElectroTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    :root {
      --bg-light: #f0f4f8;
      --bg-dark: #1e293b;
      --card-bg-light: #ffffff;
      --card-bg-dark: #2d3e50;
      --text-light: #212529;
      --text-dark: #f1f1f1;
    }

    body {
      background: var(--bg-light);
      color: var(--text-light);
      font-family: 'Rajdhani', sans-serif;
      transition: background 0.3s, color 0.3s;
    }

    body.dark-mode {
      background: var(--bg-dark);
      color: var(--text-dark);
    }

    .navbar {
      background-color: var(--bg-dark);
      color: #fff;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 2;
      position: relative;
    }

    .navbar h4 {
      margin: 0;
      color: #fff;
    }

    .toggle-mode {
      background: rgba(255, 255, 255, 0.1);
      padding: 6px 12px;
      border-radius: 20px;
      cursor: pointer;
      color: #fff;
      font-size: 16px;
    }

    .video-section {
      position: relative;
      height: 100vh;
      overflow: hidden;
    }

    .video-section video {
      position: absolute;
      top: 0;
      left: 0;
      min-width: 100%;
      min-height: 100%;
      object-fit: cover;
      z-index: 0;
    }

    .video-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: 1;
    }

    .video-text {
      position: absolute;
      z-index: 2;
      text-align: center;
      color: white;
      width: 100%;
      top: 50%;
      transform: translateY(-50%);
    }

    .about-header {
      text-align: center;
      padding: 80px 20px 40px;
    }

    .about-header h1 {
      font-size: 80px;
      margin: 0;
    }

    .about-header hr {
      width: 200px;
      border: 5px solid #0a00c7ff;
      margin: 20px auto;
    }

    .about-box {
      height: 100%;
      background: var(--card-bg-light);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
    }

    .about-box i {
      font-size: 40px;
      margin-bottom: 20px;
      color: #42a5f5;
    }

    .about-box h3,
    .about-box h2 {
      font-weight: 800;
      margin-bottom: 20px;
      color: #333;
    }

    .about-box p {
      font-size: 16px;
      color: #333;
      line-height: 1.6;
    }

    body.dark-mode .about-box {
      background: var(--card-bg-dark);
      color: var(--text-dark);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    }

    body.dark-mode .about-box h3,
    body.dark-mode .about-box h2,
    body.dark-mode .about-box p {
      color: #f1f1f1;
    }
    .contact-box {
  background-color: #0c0c0c50;
  border-radius: 20px;
  padding: 30px;
  color: white;
  box-shadow: 0 10px 30px #2d2c2c80;
  transition: transform 0.3s ease;
}

.contact-box:hover {
  transform: translateY(-5px);
}

@media (max-width: 768px) {
  .contact-box .col-md-6 {
    margin-bottom: 20px;
  }
}

  </style>
</head>

<body>

  <!-- Navbar -->
  <div class="navbar">
    <h4>📖 About Us</h4>
    <div class="toggle-mode" onclick="toggleDarkMode()">🌙 / ☀️</div>
  </div>

  <!-- Video Background -->
  <div class="video-section">
    <video autoplay muted loop>
      <source src="images/bg-video.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="video-overlay"></div>
    <div class="video-text">
      <h1>"Track. Manage. Restock – All in One Place."</h1>
      <p>Effortless Inventory Management for Electronics</p>
    </div>
  </div>

  <!-- About Section -->
  <div class="about-header">
    <h1>OUR<br>STORY</h1>
    <hr>
  </div>

  <div class="container">
    <div class="row g-4 pb-5">
      <div class="col-md-6 col-lg-6">
        <div class="about-box h-100">
          <i class="fas fa-flag-checkered"></i>
          <h3>How we started</h3>
          <p>We began with a vision to simplify inventory management for small and medium electronics businesses. Our journey started with a team of passionate engineers and retail experts who understood the chaos of stock management — and built ElectroTrack to fix it.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-6">
        <div class="about-box h-100">
          <i class="fas fa-bolt"></i>
          <h3>Why Us?</h3>
          <p>This isn't just another inventory app — it's built to be fast, user-friendly, and tailored for electronics sellers. Whether you're tracking laptops or LEDs, We helps you manage stock, reduce waste, and make smart restocking decisions.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-6">
        <div class="about-box h-100">
          <h2>🎯 Our Mission</h2>
          <p>To streamline inventory tracking for electronics businesses by offering a simple, reliable, and efficient solution that saves time and reduces manual effort.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-6">
        <div class="about-box h-100">
          <h2>👁️ Our Vision</h2>
          <p>To become the go-to digital platform for electronics inventory management, empowering every shop and technician to operate smarter and faster.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Dark Mode Script -->
  <script>
    function toggleDarkMode() {
      const isDark = document.body.classList.toggle('dark-mode');
      localStorage.setItem('darkMode', isDark);
    }

    window.onload = () => {
      if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark-mode');
      }
    };
  </script>

 <!-- 🎨 Contact Info Box (Two Column Layout) -->
<div class="container-fluid mt-5">
  <div class="contact-box text-white rounded-4 shadow-lg">
    <h4 class="text-center mb-4">📬 Connect with Us</h4>
    <div class="row text-center fs-5">

      <!-- Left Column -->
      <div class="col-md-6 mb-3">
        <p><i class="bi bi-twitter text-info me-2"></i>@ElectroHubIndia</p>
        <p><i class="bi bi-instagram text-danger me-2"></i>@electrozone_store</p>
        <p><i class="bi bi-telegram text-info me-2"></i>@ElectroSupportBot</p>
      </div>

      <!-- Right Column -->
      <div class="col-md-6 mb-3">
        <p><i class="bi bi-facebook text-primary me-2"></i>facebook.com/ElectroMartOfficial</p>
        <p><i class="bi bi-envelope-fill text-warning me-2"></i>support@electroinventory.com</p>
        <p><i class="bi bi-telephone-fill text-success me-2"></i>+91 9876543210</p>
      </div>

    </div>
  </div>
</div>


</body>

</html>