<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();


$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}


if (!isset($_SESSION['users_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['add'])) {
  header("Location: index.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_id = intval($_POST['add']);
    $users_id = intval($_SESSION['users_id']);

    $query = "INSERT INTO favoriteclubs (users_id, club_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE club_id = club_id";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ii", $users_id, $club_id);
    
    $stmt->execute();

    if ($stmt->error) {
      die("Execute failed: " . $stmt->error);
    }

    header("Location: favoriteclubs.php");
}
?>