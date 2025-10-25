<?php
include 'db.php';

if(isset($_GET['id'])){
    $product_id = $_GET['id'];

    // Delete product
    if($conn->query("DELETE FROM products WHERE product_id = $product_id")){
        header("Location: dashboard.php"); // Redirect back to dashboard
        exit();
    } else {
        echo "Error deleting product: " . $conn->error;
    }
}
?>
