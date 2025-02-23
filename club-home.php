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

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<h2>" . $row["club_name"]. "</h2>";
            echo "<p><strong>Description:</strong> " . $row["description"]. "</p>";
            echo "<p><strong>Email:</strong> " . $row["club_email"]. "</p>";
            echo "<p><strong>Phone:</strong> " . $row["club_phone"]. "</p>";
            echo "<p><strong>President:</strong> " . $row["club_president"]. "</p>";
            echo "<hr>";
        }
    } else {
        echo "0 results";
    }
    ?>
</body>
</html>
