<?php
include 'db.php';

if(isset($_GET['id'])){
    $product_id = $_GET['id'];

    // Fetch existing product data
    $result = $conn->query("SELECT * FROM products WHERE product_id = $product_id");
    $product = $result->fetch_assoc();
}

if(isset($_POST['submit'])){
    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $supplier_id = $_POST['supplier_id'];

    // Update product
    $sql = "UPDATE products SET 
                product_name='$name', 
                category='$category', 
                quantity=$quantity, 
                price=$price, 
                supplier_id=$supplier_id
            WHERE product_id=$product_id";

    if($conn->query($sql)){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating product: " . $conn->error;
    }
}

// Fetch suppliers for dropdown
$suppliers = $conn->query("SELECT * FROM suppliers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h1>Update Product</h1>
    <form method="post" action="">
        Name: <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required><br><br>
        Category: <input type="text" name="category" value="<?php echo $product['category']; ?>"><br><br>
        Quantity: <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>"><br><br>
        Price: <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>"><br><br>
        Supplier:
        <select name="supplier_id">
            <?php while($row = $suppliers->fetch_assoc()): ?>
                <option value="<?php echo $row['supplier_id']; ?>" 
                    <?php if($row['supplier_id']==$product['supplier_id']) echo "selected"; ?>>
                    <?php echo $row['supplier_name']; ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>
        <input type="submit" name="submit" value="Update Product">
    </form>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
