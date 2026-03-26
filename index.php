
<?php
session_start(); // 👈 હંમેશા પહેલી લાઇનમાં મૂકો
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

                        <?php if(isset($_SESSION['username'])): ?>
                            <span class="text-white pr-3">
                                👋 Welcome, <b><?php echo $_SESSION['username']; ?></b>
                            </span>
                            <span class="text-white">|</span>
                            <a class="text-white px-3" href="logout.php">Logout</a>
                        <?php else: ?>
                            <a class="text-white pr-3" href="login.php">Login</a>
                            <span class="text-white">|</span>
                            <a class="text-white px-3" href="register.php">Register</a>
                            <span class="text-white">|</span>
                            <a href="admin_login.php" class="nav-item nav-link">Admin</a>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-white px-3" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="text-white px-3" href=""><i class="fab fa-twitter"></i></a>
                        <a class="text-white px-3" href=""><i class="fab fa-linkedin-in"></i></a>
                        <a class="text-white px-3" href=""><i class="fab fa-instagram"></i></a>
                        <a class="text-white pl-3" href=""><i class="fab fa-youtube"></i></a>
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
                    <h1 class="m-0 display-4 text-primary"><span class="text-secondary">
					BHAGWATI</span>Sweetmart</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
                        <a href="index.php" class="nav-item nav-link active">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="product.php" class="nav-item nav-link">sweets</a>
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


    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5 pb-5">
        <div id="header-carousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/b.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3">Traditional & Delicious</h4>
                            <h1 class="display-3 text-white mb-md-4">Traditional Sweets Since 1992</h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 mt-2">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/b.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3">Traditional & Delicious</h4>
                            <h1 class="display-3 text-white mb-md-4">Made From Our Own Organic Milk</h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 mt-2">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                <div class="btn btn-secondary px-0" style="width: 45px; height: 45px;">
                    <span class="carousel-control-prev-icon mb-n1"></span>
                </div>
            </a>
            <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                <div class="btn btn-secondary px-0" style="width: 45px; height: 45px;">
                    <span class="carousel-control-next-icon mb-n1"></span>
                </div>
            </a>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <h1 class="section-title position-relative text-center mb-5">Traditional & Delicious Since 1992</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 py-5">
                    <h4 class="font-weight-bold mb-3">About Us</h4>
                    <h5 class="text-muted mb-3">Welcome to Bhagwati Sweet Mart – Where Tradition Meets Taste</h5>
                    <p>At Bhagwati Sweet Mart, we believe that sweets are more than just food – they’re a celebration of culture, tradition, and togetherness. Established with a passion for quality and a love for authentic Indian flavors, we have been delighting our customers with a wide variety of traditional sweets, snacks, and savories.</p>
                    <a href="" class="btn btn-secondary mt-2">Learn More</a>
                </div>
                <div class="col-lg-4" style="min-height: 400px;">
                    <div class="position-relative h-100 rounded overflow-hidden">
                        <img class="position-absolute w-100 h-100" src="img/penda.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-4 py-5">
                    <h4 class="font-weight-bold mb-3">Our Features</h4>
                    <p>At Bhagwati Sweet Mart, we are committed to offering more than just sweets — we deliver an experience rooted in tradition, quality, and care.</p>
                    <h5 class="text-muted mb-3"><i class="fa fa-check text-secondary mr-3"></i>Authentic Taste</h5>
                    <h5 class="text-muted mb-3"><i class="fa fa-check text-secondary mr-3"></i>Pure & Premium Ingredients</h5>
                    <h5 class="text-muted mb-3"><i class="fa fa-check text-secondary mr-3"></i>Friendly Service</h5>
                    <a href="" class="btn btn-primary mt-2">Learn More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Promotion Start -->
    
    <!-- Promotion End -->


    <!-- Video Modal Start -->
    <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>        
                    <!-- 16:9 aspect ratio -->
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" src="" id="video"  allowscriptaccess="always" allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Video Modal End -->


    <!-- Services Start -->
    <!-- Updated Sweet Carousel with Floating Images -->
<div class="container-fluid py-5 bg-light">
  <div class="container py-5">

    <!-- Title -->
    <div class="row justify-content-center text-center mb-5">

        <h1 class="section-title fancy-font">
          From traditional mithai to modern treats – <span class="text-gradient">Sweet Mart</span> has it all!
        </h1>
        <p class="lead text-muted mt-3">
          Timeless classics, festive dry sweets, and modern snacks all under one roof.
        </p>
      </div>
    </div>

    <!-- Carousel -->
    <div class="row">
      <div class="col-12">
        <div class="owl-carousel service-carousel">

          <!-- Item 1 -->
          <div class="service-item text-center p-4">
            <div class="service-img-wrapper floating">
              <img src="img/jojo.jpg" alt="Traditional Sweets">
            </div>
            <div class="service-content mt-4">
              <h5 class="fw-bold">Traditional Sweets</h5>
              <p class="text-muted small">Authentic recipes crafted for generations.</p>
            </div>
          </div>

          <!-- Item 2 -->
          <div class="service-item text-center p-4">
            <div class="service-img-wrapper floating">
              <img src="img/dry.jpg" alt="Sweet Drys">
            </div>
            <div class="service-content mt-4">
              <h5 class="fw-bold">Sweet Drys</h5>
              <p class="text-muted small">Nut-filled delights with festive richness.</p>
            </div>
          </div>

          <!-- Item 3 -->
          <div class="service-item text-center p-4">
            <div class="service-img-wrapper floating">
              <img src="img/mava.jpg" alt="Sweet Snacks">
            </div>
            <div class="service-content mt-4">
              <h5 class="fw-bold">Sweet Snacks</h5>
              <p class="text-muted small">Crunchy, sweet, and perfect for any moment.</p>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>
<!-- Services End -->

<!-- CSS for Big Square Images -->
<style>
.service-img {
  width: 450px;
  height: 450px;
  border: 6px solid #ffd6e0;   /* soft pink border */
  overflow: hidden;
  margin: auto;
  box-shadow: 0 10px 25px rgba(255, 182, 193, 0.3);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.service-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s ease;
}

/* Hover effect */
.service-item:hover .service-img img {
  transform: scale(1.12);
}
.service-item:hover .service-img {
  transform: translateY(-15px);
  box-shadow: 0 12px 35px rgba(255, 105, 180, 0.4); /* pink glow */
}

.service-content h5 {
  color: #d6336c; /* deep pink heading */
}
.service-content p {
  color: #555;
}
</style>

    <!-- Services End -->


    <!-- Portfolio Start -->
    <div class="container-fluid my-5 py-5 px-0">
        <div class="row justify-content-center m-0">
            <div class="col-lg-5">
                <h1 class="section-title position-relative text-center mb-5">“Bhagwati Sweet Mart – A taste of tradition, a touch of love.”</h1>
            </div>
        </div>
        <div class="row m-0 portfolio-container">
            <div class="col-lg-4 col-md-6 p-0 portfolio-item">
                <div class="position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="img/jal-1.jpg" alt="">
                    <a class="portfolio-btn" href="img/jal-1.jpg" data-lightbox="portfolio">
                        <i class="fa fa-plus text-primary" style="font-size: 60px;"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0 portfolio-item">
                <div class="position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="img/chaa-2.jpg" alt="">
                    <a class="portfolio-btn" href="img/chaa-2.jpg" data-lightbox="portfolio">
                        <i class="fa fa-plus text-primary" style="font-size: 60px;"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0 portfolio-item">
                <div class="position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="img/gguj-3.jpg" alt="">
                    <a class="portfolio-btn" href="img/gguj-3.jpg" data-lightbox="portfolio">
                        <i class="fa fa-plus text-primary" style="font-size: 60px;"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0 portfolio-item">
                <div class="position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="img/pen-4.jpg" alt="">
                    <a class="portfolio-btn" href="img/pen-4.jpg" data-lightbox="portfolio">
                        <i class="fa fa-plus text-primary" style="font-size: 60px;"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0 portfolio-item">
                <div class="position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="img/ala-5.jpg" alt="">
                    <a class="portfolio-btn" href="img/ala-5.jpg" data-lightbox="portfolio">
                        <i class="fa fa-plus text-primary" style="font-size: 60px;"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0 portfolio-item">
                <div class="position-relative overflow-hidden">
                    <img class="img-fluid w-100" src="img/nana-6.jpg" alt="">
                    <a class="portfolio-btn" href="img/nana-6.jpg" data-lightbox="portfolio">
                        <i class="fa fa-plus text-primary" style="font-size: 60px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Portfolio End -->


    <!-- Products Start -->
    
    <!-- Products End -->


    <!-- Team Start -->
    
    <!-- Team End -->


    <!-- Testimonial Start -->
	
	<br><br><br><br><br>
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
                </div>
                <div class="col-12 mb-4">
                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-secondary btn-social mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-secondary btn-social" href="#"><i class="fab fa-instagram"></i></a>
                </div>
                <div class="col-12 mt-2 mb-4">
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