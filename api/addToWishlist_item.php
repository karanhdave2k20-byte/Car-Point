<?php
header('Content-Type: text/plain'); // Force plain response (no HTML)

session_start();
require_once '../includes/dbOperations.php';

if (!isset($_SESSION['user_id'])) {
    echo 'login';
    exit;
}

$db = new DbOperations();

$user_id = $_SESSION['user_id'];
$item_type = $_POST['type'] ?? '';
$item_id = $_POST['id'] ?? 0;
$item_name = $_POST['name'] ?? '';

if (!$item_type || !$item_id || !$item_name) {
    echo 'invalid';
    exit;
}

$wishlist_id = $db->getOrCreateWishlist($user_id);

// Check for duplicates
$check = $db->con->prepare("SELECT * FROM wishlist_items WHERE wishlist_items_id = ? AND item_type = ? AND item_id = ?");
$check->bind_param("isi", $wishlist_id, $item_type, $item_id);
$check->execute();
$result = $check->get_result();
if ($result->num_rows > 0) {
    echo 'already'; // Already in wishlist
    exit;
}

// Insert into wishlist_items
$stmt = $db->con->prepare("INSERT INTO wishlist_items (wishlist_items_id, item_type, item_id, item_name) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo 'Prepare failed: ' . $db->con->error;
    exit;
}
$stmt->bind_param("isis", $wishlist_id, $item_type, $item_id, $item_name);

if ($stmt->execute()) {
    echo 'added';
} else {
    echo 'MySQL Error: ' . $stmt->error;
}
?>
