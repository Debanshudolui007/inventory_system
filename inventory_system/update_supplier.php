<?php
include 'db.php';

if(isset($_GET['id'])){
    $supplier_id = $_GET['id'];
    $result = $conn->query("SELECT * FROM suppliers WHERE supplier_id = $supplier_id");
    $supplier = $result->fetch_assoc();
} else {
    die("Supplier ID not specified");
}

if(isset($_POST['submit'])){
    $name = $_POST['supplier_name'];
    $contact = $_POST['contact_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE suppliers SET 
                supplier_name='$name',
                contact_name='$contact',
                phone='$phone',
                address='$address'
            WHERE supplier_id=$supplier_id";

    if($conn->query($sql)){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating supplier: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Supplier</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1>Update Supplier</h1>
<form method="post">
    Supplier Name: <input type="text" name="supplier_name" value="<?php echo $supplier['supplier_name']; ?>" required><br><br>
    Contact Name: <input type="text" name="contact_name" value="<?php echo $supplier['contact_name']; ?>" required><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $supplier['phone']; ?>"><br><br>
    Address: <input type="text" name="address" value="<?php echo $supplier['address']; ?>"><br><br>
    <input type="submit" name="submit" value="Update Supplier">
</form>
<br>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
