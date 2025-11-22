<?php 
$page_title = "Edit Item";
include 'header.php'; 
?>
<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dborders"; // Replace with your database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and capture form data
    $customer_name = $_POST['customer_name'];
    $product_name = $_POST['product_name'];
    $quantity = $_POST['quantity'];
    $unit_price = $_POST['unit_price'];
    $delivery_date =  $_POST['delivery_date'];

    // Insert data into the database
    $sql = "INSERT INTO orders (customer_name, product_name, quantity, unit_price, delivery_date)
            VALUES ('$customer_name', '$product_name', $quantity, $unit_price, '$delivery_date')";

    if (!mysqli_query($conn, $sql)) {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Summary</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Orders</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Customer Name</th>
                <th scope="col">Product Name</th>
                <th scope="col">Quantity</th>
                <th scope="col">Unit Price</th>
                <th scope="col">Delivery Date</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Fetch all orders from the database
        $sql = "SELECT * FROM orders";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row["id"];
                $customer_name = htmlspecialchars($row["customer_name"]);
                $product_name = htmlspecialchars($row["product_name"]);
                $quantity = htmlspecialchars($row["quantity"]);
                $unit_price = htmlspecialchars($row["unit_price"]);
                $delivery_date = htmlspecialchars($row["delivery_date"]);
        ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $customer_name; ?></td>
                    <td><?php echo $product_name; ?></td>
                    <td><?php echo $quantity; ?></td>
                    <td><?php echo $unit_price; ?></td>
                    <td><?php echo $delivery_date; ?></td>
                    <td>
                       <div>
                            <a href="edit.php?edit=<?php echo $id; ?>" class="btn btn-success">Edit</a>
                            <a href="delete.php?del=<?php echo $id; ?>" class="btn btn-danger">Delete</a>
                        </div>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='7'>No orders found.</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-primary">Back to Form</a>
</div>
</body>
</html>

<?php
// Close the database connection
mysqli_close($conn);
?>

<?php 
$page_title ="Edit Item";
include 'footer.php'; 
?>