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

require_once '../includes/dbOperations.php';

$db = new DbOperations();
$result = $db->getManufacturers(); // Make sure this line is present and correct

if (!$result) {
    die("Error fetching manufacturers.");
}

?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Manufacturers</title>

  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" />

  <link rel="icon" type="image/png" href="images/icons/favicon.ico" />

   <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
              <a class="nav-link active" href="allmanufacturers.php">
                <span data-feather="file-text"></span>
                Manufacturers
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
              <li class="breadcrumb-item active" aria-current="page">Manufacturers</li>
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

        <!-- ################################################################################################################## -->


<!-- Edit Modal -->
<div class="modal fade" id="editManufacturerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form action="../api/updateManufacturer.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Manufacturer Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="manufacturerid" id="manufacturerId">
        <div class="form-group">
          <label>Name</label>
          <input type="text" class="form-control" id="nameText" name="name" required>
        </div>
        <div class="form-group">
          <label>Address</label>
          <input type="text" class="form-control" id="addressText" name="address" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" class="form-control" id="emailText" name="email" required>
        </div>
        <div class="form-group">
          <label>Contact</label>
          <input type="text" class="form-control" id="contactText" name="contact" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="btnEditManufacturer" class="btn btn-success">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Manufacturers Table -->
<div class="table-responsive">
  <table id="manufacturerTable" class="table table-striped table-dark table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Address</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['make_id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['contact']) ?></td>
            <td>
  <!-- Edit Button -->
  <button type="button" class="btn btn-primary btn-sm btnEdit"
    data-id="<?= $row['make_id'] ?>"
    data-name="<?= $row['name'] ?>"
    data-address="<?= $row['address'] ?>"
    data-email="<?= $row['email'] ?>"
    data-contact="<?= $row['contact'] ?>">
    Edit
  </button>

  <!-- Delete Form -->
  <form action="../api/deleteManufacturer.php" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this manufacturer?');">
    <input type="hidden" name="manufacturerid" value="<?= $row['make_id'] ?>">
    <button type="submit" name="btnDeleteManufacturer" class="btn btn-danger btn-sm">Delete</button>
  </form>
</td>

          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" class="text-center">No manufacturers found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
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
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>
<!-- JS for edit and delete -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Handle Edit Button
  const editButtons = document.querySelectorAll('.btnEdit');
  editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('manufacturerId').value = btn.dataset.id;
      document.getElementById('nameText').value = btn.dataset.name;
      document.getElementById('addressText').value = btn.dataset.address;
      document.getElementById('emailText').value = btn.dataset.email;
      document.getElementById('contactText').value = btn.dataset.contact;
    });
  });

  // Handle Delete Button
  const deleteButtons = document.querySelectorAll('.btnDelete');
  deleteButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      if (confirm('Are you sure you want to delete this manufacturer?')) {
        fetch(`../api/deleteManufacturer.php?id=${id}`, { method: 'GET' })
          .then(res => res.text())
          .then(msg => {
            alert(msg.trim());
            location.reload();
          })
          .catch(err => {
            alert("Failed to delete manufacturer.");
            console.error(err);
          });
      }
    });
  });
});
</script>
  <script>
    $(document).ready(function() {
      $('#manufacturerTable').DataTable({
        "lengthMenu": [5, 10],
      });
    });
  </script>

  <script>
    $('.btnEdit').on('click', function() {

      $('#editManufacturerModal').modal('show');

      $tr = $(this).closest('tr');

      var data = $tr.children('td').map(function() {
        return $(this).text();
      }).get();

      console.log(data);

      $('#manufacturerId').val(data[0]);
      $('#nameText').val(data[1]);
      $('#addressText').val(data[2]);
      $('#emailText').val(data[3]);
      $('#contactText').val(data[4]);
    });
  </script>

  <!-- <script>
    window.jQuery || document.write('<script src="js/jquery-slim.min.js">
  </script>') -->
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/feather.min.js"></script>
  <script src="js/Chart.min.js"></script>
  <script src="js/dashboard.js"></script>
</body>

</html>