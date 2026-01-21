<?php
$servername = "localhost";
$username = "root"; // Default for XAMPP
$password = ""; // Default for XAMPP
$database = "carpoint_db"; // Your actual database name

$conn = mysqli_connect($servername, $username, $password, $database);

// Check if connection is successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch vehicles from the database
$query = "SELECT * FROM vehicles";
$result = mysqli_query($conn, $query);

$vehicles = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Fetch selected vehicles
$vehicle1 = null;
$vehicle2 = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id1 = $_POST["vehicle1"] ?? null;
    $id2 = $_POST["vehicle2"] ?? null;

    if ($id1) {
        $query1 = "SELECT * FROM vehicles WHERE vehicle_id = $id1";
        $result1 = mysqli_query($conn, $query1);
        $vehicle1 = mysqli_fetch_assoc($result1);
    }
    if ($id2) {
        $query2 = "SELECT * FROM vehicles WHERE vehicle_id = $id2";
        $result2 = mysqli_query($conn, $query2);
        $vehicle2 = mysqli_fetch_assoc($result2);
    }
}

function getColorName($colorCode) {
  $colors = [
      1 => "Red",
      2 => "Blue",
      3 => "Black",
      4 => "White",
      5 => "Silver",
  ];
  return $colors[$colorCode] ?? "Unknown";
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compare Vehicles</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
    <style>
      body {
        background-color: #f8f9fa;
      }
             /* General Styling */
             .container.compare {
            padding-left: 20px;
            padding-right: 20px;
        }

        /* Title Styling */
        .compare-title {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        /* Label Styling */
        label {
            font-size: 22px; /* Increased font size */
            font-weight: bold; /* Made it bold */
        }

        /* Select Dropdown Styling */
        select {
            font-size: 20px; /* Increased dropdown font size */
            font-weight: bold; /* Made the text bold */
            padding: 10px; /* Added some padding for better UI */
        }

        /* Table Styling */
        .compare-table {
            width: 100%;
            margin-top: 20px;
        }
        .compare-table th {
            font-size: 24px;
            background-color: #343a40;
            color: white;
            text-align: center;
        }
        .compare-table td {
            font-size: 20px;
            padding: 15px;
            text-align: center;
        }
        .compare-table td:first-child {
            font-weight: bold; /* Bold feature names */
        }
        .compare-table img {
            max-width: 150px;
            height: auto;
        }
    </style>
  </head>
  <body>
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
                            <span>Dashboard</span>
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
                  <strong>Compare Cars</strong>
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
        <h2>Compare Cars</h2>
      </div>
    </div>






    
    <div class="container compare mt-4">
        <h2 class="compare-title">Compare Vehicles</h2>
        <form method="POST" class="mb-4">
            <div class="row">
                <div class="col-md-6">
                    <label><strong>Select First Vehicle:</strong></label>
                    <select name="vehicle1" class="form-control" required>
                        <option value="">-- Select a Vehicle --</option>
                        <?php
                        $conn = mysqli_connect("localhost", "root", "", "carpoint_db");
                        if (!$conn) {
                            die("Database connection failed: " . mysqli_connect_error());
                        }
                        $query = "SELECT * FROM vehicles";
                        $result = mysqli_query($conn, $query);
                        $vehicles = mysqli_fetch_all($result, MYSQLI_ASSOC);

                        foreach ($vehicles as $vehicle): ?>
                            <option value="<?php echo $vehicle["vehicle_id"]; ?>">
                                <?php echo $vehicle["model"] . " (" . $vehicle["year"] . ")"; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label><strong>Select Second Vehicle:</strong></label>
                    <select name="vehicle2" class="form-control" required>
                        <option value="">-- Select a Vehicle --</option>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <option value="<?php echo $vehicle["vehicle_id"]; ?>">
                                <?php echo $vehicle["model"] . " (" . $vehicle["year"] . ")"; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-lg btn-primary fw-bold w-100 mt-3 p-4">Compare</button>
        </form>

        <?php
        $vehicle1 = $vehicle2 = null;
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id1 = $_POST["vehicle1"] ?? null;
            $id2 = $_POST["vehicle2"] ?? null;

            if ($id1) {
                $query1 = "SELECT * FROM vehicles WHERE vehicle_id = $id1";
                $result1 = mysqli_query($conn, $query1);
                $vehicle1 = mysqli_fetch_assoc($result1);
            }
            if ($id2) {
                $query2 = "SELECT * FROM vehicles WHERE vehicle_id = $id2";
                $result2 = mysqli_query($conn, $query2);
                $vehicle2 = mysqli_fetch_assoc($result2);
            }
        }
        ?>

        <?php if ($vehicle1 && $vehicle2): ?>
            <div class="compare-table">
                <table class="table table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Feature</th>
                            <th><?php echo htmlspecialchars($vehicle1["model"]); ?></th>
                            <th><?php echo htmlspecialchars($vehicle2["model"]); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Image</td>
                            <td>
                                <img src="<?php echo !empty($vehicle1["image_link"]) 
                                    ? "http://localhost/Car-Point/vehicleimages/" . htmlspecialchars($vehicle1["image_link"]) 
                                    : "http://localhost/Car-Point/vehicleimages/placeholder.png"; ?>" class="car-img">
                            </td>
                            <td>
                                <img src="<?php echo !empty($vehicle2["image_link"]) 
                                    ? "http://localhost/Car-Point/vehicleimages/" . htmlspecialchars($vehicle2["image_link"]) 
                                    : "http://localhost/Car-Point/vehicleimages/placeholder.png"; ?>" class="car-img">
                            </td>
                        </tr>
                        <tr>
                            <td>Year</td>
                            <td><?php echo htmlspecialchars($vehicle1["year"]); ?></td>
                            <td><?php echo htmlspecialchars($vehicle2["year"]); ?></td>
                        </tr>
                        <tr>
                            <td>Engine Capacity</td>
                            <td><?php echo htmlspecialchars($vehicle1["engine_capacity"]); ?>L</td>
                            <td><?php echo htmlspecialchars($vehicle2["engine_capacity"]); ?>L</td>
                        </tr>
                        <tr>
                            <td>Transmission</td>
                            <td><?php echo $vehicle1["transmission"] == 2 ? "Automatic" : "Manual"; ?></td>
                            <td><?php echo $vehicle2["transmission"] == 2 ? "Automatic" : "Manual"; ?></td>
                        </tr>
                        <tr>
                            <td>Horsepower</td>
                            <td><?php echo htmlspecialchars($vehicle1["horsepower"]); ?> HP</td>
                            <td><?php echo htmlspecialchars($vehicle2["horsepower"]); ?> HP</td>
                        </tr>
                        <tr>
                            <td>Vehicle Condition</td>
                            <td><?php echo htmlspecialchars($vehicle1["vehicle_condition"]); ?></td>
                            <td><?php echo htmlspecialchars($vehicle2["vehicle_condition"]); ?></td>
                        </tr>
                        <tr>
    <td>Color</td>
    <td><?php echo htmlspecialchars(getColorName($vehicle1["colour"])); ?></td>
    <td><?php echo htmlspecialchars(getColorName($vehicle2["colour"])); ?></td>
</tr>

                        <tr>
                            <td>Convertible</td>
                            <td><?php echo $vehicle1["convertible"] == 1 ? "Yes" : "No"; ?></td>
                            <td><?php echo $vehicle2["convertible"] == 1 ? "Yes" : "No"; ?></td>
                        </tr>
                        <tr>
                            <td>Seats</td>
                            <td><?php echo htmlspecialchars($vehicle1["seats"]); ?></td>
                            <td><?php echo htmlspecialchars($vehicle2["seats"]); ?></td>
                        </tr>
                        <tr>
                            <td>Price</td>
                            <td>₹<?php echo number_format($vehicle1["price"]); ?></td>
                            <td>₹<?php echo number_format($vehicle2["price"]); ?></td>
                        </tr>
                        <tr>
                            <td>Stock Availability</td>
                            <td><?php echo $vehicle1["in_stock"] == 1 ? "In Stock" : "Out of Stock"; ?></td>
                            <td><?php echo $vehicle2["in_stock"] == 1 ? "In Stock" : "Out of Stock"; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>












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
              <a target="_blank" href="index.php">2025 CarPoint &reg; | All Rights Reserved. &copy;</a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>