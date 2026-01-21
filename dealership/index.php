<?php
session_start();
// if (!isset($_SESSION['User'])) {
// $_SESSION['error'] = "Session timed out. Please login to continue.";
// header('location:../login/login-page.php');
// } elseif (isset($_SESSION['UserType'])) {
// $usertype = $_SESSION['UserType'];

// if ($usertype == 0) {
// header('location:../admin/index.php');
// }
// }
// Fetch distinct categories
// Fetch filter options from the database
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title> Home</title>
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
    <!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome for Icons (Optional) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <!-- Slider -->
            <div class="home-slider5">
              <div id="thmg-slideshow" class="thmg-slideshow">
                <div id='rev_slider_4_wrapper' class='rev_slider_wrapper fullwidthbanner-container'>
                  <div id='rev_slider_4' class='rev_slider fullwidthabanner'>
                    <ul>
                      <li data-transition='random' data-slotamount='7' data-masterspeed='1000' data-thumb='images/slide-img1.jpg'>
                        <img src='images/slide-img1.jpg' data-bgfit='cover' data-bgrepeat='no-repeat' alt="banner" />
                        <div class="container">
                          <div class="content_slideshow">
                            <div class="row">
                              <div>
                                <div class="info">
                                  <div class='tp-caption ExtraLargeTitle sft  tp-resizeme ' data-endspeed='500' data-speed='500' data-start='1100' data-easing='Linear.easeNone' data-splitin='none' data-splitout='none' data-elementdelay='0.1' data-endelementdelay='0.1' style='z-index:2; white-space:nowrap;'>
                                    <span>Top Brands 2020</span>
                                  </div>
                                  <div class='tp-caption LargeTitle sfl  tp-resizeme ' data-endspeed='500' data-speed='500' data-start='1300' data-easing='Linear.easeNone' data-splitin='none' data-splitout='none' data-elementdelay='0.1' data-endelementdelay='0.1' style='z-index:3; white-space:nowrap;'>
                                    <span style="font-weight:normal; display:block">Modern-classic</span> incredible
                                  </div>
                                  
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li data-transition='random' data-slotamount='7' data-masterspeed='1000' data-thumb='images/slide-img2.jpg'>
                        <img src='images/slide-img2.jpg' data-bgfit='cover' data-bgrepeat='no-repeat' alt="banner" />
                        <div class="container">
                          <div class="content_slideshow">
                            <div class="row">
                              <div>
                                <div class="info">
                                  <div class='tp-caption ExtraLargeTitle sft  tp-resizeme ' data-endspeed='500' data-speed='500' data-start='1100' data-easing='Linear.easeNone' data-splitin='none' data-splitout='none' data-elementdelay='0.1' data-endelementdelay='0.1' style='z-index:2; white-space:nowrap;'>
                                    <span>Top Brands 2020</span>
                                  </div>
                                  <div class='tp-caption LargeTitle sfl  tp-resizeme ' data-endspeed='500' data-speed='500' data-start='1300' data-easing='Linear.easeNone' data-splitin='none' data-splitout='none' data-elementdelay='0.1' data-endelementdelay='0.1' style='z-index:3; white-space:nowrap;'>
                                    <span style="font-weight:normal; display:block">Modern-classic</span> Decorative
                                  </div>
                                 
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                    <div class="tp-bannertimer"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!------------- Find Car by Categories -------------------> 
        <form class="b-filter p-4 bg-light rounded shadow-sm" action="gridsearch.php" method="POST">
    <div class="row g-3 row-cols-md-3">
        <div class="col">
            <label class="form-label fs-4 fw-bold">Make</label>
            <select class="form-select fs-5 p-3" name="make">
                <option value="">Select Make</option>
                <?php
                include '../api/getManufacturers.php';
                if ($result) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<option value='" . $row['make_id'] . "'>" . $row['name'] . "</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="col">
            <label class="form-label fs-4 fw-bold">Car Status</label>
            <select class="form-select fs-5 p-3" name="status">
                <option value="">Select Car Status</option>
                <option value="Brand New">Brand New</option>
                <option value="Recondition">Recondition</option>
            </select>
        </div>

        <div class="col">
            <label class="form-label fs-4 fw-bold">Type</label>
            <select class="form-select fs-5 p-3" name="type">
                <option value="">Select Type</option>
                <option value="Coupe">Coupe</option>
                <option value="Spyder">Spyder</option>
            </select>
        </div>

        <div class="col">
            <label class="form-label fs-4 fw-bold">Colour</label>
            <select class="form-select fs-5 p-3" name="colour">
                <option value="">Select Colour</option>
                <?php
                include '../api/getColours.php';
                if ($result) {
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<option value='" . $row['id'] . "'>" . $row['colour'] . "</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="col">
            <label class="form-label fs-4 fw-bold">Year</label>
            <select class="form-select fs-5 p-3" name="year">
                <option value="">Select Year</option>
                <?php for ($y = 2025; $y >= 2015; $y--) echo "<option value='$y'>$y</option>"; ?>
            </select>
        </div>

        <div class="col">
            <label class="form-label fs-4 fw-bold">Transmission</label>
            <select class="form-select fs-5 p-3" name="transmission">
                <option value="">Select Transmission</option>
                <option value="Manual">Manual</option>
                <option value="Automatic">Automatic</option>
            </select>
        </div>

        <!-- 🔥 FULL-WIDTH SEARCH BUTTON 🔥 -->
        <div class="col-md-12 text-center">
            <button class="btn btn-lg btn-primary fw-bold w-100 mt-3 p-4" type="submit">
                <i class="fas fa-search"></i> SEARCH VEHICLE
            </button>
        </div>
    </div>
</form>



        <!-- best Pro Slider -->
        <section class=" wow bounceInUp animated">
          <div class="hot_deals slider-items-products container">
            <div class="new_title">
              <h2>Up for Sale</h2>
            </div>
            <div id="hot_deals" class="product-flexslider hidden-buttons">
              <div class="slider-items slider-width-col4 products-grid"> <?php
              include "../api/getVehiclesrev.php";
              if ($result) {
                  while (
                      $row = mysqli_fetch_array($result)
                  ) { ?> <div class="item">
                  <div class="item-inner">
                    <div class="item-img">
                      <div class="item-img-info">
                        <a href="details.php?vehicle_id=
																																							<?php echo $row["vehicle_id"]; ?>" title="See details" class="product-image">
                          <img src="../vehicleimages/
																																								<?php echo $row["image_link"]; ?>" alt="Vehicle image">
                        </a> <?php
                        $condition = $row["vehicle_condition"];
                        if (
                            $condition == "Brand New"
                        ) { ?> <div class="new-label new-top-left">New</div> <?php } elseif (
                            $condition == "Recondition"
                        ) { ?> <div class="sale-label new-top-left">Used</div> <?php }
                        ?> 
                      </div>
                    </div>
                    <div class="item-info">
                      <div class="info-inner">
                        <div class="item-title">
                          <a href="details.php?vehicle_id=
																																									<?php echo $row["vehicle_id"]; ?>" title="See details"> <?php echo $row[
    "name"
]; ?> <?php echo $row["model"]; ?> </a>
                        </div>
                        <div class="item-content">
                          <div class="item-price">
                            <div class="price-box">
                              <span class="regular-price">
                                <span class="price">INR <?php echo $row[
                                    "price"
                                ]; ?> </span>
                              </span>
                            </div>
                          </div>
                          <div class="other-info">
                            <div class="col-km">
                              <i class="fa fa-tachometer"></i> <?php echo $row[
                                  "colour"
                              ]; ?>
                            </div>
                            <div class="col-engine">
                              <i class="fa fa-gear"></i> <?php echo $row[
                                  "transmission_type"
                              ]; ?>
                            </div>
                            <div class="col-date">
                              <i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $row[
                                  "year"
                              ]; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> <?php }
              }
              ?> </div>
            </div>
          </div>
        </section>
        <!-- best seller Slider -->
        <section class=" wow bounceInUp animated">
          <div class="hot_deals slider-items-products container">
            <div class="new_title">
              <h2>Best Seller Cars</h2>
            </div>
            <div id="hot_deals" class="product-flexslider hidden-buttons">
              <div class="slider-items slider-width-col4 products-grid"> <?php
              include "../api/getVehicles.php";
              if ($result) {
                  while (
                      $row = mysqli_fetch_array($result)
                  ) { ?> <div class="item">
                  <div class="item-inner">
                    <div class="item-img">
                      <div class="item-img-info">
                        <a href="details.php?vehicle_id=
																																								<?php echo $row["vehicle_id"]; ?>" title="See details" class="product-image">
                          <img src="../vehicleimages/
																																									<?php echo $row["image_link"]; ?>" alt="Vehicle image">
                        </a> <?php
                        $condition = $row["vehicle_condition"];
                        if (
                            $condition == "Brand New"
                        ) { ?> <div class="new-label new-top-left">New</div> <?php } elseif (
                            $condition == "Recondition"
                        ) { ?> <div class="sale-label new-top-left">Used</div> <?php }
                        ?> 
                      </div>
                    </div>
                    <div class="item-info">
                      <div class="info-inner">
                        <div class="item-title">
                          <a href="details.php?vehicle_id=
																																										<?php echo $row["vehicle_id"]; ?>" title="See details"> <?php echo $row[
    "name"
]; ?> <?php echo $row["model"]; ?> </a>
                        </div>
                        <div class="item-content">
                          <div class="item-price">
                            <div class="price-box">
                              <span class="regular-price">
                                <span class="price">INR <?php echo $row[
                                    "price"
                                ]; ?> </span>
                              </span>
                            </div>
                          </div>
                          <div class="other-info">
                            <div class="col-km">
                              <i class="fa fa-tachometer"></i> <?php echo $row[
                                  "colour"
                              ]; ?>
                            </div>
                            <div class="col-engine">
                              <i class="fa fa-gear"></i> <?php echo $row[
                                  "transmission_type"
                              ]; ?>
                            </div>
                            <div class="col-date">
                              <i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $row[
                                  "year"
                              ]; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> <?php }
              }
              ?> </div>
            </div>
          </div>
        </section>

 <!--------------------------- make us diffrent ---------------------------------------->
        <section class=" wow bounceInUp animated">
          <div class="hot_deals slider-items-products container">
            <div class="new_title">
              <h2>Our Featured Cars</h2>
            </div>
            <div id="hot_deals" class="product-flexslider hidden-buttons">
              <div class="slider-items slider-width-col4 products-grid"> 
                   
                <div class="item" style="margin-top: 0px;">
                  <div class="other-info">
                            <div class="col-engine">&nbsp;</div>
                            <div class="col-engine text-center fw-bold text-black fs-2">
                             INNOVATION
                            </div><br>
                            <div class="other-info"></div>
                         
                        <div class="item-inner">
                          <p class="text-muted small mb-0 fs-5 " style="font-weight: 500;">
                          At CarPoint, we believe innovation is the fuel that drives the future. The automotive industry is at the forefront and today’s vehicles are no longer just modes of transport—they're intelligent, interconnected machines. From cutting-edge design to seamless digital integration, CarPoint showcases the most advanced vehicles that redefine performance, comfort, and user experience.
                          </p>
                        </div>
   
                  </div>
                </div>

                <div class="item" style="margin-top: 0px;">
                  <div class="other-info">
                            <div class="col-engine">&nbsp;</div>
                            <div class="col-engine text-center fw-bold text-black fs-2">
                            SAFETY
                            </div><br>
                            <div class="other-info"></div>
                         
                        <div class="item-inner">
                          <p class="text-muted small mb-0 fs-5 " style="font-weight: 500;">
                          Your safety is our highest priority. CarPoint works closely with manufacturers and regulatory bodies to ensure every car meets and exceeds safety standards. From advanced driver-assist features to real-time crash detection, we highlight vehicles designed to keep drivers, passengers, and pedestrians safe. We also support secure handling of vehicle data to protect your privacy on and off the road.
                          </p>
                        </div>
   
                  </div>
                </div>

                <div class="item" style="margin-top: 0px;">
                  <div class="other-info">
                            <div class="col-engine">&nbsp;</div>
                            <div class="col-engine text-center fw-bold text-black fs-2">
                            TECHNOLOGY
                            </div><br>
                            <div class="other-info"></div>
                         
                        <div class="item-inner">
                          <p class="text-muted small mb-0 fs-5 " style="font-weight: 500;">
                          CarPoint is where tech meets the road. The automotive world is rapidly evolving, and we embrace this shift with a focus on vehicles packed with intelligent systems—from smart sensors and digital dashboards to AI-powered autonomous driving technologies. Our platform brings these innovations to your fingertips, offering insights and access to cars built for the future.
                          </p>
                        </div>
   
                  </div>
                </div>

                <div class="item" style="margin-top: 0px;">
                  <div class="other-info">
                            <div class="col-engine">&nbsp;</div>
                            <div class="col-engine text-center fw-bold text-black fs-2">
                            SUSTAINABILITY
                            </div><br>
                            <div class="other-info"></div>
                         
                        <div class="item-inner">
                          <p class="text-muted small mb-0 fs-5 " style="font-weight: 500;">
                          The road to tomorrow is green. CarPoint promotes vehicles that are not only high-performing but also environmentally responsible. With a strong focus on electric and hybrid models, eco-friendlyand sustainable materials, we help you drive change—literally. Join us in supporting a cleaner, greener automotive world where every choice makes a difference for the planet.
                          </p>
                        </div>
   
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Home Logo Brand Block -->
        <div class="logo-brand container">
          <div class="brand-title">
            <h2>Popular Brands</h2>
          </div>
          <div class="slider-items-products">
            <div id="brand-slider" class="product-flexslider hidden-buttons">
              <div class="slider-items slider-width-col6">
                <!-- Item -->
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand1.png" alt="Image">
                    </a>
                  </div>
                </div>
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand2.png" alt="Image">
                    </a>
                  </div>
                </div>
                <!-- End Item -->
                <!-- Item -->
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand3.png" alt="Image">
                    </a>
                  </div>
                </div>
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand4.png" alt="Image">
                    </a>
                  </div>
                </div>
                <!-- End Item -->
                <!-- Item -->
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand5.png" alt="Image">
                    </a>
                  </div>
                </div>
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand6.png" alt="Image">
                    </a>
                  </div>
                </div>
                <!-- End Item -->
                <!-- Item -->
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand1.png" alt="Image">
                    </a>
                  </div>
                </div>
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand2.png" alt="Image">
                    </a>
                  </div>
                </div>
                <!-- End Item -->
                <!-- Item -->
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand3.png" alt="Image">
                    </a>
                  </div>
                </div>
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand4.png" alt="Image">
                    </a>
                  </div>
                </div>
                <!-- End Item -->
                <!-- Item -->
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand5.png" alt="Image">
                    </a>
                  </div>
                </div>
                <div class="item">
                  <div class="logo-item">
                    <a href="#">
                      <img src="images/brand6.png" alt="Image">
                    </a>
                  </div>
                </div>
                <!-- End Item -->
              </div>
            </div>
          </div>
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
        <a class="level-top" href="#">
          <span>Home</span>
        </a>
      </li>
      <li>
        <a class="level-top" href="grid.php">
          <span>Listing</span>
        </a>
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
      <script>
        var dthen1 = new Date("12/25/17 11:59:00 PM");
        start = "08/04/15 03:02:11 AM";
        start_date = Date.parse(start);
        var dnow1 = new Date(start_date);
        if (CountStepper > 0) ddiff = new Date((dnow1) - (dthen1));
        else ddiff = new Date((dthen1) - (dnow1));
        gsecs1 = Math.floor(ddiff.valueOf() / 1000);
        var iid1 = "countbox_1";
        CountBack_slider(gsecs1, "countbox_1", 1);
      </script>
  </body>
</html>
</html>