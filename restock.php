<?php
include 'db.php';

// Handle form submission (update stock)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['product_id'];
    $new_stock = $_POST['new_stock'];

    $update = "UPDATE products SET stock = '$new_stock' WHERE id = '$id'";
    mysqli_query($conn, $update);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Restock Low Items</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --bg-light: #f0f4f8;
      --bg-dark: #1e293b;
      --text-light: #212529;
      --text-dark: #f1f1f1;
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
      padding: 12px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar h4 {
      margin: 0;
      color: #fff;
      font-weight: 600;
    }

    .navbar-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* Dashboard Button (blue) */
    .btn-dashboard {
      background: #0d6efd;
      color: #fff;
      padding: 6px 14px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-dashboard:hover {
      background: #084298;
      color: #fff;
    }

    /* Dark/Light Toggle */
    .toggle-mode {
      background: rgba(255, 255, 255, 0.15);
      padding: 6px 14px;
      border-radius: 20px;
      cursor: pointer;
      color: #fff;
      font-size: 16px;
      transition: 0.3s;
    }

    .toggle-mode:hover {
      background: rgba(255, 255, 255, 0.25);
    }
  </style>
</head>
<body>

  <!-- 🧭 Navbar -->
  <div class="navbar">
    <h4><i class="fas fa-box"></i> Restock Low Items</h4>
    <div class="navbar-actions">
      <a href="dashboard.php" class="btn-dashboard"><i class="fas fa-home"></i> Dashboard</a>
      <div class="toggle-mode" onclick="toggleTheme()">🌙 / ☀️</div>
    </div>
  </div>

  <div class="container mt-5">
    <h3 class="mb-4"><i class="fas fa-boxes-stacked"></i> Low Stock Products</h3>

    <?php
    $query = "SELECT * FROM products WHERE stock <= 5";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "<div class='alert alert-danger'>❌ Query failed: " . mysqli_error($conn) . "</div>";
    } elseif (mysqli_num_rows($result) == 0) {
        echo "<div class='alert alert-success'>🎉 All products are sufficiently stocked.</div>";
    } else {
        echo "<table class='table table-bordered'>
                <thead class='table-dark'>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Model</th>
                    <th>Current Stock</th>
                    <th>New Stock</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <form method='POST'>
                      <td>{$row['id']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['model']}</td>
                      <td class='text-danger fw-bold'>{$row['stock']}</td>
                      <td>
                        <input type='number' name='new_stock' min='1' class='form-control' required>
                        <input type='hidden' name='product_id' value='{$row['id']}'>
                      </td>
                      <td><button type='submit' class='btn btn-success'>Update</button></td>
                    </form>
                  </tr>";
        }
        echo "</tbody></table>";
    }
    ?>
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