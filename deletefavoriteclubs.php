<?php
session_start();

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

$club_id = $_POST['delete'];
$users_id = $_SESSION['users_id'];

$query = "DELETE FROM favoriteclubs WHERE club_id = ? AND users_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("ii", $club_id, $users_id);

$stmt->execute();

if ($stmt->error) {
  die("Execute failed: " . $stmt->error);
}

header("Location: favoriteclubs.php");

?>