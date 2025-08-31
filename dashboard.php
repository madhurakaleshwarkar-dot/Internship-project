<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit();
}
$username = $_SESSION['user'];

// ✅ include database connection
include 'db.php';

// ✅ Fetch total products
$sql = "SELECT COUNT(*) AS total FROM products";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_products = $row['total'];

// ✅ Fetch low stock items (stock < 5)
$sql_low = "SELECT COUNT(*) AS low FROM products WHERE stock < 5";
$result_low = mysqli_query($conn, $sql_low);
$row_low = mysqli_fetch_assoc($result_low);
$low_stock = $row_low['low'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Dashboard - Inventory App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    .container { max-width: 1000px; margin: 30px auto; }
    .card {
      border: none; border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      background-color: var(--card-bg-light);
      transition: background-color 0.3s;
    }
    body.dark-mode .card { background-color: var(--card-bg-dark); }
    .info-card {
      border-radius: 10px;
      padding: 20px;
      color: white;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .profile-box {
      display: flex;
      align-items: center;
      background-color: var(--card-bg-light);
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 25px;
      transition: background-color 0.3s;
    }
    body.dark-mode .profile-box { background-color: var(--card-bg-dark); }
    .profile-box img { width: 60px; border-radius: 50%; margin-right: 15px; }
    #sidePanel {
      position: fixed; top: 0; right: -300px;
      width: 280px; height: 100%; background-color: #343a40;
      color: white; padding: 20px;
      box-shadow: -4px 0 10px rgba(0, 0, 0, 0.2);
      transition: right 0.3s ease; z-index: 9999;
    }
    #sidePanel.open { right: 0; }
    body.dark-mode h5 { color: #ffffff !important; }
  </style>
</head>

<body>

  <!-- Header -->
  <div class="navbar">
    <h1>📦 Inventory Dashboard</h1>
    <button class="dark-toggle" onclick="toggleDarkMode()">🌙/☀️</button>
  </div>

  <div class="container">

    <!-- Show Info Sidebar Button -->
    <button class="btn btn-secondary mb-3" onclick="togglePanel()">Show More</button>

    <!-- Profile Info -->
    <div class="profile-box">
      <img src="https://png.pngtree.com/png-vector/20190326/ourmid/pngtree-vector-male-student-icon-png-image_864959.jpg" alt="User">
      <div>
        <strong><?php echo htmlspecialchars($username); ?></strong><br>
        <small>Administrator</small>
      </div>
      <a href="logout.php" class="btn btn-danger ms-auto">🚪 Logout</a>
    </div>

    <!-- Info Cards -->
    <div class="row mb-4">
      <div class="col-md-4">
        <a href="view_products.php" class="text-decoration-none">
          <div class="info-card bg-primary">
            <h3><?php echo $total_products; ?></h3>
            <p>Total Products</p>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <a href="low_stock.php" class="text-decoration-none">
          <div class="info-card bg-warning text-dark">
            <h3><?php echo $low_stock; ?></h3>
            <p>Low Stock Items</p>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <div class="info-card bg-success">
          <h3><?php echo date("d M Y"); ?></h3>
          <p>Today</p>
        </div>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="d-flex flex-wrap gap-3 mb-4">
      <a href="add_products.php" class="btn btn-success">➕ Add Product</a>
      <a href="view_products.php" class="btn btn-primary">📋 View Products</a>
      <a href="restock.php" class="btn btn-outline-success">📥 Restock Items</a>
    </div>

  </div>

  <!-- Donut Chart Card -->
  <div class="card p-4 mt-4" style="max-width: 400px; margin: auto;">
    <h5 class="text-center">📊 Inventory Category Distribution</h5>
    <canvas id="donutChart" width="300" height="300"></canvas>
  </div>

  <!-- Sidebar -->
  <div id="sidePanel">
    <h5 class="mb-3">📌 Quick Info</h5>
    <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
    <p>Inventory last updated: <strong><?php echo date("d M Y"); ?></strong></p>
    <hr style="border-color: rgba(255,255,255,0.3);">
    <a href="about.php" class="btn btn-outline-info w-100 mb-3">📖 About Us</a>
    <a href="faq.php" class="btn btn-outline-info w-100 mb-3">View FAQs</a>
    <a href="test.php" class="btn btn-outline-info w-100 mb-3">See What Users Say</a>
    <a href="privacy_policy.php" class="btn btn-outline-info w-100 mb-3">🔒 Privacy & Data Policy</a>
    <a href="location.php" class="btn btn-outline-info w-100 mb-3">📍 RoadMap</a>
    <a href="settings.php" class="btn btn-outline-light w-100 mb-3">⚙️ Settings</a>
    <button class="btn btn-sm btn-danger w-100" onclick="togglePanel()">Close Panel</button>
  </div>

  <!-- Scripts -->
  <script>
    function togglePanel() {
      document.getElementById("sidePanel").classList.toggle("open");
    }
    function toggleDarkMode() {
      const isDark = document.body.classList.toggle('dark-mode');
      localStorage.setItem('darkMode', isDark);
    }
    window.onload = () => {
      const dark = localStorage.getItem('darkMode') === 'true';
      if (dark) document.body.classList.add('dark-mode');
    };
  </script>

  <!-- Donut Chart Script -->
  <script>
    const donutCtx = document.getElementById('donutChart');
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Laptops', 'Mobiles', 'Accessories'],
        datasets: [{
          label: 'Product Distribution',
          data: [40, 35, 25],
          backgroundColor: ['#007bff', '#28a745', '#ffc107'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              color: document.body.classList.contains('dark-mode') ? '#fff' : '#000'
            }
          }
        }
      }
    });
  </script>

</body>
</html>