<?php
include 'db.php';

if(isset($_GET['id'])){
    $order_id = $_GET['id'];

    // Get product and quantity before deleting
    $result = $conn->query("SELECT product_id, quantity FROM orders WHERE order_id = $order_id");
    $order = $result->fetch_assoc();

    // Restore product stock
    $conn->query("UPDATE products SET quantity = quantity + {$order['quantity']} WHERE product_id = {$order['product_id']}");

    // Delete order
    if($conn->query("DELETE FROM orders WHERE order_id = $order_id")){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting order: " . $conn->error;
    }
}
?>
