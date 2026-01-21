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
ob_start(); // Prevent redirection issues

$servername = "localhost";
$username = "root";
$password = "";
$database = "carpoint_db";

// Connect to Database
$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// 🛑 Handle DELETE Request Securely
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    $query = "DELETE FROM rent_car_requests WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: rentcars.php"); // Redirect after deletion
        exit();
    } else {
        echo "<script>alert('Error: Unable to delete request!');</script>";
    }
}

// 🛑 Handle UPDATE Request Securely
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_price'])) {
    $vehicle_id = intval($_POST['vehicle_id']);
    $new_price = floatval($_POST['per_day_price']);

    if ($new_price > 0) {
        $updateQuery = "UPDATE vehicles SET per_day_price = ? WHERE vehicle_id = ?";
        $stmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt, "di", $new_price, $vehicle_id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: rentcars.php"); // Redirect after update
            exit();
        } else {
            echo "<script>alert('Error updating price.');</script>";
        }
    } else {
        echo "<script>alert('Error: Invalid price value!');</script>";
    }
}

// Fetch Rent Car Requests
$rent_car_query = "SELECT t.id, v.model, t.name, t.mobile, t.date, t.address, t.time 
                   FROM rent_car_requests t 
                   JOIN vehicles v ON t.vehicle_id = v.vehicle_id";
$rent_car_result = mysqli_query($conn, $rent_car_query);

// Fetch Vehicles for Price Update
$vehicles_query = "SELECT vehicle_id, model, per_day_price FROM vehicles";
$vehicles_result = mysqli_query($conn, $vehicles_query);
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Test Drives</title>

    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <link rel="icon" type="image/png" href="images/icons/favicon.ico" />

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" />

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this rent car request?")) {
                window.location.href = "rentcars.php?delete_id=" + id;
            }
        }
    </script>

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
    </style>
    <!-- Custom styles for this template -->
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
                    </ul>
            </nav>

            <div class="container-fluid">
                <div class="row">
                    <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                        <div class="sidebar-sticky">
                            <ul class="nav flex-column">

                                <li class="nav-item">
                                    <a class="nav-link " href="index.php">
                                        <span data-feather="list"></span>
                                        Vehicles <span class="sr-only">(current)</span>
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
              <a class="nav-link active" href="rentcars.php">
                <span data-feather="truck"></span>
                Rent Car
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="services-parts.php">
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

<div class="container mt-5">

        <!-- Section 1: Rent Car Requests -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4>Rent Car Requests</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Vehicle</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($rent_car_result)) { ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['model']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['mobile']) ?></td>
                                <td><?= htmlspecialchars($row['address']) ?></td>
                                <td><?= $row['date'] ?></td>
                                <td><?= $row['time'] ?></td>
                                <td>
                                    <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">Remove</button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Update Vehicle Prices -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4>Update Vehicle Price</h4>
            </div>
            <div class="card-body">
                <form action="rentcars.php" method="POST">
                    <div class="mb-3">
                        <label for="vehicle_id" class="form-label">Select Vehicle</label>
                        <select class="form-select" name="vehicle_id" required>
                            <option value="">Choose a vehicle...</option>
                            <?php while ($row = mysqli_fetch_assoc($vehicles_result)): ?>
                                <option value="<?= $row['vehicle_id'] ?>">
                                    <?= htmlspecialchars($row['model']) ?> - ₹<?= number_format($row['per_day_price'], 2) ?>/day
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="per_day_price" class="form-label">New Per Day Price</label>
                        <input type="number" class="form-control" name="per_day_price" step="0.01" min="1" required>
                    </div>

                    <button type="submit" name="update_price" class="btn btn-success w-100">Update Price</button>
                </form>
            </div>
        </div>

    </div>






                    </main>

                    <div class="ml-auto mr-auto text-center py-5 mt-5">
                        <footer class="footer">
                            <div class="footer__block block no-margin-bottom">
                                <div class="container-fluid text-center">
                                    <p class="no-margin-bottom">2025 &copy;  CarPoint | All Rights Reserved. <a title="../dealership/index.php" target="_blank" href="../dealership/index.php" class="icon-repo-forked"> Website &rightarrowtail;</a></p>
                                </div>
                            </div>
                        </footer>
                    </div>

                </div>
            </div>
            <script src="js/jquery-3.3.1.slim.min.js"></script>
            <script src="js/bootstrap.bundle.min.js"></script>
            <script src="js/feather.min.js"></script>
            <script src="js/Chart.min.js"></script>
            <script src="js/dashboard.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

            <!--===============================================================================================-->
            <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
            <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>

         

</body>

</html>