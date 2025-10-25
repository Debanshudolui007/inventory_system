<?php
include 'db.php';

// If form submitted, insert into database
if(isset($_POST['submit'])){
    $name = $_POST['supplier_name'];
    $contact = $_POST['contact_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO suppliers (supplier_name, contact_name, phone, address) 
            VALUES ('$name','$contact','$phone','$address')";
    if($conn->query($sql)){
        echo "Supplier added successfully!";
    } else {
        echo "Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Supplier</title>
    <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
    <h1>Add Supplier</h1>
    <form method="post" action="">
        Name: <input type="text" name="supplier_name" required><br><br>
        Contact Name: <input type="text" name="contact_name"><br><br>
        Phone: <input type="text" name="phone"><br><br>
        Address: <input type="text" name="address"><br><br>
        <input type="submit" name="submit" value="Add Supplier">
    </form>
    <br>
    <a href="index.php">Back to Products</a>
</body>
</html>
