<?php
include '../db.php'; // include the database connection

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $min_quantity = $_POST['min_quantity'];

    $sql = "INSERT INTO products (name, category, price, quantity, min_quantity)
            VALUES ('$name', '$category', '$price', '$quantity', '$min_quantity')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Product added successfully!</p>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Add Product</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Category: <input type="text" name="category"><br><br>
    Price: <input type="number" step="0.01" name="price"><br><br>
    Quantity: <input type="number" name="quantity"><br><br>
    Minimum Quantity: <input type="number" name="min_quantity"><br><br>
    <input type="submit" name="submit" value="Add Product">
</form>
