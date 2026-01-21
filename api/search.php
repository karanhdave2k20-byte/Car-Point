<?php
require_once '../includes/DbOperations.php';
header('Content-Type: application/json');

if (isset($_GET['q'])) {
    $db = new DbOperations();
    $q = '%' . $_GET['q'] . '%';

    $stmt = $db->con->prepare("
        SELECT vehicle_id, CONCAT(make, ' ', model) AS name 
        FROM vehicles 
        WHERE make LIKE ? OR model LIKE ? 
        LIMIT 10
    ");
    $stmt->bind_param("ss", $q, $q);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode([]);
}
