<?php
 $servername = "localhost";
 $servername = "localhost";
 $username = "root";
 $password = "";
 $dbname = "carpoint_db";

 $conn = new mysqli($servername, $username, $password, $dbname);
 if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
 }
if (isset($_POST['make_id'])) {
    $make_id = intval($_POST['make_id']); // Get selected Make ID
    $query = "SELECT * FROM models WHERE make_id = $make_id"; // Fetch models for that make
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo '<option value="">Select Model</option>';
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
        }
    } else {
        echo '<option value="">No models found</option>';
    }
}
?>
