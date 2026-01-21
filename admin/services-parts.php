<?php
session_start();
if (!isset($_SESSION['User'])) {
  $_SESSION['error'] = "Session timed out. Please login to continue.";
  header('location:../login/login-page.php');
} elseif (isset($_SESSION['UserType'])) {
  $usertype = $_SESSION['UserType'];

  if ($usertype == 1) {
    header('location:../user/index.php');
  }
}
$conn = new mysqli("localhost", "root", "", "carpoint_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Upload Directory
$uploadPath = "uploads/";
if (!is_dir($uploadPath)) {
    mkdir($uploadPath, 0755, true);
}

// Add Service
if (isset($_POST['add_service'])) {
    $name = $_POST['service_name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $imagePath = $uploadPath . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        // Prepare statement for inserting service
        $stmt = $conn->prepare("INSERT INTO services (service_name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $desc, $price, $image); // "ssis" means: string, string, int, string
        $stmt->execute();
        $stmt->close();
    }
}

// Add Part
if (isset($_POST['add_part'])) {
    $name = $_POST['part_name'];
    $desc = $_POST['specifications'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $imagePath = $uploadPath . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
        // Prepare statement for inserting part
        $stmt = $conn->prepare("INSERT INTO parts (part_name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $name, $desc, $price, $image); // "ssis" means: string, string, int, string
        $stmt->execute();
        $stmt->close();
    }
}

// Delete Service
if (isset($_GET['delete_service'])) {
    $id = intval($_GET['delete_service']);
    $conn->query("DELETE FROM services WHERE service_id = $id");
}

// Delete Part
if (isset($_GET['delete_part'])) {
    $id = intval($_GET['delete_part']);
    $conn->query("DELETE FROM parts WHERE part_id = $id");
}

// Fetch Records
$services = $conn->query("SELECT * FROM services ORDER BY created_at DESC");
$parts = $conn->query("SELECT * FROM parts ORDER BY created_at DESC");
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Manage Services & Parts</title>

  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" />
  <link rel="icon" type="image/png" href="images/icons/favicon.ico" />
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <style>
    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
    }

    @media (min-width: 768px) {
      .bd-placeholder-img-lg {
        font-size: 3.5rem;
      }
    }

    .table img {
      width: 80px;
      height: 80px;
      object-fit: contain;
      border-radius: 6px;
      border: 1px solid #ccc;
      background-color: #f9f9f9;
      padding: 4px;
    }
  </style>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
      function confirmDelete(id, type) {
          if (confirm("Are you sure you want to delete this " + type + "?")) {
              window.location.href = "?delete_" + type + "=" + id;
          }
      }
  </script>
  <link href="css/dashboard.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-sm-3 col-md-2 mr-0 text-center text-info" href="#">Welcome <?php echo $_SESSION['User']; ?>!</a>
    <ul class="navbar-nav px-3">
      <li class="nav-item text-nowrap">
        <a class="nav-link" href="../logout.php?logout">Sign out</a>
      </li>
    </ul>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <nav class="col-md-2 d-none d-md-block bg-light sidebar">
        <div class="sidebar-sticky">
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link" href="index.php">
                <span data-feather="list"></span>
                Vehicles
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="addvehicle.php">
                <span data-feather="plus-circle"></span>
                Add Vehicle
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="pendingorders.php">
                <span data-feather="shopping-bag"></span>
                Pending Orders
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="testdrives.php">
                <span data-feather="map"></span>
                Test Drive
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="rentcars.php">
                <span data-feather="truck"></span>
                Rent Car
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link active" href="services-parts.php">
                <i class="fas fa-tools"></i>&nbsp;
                Services-Parts
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="allorders.php">
                <span data-feather="rotate-ccw"></span>
                All Orders
              </a>
            </li>

            <hr class="my-3 border-top border-secondary" />

            <li class="nav-item">
              <a class="nav-link" href="allusers.php">
                <span data-feather="users"></span>
                Users
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="allmanufacturers.php">
                <span data-feather="file-text"></span>
                Manufacurers
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="addmanufacturer.php">
                <span data-feather="plus-circle"></span>
                Add Manufacturer
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="colours.php">
                <span data-feather="droplet"></span>
                Colours
              </a>
            </li>
            <hr class="my-3 border-top border-secondary" />

            <li class="nav-item">
              <a class="nav-link" href="changesettings.php">
                <span data-feather="settings"></span>
                Settings
              </a>
            </li>
          </ul>
        </div>
      </nav>

      <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">All Orders</li>
            </ol>
          </nav>
        </div>

        <?php
        if (@$_SESSION['success'] == true) {
            $success = $_SESSION['success'];
            ?>
            <script>
                swal({
                    title: "SUCCESS!",
                    text: "<?php echo $success; ?>",
                    icon: "success",
                    button: "OK",
                });
            </script>
        <?php
            unset($_SESSION['success']);
        } elseif (@$_SESSION['error'] == true) {
            $error = $_SESSION['error'];
            ?>
            <script>
                swal({
                    title: "ERROR!",
                    text: "<?php echo $error; ?>",
                    icon: "warning",
                    button: "OK",
                });
            </script>
        <?php
            unset($_SESSION['error']);
        } elseif (@$_SESSION['missing'] == true) {
            $missing = $_SESSION['missing'];
            ?>
            <script>
                swal({
                    title: "INFO!",
                    text: "<?php echo $missing; ?>",
                    icon: "info",
                    button: "OK",
                });
            </script>
        <?php
            unset($_SESSION['missing']);
        }
        ?>

        <div class="container py-5">

            <h2 class="mb-4 text-center">🛠️ Admin - Manage Services and Parts</h2>
            <div class="row mb-4">
                <!-- Add Service -->
                <div class="col-md-6">
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <h5 class="card-title">Add New Service</h5>
                            <form action="services-parts.php" method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="service_name">Service Name</label>
                                    <input type="text" class="form-control" name="service_name" required />
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" class="form-control" rows="4" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <input type="number" class="form-control" name="price" required />
                                </div>
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" class="form-control-file" name="image" required />
                                </div>
                                <button type="submit" class="btn btn-primary mt-3" name="add_service">Add Service</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Add Part -->
                <div class="col-md-6">
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <h5 class="card-title">Add New Part</h5>
                            <form action="services-parts.php" method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="part_name">Part Name</label>
                                    <input type="text" class="form-control" name="part_name" required />
                                </div>
                                <div class="form-group">
                                    <label for="specifications">Specifications</label>
                                    <textarea name="specifications" class="form-control" rows="4" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <input type="number" class="form-control" name="price" required />
                                </div>
                                <div class="form-group">
                                    <label for="image">Image</label>
                                    <input type="file" class="form-control-file" name="image" required />
                                </div>
                                <button type="submit" class="btn btn-primary mt-3" name="add_part">Add Part</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Display Services and Parts -->
            <div class="row">
                <!-- Services -->
                <div class="col-md-6">
                    <h5 class="text-center">Services</h5>
                    <table class="table table-bordered" id="services_table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Service Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($service = $services->fetch_assoc()) { ?>
                                <tr>
                                    <td><img src="uploads/<?php echo $service['image']; ?>" alt="Service Image"></td>
                                    <td><?php echo $service['service_name']; ?></td>
                                    <td><?php echo $service['description']; ?></td>
                                    <td><?php echo $service['price']; ?></td>
                                    <td>
                                        <button class="btn btn-danger" onclick="confirmDelete(<?php echo $service['service_id']; ?>, 'service')">Delete</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Parts -->
                <div class="col-md-6">
                    <h5 class="text-center">Parts</h5>
                    <table class="table table-bordered" id="parts_table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Part Name</th>
                                <th>Specifications</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($part = $parts->fetch_assoc()) { ?>
                                <tr>
                                    <td><img src="uploads/<?php echo $part['image']; ?>" alt="Part Image"></td>
                                    <td><?php echo $part['part_name']; ?></td>
                                    <td><?php echo $part['description']; ?></td>
                                    <td><?php echo $part['price']; ?></td>
                                    <td>
                                        <button class="btn btn-danger" onclick="confirmDelete(<?php echo $part['part_id']; ?>, 'part')">Delete</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Bootstrap core JavaScript -->
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>

  <script>
    $(document).ready(function() {
        $('#services_table').DataTable();
        $('#parts_table').DataTable();
    });
  </script>
</body>
</html>
