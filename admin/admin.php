<?php
$servername = "localhost";
$username = "root";
$password = "";  // Empty if no password is set
$dbname = "carpoint_db";  // Must match the actual database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete car if requested
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM car_compare WHERE id = $delete_id");
    header("Location: admin.php");
    exit();
}

// Fetch all car_compare
$car_compare = $conn->query("SELECT * FROM car_compare");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage car_compare</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h2>Admin Panel - Manage car_compare</h2>
    <a href="add_car.php"><button>Add New Car</button></a>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Model</th><th>Price</th><th>Company</th><th>Action</th>
        </tr>
        <?php while ($car = $car_compare->fetch_assoc()) { ?>
        <tr>
            <td><?= $car['id'] ?></td>
            <td><?= $car['name'] ?></td>
            <td><?= $car['model'] ?></td>
            <td>$<?= $car['price'] ?></td>
            <td><?= $car['company'] ?></td>
            <td>
                <a href="edit_car.php?id=<?= $car['id'] ?>"><button>Edit</button></a>
                <a href="admin.php?delete_id=<?= $car['id'] ?>" onclick="return confirm('Are you sure?')">
                    <button class="delete">Delete</button>
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
