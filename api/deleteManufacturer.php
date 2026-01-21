<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnDeleteManufacturer'])) {
    require_once '../includes/dbOperations.php';

    $db = new DbOperations();
    $manufacturer_id = $_POST['manufacturerid'];

    $result = $db->deleteManufacturer($manufacturer_id);

    if ($result == 0) {
        session_start();
        $_SESSION['success'] = "Manufacturer deleted successfully.";
    } else {
        session_start();
        $_SESSION['error'] = "Failed to delete manufacturer.";
    }

    header("Location: ../admin/allmanufacturers.php");
    exit();
}
?>
