<?php
session_start();
include 'db.php';

// Check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php?redirect=checkout");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$result = $conn->query("SELECT * FROM cart WHERE user_id = $user_id");

$cart_items = [];
$grand_total = 0;
while($row = $result->fetch_assoc()){
    $grand_total += $row['total'];
    $cart_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - BHAGWATI SweetMart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#fff0f7; font-family:'Poppins', sans-serif; }
.container { max-width:900px; margin:50px auto; }
.checkout-table th { background:#ff80bf; color:white; text-align:center; }
.checkout-table td { text-align:center; }
.payment-form { background:#f7b2d9; padding:20px; border-radius:15px; margin-top:20px; }
.btn-success { background:#ff66b2; border:none; }
</style>
</head>
<body>
<div class="container">
<h2 class="text-center mb-4">💳 Checkout</h2>

<?php if(count($cart_items) > 0): ?>
<table class="table table-bordered checkout-table">
<thead>
<tr>
<th>ID</th>
<th>Product</th>
<th>Size</th>
<th>Price (₹)</th>
<th>Qty</th>
<th>Total (₹)</th>
</tr>
</thead>
<tbody>
<?php foreach($cart_items as $row): ?>
<tr>
<td><?= $row['c_id'] ?></td>
<td><?= $row['product_name'] ?></td>
<td><?= $row['size'] ?></td>
<td>₹<?= $row['price'] ?></td>
<td><?= $row['quantity'] ?></td>
<td>₹<?= $row['total'] ?></td>
</tr>
<?php endforeach; ?>
<tr class="fw-bold">
<td colspan="5" class="text-end">Grand Total:</td>
<td>₹<?= $grand_total ?></td>
</tr>
</tbody>
</table>

<div class="payment-form mt-4">
<form method="POST" action="payment.php">
<input type="hidden" name="user_id" value="<?= $user_id ?>">
<input type="hidden" name="cart_items" value='<?= htmlspecialchars(json_encode($cart_items), ENT_QUOTES, 'UTF-8') ?>'>
<input type="hidden" name="amount" value="<?= $grand_total ?>">

<div class="mb-3">
<input type="text" class="form-control p-3" name="customer_name" placeholder="Customer Name" required>
</div>
<div class="mb-3">
<input type="email" class="form-control p-3" name="email" placeholder="Email" required>
</div>
<div class="mb-3">
<input type="text" class="form-control p-3" name="phone" placeholder="Phone Number" required
       pattern="[0-9]{10}"
       title="Phone number must be exactly 10 digits">
</div>
<div class="mb-3">
<textarea class="form-control p-3" name="address" placeholder="Address" rows="3" required></textarea>
</div>
<div class="mb-3">
<select class="form-control p-3" name="payment_method" required>
<option value="">Select Payment Method</option>
<option value="cod">Cash on Delivery</option>
<option value="online">Online Payment</option>
</select>
</div>

<button type="submit" name="pay_now" class="btn btn-success w-100 py-3">Pay Now</button>
</form>
</div>

<?php else: ?>
<h4 class="text-center text-danger">Your cart is empty!</h4>
<a href="product.php" class="btn btn-success mt-3">Browse Products</a>
<?php endif; ?>
</div>
</body>
</html>
