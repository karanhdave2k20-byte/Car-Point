<?php
require_once '../includes/dbOperations.php';

$db = new DbOperations();
$result = $db->getManufacturers();

if (!$result) {
    die("Error fetching manufacturers: " . mysqli_error($db->conn));
}

return $result;
