<?php
include 'db.php';

// Fetch suppliers for dropdown
$suppliers = $conn->query("SELECT * FROM suppliers");

// If form submitted, insert into database
if(isset($_POST['submit'])){
    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $supplier_id = $_POST['supplier_id'];

    $sql = "INSERT INTO products (product_name, category, quantity, price, supplier_id)
            VALUES ('$name','$category','$quantity','$price','$supplier_id')";
    if($conn->query($sql)){
        echo "Product added successfully!";
    } else {
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
    <h1>Add Product</h1>
    <form method="post" action="">
        Name: <input type="text" name="product_name" required><br><br>
        Category: <input type="text" name="category"><br><br>
        Quantity: <input type="number" name="quantity" value="0"><br><br>
        Price: <input type="number" step="0.01" name="price" value="0.00"><br><br>
        Supplier:
        <select name="supplier_id">
            <?php while($row = $suppliers->fetch_assoc()): ?>
                <option value="<?php echo $row['supplier_id']; ?>">
                    <?php echo $row['supplier_name']; ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>
        <input type="submit" name="submit" value="Add Product">
    </form>
    <br>
    <a href="index.php">Back to Products</a>
</body>
</html>
