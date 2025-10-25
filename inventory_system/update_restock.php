<?php
include 'db.php';

if(isset($_GET['id'])){
    $restock_id = $_GET['id'];
    $result = $conn->query("SELECT * FROM restocks WHERE restock_id = $restock_id");
    $restock = $result->fetch_assoc();
} else {
    die("Restock ID not specified");
}

$products = $conn->query("SELECT * FROM products");
$suppliers = $conn->query("SELECT * FROM suppliers");

if(isset($_POST['submit'])){
    $product_id = $_POST['product_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity = $_POST['quantity'];

    // Restore old stock
    $old_product_id = $restock['product_id'];
    $old_quantity = $restock['quantity'];
    $conn->query("UPDATE products SET quantity = quantity - $old_quantity WHERE product_id = $old_product_id");

    // Update restock
    $sql = "UPDATE restocks SET product_id=$product_id, supplier_id=$supplier_id, quantity=$quantity WHERE restock_id=$restock_id";
    if($conn->query($sql)){
        // Increase new product stock
        $conn->query("UPDATE products SET quantity = quantity + $quantity WHERE product_id = $product_id");
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating restock: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Restock</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1>Update Restock</h1>
<form method="post">
    Product:
    <select name="product_id">
        <?php while($row = $products->fetch_assoc()): ?>
            <option value="<?php echo $row['product_id']; ?>" <?php if($row['product_id']==$restock['product_id']) echo "selected"; ?>>
                <?php echo $row['product_name']; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    Supplier:
    <select name="supplier_id">
        <?php while($row = $suppliers->fetch_assoc()): ?>
            <option value="<?php echo $row['supplier_id']; ?>" <?php if($row['supplier_id']==$restock['supplier_id']) echo "selected"; ?>>
                <?php echo $row['supplier_name']; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    Quantity: <input type="number" name="quantity" value="<?php echo $restock['quantity']; ?>" min="1" required><br><br>

    <input type="submit" name="submit" value="Update Restock">
</form>
<br>
<a href="dashboard.php">Back to Dashboard</a>
</
