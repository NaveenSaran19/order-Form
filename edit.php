<?php 
$page_title = "Edit Item";
include 'header.php'; 
?>
<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "dborders");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


// Check if edit mode is active
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    // Use prepared statement to fetch the order
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $customer_name = $row['customer_name'];
        $product_name = $row['product_name'];
        $quantity = $row['quantity'];
        $unit_price = $row['unit_price'];
        $delivery_date = $row['delivery_date'];
    } else {
        echo '<div class="alert alert-danger">Order not found!</div>';
        exit();
    }
    $stmt->close();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? '';
    $customer_name = $_POST['customer_name'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $quantity = $_POST['quantity'] ?? ''; 
    $unit_price = $_POST['unit_price'] ?? '';
    $delivery_date = $_POST['delivery_date'] ?? '';

    // Basic validation
    $stmt = $conn->prepare("UPDATE orders SET customer_name = ?, product_name = ?, quantity = ?, unit_price = ?, delivery_date = ? WHERE id = ?");
   
    $stmt->bind_param("ssidsi", $customer_name, $product_name, $quantity, $unit_price, $delivery_date, $id);
        if ($stmt->execute()) {
            header("Location: submit_order.php");
            exit();
        } else {
            echo '<div class="alert alert-danger">Operation failed: ' . $stmt->error . '</div>';
        }
        $stmt->close();
    }


$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Purchase Order Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2><?php echo !empty($id) ? 'Edit Order' : 'Create Order'; ?></h2>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
        <div class="mb-3">
            <label for="customer_name" class="form-label">Customer Name</label>
            <input type="text" name="customer_name" class="form-control" value="<?php echo htmlspecialchars($customer_name); ?>" required>
        </div>

        <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars($product_name); ?>" required>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?php echo htmlspecialchars($quantity); ?>" required>
        </div>

        <div class="mb-3">
            <label for="unit_price" class="form-label">Unit Price</label>
            <input type="number" name="unit_price" step="0.01" class="form-control" value="<?php echo htmlspecialchars($unit_price); ?>" required>
        </div>
        0

        <div class="mb-3">
            <label for="delivery_date" class="form-label">Preferred Delivery Date</label>
            <input type="date" name="delivery_date" class="form-control" value="<?php echo htmlspecialchars($delivery_date); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><?php echo !empty($id) ? 'Update Order' : 'Submit Order'; ?></button>
    </form>
</div>
</body>
</html>
<?php 
$page_title = "Edit Item";
include 'footer.php'; 
?>