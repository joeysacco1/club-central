<?php

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}
if (!isset($_SESSION['users_id'])) {
    echo "Please log in to apply to clubs.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $users_id = $_POST['users_id'];
    $club_id = $_POST['club_id'];

    $sql = "INSERT INTO club_applications (users_id, club_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $users_id, $club_id);


    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}

?>