<?php

session_start(); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title> Test Car </title>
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
                              <span>Contact‎</span>
                            </a>
                          </li>
                          <li class="mega-menu hidden-sm">
                            <a class="level-top" href="about-us.php">
                              <span>About us‎</span>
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
      <!--container-->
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
                    <strong>Test Drive</strong>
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
          <h2>Test Drive</h2>
        </div>
      </div>
      <!--breadcrumbs-->
      <!-- BEGIN Main Container --> 



      <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carpoint_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$carsQuery = "SELECT vehicle_id, model, year, price FROM vehicles WHERE in_stock = 1";
$carsResult = mysqli_query($conn, $carsQuery);

$driversQuery = "SELECT id, name FROM drivers";
$driversResult = mysqli_query($conn, $driversQuery);

// Initialize message variables
$successMessage = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_id = $_POST['car_id'];
    $test_date = $_POST['test_date'];
    $test_time = $_POST['test_time'];
    $user_id = 1;

    $driver_id = isset($_POST['driver_id']) && $_POST['driver_id'] !== "" ? $_POST['driver_id'] : NULL;

    if (!is_null($driver_id)) {
        $stmt = $conn->prepare("SELECT id FROM drivers WHERE id = ?");
        $stmt->bind_param("i", $driver_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 0) {
            $errorMessage = "Error: Invalid Driver ID!";
        }
        $stmt->close();
    }

    if (empty($errorMessage)) {
        $insertQuery = "INSERT INTO test_drives (user_id, car_id, driver_id, test_date, test_time) 
                        VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("iiiss", $user_id, $car_id, $driver_id, $test_date, $test_time);

        if ($stmt->execute()) {
            $successMessage = "Test drive request submitted successfully!";
        } else {
            $errorMessage = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>

      <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Car Test Drive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-size: 1.4rem;
        }
        h2 {
            font-size: 2.5rem;
        }
        .form-label {
            font-size: 1.6rem;
        }
        .form-select, .form-control {
            font-size: 1.4rem;
        }
        .btn {
            font-size: 1.6rem;
            padding: 12px;
        }
    </style>
    <script>
        function toggleDriverOption() {
            var driverSection = document.getElementById('driver-section');
            var withDriver = document.getElementById('with-driver').checked;
            driverSection.style.display = withDriver ? 'block' : 'none';
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-lg p-5 border-0 rounded-4 bg-white">
            <h2 class="text-center text-primary mb-5 fw-bold">Book a Test Drive</h2>
            <form method="POST">
                <div class="mb-5">
                    <label class="form-label fw-semibold">Select Car:</label>
                    <select name="car_id" class="form-select form-select-lg" required>
                        <?php mysqli_data_seek($carsResult, 0); while ($car = mysqli_fetch_assoc($carsResult)) { ?>
                            <option value="<?php echo $car['vehicle_id']; ?>">
                                <?php echo $car['model'] . " (" . $car['year'] . ") - ₹" . $car['price']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="form-label fw-semibold">Do you need a driver?</label>
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input type="radio" class="form-check-input" name="need_driver" id="with-driver" value="yes" onclick="toggleDriverOption()">
                            <label class="form-check-label" for="with-driver">Yes</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" class="form-check-input" name="need_driver" id="without-driver" value="no" onclick="toggleDriverOption()" checked>
                            <label class="form-check-label" for="without-driver">No</label>
                        </div>
                    </div>
                </div>
                <div id="driver-section" class="mb-5" style="display: none;">
                    <label class="form-label fw-semibold">Select Driver:</label>
                    <select name="driver_id" class="form-select form-select-lg">
                        <option value="">Select a Driver</option>
                        <?php mysqli_data_seek($driversResult, 0); while ($driver = mysqli_fetch_assoc($driversResult)) { ?>
                            <option value="<?php echo $driver['id']; ?>">
                                <?php echo $driver['name']; ?>
                            </option>
                        <?php } ?> 
                    </select>
                </div>
                <div class="mb-5">
                    <label class="form-label fw-semibold">Select Date:</label>
                    <input type="date" name="test_date" class="form-control form-control-lg" required min="<?= date('Y-m-d') ?>">
                </div>
                <div class="mb-5">
                    <label class="form-label fw-semibold">Select Time:</label>
                    <input type="time" name="test_time" class="form-control form-control-lg" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">Submit</button>

                <!-- ✅ Show message BELOW the submit button -->
                <?php if (!empty($successMessage)): ?>
                    <div class="alert alert-success mt-4 text-center fw-semibold"><?php echo $successMessage; ?></div>
                <?php elseif (!empty($errorMessage)): ?>
                    <div class="alert alert-danger mt-4 text-center fw-semibold"><?php echo $errorMessage; ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



      <footer style="margin-top: 40px;">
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
                <a target="_blank" href="../dealership/index.php">2025 CarPoint &reg; | All Rights Reserved. &copy; &reg;</a>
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
    <script type="text/javascript" src="js/parallax.js"></script>
    <script type="text/javascript" src="js/revslider.js"></script>
    <script type="text/javascript" src="js/common.js"></script>
    <script type="text/javascript" src="js/jquery.bxslider.min.js"></script>
    <script type="text/javascript" src="js/jquery.flexslider.js"></script>
    <script type="text/javascript" src="js/owl.carousel.min.js"></script>
    <script type="text/javascript" src="js/jquery.mobile-menu.min.js"></script>
  </body>
</html>