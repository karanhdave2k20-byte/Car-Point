<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "carpoint_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch vehicles from the database
$vehicles = $conn->query("SELECT id, name FROM vehicles");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = 1; // Placeholder for logged-in user ID
    $vehicle_id = $_POST['vehicle_id'];
    $test_drive_date = $_POST['test_drive_date'];
    
    $stmt = $conn->prepare("INSERT INTO test_drive (user_id, vehicle_id, test_drive_date) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $vehicle_id, $test_drive_date);
    
    if ($stmt->execute()) {
        echo "<script>alert('Test drive request submitted!');</script>";
    } else {
        echo "<script>alert('Error submitting request!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Drive Request</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 500px; margin-top: 50px; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Request a Test Drive</h2>
        <form method="POST">
            <div class="form-group">
                <label for="vehicle">Select Vehicle</label>
                <select class="form-control" name="vehicle_id" required>
                    <?php while ($row = $vehicles->fetch_assoc()) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="test_drive_date">Test Drive Date</label>
                <input type="datetime-local" class="form-control" name="test_drive_date" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Submit Request</button>
        </form>
    </div>
</body>
</html>