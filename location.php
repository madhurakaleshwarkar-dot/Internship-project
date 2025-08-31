<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Location - ElectroTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-light: #f4f4f4;
      --bg-dark: #121212;
      --card-bg-light: #ffffff;
      --card-bg-dark: #1e1e1e;
      --text-light: #333;
      --text-dark: #f1f1f1;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-light);
      transition: background-color 0.3s, color 0.3s;
    }

    body.dark {
      background-color: var(--bg-dark);
      color: var(--text-dark);
    }

    /* Navbar */
    .navbar {
      background-color: #1e293b;
      padding: 12px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    .navbar h4 {
      margin: 0;
      color: #fff;
    }

    .toggle-mode {
      background: rgba(255, 255, 255, 0.1);
      padding: 6px 14px;
      border-radius: 20px;
      cursor: pointer;
      color: #fff;
      font-size: 16px;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      background-color: var(--card-bg-light);
      transition: background-color 0.3s, color 0.3s;
    }

    body.dark .card {
      background-color: var(--card-bg-dark);
      color: var(--text-dark);
    }

    iframe {
      border-radius: 15px;
    }
  </style>
</head>
<body>

  <!-- 🧭 Navbar -->
  <div class="navbar">
    <h4>📍 Our Location</h4>
    <div class="toggle-mode" onclick="toggleTheme()">🌙 / ☀️</div>
  </div>

  <div class="container py-5">
    <h2 class="mb-4">ElectroTrack Office</h2>

    <div class="card p-4">
      <h5>🏢 Address</h5>
      <p>Shop No. 5, Electronics Market,<br>Bharti Vidyapeth, Pune, Maharashtra </p>

      <h5>📞 Contact</h5>
      <p><strong>Phone:</strong> +91 9876543210</p>

      <h5>⏰ Working Hours</h5>
      <p><strong>Mon - Sat:</strong> 10:00 AM to 7:00 PM</p>

      <!-- Google Map Embed -->
      <div class="mt-4">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3784.5585344517353!2d73.85290027496124!3d18.458342882623203!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2eab918857791%3A0x51187bf7e480ef69!2sBharati%20Vidyapeeth%20College%20of%20engineering!5e0!3m2!1sen!2sin!4v1753298875588!5m2!1sen!2sin"
          width="100%" height="400" frameborder="0" allowfullscreen></iframe>
      </div>
    </div>
  </div>

  <script>
    function toggleTheme() {
      document.body.classList.toggle('dark');
      localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
    }

    // Load saved theme on page load
    window.onload = () => {
      if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
      }
    };
  </script>
</body>
</html>