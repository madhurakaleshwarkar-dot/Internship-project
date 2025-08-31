<?php
session_start();
$username = isset($_SESSION['user']) ? $_SESSION['user'] : 'Guest';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Privacy & Data Policy - ElectroTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-light: #f5f7fa;
      --text-light: #333;
      --card-bg-light: #ffffff;

      --bg-dark: #121212;
      --text-dark: #f1f1f1;
      --card-bg-dark: #1e1e1e;
    }

    body {
      background-color: var(--bg-light);
      color: var(--text-light);
      font-family: 'Segoe UI', sans-serif;
      transition: background-color 0.3s, color 0.3s;
    }

    body.dark-mode {
      background-color: var(--bg-dark);
      color: var(--text-dark);
    }

    .navbar {
      background-color: #343a40;
      padding: 15px 30px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .dark-toggle {
      cursor: pointer;
      background: #555;
      border: none;
      padding: 5px 15px;
      color: white;
      border-radius: 20px;
      font-size: 14px;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
    }

    .card {
      background-color: var(--card-bg-light);
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
      transition: background-color 0.3s, color 0.3s;
    }

    /* Dark Mode Fix */
    body.dark-mode .card {
      background-color: var(--card-bg-dark);
      color: var(--text-dark);
    }

    body.dark-mode .card h2,
    body.dark-mode .card h4,
    body.dark-mode .card p,
    body.dark-mode .card li,
    body.dark-mode .card small {
      color: var(--text-dark) !important;
    }

    body.dark-mode .navbar h1 {
      color: var(--text-dark);
    }

    h2,
    h4 {
      font-weight: bold;
    }

    .card li {
      margin-bottom: 10px;
    }

    .btn-back {
      margin-bottom: 25px;
    }

    /* Button Fix in Dark Mode */
    body.dark-mode .btn-back {
      background-color: #444;
      color: #fff;
      border: none;
    }

    body.dark-mode .btn-back:hover {
      background-color: #666;
    }
  </style>
</head>

<body>

  <div class="navbar">
    <h1>🔒 Privacy Policy</h1>
    <button class="dark-toggle" onclick="toggleDarkMode()">🌙/☀️</button>
  </div>

  <div class="container">
    <a href="dashboard.php" class="btn btn-secondary btn-back">← Back to Dashboard</a>

    <div class="card">
      <h2>Privacy & Data Policy</h2>
      <p>Your privacy and data security are important to us. Here’s how we handle your data:</p>

      <h4>🔐 Data Safety</h4>
      <ul>
        <li>All product and user data is stored securely in our database.</li>
        <li>Only authenticated admin users can access the dashboard and sensitive information.</li>
        <li>No personal data is shared with third parties.</li>
      </ul>

      <h4>👁️ Who Can Access Your Data?</h4>
      <ul>
        <li>Only logged-in admin accounts can view, add, or update inventory items.</li>
        <li>Usernames and session details are stored temporarily and securely.</li>
      </ul>

      <h4>📦 Inventory Data</h4>
      <ul>
        <li>Inventory items are managed by admins only.</li>
        <li>No customer personal data is required for general inventory usage.</li>
      </ul>

      <h4>🔄 Updates</h4>
      <ul>
        <li>This policy may be updated periodically to improve transparency and compliance.</li>
      </ul>

      <p class="mt-4 text-muted"><small>Last Updated: <?php echo date("F Y"); ?></small></p>
    </div>
  </div>

  <script>
    // Dark Mode Toggle
    function toggleDarkMode() {
      const isDark = document.body.classList.toggle('dark-mode');
      localStorage.setItem('darkMode', isDark);
    }

    // Load saved theme
    window.onload = () => {
      const dark = localStorage.getItem('darkMode') === 'true';
      if (dark) document.body.classList.add('dark-mode');
    };
  </script>

</body>
</html>