<?php
include 'db.php';

if(isset($_GET['id'])){
    $supplier_id = $_GET['id'];

    // Delete supplier
    if($conn->query("DELETE FROM suppliers WHERE supplier_id = $supplier_id")){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting supplier: " . $conn->error;
    }
}
?>
