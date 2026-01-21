<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carpoint_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$itemsPerPage = 6;

// SERVICES PAGINATION
$servicePage = isset($_GET['service_page']) ? (int)$_GET['service_page'] : 1;
$serviceOffset = ($servicePage - 1) * $itemsPerPage;
$totalServices = $conn->query("SELECT COUNT(*) as total FROM services")->fetch_assoc()['total'];
$servicePages = ceil($totalServices / $itemsPerPage);
$services = $conn->query("SELECT * FROM services LIMIT $itemsPerPage OFFSET $serviceOffset");

// PARTS PAGINATION
$partPage = isset($_GET['part_page']) ? (int)$_GET['part_page'] : 1;
$partOffset = ($partPage - 1) * $itemsPerPage;
$totalParts = $conn->query("SELECT COUNT(*) as total FROM parts")->fetch_assoc()['total'];
$partPages = ceil($totalParts / $itemsPerPage);
$parts = $conn->query("SELECT * FROM parts LIMIT $itemsPerPage OFFSET $partOffset");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>services-parts</title>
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

 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
  .services-parts-page {
    font-size: 20px;
    display: flex;
    flex-wrap: nowrap;
    gap: 20px;
  }
  .services-parts-content {
    flex: 3;
  }
  .product-card {
    width: 100%;
    max-width: 260px;
    margin: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
    border-radius: 14px;
    border: 1px solid #ddd;
    cursor: pointer;
    background: #fff;
    text-align: center;
  }
  .product-card:hover {
    transform: scale(1.07) rotateZ(1deg);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
  }
  .product-card img {
    height: 130px;
    object-fit: contain;
    padding: 8px;
  }
  .popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    z-index: 1000;
    display: none;
    justify-content: center;
    align-items: center;
  }

  #cartSidebar{
    z-index: inherit;
  }
  .popup-content {
    display: flex;
    background: white;
    padding: 40px;
    border-radius: 12px;
    width: 60%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    font-size: 1.6rem;
  }
  .popup-img {
    width: 100%;
    max-width: 300px;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }
  .popup-right {
    padding-left: 30px;
    flex: 1;
  }
  .popup-title {
    font-size: 2rem;
    font-weight: bold;
  }
  .popup-description {
    font-size: 1.2rem;
  }
  .add-to-cart-btn {
    margin-top: 20px;
    font-size: 1.4rem;
  }
  .popup-close {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 2.4rem;
    font-weight: bold;
    cursor: pointer;
  }

#cartSidebar {
  width: 100%;
  max-width: 350px;
  background-color: #ffffff;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

#cartSidebar h4 {
  font-weight: bold;
  display: flex;
  align-items: center;
  gap: 10px;
}

#cartItems li {
  margin-bottom: 1rem;
  background-color: #f8f9fa;
  padding: 0.75rem;
  border-radius: 10px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.cart-controls {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 5px;
  flex-wrap: wrap;
}

.cart-controls button {
  border-radius: 50%;
  border: 1px solid #ced4da;
  padding: 5px 10px;
  font-weight: bold;
  background-color: #e9ecef;
  transition: 0.2s ease;
}

.cart-controls button:hover {
  background-color: #dee2e6;
}

#cartSidebar .btn-danger {
  border-radius: 50%;
  padding: 5px 8px;
}

#cartSidebar .btn-primary {
  width: 100%;
  padding: 10px;
  font-size: 1rem;
  font-weight: bold;
  margin-top: 15px;
}

.cart-controls button {
  font-weight: bold;
  width: 32px;
  height: 32px;
  display: inline-flex;
  justify-content: center;
  align-items: center;
}

#payBtn {
  padding: 10px 20px;
  font-size: 1rem;
  width: 100%;
}



</style>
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
                                    <a class="level-top" href="#">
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
                    <strong>Services & Parts</strong>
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
          <h2>Services & Parts</h2>
        </div>
      </div>
      <!--breadcrumbs-->
      <!--------------------------- BEGIN Main Container -----------------------------> 
      <link rel="stylesheet" href="styles.css">

  
  <div class="container my-5">
  <div class="row gx-5">
    
    <!-- Services & Parts Main Content -->
    <div class="col-lg-9 col-12">
      <div class="mb-5">
        <h2>🛠 Services</h2>
        <!-- Services Grid -->
        <div class="row">
        <?php while ($service = $services->fetch_assoc()) { ?>
          <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <div class="product-card" onclick="openPopup('<?= addslashes($service['service_name']) ?>', '<?= addslashes($service['description']) ?>', '../admin/uploads/<?= $service['image'] ?>', <?= $service['price'] ?>, 'service', <?= $service['service_id'] ?>)">
              <img src="../admin/uploads/<?= $service['image'] ?>" alt="<?= htmlspecialchars($service['service_name']) ?>">
              <div class="p-3 text-center">
                <h5 class="card-title"><?= htmlspecialchars($service['service_name']) ?></h5>
                <p class="card-text text-truncate"><?= htmlspecialchars($service['description']) ?></p>
              </div>
              <div class="product-footer d-flex justify-content-between align-items-center px-3 pb-2">
                <span class="text-primary fw-bold">₹<?= number_format($service['price']) ?></span>
                <button class="btn btn-sm btn-outline-success" onclick="event.stopPropagation(); addToCart('service', <?= $service['service_id'] ?>, '<?= addslashes($service['service_name']) ?>', <?= $service['price'] ?>)">🛒</button>
              </div>
            </div>
          </div>
        <?php } ?>
        </div>
        <!-- Pagination -->
        <nav aria-label="Services pagination">
          <ul class="pagination justify-content-center mt-3">
          <?php for ($i = 1; $i <= $servicePages; $i++): ?>
      <li class="page-item <?= ($i == $servicePage) ? 'active' : '' ?>">
        <a class="page-link" href="?service_page=<?= $i ?>&part_page=<?= $partPage ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
          </ul>
        </nav>
      </div>

      <div>
        <h2>🔧 Parts</h2>
        <!-- Parts Grid -->
        <div class="row">
        <?php while ($part = $parts->fetch_assoc()) { ?>
          <div class="col-12 col-sm-6 col-md-4 d-flex justify-content-center">
            <div class="product-card" onclick="openPopup('<?= addslashes($part['part_name']) ?>', '<?= addslashes($part['description']) ?>', '../admin/uploads/<?= $part['image'] ?>', <?= $part['price'] ?>, 'part', <?= $part['part_id'] ?>)">
              <img src="../admin/uploads/<?= $part['image'] ?>" alt="<?= htmlspecialchars($part['part_name']) ?>">
              <div class="p-3 text-center">
                <h5 class="card-title"><?= htmlspecialchars($part['part_name']) ?></h5>
                <p class="card-text text-truncate"><?= htmlspecialchars($part['description']) ?></p>
              </div>
              <div class="product-footer d-flex justify-content-between align-items-center px-3 pb-2">
                <span class="text-primary fw-bold">₹<?= number_format($part['price']) ?></span>
                <button class="btn btn-sm btn-outline-success" onclick="event.stopPropagation(); addToCart('part', <?= $part['part_id'] ?>, '<?= addslashes($part['part_name']) ?>', <?= $part['price'] ?>)">🛒</button>
              </div>
            </div>
          </div>
        <?php } ?>
        </div>
        <!-- Pagination -->
        <nav aria-label="Parts pagination">
          <ul class="pagination justify-content-center mt-3">
          <?php for ($i = 1; $i <= $partPages; $i++): ?>
      <li class="page-item <?= ($i == $partPage) ? 'active' : '' ?>">
        <a class="page-link" href="?service_page=<?= $servicePage ?>&part_page=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
          </ul>
        </nav>
      </div>
    </div>

    <!-- Cart Sidebar -->
    <div class="col-lg-3 col-12">
      <div id="cartSidebar" class="border rounded p-3 sticky-top" style="top: 20px;">
      <h1 class="mb-3">🛒 Cart (<span id="itemCount">0</span> items)</h1>
      <ul id="cartItems"></ul>
<p>Total: ₹<span id="cartTotal">0</span></p>
<button id="payBtn" class="btn btn-primary">Pay with Razorpay</button>

      </div>
    </div>

  </div>
</div> 

<!-- Popup Overlay -->
<div id="popupOverlay" class="popup-overlay" onclick="closePopup(event)">
  <div class="popup-content" onclick="event.stopPropagation()">
    <div class="popup-left">
      <img id="popupImage" src="" alt="Product Image" class="popup-img">
    </div>
    <div class="popup-right">
      <h2 id="popupTitle" class="popup-title">Product Name</h2>
      <p id="popupDescription" class="popup-description">Product Description</p>
      <p id="popupPrice" class="popup-price fw-bold"></p>
      <button onclick="addToCartAndClose()" class="btn btn-success">Add to Cart</button>
    </div>
  </div>
</div>




<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function updateCart() {
  const list = document.getElementById("cartItems");
  const total = document.getElementById("cartTotal");
  const count = document.getElementById("itemCount");
  let sum = 0;
  list.innerHTML = "";

  cart.forEach(item => {
    const li = document.createElement("li");
    li.textContent = `${item.name} x${item.qty} - ₹${item.price * item.qty}`;
    list.appendChild(li);
    sum += item.price * item.qty;
  });

  total.textContent = sum;
  count.textContent = cart.length;
}

document.addEventListener("DOMContentLoaded", () => {
  updateCart();

  document.getElementById("payBtn")?.addEventListener("click", function () {
    let totalAmount = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

    if (totalAmount <= 0) {
      alert("Your cart is empty.");
      return;
    }

    const options = {
      key: "rzp_test_JABsIwuc9IIIci", // Use your own key here
      amount: totalAmount * 100,
      currency: "INR",
      name: "Car Dealership",
      description: "Service/Part Purchase",
      image: "https://example.com/logo.png",
      handler: function (response) {
    sessionStorage.setItem("purchasedCart", JSON.stringify(cart));
    window.location.href = `thankyouitem.php?payment_id=${response.razorpay_payment_id}&amount=${totalAmount}`;
  },
      prefill: {
        name: "<?php echo $_SESSION['user']['name'] ?? 'Guest'; ?>",
        email: "<?php echo $_SESSION['user']['email'] ?? 'guest@example.com'; ?>",
        contact: "<?php echo $_SESSION['user']['contact'] ?? '0000000000'; ?>"
      },
      theme: {
        color: "#3399cc"
      }
    };

    const rzp = new Razorpay(options);
    rzp.open();
  });
});


// POPUP
function openPopup(title, description, image, price, type, id) {
  popupProduct = { title, description, image, price, type, id };
  document.getElementById("popupTitle").innerText = title;
  document.getElementById("popupDescription").innerText = description;
  document.getElementById("popupImage").src = image;
  document.getElementById("popupPrice").innerText = "₹" + price;
  document.getElementById("popupOverlay").style.display = "flex";
}

function closePopup() {
  document.getElementById("popupOverlay").style.display = "none";
}

function handleOverlayClick(event) {
  if (event.target.id === 'popupOverlay') {
    closePopup();
  }
}

function addToCartAndClose() {
  addToCart(popupProduct.type, popupProduct.id, popupProduct.title, popupProduct.price);
  closePopup();
}

// CART FUNCTIONS
function addToCart(type, id, name, price) {
  const existing = cart.find(item => item.type === type && item.id === id);
  if (existing) {
    existing.qty++;
  } else {
    cart.push({ type, id, name, price, qty: 1 });
  }
  saveCart();
  updateCart();
}

function removeFromCart(index) {
  cart.splice(index, 1);
  saveCart();
  updateCart();
}

function changeQty(index, delta) {
  cart[index].qty += delta;
  if (cart[index].qty <= 0) cart.splice(index, 1);
  saveCart();
  updateCart();
}

function saveCart() {
  localStorage.setItem('cart', JSON.stringify(cart));
}

function clearCart() {
  cart = [];
  saveCart();
  updateCart();
}

function updateCart() {
  const cartList = document.getElementById('cartItems');
  const totalDisplay = document.getElementById('cartTotal');
  const countDisplay = document.getElementById('itemCount');

  if (!cartList || !totalDisplay || !countDisplay) return;

  cartList.innerHTML = '';
  let total = 0;
  let itemCount = 0;

  cart.forEach((item, index) => {
    const subtotal = item.price * item.qty;
    total += subtotal;
    itemCount += item.qty;

    const li = document.createElement('li');
    li.classList.add("mb-3");

    li.innerHTML = `
      <strong>${item.name}</strong><br>
      <div class="cart-controls d-flex align-items-center gap-2 flex-wrap">
        <button class="btn btn-sm btn-outline-primary rounded-circle px-2" onclick="changeQty(${index}, -1)">−</button>
        <span>${item.qty}</span>
        <button class="btn btn-sm btn-outline-primary rounded-circle px-2" onclick="changeQty(${index}, 1)">+</button>
        <span>= ₹${subtotal}</span>
        <button onclick="removeFromCart(${index})" class="btn btn-sm btn-danger rounded-circle">x</button>
      </div>
    `;

    cartList.appendChild(li);
  });

  totalDisplay.innerText = total;
  countDisplay.innerText = itemCount;
}

</script>



        <!------------------------ BEGIN INFORMATIVE FOOTER ----------------------------------->
      <footer style="margin-top: 40px;">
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