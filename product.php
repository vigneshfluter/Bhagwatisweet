<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>BHAGWATI SweetMart</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-primary py-3 d-none d-md-block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-left mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
					
                        <a class="text-white pr-3" href="login.php">Login</a>
                        <span class="text-white">|</span>
                        <a class="text-white px-3" href="register.php">register</a>
                        <span class="text-white">|</span>
						<a href="admin_login.php" class="nav-item nav-link">admin</a>						
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-white px-3" href="">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-white px-3" href="">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-white pl-3" href="">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid position-relative nav-bar p-0">
        <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-white navbar-light shadow p-lg-0">
                <a href="index.html" class="navbar-brand d-block d-lg-none">
                    <h1 class="m-0 display-4 text-primary"><span class="text-secondary">BHAGWATI</span>Sweetmart</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
					
                        <a href="index.php" class="nav-item nav-link">Home</a>
                        <a href="about.php" class="nav-item nav-link active">About</a>
                        <a href="product.php" class="nav-item nav-link">Sweets</a>
                    </div>
                    <a href="index.html" class="navbar-brand mx-5 d-none d-lg-block"> 
  <h4 class="m-0 display- elegant-font text-primary">
  <span class="bold-font text-secondary">BHAGWATI</span>
    <span class="text-secondary"></span>Sweetmart
  </h4>
</a>
                    <div class="navbar-nav mr-auto py-0">
                        <a href="service.php" class="nav-item nav-link">Service</a>
                        <a href="gallery.php" class="nav-item nav-link">Gallery</a>						
                        <a href="contact.php" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Header Start -->
    <div class="jumbotron jumbotron-fluid page-header" style="margin-bottom: 90px;">
        <div class="container text-center py-5">
            <h1 class="text-white display-3 mt-lg-5">Sweets</h1>
            <div class="d-inline-flex align-items-center text-white">
                <p class="m-0"><a class="text-white" href="">Home</a></p>
                <i class="fa fa-circle px-3"></i>
                <p class="m-0">Sweets</p>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <style>
        /* Product card style */
        .product-item {
            background: linear-gradient(145deg, #ffe6f5, #ffd6ec);
            border: 2px solid #ffcce5;
            border-radius: 25px;
            padding: 20px;
            transition: all 0.3s ease-in-out;
            box-shadow: 0px 6px 14px rgba(255, 128, 191, 0.2);
        }

        .product-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0px 10px 20px rgba(255, 128, 191, 0.35);
        }

        .product-price {
            font-weight: bold;
            color: #cc0066;
        }

        .product-img-wrapper {
            width: 150px;
            height: 150px;
            background: #fff0f7;
            border: 2px dashed #ff99cc;
            border-radius: 50%;
            padding: 10px;
            box-shadow: inset 0px 2px 8px rgba(255, 182, 193, 0.3);
        }

        .product-name {
            font-weight: bold;
            color: #99004d;
        }

        .product-qty {
            width: 70px;
            border-radius: 20px;
            border: 1.5px solid #ff80bf;
            background: #fffafa;
            text-align: center;
        }

        .btn-cart {
            background: linear-gradient(135deg, #ff80bf, #ff66b2);
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 30px;
            padding: 12px;
            box-shadow: 0px 4px 10px rgba(255, 105, 180, 0.4);
            transition: transform 0.2s ease-in-out;
        }

        .btn-cart:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, #ff66b2, #ff3385);
        }
    </style>
</head>

<body>
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h1 class="section-title position-relative text-center mb-5">Sweet Mart Specials</h1>
            </div>
        </div>
        <div class="row">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
            if ($res && mysqli_num_rows($res) > 0) {
                while ($product = mysqli_fetch_assoc($res)) {
                    // Define sizes and prices
                    $sizes = [
                        '200g' => 40,
                        '500g' => 90,
                        '1kg'  => 170
                    ];
                    ?>
                    <div class="col-lg-3 col-md-6 mb-4 pb-2">
                        <form method="post" action="cart.php" class="product-item d-flex flex-column align-items-center text-center">
                            <div class="product-img-wrapper mb-3">
                                <?php if(!empty($product['image'])): ?>
                                    <img class="rounded-circle w-100 h-100" src="<?php echo $product['image']; ?>" style="object-fit: cover;">
                                <?php else: ?>
                                    <img class="rounded-circle w-100 h-100" src="img/default.jpg" style="object-fit: cover;">
                                <?php endif; ?>
                            </div>
                            <h5 class="product-name mb-2"><?php echo $product['product_name']; ?></h5>

                            <select class="form-select mb-3 size-select" name="size" onchange="updatePrice(this)">
                                <?php foreach ($sizes as $s => $p): ?>
                                    <option value="<?php echo $s; ?>" data-price="<?php echo $p; ?>" <?php if($product['size']==$s) echo 'selected'; ?>>
                                        <?php echo $s; ?> - ₹<?php echo $p; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <h4 class="product-price mb-3">₹<?php echo $product['price']; ?></h4>

                            <input type="number" name="quantity" value="1" min="1" class="form-control product-qty mb-3">
                            <button type="submit" name="add_to_cart" class="btn w-100 btn-cart">🛒 Add to Cart</button>

                            <input type="hidden" name="product_name" value="<?php echo $product['product_name']; ?>">
                            <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>" class="hidden-price">
                        </form>
                    </div>
                    <?php
                }
            } else {
                echo "<p class='text-center'>No products found.</p>";
            }
            ?>
        </div>
    </div>
</div>
  <div class="container-fluid footer bg-light py-5" style="margin-top: 90px;">
        <div class="container text-center py-5">
            <div class="row">
                <div class="col-12 mb-4">
                    <a href="index.html" class="navbar-brand mx-5 d-none d-lg-block"> 
  <h4 class="m-0 display- elegant-font text-primary">
  <span class="bold-font text-secondary">BHAGWATI</span>
    <span class="text-secondary"></span>Sweetmart
  </h4>
                </div>
<script>
    function updatePrice(select) {
        const form = select.closest('form');
        const priceEl = form.querySelector('.product-price');
        const hiddenInput = form.querySelector('.hidden-price');
        const selectedOption = select.options[select.selectedIndex];
        const newPrice = selectedOption.getAttribute('data-price');

        priceEl.textContent = '₹' + newPrice;
        hiddenInput.value = newPrice;
    }
</script>
</body>
</html>
<?php mysqli_close($conn); ?>
