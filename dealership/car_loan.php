<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carpoint_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT vehicle_id, make, model, price FROM vehicles";
$result = $conn->query($sql);

function calculateEMI($principal, $annualInterestRate, $loanTenureYears)
{
    $monthlyInterestRate = $annualInterestRate / 100 / 12;
    $numPayments = $loanTenureYears * 12;

    if ($monthlyInterestRate == 0) {
        return $principal / $numPayments;
    }

    $emi =
        ($principal *
            $monthlyInterestRate *
            pow(1 + $monthlyInterestRate, $numPayments)) /
        (pow(1 + $monthlyInterestRate, $numPayments) - 1);

    return $emi;
}

$emi = $totalPayment = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $principal = $_POST["price"];
    $interestRate = $_POST["interest_rate"];
    $tenure = $_POST["tenure"];

    $emi = calculateEMI($principal, $interestRate, $tenure);
    $totalPayment = $emi * ($tenure * 12);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Calculater</title>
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
      .carloanmain {
        font-family: Arial, sans-serif;
        background-color: white;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
      }

      .carloan {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        width: 400px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        transition: transform 0.3s ease-in-out;
      }

      .carloan:hover {
        transform: scale(1.05);
      }

      .carloan h2 {
        color: #00796b;
        text-align: center;
      }

      .carloan select,
      .carloan input[type="number"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
      }

      .carloan input[type="submit"] {
        background: #00796b;
        color: white;
        border: none;
        padding: 12px;
        width: 100%;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s ease;
      }

      .carloan input[type="submit"]:hover {
        background: #004d40;
      }

      .carloan .result {
        font-size: 18px;
        color: #333;
        text-align: center;
        animation: fadeIn 1s;
      }
    </style>
    <script>
      function updatePrice() {
        var carSelect = document.getElementById("car_select");
        var priceInput = document.getElementById("price");
        priceInput.value = carSelect.options[carSelect.selectedIndex].getAttribute("data-price");
      }
    </script>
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
                  <strong>Loan Calculator</strong>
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
        <h2>Loan Calculator</h2>
      </div>
    </div>
    <!---------------------- Main Body ----------------------->
    <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carpoint_db";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch available cars
$carsQuery = "SELECT vehicle_id, model, year, price FROM vehicles WHERE in_stock = 1";
$carsResult = $conn->query($carsQuery);

$cars = [];
while ($row = $carsResult->fetch_assoc()) {
    $cars[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Loan Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function updatePrice() {
            let selectedCar = document.getElementById('carSelect');
            let priceBox = document.getElementById('price');
            let price = selectedCar.options[selectedCar.selectedIndex].getAttribute('data-price');
            priceBox.value = price ? price : '';
        }

        function calculateLoan() {
            let price = parseFloat(document.getElementById('price').value);
            let downPayment = parseFloat(document.getElementById('downPayment').value);
            let interestRate = parseFloat(document.getElementById('interestRate').value) / 100 / 12;
            let months = parseInt(document.getElementById('loanTenure').value) * 12;
            let loanAmount = price - downPayment;

            if (isNaN(price) || isNaN(downPayment) || isNaN(interestRate) || isNaN(months) || loanAmount < 0) {
                alert('Please enter valid inputs.');
                return;
            }

            let monthlyPayment = (loanAmount * interestRate) / (1 - Math.pow(1 + interestRate, -months));
            let totalInterest = (monthlyPayment * months) - loanAmount;
            let totalPayment = monthlyPayment * months;

            document.getElementById('resultSection').style.display = 'block';
            document.getElementById('monthlyPayment').innerText = `₹${monthlyPayment.toFixed(2)}`;
            document.getElementById('totalInterest').innerText = `₹${totalInterest.toFixed(2)}`;
            document.getElementById('totalPayment').innerText = `₹${totalPayment.toFixed(2)}`;

            drawChart(loanAmount, totalInterest);
        }

        function drawChart(loanAmount, totalInterest) {
            let ctx = document.getElementById('loanChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Loan Amount', 'Total Interest'],
                    datasets: [{
                        data: [loanAmount, totalInterest],
                        backgroundColor: ['#3498db', '#e74c3c']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                }
            });
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-lg p-5">
            <h2 class="text-center text-primary display-3 fw-bold">Car Loan Calculator</h2>

            <div class="mb-4">
                <label for="carSelect" class="form-label fs-4">Choose a Car:</label>
                <select id="carSelect" class="form-select fs-4" onchange="updatePrice()">
                    <option value="">Select a Car</option>
                    <?php foreach ($cars as $car): ?>
                        <option data-price="<?= $car['price'] ?>">
                            <?= $car['model'] ?> (<?= $car['year'] ?>) - ₹<?= number_format($car['price'], 2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label for="price" class="form-label fs-4">Car Price (₹):</label>
                <input type="text" id="price" class="form-control fs-4" readonly>
            </div>

            <div class="mb-4">
                <label for="downPayment" class="form-label fs-4">Down Payment (₹):</label>
                <input type="number" id="downPayment" class="form-control fs-4">
            </div>

            <div class="mb-4">
                <label for="interestRate" class="form-label fs-4">Interest Rate (% per year):</label>
                <input type="number" id="interestRate" class="form-control fs-4">
            </div>

            <div class="mb-4">
                <label for="loanTenure" class="form-label fs-4">Loan Tenure (Years):</label>
                <input type="number" id="loanTenure" class="form-control fs-4">
            </div>

            <button onclick="calculateLoan()" class="btn btn-primary w-100 fs-4">Calculate</button>

            <div id="resultSection" class="mt-5" style="display: none;">
                <h3 class="text-center display-5">Results:</h3>
                <p class="fw-bold fs-4">Monthly Payment: <span id="monthlyPayment" class="text-success"></span></p>
                <p class="fw-bold fs-4">Total Interest: <span id="totalInterest" class="text-danger"></span></p>
                <p class="fw-bold fs-4">Total Payment: <span id="totalPayment" class="text-warning"></span></p>
                <div class="text-center mt-3" style="max-width: 300px; margin: auto;">
                    <canvas id="loanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>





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
</html> <?php $conn->close(); ?>
