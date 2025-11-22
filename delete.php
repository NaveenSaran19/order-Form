<?php
$conn = mysqli_connect("localhost", "root", "", "dborders");


if (isset($_GET['del'])) {
    $delete = ($_GET['del']);
    $sql = "DELETE FROM orders WHERE id = $delete";

    if (mysqli_query($conn, $sql)) {
        header("Location: submit_order.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
} else {
    echo "No ID provided for deletion.";
}
?>
