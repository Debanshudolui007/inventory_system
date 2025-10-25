<?php
include 'db.php';

// Fetch products and suppliers
$products = $conn->query("SELECT * FROM products");
$suppliers = $conn->query("SELECT * FROM suppliers");

// If form submitted, insert restock
if(isset($_POST['submit'])){
    $product_id = $_POST['product_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity = $_POST['quantity'];

    // Insert restock
    $conn->query("INSERT INTO restocks (product_id, supplier_id, restock_date, quantity)
                  VALUES ($product_id, $supplier_id, CURDATE(), $quantity)");

    // Update product stock
    $conn->query("UPDATE products SET quantity = quantity + $quantity WHERE product_id=$product_id");

    echo "Restock added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Restock</title>
    <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
    <h1>Add Restock</h1>
    <form method="post" action="">
        Product:
        <select name="product_id">
            <?php while($row = $products->fetch_assoc()): ?>
                <option value="<?php echo $row['product_id']; ?>">
                    <?php echo $row['product_name']; ?> (Stock: <?php echo $row['quantity']; ?>)
                </option>
            <?php endwhile; ?>
        </select><br><br>
        Supplier:
        <select name="supplier_id">
            <?php while($row = $suppliers->fetch_assoc()): ?>
                <option value="<?php echo $row['supplier_id']; ?>">
                    <?php echo $row['supplier_name']; ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>
        Quantity: <input type="number" name="quantity" value="1" min="1" required><br><br>
        <input type="submit" name="submit" value="Add Restock">
    </form>
    <br>
    <a href="index.php">Back to Products</a>
</body>
</html>
