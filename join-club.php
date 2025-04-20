<?php
session_start();

if (!isset($_SESSION['users_id'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");
if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

session_start();
require 'db_connect.php';

if (!isset($_SESSION['users_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['club_id'])) {
    $userId = $_SESSION['users_id'];
    $clubId = $_POST['club_id'];
    
    // Check if already a member
    $check = $conn->prepare("SELECT * FROM user_clubs WHERE users_id = ? AND club_id = ?");
    $check->bind_param("ii", $userId, $clubId);
    $check->execute();
    
    if ($check->get_result()->num_rows === 0) {
        // Add to club
        $stmt = $conn->prepare("INSERT INTO user_clubs (users_id, club_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $userId, $clubId);
        $stmt->execute();
        
        $_SESSION['message'] = "Successfully joined club!";
    } else {
        $_SESSION['message'] = "You're already in this club!";
    }
}

header("Location: club_listing.php");
exit();
?>