<?php
include 'db.php';

$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Inventory Products</title>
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
      --btn-bg: linear-gradient(to right, #42a5f5, #1e88e5);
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

    .navbar-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .toggle-mode {
      background: rgba(255, 255, 255, 0.1);
      padding: 6px 12px;
      border-radius: 20px;
      cursor: pointer;
      color: #fff;
      font-size: 16px;
    }

    /* Dashboard Button */
    .btn-dashboard {
  background: linear-gradient(to right, #42a5f5, #1e88e5);
  color: #fff;
  padding: 6px 14px;
  border-radius: 20px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}

.btn-dashboard:hover {
  background: #1565c0;
  color: #fff;
}

    /* Product Cards */
    .product-card {
      border-radius: 20px;
      background: var(--card-bg-light);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s, box-shadow 0.3s, background 0.4s;
      overflow: hidden;
      border: 1px solid #e0e0e0;
    }

    body.dark .product-card {
      background: var(--card-bg-dark);
      border: 1px solid #37475a;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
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
      background: var(--btn-bg);
      color: white;
      font-weight: bold;
      border: none;
      transition: 0.3s;
    }

    .btn-order:hover {
      transform: scale(1.05);
      background: #1565c0;
    }

    body.dark .product-card:hover {
      box-shadow: 0 0 25px rgba(66, 165, 245, 0.3);
    }

    /* ✅ Fix text color in dark mode */
    body.dark .product-card .card-body,
    body.dark .product-card h6,
    body.dark .product-card p,
    body.dark .product-card strong {
      color: var(--text-dark) !important;
    }

    body.dark .product-card .text-muted {
      color: #d1d5db !important;
    }
  </style>
</head>
<body>

  <!-- 🧭 Navbar -->
  <div class="navbar">
    <h4>📦 View Products</h4>
    <div class="navbar-actions">
      <a href="dashboard.php" class="btn-dashboard"><i class="fas fa-home"></i> Dashboard</a>
      <div class="toggle-mode" onclick="toggleTheme()">🌙 / ☀️</div>
    </div>
  </div>

  <div class="container py-5">
    <h3 class="mb-4"><i class="fas fa-box-open"></i> Inventory Products</h3>
    <div class="row">
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($product = mysqli_fetch_assoc($result)): ?>
          <?php
            $stock = $product['stock'];
            $img = !empty($product['image']) ? $product['image'] : 'default.png';
          ?>
          <div class="col-md-3 mb-4">
            <div class="card product-card position-relative">
              <?php if ($stock < 5): ?>
                <div class="low-stock-badge">Low Stock</div>
              <?php endif; ?>
              <img src="images/<?php echo $img; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
              <div class="card-body">
                <h6 class="text-muted">Category: <?php echo $product['name']; ?></h6>
                <p class="card-text">
                  <strong>Model:</strong> <?php echo $product['model']; ?><br>
                  <strong>Price:</strong> ₹<?php echo $product['price']; ?><br>
                  <strong>Stock:</strong> <?php echo $stock; ?>
                </p>

                <!-- Order Now Button -->
                <a href="order.php?id=<?php echo $product['id']; ?>" class="btn btn-order w-100">
                  <i class="fas fa-shopping-cart"></i> Order Now
                </a>
                
                <!-- Delete Button -->
                <form method="POST" action="delete_product.php" onsubmit="return confirm('Are you sure you want to delete this product?');">
                  <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                  <button type="submit" class="btn btn-danger w-100 mt-2">
                    <i class="fas fa-trash"></i> Delete
                  </button>
                </form>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No products available.</p>
      <?php endif; ?>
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