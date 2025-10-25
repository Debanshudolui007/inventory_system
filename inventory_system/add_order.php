<?php
include 'db.php';

// Fetch products for dropdown
$products = $conn->query("SELECT * FROM products");

// If form submitted, insert order
if(isset($_POST['submit'])){
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $customer_name = $_POST['customer_name'];

    // Get product price
    $price_result = $conn->query("SELECT price, quantity FROM products WHERE product_id=$product_id");
    $product = $price_result->fetch_assoc();
    $total_price = $product['price'] * $quantity;

    // Check if enough stock
    if($quantity > $product['quantity']){
        echo "Error: Not enough stock!";
    } else {
        // Insert order
        $conn->query("INSERT INTO orders (product_id, quantity, order_date, total_price, customer_name)
                     VALUES ($product_id, $quantity, CURDATE(), $total_price, '$customer_name')");

        // Update product stock
        $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE product_id=$product_id");

        echo "Order placed successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Order</title>
    <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
    <h1>Add Order</h1>
    <form method="post" action="">
        Product:
        <select name="product_id">
            <?php while($row = $products->fetch_assoc()): ?>
                <option value="<?php echo $row['product_id']; ?>">
                    <?php echo $row['product_name']; ?> (Stock: <?php echo $row['quantity']; ?>)
                </option>
            <?php endwhile; ?>
        </select><br><br>
        Quantity: <input type="number" name="quantity" value="1" min="1" required><br><br>
        Customer Name: <input type="text" name="customer_name" required><br><br>
        <input type="submit" name="submit" value="Place Order">
    </form>
    <br>
    <a href="index.php">Back to Products</a>
</body>
</html>
