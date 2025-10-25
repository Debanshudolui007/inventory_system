<?php
include 'db.php';

if(isset($_GET['id'])){
    $restock_id = $_GET['id'];

    // Get product and quantity before deleting
    $result = $conn->query("SELECT product_id, quantity FROM restocks WHERE restock_id = $restock_id");
    $restock = $result->fetch_assoc();

    // Reduce product stock
    $conn->query("UPDATE products SET quantity = quantity - {$restock['quantity']} WHERE product_id = {$restock['product_id']}");

    // Delete restock
    if($conn->query("DELETE FROM restocks WHERE restock_id = $restock_id")){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting restock: " . $conn->error;
    }
}
?>
