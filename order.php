<?php
include 'db.php';
$showThankyou = false;
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
if(mysqli_num_rows($result) > 0){
    $product = mysqli_fetch_assoc($result);
}else{
    die("product not found.");
} 
} else{
    die("Invalid request.");
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $showThankyou = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Place Order - <?php echo $product['model']; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #e0f2f1);
      font-family: 'Segoe UI', sans-serif;
    }
    .order-card, .thanks-box{
        margin-top: 50px;
        border-radius: 20px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        padding: 30px;
    }
    .btn-confirm{
        background-Color :#4caf50;
        border: none;
        color:white;
        font-weight:600;
        transition:0.3s;
    }
    .btn-confirm:hover{
        background-Color:#388e3c;
        transform:scale(1.03);
    }
    img{
        max-height:200px;
        object-fit:contain;
    }
    .thanks-box{
        text-align:center;
        background-color:#ffffff;
    }
    .thanks-box h2{
        color:#4caf50;
    }
     </style>
</head>
<body>
  <div class="container">

    <?php if ($showThankyou): ?>
      <div class="thanks-box mx-auto col-md-6">
        <h2>✅ Order Placed Successfully!</h2>
        <p>Thank you for ordering <strong><?php echo $product['model']; ?></strong>.</p>
        <a href="view_products.php" class="btn btn-primary mt-3">← Back to Products</a>
      </div>
  <?php else:?>
    <div class="order-card bg-white p-4 mt-5">
        <h2 class="mb-4"> 🛒 Order Summary</h2>
        <div class="row align-items-center"> 
          <div class="col-md-5 text-center">
            <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid">
          </div>
          <div class="col-md-7">
            <h5>Category: <strong><?php echo $product['name']; ?></strong></h5>
            <p><strong>Model:</strong> <?php echo $product['model']; ?></p>
            <p><strong>Price:</strong> ₹<?php echo $product['price']; ?></p>
            <p><strong>Stock Available:</strong> <?php echo $product['stock']; ?></p>
   <?php if($product['stock'] > 0 ): ?>
    <form method="POST">
         <button type="submit" class="btn btn-confirm mt-3 px-4 py-2">Confirm Order</button>
              </form>
            <?php else: ?>
              <p class="text-danger fw-bold">Out of Stock</p>
            <?php endif; ?>
          </div>
        </div>
            </div>
            <?php endif; ?>
            </div>
            </body>
            </html>