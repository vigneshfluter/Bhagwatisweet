<?php
include 'db.php'; // DB connection
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Order - Admin</title>
</head>
<body>
<h2>Add New Order</h2>

<form method="post" action="">
    <label>User Name:</label><br>
    <input type="text" name="user_name" required><br><br>

    <label>Contact:</label><br>
    <input type="text" name="contact" required><br><br>

    <label>Payment Type:</label><br>
    <select name="payment_type" required>
        <option value="Cash">Cash</option>
        <option value="Card">Card</option>
        <option value="UPI">UPI</option>
    </select><br><br>

    <label>Status:</label><br>
    <select name="status" required>
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
        <option value="Cancelled">Cancelled</option>
    </select><br><br>

    <label>Product Name / Details:</label><br>
    <textarea name="product_name" rows="4" cols="50" required></textarea><br><br>

    <label>Total Amount:</label><br>
    <input type="number" step="0.01" name="total" required><br><br>

    <input type="submit" name="submit" value="Add Order">
</form>

<?php
if(isset($_POST['submit'])){
    $user_name = mysqli_real_escape_string($conn,$_POST['user_name']);
    $contact = mysqli_real_escape_string($conn,$_POST['contact']);
    $payment_type = mysqli_real_escape_string($conn,$_POST['payment_type']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    $product_name = mysqli_real_escape_string($conn,$_POST['product_name']);
    $total = $_POST['total'];

    $query = "INSERT INTO orders (user_name, contact, payment_type, status, product_name, total) 
              VALUES ('$user_name','$contact','$payment_type','$status','$product_name','$total')";

    if(mysqli_query($conn,$query)){
        echo "<p style='color:green;'>Order added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: ".mysqli_error($conn)."</p>";
    }
}
?>
</body>
</html>
