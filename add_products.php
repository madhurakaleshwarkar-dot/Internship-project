<?php
include 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];
    $model = $_POST['model'];
    $image = $_POST['image']; // Just the image filename

    $sql = "INSERT INTO products (name, stock, price, model, image) 
            VALUES ('$name', '$stock', '$price', '$model', '$image')";

    if (mysqli_query($conn, $sql)) {
        // ✅ Redirect to dashboard after success
        header("Location: dashboard.php?msg=Product+added+successfully");
        exit();
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product - ElectroTrack</title>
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
      background: #28a745;
      color: #fff;
      padding: 6px 14px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-dashboard:hover {
      background: #218838;
      color: #fff;
    }

    /* Form Card */
    .form-card {
      background: var(--card-bg-light);
      padding: 35px;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      max-width: 600px;
      margin: 40px auto;
      transition: background 0.3s;
    }

    body.dark .form-card {
      background: var(--card-bg-dark);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    }

    .form-control:focus {
      border-color: #42a5f5;
      box-shadow: 0 0 0 0.2rem rgba(66, 165, 245, 0.25);
    }

    .btn-add {
      background: var(--btn-bg);
      color: white;
      font-weight: 500;
      transition: 0.3s;
      border: none;
    }

    .btn-add:hover {
      background: #1565c0;
    }
  </style>
</head>
<body>

  <!-- 🧭 Navbar -->
  <div class="navbar">
    <h4>➕ Add Product</h4>
    <div class="navbar-actions">
      <a href="dashboard.php" class="btn-dashboard"><i class="fas fa-home"></i> Dashboard</a>
      <div class="toggle-mode" onclick="toggleTheme()">🌙 / ☀️</div>
    </div>
  </div>

  <div class="form-card">
    <h3 class="text-center mb-4"><i class="fas fa-box-open"></i> Add New Product</h3>

    <?php if ($msg != ""): ?>
      <div class="alert alert-danger"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST" action="add_products.php">
      <div class="mb-3">
        <label>Category (Mobile, Laptop, etc.)</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Model</label>
        <input type="text" name="model" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Price (₹)</label>
        <input type="number" name="price" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Image Filename (e.g. samsung.png)</label>
        <input type="text" name="image" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-add w-100">
        <i class="fas fa-upload"></i> Add Product
      </button>
    </form>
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