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
                    <a href="index.php" class="navbar-brand mx-5 d-none d-lg-block"> 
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
            <h1 class="text-white display-3 mt-lg-5">About</h1>
            <div class="d-inline-flex align-items-center text-white">
                <p class="m-0"><a class="text-white" href="">Home</a></p>
                <i class="fa fa-circle px-3"></i>
                <p class="m-0">About</p>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- SweetMart Modern Section -->
<div class="container-fluid py-5 bg-light">
  <div class="container">
    
    <!-- Section 1: Image Left -->
    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6 position-relative">
        <div class="image-wrapper">
          <img src="img/penda.jpg" class="img-fluid rounded-4 shadow" alt="Penda Sweet">
          <div class="glass-tag animate__animated animate__fadeInUp">
            <h5 class="fancy-font mb-1">🍬 Since 1992</h5>
            <p class="small mb-0 text-muted">Authentic, handcrafted sweets</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold fancy-font text-dark mb-3">Bhagwati Sweet Mart</h1>
        <p class="lead text-secondary">
        <em> At Bhagwati SweetMart, we believe that sweets are more than just food.</em>they are a way of sharing happiness, 
		 <em>celebrating togetherness, and cherishing traditions.</em>We’ve been delighting families with 
		 <strong>authentic Indian sweets</strong> for over 30 years.  
          Each recipe is rooted in <em>tradition, love & culture</em>.
        </p>
        <div class="row mt-4 g-3">
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> Premium Ingredients
            </div>
          </div>
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> Authentic Recipes
            </div>
          </div>
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> Freshly Made
            </div>
          </div>
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> Friendly Service
            </div>
          </div>
        </div>
        <a href="gallery.php" class="btn btn-gradient mt-4 px-4 py-2 rounded-pill">Explore More</a>
      </div>
    </div>

    <!-- Section 2: Image Right -->
    <div class="row g-5 align-items-center flex-lg-row-reverse">
      <div class="col-lg-6 position-relative">
        <div class="image-wrapper">
          <img src="img/4-5.jpg" class="img-fluid rounded-4 shadow" alt="Jalebi Special">
          <div class="glass-tag animate__animated animate__fadeInUp">
            <h5 class="fancy-font mb-1"> Festival Specials</h5>
            <p class="small mb-0 text-muted">From crispy jalebis to creamy barfis</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold fancy-font text-dark mb-3">Crafted with Passion</h1>
        <p class="lead text-secondary">
          Our sweets are made with <strong>care and creativity</strong>, combining timeless  
          recipes with a <em>modern presentation</em> — For years, we have been serving our customers with authentic, 
		   <em>freshly made sweets crafted from premium-quality ingredients. </em> Every recipe we follow carries the rich legacy of 
		   <em>traditional flavors, blended with a modern touch of  </em>
		   <em>creativity to delight every generation. </em>
        </p>
        <div class="row mt-4 g-3">
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> Festival Favorites
            </div>
          </div>
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> 100% Freshly Made
            </div>
          </div>
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> Hygienic Kitchens
            </div>
          </div>
          <div class="col-sm-6">
            <div class="feature-box">
              <i class="fa fa-check-circle text-success me-2"></i> Seasonal Specials
            </div>
          </div>
        </div>
        <a href="product.php" class="btn btn-gradient mt-4 px-4 py-2 rounded-pill">Taste the Magic</a>
      </div>
    </div>

  </div>
</div>

<!-- Styles -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;600&display=swap');

/* Fonts */
.fancy-font { font-family: 'Playfair Display', serif; }
body { font-family: 'Poppins', sans-serif; }

/* Image wrapper with hover */
.image-wrapper {
  position: relative;
  overflow: hidden;
  border-radius: 20px;
}
.image-wrapper img {
  transition: transform 0.7s ease;
}
.image-wrapper:hover img {
  transform: scale(1.05);
}

/* Floating tag on image */
.glass-tag {
  position: absolute;
  bottom: 15px;
  left: 15px;
  background: rgba(255, 255, 255, 0.65);
  backdrop-filter: blur(10px);
  padding: 10px 18px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Features */
.feature-box {
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(6px);
  border-radius: 10px;
  padding: 10px 15px;
  font-weight: 500;
  transition: transform 0.3s ease;
}
.feature-box:hover {
  transform: translateY(-5px);
}

/* Gradient Button */
.btn-gradient {
  background: linear-gradient(45deg, #ff69b4, #ff1493);
  color: #fff !important;
  transition: 0.4s;
  box-shadow: 0 4px 12px rgba(255, 20, 147, 0.3);
}
.btn-gradient:hover {
  background: linear-gradient(45deg, #ff1493, #ff69b4);
  transform: translateY(-3px);
  box-shadow: 0 6px 18px rgba(255, 20, 147, 0.4);
}
</style>

<!-- Animation -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- About End -->


    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="section-title position-relative mb-5">Experienced & Most Famous Ice Cream Chefs</h1>
                </div>
                <div class="col-lg-6 mb-5 mb-lg-0 pb-5 pb-lg-0"></div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="owl-carousel team-carousel">
                        <div class="team-item">
                            <div class="team-img mx-auto">
                                <img class="rounded-circle w-100 h-100" src="img/team-1.jpg" style="object-fit: cover;">
                            </div>
                            <div class="position-relative text-center bg-light rounded px-4 py-5" style="margin-top: -100px;">
                                <h3 class="font-weight-bold mt-5 mb-3 pt-5">Full Name</h3>
                                <h6 class="text-uppercase text-muted mb-4">Designation</h6>
                                <div class="d-flex justify-content-center pt-1">
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="team-item">
                            <div class="team-img mx-auto">
                                <img class="rounded-circle w-100 h-100" src="img/team-2.jpg" style="object-fit: cover;">
                            </div>
                            <div class="position-relative text-center bg-light rounded px-4 py-5" style="margin-top: -100px;">
                                <h3 class="font-weight-bold mt-5 mb-3 pt-5">Full Name</h3>
                                <h6 class="text-uppercase text-muted mb-4">Designation</h6>
                                <div class="d-flex justify-content-center pt-1">
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="team-item">
                            <div class="team-img mx-auto">
                                <img class="rounded-circle w-100 h-100" src="img/team-3.jpg" style="object-fit: cover;">
                            </div>
                            <div class="position-relative text-center bg-light rounded px-4 py-5" style="margin-top: -100px;">
                                <h3 class="font-weight-bold mt-5 mb-3 pt-5">Full Name</h3>
                                <h6 class="text-uppercase text-muted mb-4">Designation</h6>
                                <div class="d-flex justify-content-center pt-1">
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="team-item">
                            <div class="team-img mx-auto">
                                <img class="rounded-circle w-100 h-100" src="img/team-4.jpg" style="object-fit: cover;">
                            </div>
                            <div class="position-relative text-center bg-light rounded px-4 py-5" style="margin-top: -100px;">
                                <h3 class="font-weight-bold mt-5 mb-3 pt-5">Full Name</h3>
                                <h6 class="text-uppercase text-muted mb-4">Designation</h6>
                                <div class="d-flex justify-content-center pt-1">
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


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

