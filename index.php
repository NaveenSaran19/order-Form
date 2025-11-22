
<?php 
$page_title = "Edit Item";
include 'header.php'; 
?>


<!DOCTYPE html>
<html>
<head>
    <title>Product Order Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Product Purchase Order Form</h2>
    <form action="submit_order.php" method="POST">
        <div class="mb-3">
            <label for="customer_name" class="form-label">Customer Name</label>
            <input type="text" name="customer_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>
 
        <div class="mb-3">
            <label for="unit_price" class="form-label">Unit Price</label>
            <input type="number" name="unit_price"  class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="delivery_date" class="form-label">Preferred Delivery Date</label>
            <input type="date" name="delivery_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit Order</button>
    </form>
</div>
</body>
</html>
<?php 
$page_title = "Edit Item";
include 'footer.php'; 
?>
