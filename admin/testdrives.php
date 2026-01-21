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
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carpoint_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'] ?? 1;

// Handle test drive deletion
if (isset($_POST['delete_test_drive'])) {
    $id = intval($_POST['test_drive_id']);
    $delete = $conn->query("DELETE FROM test_drives WHERE id = $id");
    $_SESSION['success'] = $delete ? "Test drive deleted successfully." : "Failed to delete test drive.";
    header("Location: testdrives.php");
    exit;
}

// Handle driver deletion
if (isset($_POST['remove_driver'])) {
    $driver_id = intval($_POST['driver_id']);
    $remove = $conn->query("DELETE FROM drivers WHERE id = $driver_id");
    $_SESSION['success'] = $remove ? "Driver removed successfully." : "Failed to remove driver.";
    header("Location: testdrives.php");
    exit;
}

// Handle adding driver
if (isset($_POST['add_driver'])) {
    $name = $conn->real_escape_string($_POST['first_name'] . ' ' . $_POST['last_name']);
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $insert = $conn->query("INSERT INTO drivers (name, phone, email) VALUES ('$name', '$phone', '$email')");
    $_SESSION['success'] = $insert ? "Driver added successfully." : "Failed to add driver.";
    header("Location: testdrives.php");
    exit;
}

// Handle assigning driver to test drive
if (isset($_POST['assign_driver'])) {
    $test_drive_id = intval($_POST['test_drive_id']);
    $selected_driver_id = intval($_POST['driver_id']);
    $assign = $conn->query("UPDATE test_drives SET driver_id = $selected_driver_id WHERE id = $test_drive_id");
    $_SESSION['success'] = $assign ? "Driver assigned successfully." : "Failed to assign driver.";
    header("Location: testdrives.php");
    exit;
}

$testDrivesResult = $conn->query("SELECT td.*, u.first_name AS user_first, u.last_name AS user_last, v.model, v.year,
 d.name AS driver_name 
 FROM test_drives td 
 JOIN users u ON td.user_id = u.id 
 JOIN vehicles v ON td.car_id = v.vehicle_id 
 LEFT JOIN drivers d ON td.driver_id = d.id");

$driversResult = $conn->query("SELECT * FROM drivers");
$drivers = $driversResult->fetch_all(MYSQLI_ASSOC);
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

    <style>body, table, th, td, label, input, button { font-size: 14px; }</style>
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
              <a class="nav-link active" href="testdrives.php">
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

                                <div class="dropdown-divider"></div>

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

                                <div class="dropdown-divider"></div>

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

  



<div>
<!-- <nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-sm-3 col-md-2 mr-0 text-center text-info" href="#">Welcome <?php echo $_SESSION['User']; ?>!</a>
    <ul class="navbar-nav px-3">
        <li class="nav-item text-nowrap">
            <a class="nav-link" href="../logout.php?logout">Sign out</a>
        </li>
    </ul>
</nav> -->
<div class="container mt-5 pt-5">
    <h3 class="text-center mb-3">Test Drive Requests</h3>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Car</th>
                <th>Driver</th>
                <th>Date</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($testDrive = mysqli_fetch_assoc($testDrivesResult)) { ?>
                <tr>
                    <td><?php echo $testDrive['id']; ?></td>
                    <td><?php echo $testDrive['user_first'] . " " . $testDrive['user_last']; ?></td>
                    <td><?php echo $testDrive['model'] . " (" . $testDrive['year'] . ")"; ?></td>
                    <td><?php echo $testDrive['driver_name'] ?: "No Driver"; ?></td>
                    <td><?php echo $testDrive['test_date']; ?></td>
                    <td><?php echo $testDrive['test_time']; ?></td>
                    <td>
                        <!-- Delete Form -->
                        <form method="POST" style="display:inline-block; margin-bottom: 4px;">
                            <input type="hidden" name="test_drive_id" value="<?php echo $testDrive['id']; ?>">
                            <button type="submit" name="delete_test_drive" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <!-- Assign Driver Form -->
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="test_drive_id" value="<?php echo $testDrive['id']; ?>">
                            <div class="input-group input-group-sm">
                                <select name="driver_id" class="form-select form-select-sm" required>
                                    <option value="">Assign Driver</option>
                                    <?php foreach ($drivers as $driver): ?>
                                        <option value="<?= $driver['id']; ?>" <?= $testDrive['driver_id'] == $driver['id'] ? 'selected' : ''; ?>>
                                            <?= $driver['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="assign_driver" class="btn btn-success btn-sm">Assign</button>
                            </div>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <h3 class="text-center mb-4">Admin Panel - Manage Drivers</h3>
    <div class="card p-4 mb-4">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <button type="submit" name="add_driver" class="btn btn-primary">Add Driver</button>
        </form>
    </div>

    <h3 class="text-center mb-3">Current Drivers</h3>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($drivers)) { ?>
                <?php foreach ($drivers as $driver) { ?>
                    <tr>
                        <td><?php echo $driver['id']; ?></td>
                        <td><?php echo $driver['name']; ?></td>
                        <td><?php echo $driver['phone'] ?? '-'; ?></td>
                        <td><?php echo $driver['email'] ?? '-'; ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="driver_id" value="<?php echo $driver['id']; ?>">
                                <button type="submit" name="remove_driver" class="btn btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="5" class="text-center">No drivers found.</td></tr>
            <?php } ?>
        </tbody>
    </table>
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

            <!--===============================================================================================-->
            <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
            <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
            <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>

         

</body>

</html>