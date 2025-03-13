<?php
$servername = "db.luddy.indiana.edu";
$username = "i494f24_team21";
$password = "my+sql=i494f24_team21";
$dbname = "i494f24_team21";

// Create connection and check connection
$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

session_start();
if (isset($_SESSION['users_id'])) {
    $users_id = $_SESSION['users_id'];
} else {
    echo "Please log in to apply to clubs.";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Home</title>
</head>
<body>
    <h1>Club Home</h1>
    <?php
    $sql = "SELECT club_id, club_name, description, club_email, club_phone, club_president FROM clubs";
    $result = $con->query($sql);

    if (!isset($_SESSION['users_id'])) {
        echo "Please log in to view clubs.";
        exit();
    }

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<h2>" . $row["club_name"]. "</h2>";
            echo "<p><strong>Description:</strong> " . $row["description"]. "</p>";
            echo "<p><strong>Email:</strong> " . $row["club_email"]. "</p>";
            echo "<p><strong>Phone:</strong> " . $row["club_phone"]. "</p>";
            echo "<p><strong>President:</strong> " . $row["club_president"]. "</p>";
            echo "<hr>";
        }

            echo "<form action='apply_to_club.php' method='POST'>";
            echo "<input type='hidden' name='club_id' value='" . $row["club_id"] . "'>";
            echo "<input type='hidden' name='users_id' value='" . $_SESSION['users_id'] . "'>"; 
            echo "<button type='submit'>Apply to Club</button>";
            echo "</form>";
            echo "<hr>";
        }
         else {
        echo "No clubs found.";
    }
    $conn->close();
    ?>
</body> 
</html>