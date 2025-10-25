<a href="add_supplier.php">Add Supplier</a> | 
<a href="add_product.php">Add Product</a> | 
<a href="add_order.php">Add Order</a> | 
<a href="add_restock.php">Add Restock</a>
<br><br>
<?php
include 'db.php'; // connect to database

// Fetch products
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
</head>
<body>
    <h1>Products</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th><th>Name</th><th>Category</th><th>Quantity</th><th>Price</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['product_id']; ?></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['price']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

