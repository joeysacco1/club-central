<?php

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

$club_id = $_POST['club_id'];
$user_id = $_SESSION['user_id'];

$query = "INSERT INTO favoriteclubs VALUES (club_id, user_id) VALUES (?, ?)";
$stmt = $con->prepare($query);
$stmt->bind_param("ii", $club_id, $user_id);

?>