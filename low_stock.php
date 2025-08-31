<?php
include 'db.php';

// Fetch products with low stock
$query = "SELECT * FROM products WHERE stock < 5";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Low Stock Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-light: #f0f4f8;
      --bg-dark: #1e293b;
      --card-bg-light: #ffffff;
      --card-bg-dark: #2d3e50;
      --text-light: #212529;
      --text-dark: #f1f1f1;
      --badge-red: #e53935;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: var(--bg-light);
      color: var(--text-light);
      transition: background 0.4s, color 0.4s;
    }

    body.dark {
      background: var(--bg-dark);
      color: var(--text-dark);
    }

    /* Navbar */
    .navbar {
      background-color: var(--bg-dark);
      color: #fff;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar h4 {
      margin: 0;
      color: #fff;
    }

    .nav-buttons {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .toggle-mode {
      background: rgba(255, 255, 255, 0.1);
      padding: 6px 12px;
      border-radius: 20px;
      cursor: pointer;
      color: #fff;
      font-size: 16px;
    }

    .btn-dashboard {
      background: #0d6efd;
      color: white;
      font-weight: bold;
      padding: 6px 15px;
      border-radius: 20px;
      text-decoration: none;
      transition: 0.3s;
    }

    .btn-dashboard:hover {
      background: #084298;
      color: #fff;
    }

    /* Product card */
    .product-card {
      border-radius: 20px;
      background: var(--card-bg-light);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s, box-shadow 0.3s, background 0.4s, color 0.4s;
      overflow: hidden;
      border: 1px solid #e0e0e0;
      color: var(--text-light);
    }

    body.dark .product-card {
      background: var(--card-bg-dark);
      border: 1px solid #37475a;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
      color: var(--text-dark);
    }

    .product-card h6,
    .product-card p,
    .product-card strong {
      color: inherit; /* ✅ Text adapts with theme */
    }

    .product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    }

    .card-img-top {
      height: 180px;
      object-fit: contain;
      padding: 10px;
      background-color: #fff;
      border-bottom: 1px solid #ddd;
    }

    .low-stock-badge {
      position: absolute;
      top: 10px;
      right: 10px;
      background: var(--badge-red);
      color: white;
      padding: 6px 14px;
      border-radius: 15px;
      font-size: 0.75rem;
      font-weight: bold;
      z-index: 1;
    }

    .btn-order {
      background: #e53935;
      color: white;
      font-weight: bold;
      border: none;
      transition: 0.3s;
    }

    .btn-order:hover {
      transform: scale(1.05);
      background: #b71c1c;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <h4>⚠️ Low Stock Products</h4>
    <div class="nav-buttons">
      <a href="dashboard.php" class="btn-dashboard"><i class="fas fa-home"></i> Dashboard</a>
      <div class="toggle-mode" onclick="toggleTheme()">🌙 / ☀️</div>
    </div>
  </div>

  <div class="container py-5">
    <h3 class="mb-4"><i class="fas fa-box-open"></i> Products Below Minimum Stock</h3>
    <div class="row">
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($product = mysqli_fetch_assoc($result)): ?>
          <div class="col-md-3 mb-4">
            <div class="card product-card position-relative">
              <div class="low-stock-badge">Low Stock</div>
              <img src="images/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
              <div class="card-body">
                <h6 class="text-muted"><?php echo $product['name']; ?></h6>
                <p class="card-text">
                  <strong>Model:</strong> <?php echo $product['model']; ?><br>
                  <strong>Price:</strong> ₹<?php echo $product['price']; ?><br>
                  <strong>Stock:</strong> <?php echo $product['stock']; ?>
                </p>
                <a href="order.php?id=<?php echo $product['id']; ?>" class="btn btn-order w-100">
                  <i class="fas fa-shopping-cart"></i> Order Now
                </a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-success text-center">🎉 All products are in good stock!</p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    function toggleTheme() {
      document.body.classList.toggle('dark');
      localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
    }

    // Load saved theme
    window.onload = () => {
      if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
      }
    };
  </script>

</body>
</html>