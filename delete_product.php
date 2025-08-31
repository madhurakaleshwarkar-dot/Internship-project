<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $query = "DELETE FROM products WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        // Product deleted
        header("Location: view_products.php"); // reloads the page
        exit();
    } else {
        echo "❌ Error deleting product: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Request!";
}
?>