<?php
session_start();
?>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>BHAGWATI SweetMart</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Responsive Map CSS -->
    <style>
        .map-responsive {
            overflow: hidden;
            padding-bottom: 56.25%;
            position: relative;
            height: 0;
        }

        .map-responsive iframe {
            left: 0;
            top: 0;
            height: 100%;
            width: 100%;
            position: absolute;
        }
    </style>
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
                        <a class="text-white px-3" href="register.php">Register</a>
                        <span class="text-white">|</span>
                        <a href="admin_login.php" class="nav-item nav-link text-white">Admin</a>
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
                <a href="index.php" class="navbar-brand d-block d-lg-none">
                    <h1 class="m-0 display-4 text-primary"><span class="text-secondary">BHAGWATI</span>Sweetmart</h1>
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
                            <span class="bold-font text-secondary">BHAGWATI</span> Sweetmart
                        </h4>
                    </a>
                    <div class="navbar-nav mr-auto py-0">
                        <a href="service.php" class="nav-item nav-link">Service</a>
                        <a href="gallery.php" class="nav-item nav-link">Gallery</a>
						
                        <a href="contact.php" class="nav-item nav-link active">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Header Start -->
    <div class="jumbotron jumbotron-fluid page-header" style="margin-bottom: 90px;">
        <div class="container text-center py-5">
            <h1 class="text-white display-3 mt-lg-5">Contact</h1>
            <div class="d-inline-flex align-items-center text-white">
                <p class="m-0"><a class="text-white" href="">Home</a></p>
                <i class="fa fa-circle px-3"></i>
                <p class="m-0">Contact</p>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <!-- Contact Start -->
    <div class="container-fluid py-5" ">
    
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h1 class="section-title position-relative text-center mb-5" style="color:#f7b2d9;">Contact Us For Any Query</h1>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="contact-form rounded p-5 mb-5" style="background:#fff; box-shadow:0 8px 20px rgba(214,51,108,0.2);">
                    <div id="success"></div>
                    <form name="sentMessage" id="contactForm" novalidate="novalidate">
                        <div class="form-row">
                            <div class="col-sm-6 mb-3">
                                <input type="text" class="form-control p-4" id="name" placeholder="Your Name" required />
                            </div>
                            <div class="col-sm-6 mb-3">
                                <input type="email" class="form-control p-4" id="email" placeholder="Your Email" required />
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control p-4" id="subject" placeholder="Subject" required />
                        </div>
                        <div class="mb-4">
                            <textarea class="form-control p-4" rows="6" id="message" placeholder="Message" required></textarea>
                        </div>
                        <div>
                            <button class="btn btn-primary btn-block py-3 px-5 w-100" type="submit" id="sendMessageButton">Send Message</button>
                        </div>
                        
                    </form>
                </div>

                <!-- Google Map Embed -->
                <div class="map-responsive mb-5" style="overflow:hidden; padding-bottom:56.25%; position:relative; height:0;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3722.0650643113657!2d71.21632737517504!3d21.104405685939373!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3958814fdb48948f%3A0xf0baf0e03a518e83!2sBhagwati%20Sweet%20Mart!5e0!3m2!1sen!2sin!4v1695184581943!5m2!1sen!2sin" 
                        style="border:0; position:absolute; width:100%; height:100%;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <!-- End Map -->

            </div>
        </div>
    </div>
</div>

<style>
    .contact-form input:focus,
    .contact-form textarea:focus {
        box-shadow: 0 0 10px rgba(214, 51, 108, 0.2);
        border-color: ;
    }

    .btn-primary {
        background: linear-gradient(135deg, #f7b2d9);
        border:none;
        border-radius:10px;
        font-weight:600;
        transition:0.3s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #f7b2d9);
        box-shadow: 0 6px 12px rgba(214,51,108,0.3);
    }

    .btn-outline-danger {
        border: 2px solid ;
        color: #d6336c;
        transition:0.3s;
    }

    .btn-outline-danger:hover {
        background:#f7b2d9;
        color:#fff;
    }

    .map-responsive iframe {
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(214,51,108,0.2);
    }
</style>

    <!-- Contact End -->

    <!-- Footer Start -->
    <div class="container-fluid footer bg-light py-5" style="margin-top: 90px;">
        <div class="container text-center py-5">
            <div class="row">
                <div class="col-12 mb-4">
                    <a href="index.html" class="navbar-brand mx-5 d-none d-lg-block">
                        <h4 class="m-0 display- elegant-font text-primary">
                            <span class="bold-font text-secondary">BHAGWATI</span> Sweetmart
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
