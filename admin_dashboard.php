<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$admin_username = $_SESSION['admin_username'];

// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sweetmart";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Counts for Dashboard circles
$total_customers = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM user"));
$total_products  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
$total_orders    = mysqli_num_rows(mysqli_query($conn, "SELECT o_id FROM orders"));

// Fetch records
$result_users = mysqli_query($conn, "SELECT * FROM user ORDER BY id DESC");
$result_products = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
$result_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");

// Handle Product Add
if (isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $size = $_POST['size'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;

    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $image = $target_dir . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    mysqli_query($conn, "INSERT INTO products (product_name, size, price, stock, image) VALUES ('$product_name','$size','$price','$stock','$image')");
    header("Location: admin_dashboard.php#product");
    exit;
}

// Handle Product Update
if (isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $product_name = $_POST['product_name'];
    $size = $_POST['size'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;

    $image_sql = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $image = $target_dir . time() . "_" . basename($_FILES['image']['tmp_name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
        $image_sql = ", image='$image'";
    }

    mysqli_query($conn, "UPDATE products SET product_name='$product_name', size='$size', price='$price', stock='$stock' $image_sql WHERE id=$id");
    header("Location: admin_dashboard.php#product");
    exit;
}

// Handle Product Delete
if (isset($_GET['delete_product'])) {
    $delete_id = intval($_GET['delete_product']);
    $res_img = mysqli_query($conn, "SELECT image FROM products WHERE id=$delete_id");
    if ($res_img && mysqli_num_rows($res_img) > 0) {
        $row_img = mysqli_fetch_assoc($res_img);
        if (!empty($row_img['image']) && file_exists($row_img['image'])) unlink($row_img['image']);
    }
    mysqli_query($conn, "DELETE FROM products WHERE id=$delete_id");
    header("Location: admin_dashboard.php#product");
    exit;
}

// Handle Order Status Update
if (isset($_POST['update_order'])) {
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    mysqli_query($conn,"UPDATE orders SET status='$status' WHERE order_id=$order_id");
    header("Location: admin_dashboard.php#orders");
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Dashboard - Bhagwati Sweet Mart</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
body { min-height: 100vh; margin:0; display:flex; flex-direction:column; font-family:Arial,sans-serif; }
.sidebar { height:100vh; position:fixed; top:0; left:0; width:220px; background:#f7b2d9; padding-top:60px; display:flex; flex-direction:column; justify-content:space-between; }
.sidebar a { color:#fff; padding:15px 20px; display:block; text-decoration:none; font-weight:600; }
.sidebar a:hover, .sidebar a.active { background:#d6336c; }
.sidebar .logout-btn { margin:20px; padding:10px; background:#d6336c; color:#fff; border:none; border-radius:8px; text-align:center; cursor:pointer; font-weight:600; text-decoration:none; }
.sidebar .logout-btn:hover { background:#b52a58; }
.content { margin-left:220px; padding:40px; flex-grow:1; background:#fff0f5; min-height:100vh; }
.section { display:none; }
.dashboard-cards { display:flex; gap:20px; margin-top:20px; }
.card-circle { width:120px; height:120px; border-radius:50%; background:#d6336c; color:#fff; display:flex; flex-direction:column; justify-content:center; align-items:center; font-weight:600; cursor:pointer; transition:0.3s; }
.card-circle:hover { background:#b52a58; }
.card-circle h3 { margin:0; font-size:1.8rem; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { border:1px solid #d6336c; padding:8px 12px; text-align:center; }
th { background:#f7b2d9; color:#fff; }
img.product-img { width:80px; height:80px; object-fit:cover; border-radius:10px; }
input, select { margin-bottom:10px; }
.btn-sm { padding:3px 8px; border-radius:5px; border:none; }
</style>
</head>
<body>

<div class="sidebar">
  <div class="nav-links">
    <a href="#dashboard" onclick="showSection('dashboard')">Dashboard</a>
    <a href="#customer" onclick="showSection('customer')">Customer</a>
    <a href="#product" onclick="showSection('product')">Product</a>
    <a href="#orders" onclick="showSection('orders')">Orders</a>
  </div>
  <a href="admin_logout.php" class="logout-btn">Logout</a>
</div>

<div class="content">
  <!-- Dashboard -->
<!-- Dashboard -->
<div id="dashboard" class="section">
    <h2 class="mb-4 text-center">Admin Dashboard</h2>
    <p class="text-center">Welcome, <?php echo htmlspecialchars($admin_username); ?>!</p>

    <!-- Summary Cards -->
    <div class="row text-center mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3 rounded" style="background:#ffe6f0;">
                <h3 class="fw-bold"><?php echo $total_products; ?></h3>
                <p>Products</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3 rounded" style="background:#ffd6eb;">
                <h3 class="fw-bold"><?php echo $total_orders; ?></h3>
                <p>Orders</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3 rounded" style="background:#ffccdf;">
                <h3 class="fw-bold"><?php echo $total_customers; ?></h3>
                <p>Customers</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Movement Line Chart -->
        <div class="col-lg-8">
            <div class="card shadow-sm p-3">
                <h4>Recent Movement</h4>
                <canvas id="movementChart"></canvas>
            </div>
        </div>

        <!-- Usage Chart -->
        <div class="col-lg-4">
            <div class="card shadow-sm p-3">
                <h4>Usage Overview</h4>
                <canvas id="usageChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Movement Chart (Line Chart)
    const ctx1 = document.getElementById('movementChart').getContext('2d');
    const movementChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Orders',
                data: [
                    <?php
                    // Orders per month
                    $monthly_orders = [];
                    for($m=1; $m<=12; $m++){
                        $res = mysqli_query($conn,"SELECT COUNT(*) as c FROM orders WHERE MONTH(order_date)=$m");
                        $row = mysqli_fetch_assoc($res);
                        $monthly_orders[] = $row['c'];
                    }
                    echo implode(",",$monthly_orders);
                    ?>
                ],
                borderColor: '#ff4da6',
                backgroundColor: 'rgba(255,77,166,0.2)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#ff1a8c'
            }]
        },
        options: {
            responsive:true,
            plugins:{legend:{display:false}},
            scales:{
                y:{beginAtZero:true}
            }
        }
    });

    // Usage Chart (Doughnut)
    const ctx2 = document.getElementById('usageChart').getContext('2d');
    const usageChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Products','Orders','Customers'],
            datasets: [{
                data: [
                    <?php echo $total_products; ?>,
                    <?php echo $total_orders; ?>,
                    <?php echo $total_customers; ?>
                ],
                backgroundColor: ['#ff66b3','#ff99cc','#ffb3d9']
            }]
        },
        options: {
            responsive:true,
            plugins:{legend:{position:'bottom'}}
        }
    });
});
</script>


  <!-- Customer Section -->
  <div id="customer" class="section">
    <h2>Customer Management (Total: <?php echo $total_customers; ?>)</h2>
    <?php if ($result_users && mysqli_num_rows($result_users) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th><th>First Name</th><th>Last Name</th><th>Gender</th><th>Address</th><th>Contact</th><th>Email</th><th>Username</th><th>City</th><th>State</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result_users)): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['first_name']) ?></td>
            <td><?= htmlspecialchars($row['last_name']) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['contact']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['city']) ?></td>
            <td><?= htmlspecialchars($row['state']) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?><p>No customers found.</p><?php endif; ?>
  </div>

  <!-- Product Section -->
  <div id="product" class="section">
    <h2>Product Management (Total: <?php echo $total_products; ?>)</h2>
    <!-- Product Add/Edit Form -->
    <?php
      $sizes = ['200g'=>40,'500g'=>90,'1kg'=>170];
      $edit_mode = false;
      $product = ['id'=>'','product_name'=>'','size'=>'200g','price'=>40,'stock'=>'','image'=>''];

      if (isset($_GET['edit_product'])) {
          $edit_id = intval($_GET['edit_product']);
          $res_edit = mysqli_query($conn,"SELECT * FROM products WHERE id=$edit_id");
          if ($res_edit && mysqli_num_rows($res_edit) > 0) {
              $product = mysqli_fetch_assoc($res_edit);
              $edit_mode = true;
              echo "<script>window.location.hash = '#product';</script>";
          }
      }
    ?>

    <form method="POST" enctype="multipart/form-data">
        <?php if($edit_mode): ?>
          <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <?php endif; ?>

        <input type="text" name="product_name" class="form-control"
               value="<?= htmlspecialchars($product['product_name']) ?>" placeholder="Product Name" required>

        <select name="size" class="form-select" onchange="updatePrice(this)">
          <?php foreach($sizes as $s=>$p): ?>
            <option value="<?= $s ?>" data-price="<?= $p ?>" <?php if($product['size']==$s) echo 'selected'; ?> >
              <?= $s ?> - ₹<?= $p ?>
            </option>
          <?php endforeach; ?>
        </select>

        <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" placeholder="Stock" required>

        <?php if(!empty($product['image'])): ?>
          <img src="<?= $product['image'] ?>" class="product-img mb-2">
        <?php endif; ?>
        <input type="file" name="image" class="form-control">

        <button type="submit" name="<?= $edit_mode ? 'update_product' : 'add_product' ?>" class="btn <?= $edit_mode ? 'btn-success' : 'btn-primary' ?> mt-2">
            <?= $edit_mode ? 'Update Product' : 'Add Product' ?>
        </button>
    </form>

    <hr>
    <h4>All Products</h4>
    <?php if ($result_products && mysqli_num_rows($result_products) > 0): ?>
      <table>
        <thead>
          <tr><th>ID</th><th>Image</th><th>Name</th><th>Size</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result_products)): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?php if(!empty($row['image'])) echo "<img src='".$row['image']."' class='product-img'>"; else echo "N/A"; ?></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= $row['size'] ?></td>
            <td>₹<?= $row['price'] ?></td>
            <td><?= $row['stock'] ?></td>
            <td>
              <a href="admin_dashboard.php?edit_product=<?= $row['id'] ?>#product" class="btn btn-sm btn-warning">Edit</a>
              <a href="admin_dashboard.php?delete_product=<?= $row['id'] ?>#product" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?><p>No products found.</p><?php endif; ?>
  </div>

<!-- Orders Section -->
<div id="orders" class="section">
    <h2>Orders (Total: <?php echo $total_orders; ?>)</h2>

    <?php
    // Handle status update
    if(isset($_POST['update_status'])){
        $order_id = intval($_POST['order_id']);
        $new_status = $_POST['action_status'];

        // Fetch customer name safely
        $res = mysqli_query($conn,"SELECT customer_name FROM orders WHERE order_id='$order_id'");
        $row_customer = mysqli_fetch_assoc($res);

        if($row_customer){
            $customer = $row_customer['customer_name'];

            if($new_status == 'Completed'){
                // Update status
                mysqli_query($conn,"UPDATE orders SET status='Completed' WHERE order_id='$order_id'");
                $success_msg = "✅ Order Completed for <strong>$customer</strong>";
            }
            elseif($new_status == 'Cancelled'){
                // Delete order
                mysqli_query($conn,"DELETE FROM orders WHERE order_id='$order_id'");
            }
        }
    }
    ?>

    <?php if(!empty($success_msg)): ?>
        <div style="text-align:center; padding:10px; background:#d4edda; color:#155724; margin-bottom:15px; border-radius:5px; font-weight:bold;">
            <?= $success_msg ?>
        </div>
    <?php endif; ?>

    <?php if($result_orders && mysqli_num_rows($result_orders) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Order ID</th><th>User ID</th><th>Customer Name</th><th>Email</th><th>Phone</th>
            <th>Address</th><th>Payment Method</th><th>Cart Items</th><th>Amount</th><th>Status</th><th>Order Date</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result_orders)): ?>
          <tr>
            <td><?= $row['o_id'] ?></td>
            <td><?= $row['user_id'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['payment_method']) ?></td>
            <td>
              <?php 
                $items = json_decode($row['cart_items'], true);
                if(is_array($items)) {
                    foreach($items as $item){
                        echo htmlspecialchars($item['product_name'])." (x".$item['quantity'].")<br>";
                    }
                }
              ?>
            </td>
            <td>₹<?= $row['amount'] ?></td>
            <!-- Status always pending -->
            <td>Pending</td>
            <td><?= date("d-m-Y H:i", strtotime($row['order_date'])) ?></td>
            <td>
                <?php
                // Check if this order was just completed
                if(isset($success_msg) && strpos($success_msg, $row['customer_name']) !== false):
                ?>
                    <!-- Only print button after completion -->
                    <form method="POST" action="print_bill.php" target="_blank">
                        <input type="hidden" name="order_ids" value="<?= $row['order_id'] ?>">
                        <button type="submit" style="padding:5px 10px; border-radius:5px; border:none; background:#d63384; color:#fff;">View / Print</button>
                    </form>
                <?php else: ?>
                    <!-- Complete / Cancel dropdown -->
                    <form method="POST" style="display:flex; flex-direction:column; align-items:center;">
                        <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                        <select name="action_status" style="padding:5px; border-radius:5px; margin-bottom:5px;">
                            <option value="Completed">Complete</option>
                            <option value="Cancelled">Cancel</option>
                        </select>
                        <button type="submit" name="update_status" style="padding:5px 10px; border-radius:5px; border:none; background:#ff66b2; color:#fff;">Update</button>
                    </form>
                <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?><p>No orders found.</p><?php endif; ?>
</div>

</div>

<script>
function showSection(sectionId){
  document.querySelectorAll('.section').forEach(s=>s.style.display='none');
  document.getElementById(sectionId).style.display='block';
  
  document.querySelectorAll('.sidebar a').forEach(a=>a.classList.remove('active'));
  document.querySelector(`.sidebar a[href="#${sectionId}"]`).classList.add('active');
}

document.addEventListener("DOMContentLoaded", function() {
  <?php if($edit_mode): ?>
    showSection('product');
  <?php else: ?>
    showSection('dashboard');
  <?php endif; ?>
});

function updatePrice(select){
  const form = select.closest('form');
  const priceInput = form.querySelector('input[name="price"]');
  priceInput.value = select.options[select.selectedIndex].getAttribute('data-price');
}
</script>

</body>
</html>

<?php mysqli_close($conn); ?>
