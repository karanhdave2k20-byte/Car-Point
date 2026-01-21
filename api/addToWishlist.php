<?php
session_start();
require_once '../includes/dbOperations.php';

$response = array();

if (!isset($_POST['vehicle_id']) || !isset($_POST['make_id']) || !isset($_POST['quantity'])) {
    $_SESSION['missing'] = "Some values are missing.";
    $response['error'] = true;
    $response['message'] = "Please fill all the details";

    http_response_code(400);
    echo json_encode($response);
    exit;
}

$user_id = $_POST['user_id'];
$vehicle_id = $_POST['vehicle_id'];
$make_id = $_POST['make_id'];
$quantity = $_POST['quantity'];

$db = new DbOperations();
$result = $db->addToWishlist($user_id, $vehicle_id, $make_id, $quantity);

if ($result == 1) {
    $_SESSION['success'] = "Successfully added to the wishlist!";
    $response['error'] = false;
    $response['message'] = 'Successfully added to the wishlist';
    http_response_code(200);
} elseif ($result == 2) {
    $_SESSION['error'] = "Something went wrong. Couldn't add to the wishlist.";
    $response['error'] = true;
    $response['message'] = 'Some error occurred';
    http_response_code(500);
} else {
    $response['error'] = true;
    $response['message'] = 'Unexpected error';
    http_response_code(500);
}

echo json_encode($response);
exit;
