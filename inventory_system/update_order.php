<?php
include 'db.php';

if(isset($_GET['id'])){
    $order_id = $_GET['id'];
    $result = $conn->query("SELECT * FROM orders WHERE order_id = $order_id");
    $order = $result->fetch_assoc();
} else {
    die("Order ID not specified");
}

$products = $conn->query("SELECT * FROM products");

if(isset($_POST['submit'])){
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $customer_name = $_POST['customer_name'];

    // Restore old stock
    $old_product_id = $order['product_id'];
    $old_quantity = $order['quantity'];
    $conn->query("UPDATE products SET quantity = quantity + $old_quantity WHERE product_id = $old_product_id");

    // Fetch new product price
    $res = $conn->query("SELECT price FROM products WHERE product_id = $product_id");
    $product = $res->fetch_assoc();
    $total_price = $product['price'] * $quantity;

    // Update order
    $sql = "UPDATE orders SET product_id=$product_id, quantity=$quantity, total_price=$total_price, customer_name='$customer_name' WHERE order_id=$order_id";
    if($conn->query($sql)){
        // Reduce new product stock
        $conn->query("UPDATE products SET quantity = quantity - $quantity WHERE product_id = $product_id");
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating order: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Order</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1>Update Order</h1>
<form method="post">
    Product:
    <select name="product_id">
        <?php while($row = $products->fetch_assoc()): ?>
            <option value="<?php echo $row['product_id']; ?>" <?php if($row['product_id']==$order['product_id']) echo "selected"; ?>>
                <?php echo $row['product_name']; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    Quantity: <input type="number" name="quantity" value="<?php echo $order['quantity']; ?>" min="1" required><br><br>
    Customer Name: <input type="text" name="customer_name" value="<?php echo $order['customer_name']; ?>" required><br><br>
    <input type="submit" name="submit" value="Update Order">
</form>
<br>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
