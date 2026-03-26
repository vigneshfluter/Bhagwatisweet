<?php
session_start();  // session start
include 'db.php';

// 🔹 Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=cart");
    exit();
}

$user_id = $_SESSION['user_id']; // logged-in user id

// Add product to cart
if (isset($_POST['add_to_cart'])) {
    $product_name = $_POST['product_name'];
    $quantity = $_POST['quantity'];
    $size = isset($_POST['size']) ? $_POST['size'] : "200";
    $price = $_POST['product_price'];
    $total = $price * $quantity;

    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_name, size, price, quantity, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issiii", $user_id, $product_name, $size, $price, $quantity, $total);
    $stmt->execute();
    $stmt->close();
}

// Fetch cart items for this user only
$result = $conn->query("SELECT * FROM cart WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🛒 Your Cart - BHAGWATI SweetMart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #ffe6f5, #fff0f7); font-family: 'Poppins', sans-serif; min-height: 100vh; }
.cart-container { max-width: 950px; margin: 50px auto; background: #fff0f7; border-radius: 25px; padding: 40px 30px; box-shadow: 0 10px 30px rgba(255, 153, 204, 0.3); border: 2px solid #ffcce5; }
.cart-container h2 { color: #cc0066; font-weight: 700; margin-bottom: 30px; text-shadow: 1px 1px 2px rgba(255,105,180,0.3); }
.cart-table th { background: linear-gradient(135deg, #ff99cc, #ff80bf); color: white; text-align: center; font-weight: 600; }
.cart-table td { text-align: center; vertical-align: middle; font-size: 16px; }
.cart-table tr { transition: all 0.3s ease-in-out; }
.cart-table tr:hover { background: rgba(255,182,193,0.2); transform: scale(1.01); }
.total-row { font-weight: bold; background: #ffccdd; font-size: 18px; }
.btn-custom { border-radius: 30px; padding: 12px 30px; font-weight: 600; transition: all 0.3s ease-in-out; box-shadow: 0 4px 15px rgba(255,105,180,0.3); }
.btn-primary { background: linear-gradient(135deg, #ff80bf, #ff66b2); border: none; }
.btn-primary:hover { background: linear-gradient(135deg, #ff66b2, #ff3385); transform: scale(1.05); }
.btn-success { background: linear-gradient(135deg, #ff99cc, #ff80bf); border: none; color: white; }
.btn-success:hover { background: linear-gradient(135deg, #ff80bf, #ff3385); transform: scale(1.05); }
@media (max-width: 768px) { .cart-container { padding: 30px 15px; } .cart-table td, .cart-table th { font-size: 14px; } }
</style>
</head>
<body>

<div class="cart-container">
    <h2 class="text-center">🛒 Your Cart</h2>

    <?php if ($result->num_rows > 0): ?>
    <table class="table table-bordered cart-table align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Size (g)</th>
                <th>Price (₹)</th>
                <th>Quantity</th>
                <th>Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_total = 0;
            while($row = $result->fetch_assoc()): 
                $grand_total += $row['total'];
            ?>
            <tr>
                <td><?= $row['c_id'] ?></td>
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['size'] ?></td>
                <td>₹<?= $row['price'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>₹<?= $row['total'] ?></td>
            </tr>
            <?php endwhile; ?>
            <tr class="total-row">
                <td colspan="5" class="text-end">Grand Total:</td>
                <td>₹<?= $grand_total ?></td>
            </tr>
        </tbody>
    </table>

   <div class="text-center mt-4">
    <a href="product.php" class="btn btn-primary btn-custom me-3">Continue Shopping</a>

    <!-- ✅ Checkout Form -->
    <form method="post" action="checkout.php" style="display:inline-block;">
        <button type="submit" name="checkout" class="btn btn-success btn-custom">Checkout</button>
    </form>
</div>

    <?php else: ?>
        <h4 class="text-center text-danger mt-4">Your cart is empty!</h4>
        <div class="text-center mt-3">
            <a href="product.php" class="btn btn-primary btn-custom">Browse Products</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
