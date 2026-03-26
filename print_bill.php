<?php
include 'db.php';

// Check karo ke Order ID aavyo che ke nahi
if(isset($_POST['order_ids'])){
    $order_ids = explode(',', $_POST['order_ids']);
    $oid = intval($order_ids[0]); 

    // Database mathi order ni details lo
    // Note: Jo tamara table ma order_id naam hoy to o_id badli ne order_id kari nakhjo
    $res = mysqli_query($conn, "SELECT * FROM orders WHERE o_id='$oid'");
    
    if($order = mysqli_fetch_assoc($res)){
        $cart_items = json_decode($order['cart_items'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - BHAGWATI SweetMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fdf2f8; font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .invoice-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 800px; margin: auto; border-top: 10px solid #ff69b4; }
        .shop-name { color: #d63384; font-weight: 800; }
        @media print { .no-print { display: none; } .invoice-card { box-shadow: none; border: 1px solid #ddd; } }
    </style>
</head>
<body>

<div class="text-center no-print mb-4">
    <button onclick="window.print()" class="btn btn-dark px-4">🖨️ Print Bill</button>
    <a href="product.php" class="btn btn-outline-danger px-4">Back to Shop</a>
</div>

<div class="invoice-card">
    <div class="row">
        <div class="col-6">
            <h1 class="shop-name">BHAGWATI SweetMart</h1>
            <p>Mo. +91 98765 43210<br>Sweets, Namkeen & More</p>
        </div>
        <div class="col-6 text-end">
            <h3>INVOICE</h3>
            <p>Order ID: <strong>#<?= $order['o_id'] ?></strong><br>Date: <?= date('d-M-Y', strtotime($order['order_date'])) ?></p>
        </div>
    </div>

    <hr>

    <div class="row my-4">
        <div class="col-6">
            <h5>Billed To:</h5>
            <strong><?= htmlspecialchars($order['customer_name']) ?></strong><br>
            <?= nl2br(htmlspecialchars($order['address'])) ?><br>
            Phone: <?= htmlspecialchars($order['phone']) ?>
        </div>
        <div class="col-6 text-end">
            <h5>Payment Method:</h5>
            <span class="badge bg-success"><?= strtoupper($order['payment_method']) ?></span>
        </div>
    </div>

    <table class="table table-hover mt-4">
        <thead style="background: #fff0f6;">
            <tr>
                <th>Product Name</th>
                <th class="text-center">Size</th>
                <th class="text-center">Price</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(is_array($cart_items)){
                foreach($cart_items as $item): 
            ?>
            <tr>
                <td><?= $item['product_name'] ?></td>
                <td class="text-center"><?= $item['size'] ?></td>
                <td class="text-center">₹<?= $item['price'] ?></td>
                <td class="text-center"><?= $item['quantity'] ?></td>
                <td class="text-end">₹<?= $item['total'] ?></td>
            </tr>
            <?php 
                endforeach; 
            }
            ?>
        </tbody>
        <tfoot>
            <tr class="fs-5 fw-bold" style="color: #d63384;">
                <td colspan="4" class="text-end">Grand Total:</td>
                <td class="text-end">₹<?= $order['amount'] ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="text-center mt-5 pt-4 border-top">
        <p class="mb-0">Thank you for visiting <strong>BHAGWATI SweetMart</strong>!</p>
        <small class="text-muted">This is a computer-generated invoice.</small>
    </div>
</div>

</body>
</html>
<?php
    } else {
        echo "<h2 style='text-align:center; color:red; margin-top:50px;'>Error: Order not found in Database!</h2>";
    }
} else {
    echo "No Order ID received!";
}
?>