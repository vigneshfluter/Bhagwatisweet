<?php
session_start();
?>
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
                        <a class="text-white pr-3" href="login.html">Login</a>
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
                <a href="index.php" class="navbar-brand d-block d-lg-none">
                    <h1 class="m-0 display-4 text-primary"><span class="text-secondary">
					BHAGWATI</span>Sweetmart</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
                        <a href="index.php" class="nav-item nav-link">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="product.php" class="nav-item nav-link">Sweets</a>
                    </div>
                    <a href="index.php" class="navbar-brand mx-5 d-none d-lg-block"> 
  <h4 class="m-0 display- elegant-font text-primary">
  <span class="bold-font text-secondary">BHAGWATI</span>
    <span class="text-secondary"></span>Sweetmart
  </h4>
</a>
                    <div class="navbar-nav mr-auto py-0">
                        <a href="service.php" class="nav-item nav-link active">Service</a>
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
            <h1 class="text-white display-3 mt-lg-5">Service</h1>
            <div class="d-inline-flex align-items-center text-white">
                <p class="m-0"><a class="text-white" href="">Home</a></p>
                <i class="fa fa-circle px-3"></i>
                <p class="m-0">Service</p>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Services Start -->
<div class="container-fluid py-5" 
     style="background: linear-gradient(135deg, #fff0f5 70%, #e0f7fa 30%);">
  <div class="container py-5">
    <div class="row mb-5">
      <div class="col-lg-12 text-center">
        <h1 class="fw-bold display-5" 
            style="font-family: 'Poppins', sans-serif; color:#d6336c; position:relative;">
          Our Sweet Services
        </h1>
        <p class="text-muted mt-3" style="max-width:600px; margin:0 auto;">
          Crafted with love to make your celebrations sweeter ✨
        </p>
      </div>
    </div>

    <div class="row g-4">
      <!-- Service 1 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 h-100 service-card" 
             style="background:linear-gradient(145deg,#fff,#fce4ec);">
          <div class="card-body text-center p-4">
            <div class="service-img mx-auto mb-4" 
                 style="width:120px;height:120px;overflow:hidden;border-radius:50%;box-shadow:0 6px 12px rgba(0,0,0,0.1);background:#e0f7fa;">
              <img src="img/jal1.jpg" class="w-100 h-100" style="object-fit:cover;">
            </div>
            <h5 class="fw-bold" style="color:#b52a58;">Traditional & Modern Sweets</h5>
            <p class="text-muted small mt-3">
              Authentic Indian sweets prepared with premium ingredients. Wide variety: Kaju Katli, Gulab Jamun, Rasgulla, Ladoo, Barfi & more.
            </p>
            <a href="#" class="btn btn-sm mt-3 px-4 py-2"
               style="background:#d6336c;color:#fff;border-radius:25px;font-weight:500;">
              Learn More
            </a>
          </div>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 h-100 service-card" 
             style="background:linear-gradient(145deg,#fff,#f3f8fe);">
          <div class="card-body text-center p-4">
            <div class="service-img mx-auto mb-4" 
                 style="width:120px;height:120px;overflow:hidden;border-radius:50%;box-shadow:0 6px 12px rgba(0,0,0,0.1);background:#fce4ec;">
              <img src="img/gu-3.jpg" class="w-100 h-100" style="object-fit:cover;">
            </div>
            <h5 class="fw-bold" style="color:#b52a58;">Festival Specials</h5>
            <p class="text-muted small mt-3">
              Exclusive festive hampers for Diwali, Raksha Bandhan, Holi, Eid, and Christmas. Special combo packs & festive offers.
            </p>
            <a href="#" class="btn btn-sm mt-3 px-4 py-2"
               style="background:#d6336c;color:#fff;border-radius:25px;font-weight:500;">
              Learn More
            </a>
          </div>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-lg rounded-4 h-100 service-card" 
             style="background:linear-gradient(145deg,#fff,#e0f7fa);">
          <div class="card-body text-center p-4">
            <div class="service-img mx-auto mb-4" 
                 style="width:120px;height:120px;overflow:hidden;border-radius:50%;box-shadow:0 6px 12px rgba(0,0,0,0.1);background:#fce4ec;">
              <img src="img/kaju.jpg" class="w-100 h-100" style="object-fit:cover;">
            </div>
            <h5 class="fw-bold" style="color:#b52a58;">Customized Orders</h5>
            <p class="text-muted small mt-3">
              Personalized sweet boxes for birthdays, weddings & corporate gifting. Stylish packaging tailored for your occasions.
            </p>
            <a href="#" class="btn btn-sm mt-3 px-4 py-2"
               style="background:#d6336c;color:#fff;border-radius:25px;font-weight:500;">
              Learn More
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Hover Animation -->
<style>
.service-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.service-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}
</style>

    <!-- Services End -->


    <!-- Testimonial Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <h1 class="section-title position-relative text-center mb-5">What Clients Say About Our Sweet Mart </h1>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="owl-carousel testimonial-carousel">
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-light mb-4">"Bhagwati Sweet Mart is my go-to place for every festival. 
							Their Kaju Katli and Rasmalai are simply the best. The taste reminds me of my childhood!"</h4>
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-1.jpg" alt="">
                            <h5 class="font-weight-bold m-0">Ramesh Patel</h5>
                            <span>Surat</span>
                        </div>
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-light mb-4">I love their home delivery service. Fresh, hygienic, 
							and always on time. Their laddoos are a must-try!</h4>
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-2.jpg" alt="">
                            <h5 class="font-weight-bold m-0">Amit Roy</h5>
                            <span>Mumbai</span>
                        </div>
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-light mb-4">I ordered sweets for my daughter’s wedding, and everyone praised the quality and freshness. Packaging was beautiful too. 
							Highly recommended!</h4>
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-3.jpg" alt="">
                            <h5 class="font-weight-bold m-0">Raj joshi</h5>
                            <span>Rajkot</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


    <!-- Footer Start -->
    <div class="container-fluid footer bg-light py-5" style="margin-top: 90px;">
        <div class="container text-center py-5">
            <div class="row">
                <div class="col-12 mb-4">
                    <a href="index.html" class="navbar-brand mx-5 d-none d-lg-block"> 
  <h4 class="m-0 display- elegant-font text-primary">
  <span class="bold-font text-secondary">BHAGWATI</span>
    <span class="text-secondary"></span>Sweetmart
  </h4>
</a>
                </div>
                <div class="col-12 mb-4">
                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-secondary btn-social" href="#"><i class="fab fa-instagram"></i></a>
                </div>
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <div class="col-sm-6 text-center text-sm-right border-right mb-3 mb-sm-0">
                            <h5 class="font-weight-bold mb-2">Get In Touch</h5>
                            <p class="mb-2">Tower Rd, Derasar Rd, near jain,<br>Gajerapara, Amreli, Gujarat </p>
                            <p class="mb-0">91063 45048</p>
                        </div>
                        <div class="col-sm-6 text-center text-sm-left">
                            <h5 class="font-weight-bold mb-2">Opening Hours</h5>
                            <p class="mb-2">Mon – Sat, 8AM – 9PM</p>
                            <p class="mb-0">Sunday: Closed</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-secondary px-2 back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/isotope/isotope.pkgd.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>