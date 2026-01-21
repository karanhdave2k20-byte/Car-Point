<?php
// Start session if needed
session_start();

// DB Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carpoint_db";

// Establish DB connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 6;
$offset = ($page - 1) * $limit;

// Get total vehicle count
$countSql = "SELECT COUNT(*) as total FROM vehicles";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'] ?? 0;
$totalPages = ceil($total / $limit);

// ✅ Updated SQL with correct column names based on your DB
$sql = "SELECT 
            v.*, 
            m.name AS make_name, 
            c.colour AS colour_name, 
            t.transmission_type 
        FROM vehicles v 
        LEFT JOIN manufacturers m ON v.make = m.make_id 
        LEFT JOIN colours c ON v.colour = c.id 
        LEFT JOIN transmissions t ON v.transmission = t.id 
        LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Vehicle List </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Default Description">
    <meta name="keywords" content="fashion, store, E-commerce">
    <meta name="robots" content="*">
    <link rel="icon" href="#" type="image/x-icon">
    <link rel="shortcut icon" href="#" type="image/x-icon">
    <!-- CSS Style -->
    <link rel="stylesheet" type="text/css" href="stylesheet/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="stylesheet/font-awesome.css" media="all">
    <link rel="stylesheet" type="text/css" href="stylesheet/bootstrap-select.css">
    <link rel="stylesheet" type="text/css" href="stylesheet/revslider.css">
    <link rel="stylesheet" type="text/css" href="stylesheet/owl.carousel.css">
    <link rel="stylesheet" type="text/css" href="stylesheet/owl.theme.css">
    <link rel="stylesheet" type="text/css" href="stylesheet/jquery.bxslider.css">
    <link rel="stylesheet" type="text/css" href="stylesheet/jquery.mobile-menu.css">
    <link rel="stylesheet" type="text/css" href="stylesheet/style.css" media="all">
    <link rel="stylesheet" type="text/css" href="stylesheet/responsive.css" media="all">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,700italic,400,600,700,800' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/css?family=Teko:300,400,500,600,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Saira+Condensed:300,400,500,600,700,800" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/icons/favicon.ico" />
  </head>
  <body>
    <div id="page">
      <header>
        <div class="container">
          <div class="row">
            <div id="header">
              <div class="header-container">
                <div class="header-logo">
                  <a href="index.php" title="Car HTML" class="logo">
                    <div>
                      <img src="images/logo.png" alt="Car Store">
                    </div>
                  </a>
                </div>
                <div class="header__nav">
                  <div class="header-banner">
                    <div class="col-lg-6 col-xs-12 col-sm-6 col-md-6">
                      <div class="assetBlock">
                        <div style="height: 20px; overflow: hidden;" id="slideshow">
                          <p style="display: block;">Lowest rates - <span>50%</span> Get ready for summer! </p>
                          <p style="display: none;">Save up to <span>50%</span> Hurry limited offer! </p>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 col-lg-6 col-xs-12 col-sm-6 col-md-6 call-us">
                      <i class="fa fa-clock-o"></i> Mon - Fri : 09am to 06pm <i class="fa fa-phone"></i> (0261) 8756172
                    </div>
                  </div>
                  <div class="fl-header-right">
                    <div class="fl-links">
                      <div class="no-js">
                        <a title="" class="clicker"></a>
                        <div class="fl-nav-links">
                          <h3>My Acount</h3>
                          <ul class="links"> <?php if (
                              isset($_SESSION["User"], $_SESSION["Email"])
                          ) { ?> <li> <?php echo $_SESSION[
     "FirstName"
 ]; ?> <?php echo $_SESSION["LastName"]; ?> </li>
                            <li> <?php echo $_SESSION["Email"]; ?> </li>
                            <br>
                            <li>
                              <a href="../logout.php?logout" title="Log out">Log out</a>
                            </li> <?php } else { ?> <li>
                              <a href="../login/login-page.php" title="Login">Login</a>
                            </li>
                            <li>
                              <a href="../register/index.php" title="Register">Register</a>
                            </li> <?php } ?>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <!--mini-cart-->
                    <div class="collapse navbar-collapse">
                      <form class="navbar-form" role="search">
                        <div class="input-group">
                          <input type="text" class="form-control" placeholder="Search">
                          <span class="input-group-btn">
                            <button type="submit" class="search-btn">
                              <span class="glyphicon glyphicon-search">
                                <span class="sr-only">Search</span>
                              </span>
                            </button>
                          </span>
                        </div>
                      </form>
                    </div>
                    <!--links-->
                  </div>
                  <div class="fl-nav-menu">
                    <nav>
                      <div class="mm-toggle-wrap">
                        <div class="mm-toggle">
                          <i class="fa fa-bars"></i>
                          <span class="mm-label">Menu</span>
                        </div>
                      </div>
                      <div class="nav-inner">
                        <!-- BEGIN NAV -->
                        <ul id="nav" class="hidden-xs">
                          <li class="active">
                            <a class="level-top" href="index.php">
                              <span>Home</span>
                            </a>
                          </li>
                          <li class="level0 parent">
                            <a class="level-top" href="grid.php">
                              <span>Listing</span>
                            </a>
                          </li>
                          <li class="level0 parent drop-menu">
                            <a class="level-top" href="#">
                              <span>Pages</span>
                            </a>
                            <ul class="level1">
                              <li class="level0 parent">
                                <a class="level-top" href="compare.php">
                                  <span>Car Compare</span>
                                </a>
                              </li>
                              <li class="level0 parent">
                                <a class="level-top" href="car_loan.php">
                                  <span>Loan Calculator</span>
                                </a>
                              </li>
                              <li class="level0 parent">
                                    <a class="level-top" href="services-parts.php">
                                      <span>Services-Parts</span>
                                    </a>
                                  </li>
                              <li class="level0 parent">
      <a class="level-top" href="test_drive.php">
        <span>Test Drive</span>
      </a>
    </li>
    <li class="level0 parent">
      <a class="level-top" href="car_rent.php">
        <span>Car Rent</span>
      </a>
    </li>
                            </ul>
                          </li>
                          <li class="mega-menu hidden-sm">
                            <a class="level-top" href="contact-us.php">
                              <span>Contact</span>
                            </a>
                          </li>
                          <li class="mega-menu hidden-sm">
                            <a class="level-top" href="about-us.php">
                              <span>About us</span>
                            </a>
                          </li> <?php if (
                              isset($_SESSION["Id"]) &&
                              isset($_SESSION["UserType"])
                          ) {
                              $usertype = $_SESSION["UserType"];
                              if (
                                  $usertype == 1
                              ) { ?> <li class="mega-menu hidden-sm">
                            <a class="level-top" href="wishlist.php">
                              <span>Wishlist</span>
                            </a>
                          </li>
                          <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../user/index.php">
                              <span>Dashboard‎</span>
                            </a>
                          </li>
                          <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../user/mycart.php" title="View my cart">
                              <span class="fa fa-shopping-cart"></span>
                            </a>
                          </li> <?php } elseif (
                                  $usertype == 0
                              ) { ?> <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../logout.php?logout">
                              <span>Logout</span>
                            </a>
                          </li> <?php }
                          } else {
                               ?> <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../login/login-page.php">
                              <span>Login</span>
                            </a>
                          </li> <?php
                          } ?>
                        </ul>
                        <!--nav-->
                      </div>
                    </nav>
                  </div>
                </div>
                <!--row-->
              </div>
            </div>
          </div>
        </div>
      </header>
      <div class="page-heading">
        <div class="breadcrumbs">
          <div class="container">
            <div class="row">
              <div class="col-xs-12">
                <ul>
                  <li class="home">
                    <a href="index.php" title="Go to Home Page">Home</a>
                    <span>&rsaquo; </span>
                  </li>
                  <li class="category1601">
                    <strong>Vehicles</strong>
                  </li>
                </ul>
              </div>
              <!--col-xs-12-->
            </div>
            <!--row-->
          </div>
          <!--container-->
        </div>
        <div class="page-title">
          <h2>VEHICLE LISTING</h2>
        </div>
      </div>
      <!--breadcrumbs-->
      <!-- BEGIN Main Container col2-left -->
      
<section class="main-container col2-left-layout bounceInUp animated">
  <div class="container">
    <div class="row">
      <div class="col-main product-grid">
        <div class="pro-coloumn">
          <article class="col-main">
            <!-- Sorting & Pagination Controls -->
            <div class="toolbar">
              <div class="sorter">
                <div class="view-mode">
                  <a href="grid.php" title="Grid" class="button-grid">&nbsp;</a>
                  <span title="List" class="button button-active button-list">&nbsp;</span>
                </div>
              </div>
              <div class="pager">
                <div id="limiter">
                  <label>View: </label>
                  <ul>
                    <li><a href="#"><?= $limit ?><span class="right-arrow"></span></a>
                      <ul>
                        <li><a href="?limit=6&page=1">6</a></li>
                        <li><a href="?limit=12&page=1">12</a></li>
                        <li><a href="?limit=24&page=1">24</a></li>
                        <li><a href="?limit=30&page=1">30</a></li>
                      </ul>
                    </li>
                  </ul>
                </div>
                <div class="pages">
                  <label>Page:</label>
                  <ul class="pagination">
                    <?php if ($page > 1): ?>
                      <li><a href="?page=<?= $page - 1 ?>&limit=<?= $limit ?>">&laquo;</a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                      <li class="<?= ($i == $page) ? 'active' : '' ?>">
                        <a href="?page=<?= $i ?>&limit=<?= $limit ?>"><?= $i ?></a>
                      </li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                      <li><a href="?page=<?= $page + 1 ?>&limit=<?= $limit ?>">&raquo;</a></li>
                    <?php endif; ?>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Vehicle List -->
            <div class="row">
              <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                  <div class="col-12 mb-4">
                    <div class="card mb-3">
                      <div class="row g-0">
                        <div class="col-md-4">
                          <a href="details.php?vehicle_id=<?= $row['vehicle_id'] ?>">
                            <img class="img-fluid rounded-start" src="../vehicleimages/<?= $row['image_link']; ?>" alt="Vehicle image">
                          </a>
                        </div>
                        <div class="col-md-8">
                          <div class="card-body">
                            <h5 class="card-title">
                              <a href="details.php?vehicle_id=<?= $row['vehicle_id'] ?>" class="text-decoration-none text-dark">
                                <?= htmlspecialchars($row['make_name'] ?? 'N/A') ?> <?= htmlspecialchars($row['model'] ?? '') ?>
                              </a>
                            </h5>
                            <p class="card-text">
                              <strong>Engine Capacity:</strong> <?= htmlspecialchars($row['engine_capacity'] ?? 'N/A') ?> liters<br>
                              <strong>Transmission:</strong> <?= htmlspecialchars($row['transmission_type'] ?? 'N/A') ?><br>
                              <strong>Horsepower:</strong> <?= htmlspecialchars($row['horsepower'] ?? 'N/A') ?> Hp<br>
                              <strong>Colour:</strong> <?= htmlspecialchars($row['colour_name'] ?? 'N/A') ?>
                              <br>
                            </p>
                            <p class="price text-primary fw-bold">
                              INR <?= number_format($row['price'], 2) ?>
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endwhile; ?>
              <?php else: ?>
                <div class="col-12 text-center mt-5">
                  <h4 class="text-danger">No Vehicles Found</h4>
                </div>
              <?php endif; ?>
            </div>
          </article>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Make sure to include the Bootstrap JS and CSS for full functionality -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <!--main-container col2-left-layout-->
      <footer>
        <!-- BEGIN INFORMATIVE FOOTER -->
        <div class="footer-inner">
          <div class="our-features-box wow bounceInUp animated animated">
            <div class="container">
              <ul>
                <li>
                  <div class="feature-box">
                    <div class="icon-truck">
                      <img src="images/world-icon.png" alt="Image">
                    </div>
                    <div class="content">
                      <h6>World's #1</h6>
                      <p>Largest Auto portal</p>
                    </div>
                  </div>
                </li>
                <li>
                  <div class="feature-box">
                    <div class="icon-support">
                      <img src="images/car-sold-icon.png" alt="Image">
                    </div>
                    <div class="content">
                      <h6>Car Sold</h6>
                      <p>Every 4 minute</p>
                    </div>
                  </div>
                </li>
                <li>
                  <div class="feature-box">
                    <div class="icon-money">
                      <img src="images/tag-icon.png" alt="Image">
                    </div>
                    <div class="content">
                      <h6>Offers</h6>
                      <p>Stay updated pay less</p>
                    </div>
                  </div>
                </li>
                <li class="last">
                  <div class="feature-box">
                    <div class="icon-return">
                      <img src="images/compare-icon.png" alt="Image">
                    </div>
                    <div class="content">
                      <h6>Compare</h6>
                      <p>Decode the right car</p>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="container">
            <div class="row">
              <div class="col-sm-4 col-xs-12 col-lg-4">
                <div class="co-info">
                  <h4>SHOWROOM</h4>
                  <address>
                    <div>
                      <span>Vimal Tormal Poddar, <br> BCA Collage, <br> Pandesara, <br> Surat-395006 </span>
                    </div>
                    <div>
                      <span> (0261) 8756172</span>
                    </div>
                    <div>
                      <span>
                        <a href="#">CarPoint@gmail.com</a>
                      </span>
                    </div>
                    <div>
                      <span>Mon - Fri : 09am to 06pm</span>
                    </div>
                  </address>
                </div>
              </div>
              <div class="col-sm-8 col-xs-12 col-lg-8">
                <div class="footer-column">
                  <h4>Quick Links</h4>
                  <ul class="links">
                    <li>
                      <a title="FAQs" href="#">FAQs</a>
                    </li>
                    <li>
                      <a title="Payment" href="#">Payment</a>
                    </li>
                    <li>
                      <a title="Shipment" href="#">Shipment</a>
                    </li>
                    <li>
                      <a title="Where is my order?" href="#">Where is my order?</a>
                    </li>
                    <li class="last">
                      <a title="Return policy" href="#">Return policy</a>
                    </li>
                  </ul>
                </div>
                <div class="footer-column">
                  <h4>Style Advisor</h4>
                  <ul class="links">
                    <li class="first">
                      <a title="Your Account" href="#">Your Account</a>
                    </li>
                    <li>
                      <a title="Information" href="#">Information</a>
                    </li>
                    <li>
                      <a title="Addresses" href="#">Addresses</a>
                    </li>
                    <li>
                      <a title="Orders History" href="#">Orders History</a>
                    </li>
                    <li class="last">
                      <a title=" Additional Information" href="#"> Additional Information</a>
                    </li>
                  </ul>
                </div>
                <div class="footer-column">
                  <h4>Information</h4>
                  <ul class="links">
                    <li class="first">
                      <a title="Site Map" href="#">Site Map</a>
                    </li>
                    <li>
                      <a title="Advanced Search" href="#">Advanced Search</a>
                    </li>
                    <li>
                      <a title="History" href="#">About Us</a>
                    </li>
                    <li>
                      <a title="History" href="#">Contact Us</a>
                    </li>
                    <li>
                      <a title="Suppliers" href="#">Suppliers</a>
                    </li>
                  </ul>
                </div>
              </div>
              <!--col-sm-12 col-xs-12 col-lg-8-->
              <!--col-xs-12 col-lg-4-->
            </div>
            <!--row-->
          </div>
          <!--container-->
        </div>
        <!--footer-inner-->
        <div class="footer-top">
          <div class="container">
            <div class="row">
              <div class="col-xs-12 col-sm-4">
                <div class="social">
                  <ul>
                    <li class="fb">
                      <a href="#"></a>
                    </li>
                    <li class="tw">
                      <a href="#"></a>
                    </li>
                    <li class="googleplus">
                      <a href="#"></a>
                    </li>
                    <li class="linkedin">
                      <a href="#"></a>
                    </li>
                    <li class="youtube">
                      <a href="#"></a>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-sm-4 col-xs-12 coppyright">
                <a target="_blank" href="../dealership/index.php">2025 CarPoint &reg; | All Rights Reserved. &copy;</a>
              </div>
              <div class="col-xs-12 col-sm-6 col-md-4">
  <div class="d-flex align-items-center gap-3 payment-accept">
    <img src="images/payment-1.png" alt="GPay" class="payment-icon">
    <img src="images/payment-2.png" alt="Paytm" class="payment-icon">
    <img src="images/payment-3.png" alt="PhonePe" class="payment-icon">
    <img src="images/payment-4.png" alt="Other" class="payment-icon">
  </div>
</div>
            </div>
          </div>
        </div>
        <!-- BEGIN SIMPLE FOOTER -->
      </footer>
      <!-- End For version 1,2,3,4,6 -->
    </div>
    <!--page-->
<!-- Mobile Menu-->
<div id="mobile-menu">
    <ul>
      <li>
        <div class="mm-search">
          <form id="search1" name="search">
            <div class="input-group">
              <div class="input-group-btn">
                <button class="btn btn-default" type="submit">
                  <i class="fa fa-search"></i>
                </button>
              </div>
              <input type="text" class="form-control simple" placeholder="Search ..." name="srch-term" id="srch-term">
            </div>
          </form>
        </div>
      </li>
      <li>
        <a class="level-top" href="index.php">
          <span>Home</span>
        </a>
      </li>
      <li>
        <a class="level-top" href="grid.php">
          <span>Listing</span>
        </a>
      </li>
      <li>
          <a href="#">Pages</a>
          <ul class="level1">
            <li class="level1 first">
              <a href="compare.php">
                <span>Car Compare</span>
              </a>
            </li>
            <li class="level1 nav-10-2">
              <a href="car_loan.php">
                <span>Loan Calculator</span>
              </a>
            </li>
            <li class="level1 nav-10-3">
              <a href="services-parts.php">
                <span>Services-Parts</span>
              </a>
            </li>
            <li class="level1 nav-10-4">
              <a href="test_drive.php">
                <span>Test Drive</span>
              </a>
            </li>
            <li class="level1 first parent">
              <a href="rent_car.php">
                <span>Rent Car</span>
              </a>
            </li>
          </ul>
        </li>
      <li>
        <a class="level-top" href="contact-us.php">
          <span>Contact</span>
        </a>
      </li>
      <li>
        <a class="level-top" href="about-us.php">
          <span>About</span>
        </a>
      </li>
      <?php if (
                              isset($_SESSION["Id"]) &&
                              isset($_SESSION["UserType"])
                          ) {
                              $usertype = $_SESSION["UserType"];
                              if (
                                  $usertype == 1
                              ) { ?> <li class="mega-menu hidden-sm">
                            <a class="level-top" href="wishlist.php">
                              <span>Wishlist</span>
                            </a>
                          </li>
                          <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../user/index.php">
                              <span>Dashboard‎</span>
                            </a>
                          </li>
                          <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../user/mycart.php" title="View my cart">
                              <span class="fa fa-shopping-cart"></span>
                            </a>
                          </li>
                          
                          </li> <?php } elseif (
                                  $usertype == 0
                              ) { ?> <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../logout.php?logout">
                              <span>Logout</span>
                            </a>
                          </li> <?php }
                          } else {
                               ?> <li class="mega-menu hidden-sm">
                            <a class="level-top" href="../login/login-page.php">
                              <span>Login</span>
                            </a>
                          </li> <?php
                          } ?>
      </li>
    </ul>
  </div>
    <!-- JavaScript -->
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="js/parallax.js"></script>
    <script type="text/javascript" src="js/revslider.js"></script>
    <script type="text/javascript" src="js/common.js"></script>
    <script type="text/javascript" src="js/jquery.bxslider.min.js"></script>
    <script type="text/javascript" src="js/owl.carousel.min.js"></script>
    <script type="text/javascript" src="js/jquery.mobile-menu.min.js"></script>
    <script src="js/countdown.js"></script>
    <script>
      jQuery(document).ready(function() {
        jQuery('#rev_slider_4').show().revolution({
          dottedOverlay: 'none',
          delay: 5000,
          startwidth: 1170,
          startheight: 650,
          hideThumbs: 200,
          thumbWidth: 200,
          thumbHeight: 50,
          thumbAmount: 2,
          navigationType: 'thumb',
          navigationArrows: 'solo',
          navigationStyle: 'round',
          touchenabled: 'on',
          onHoverStop: 'on',
          swipe_velocity: 0.7,
          swipe_min_touches: 1,
          swipe_max_touches: 1,
          drag_block_vertical: false,
          spinner: 'spinner0',
          keyboardNavigation: 'off',
          navigationHAlign: 'center',
          navigationVAlign: 'bottom',
          navigationHOffset: 0,
          navigationVOffset: 20,
          soloArrowLeftHalign: 'left',
          soloArrowLeftValign: 'center',
          soloArrowLeftHOffset: 20,
          soloArrowLeftVOffset: 0,
          soloArrowRightHalign: 'right',
          soloArrowRightValign: 'center',
          soloArrowRightHOffset: 20,
          soloArrowRightVOffset: 0,
          shadow: 0,
          fullWidth: 'on',
          fullScreen: 'off',
          stopLoop: 'off',
          stopAfterLoops: -1,
          stopAtSlide: -1,
          shuffle: 'off',
          autoHeight: 'off',
          forceFullWidth: 'on',
          fullScreenAlignForce: 'off',
          minFullScreenHeight: 0,
          hideNavDelayOnMobile: 1500,
          hideThumbsOnMobile: 'off',
          hideBulletsOnMobile: 'off',
          hideArrowsOnMobile: 'off',
          hideThumbsUnderResolution: 0,
          hideSliderAtLimit: 0,
          hideCaptionAtLimit: 0,
          hideAllCaptionAtLilmit: 0,
          startWithSlide: 0,
          fullScreenOffsetContainer: ''
        });
      });
    </script>
    <script type="text/javascript">
      function HideMe() {
        jQuery('.popup1').hide();
        jQuery('#fade').hide();
      }
    </script>
  </body>
</html>