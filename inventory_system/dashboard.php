<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Inventory System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>

<div class="container mt-4">
    <h1 class="mb-4">Inventory Management Dashboard</h1>

    <!-- SUPPLIERS -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h4>Suppliers</h4>
            <a href="add_supplier.php" class="btn btn-light btn-sm">Add New</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
                <?php
                $suppliers = $conn->query("SELECT * FROM suppliers");
                $sn = 1;
                while($row = $suppliers->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $row['supplier_name']; ?></td>
                    <td><?php echo $row['contact_name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td>
                        <a href="update_supplier.php?id=<?php echo $row['supplier_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_supplier.php?id=<?php echo $row['supplier_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- PRODUCTS -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-success text-white">
            <h4>Products</h4>
            <a href="add_product.php" class="btn btn-light btn-sm">Add New</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Supplier</th>
                    <th>Actions</th>
                </tr>
                <?php
                $products = $conn->query("SELECT p.*, s.supplier_name FROM products p LEFT JOIN suppliers s ON p.supplier_id=s.supplier_id");
                $sn = 1;
                while($row = $products->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['supplier_name']; ?></td>
                    <td>
                        <a href="update_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- ORDERS -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-info text-white">
            <h4>Orders</h4>
            <a href="add_order.php" class="btn btn-light btn-sm">Add New</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Customer</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
                <?php
                $orders = $conn->query("SELECT o.*, p.product_name FROM orders o LEFT JOIN products p ON o.product_id=p.product_id");
                $sn = 1;
                while($row = $orders->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['total_price']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['order_date']; ?></td>
                    <td>
                        <a href="update_order.php?id=<?php echo $row['order_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_order.php?id=<?php echo $row['order_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- RESTOCKS -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-warning text-dark">
            <h4>Restocks</h4>
            <a href="add_restock.php" class="btn btn-dark btn-sm">Add New</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Supplier</th>
                    <th>Quantity</th>
                    <th>Restock Date</th>
                    <th>Actions</th>
                </tr>
                <?php
                $restocks = $conn->query("SELECT r.*, p.product_name, s.supplier_name 
                                          FROM restocks r 
                                          LEFT JOIN products p ON r.product_id=p.product_id
                                          LEFT JOIN suppliers s ON r.supplier_id=s.supplier_id");
                $sn = 1;
                while($row = $restocks->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['supplier_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['restock_date']; ?></td>
                    <td>
                        <a href="update_restock.php?id=<?php echo $row['restock_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_restock.php?id=<?php echo $row['restock_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS (Optional if you want collapsible navbar or other features) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
