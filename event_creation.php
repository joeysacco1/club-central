<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Fetch clubs for dropdown
$clubs_query = "SELECT club_id, club_name FROM clubs";
$clubs_result = mysqli_query($con, $clubs_query);

if (!$clubs_result) {
    echo "<div class='alert alert-danger'>Error fetching clubs: " . mysqli_error($con) . "</div>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = trim($_POST['event_name']);
    $event_date = trim($_POST['event_date']);
    $event_location = trim($_POST['event_location']);
    $event_description = trim($_POST['event_description']);
    $club_id = $_POST['club_id'];  // currently manually pick club id 

    if (empty($event_name) || empty($event_date) || empty($event_location)) {
        echo "<div class='alert alert-danger'>Please fill in all tHe required fields.</div>";
    }
// data validation and cleaning 
    if (!empty($event_name) && !empty($event_date) && !empty($event_location)) {
        $event_name = mysqli_real_escape_string($con, htmlspecialchars($event_name));

        $event_date = mysqli_real_escape_string($con, htmlspecialchars($event_date));

        $event_location = mysqli_real_escape_string($con, htmlspecialchars($event_location));

        $event_description = mysqli_real_escape_string($con, htmlspecialchars($event_description));

        $club_id = mysqli_real_escape_string($con, htmlspecialchars($club_id));

        $insert_sql = "INSERT INTO event (event_name, event_date, event_location, event_description, club_id) 
                       VALUES ('$event_name', '$event_date', '$event_location', '$event_description', '$club_id')";

        if (mysqli_query($con, $insert_sql)) {
    header("Location: club_dashboard.php"); // Redirect to club dashboard after event creation
    exit(); 
        } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
}
    }
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="text-center my-4">Create a New Event</h1>

    <div class="container">
        <form method="POST">
            <div class="mb-3">
                <label for="event_name" class="form-label">Event Name</label>
                <input type="text" class="form-control" id="event_name" name="event_name" required>
            </div>

            <div class="mb-3">
                <label for="event_date" class="form-label">Event Date</label>
                <input type="date" class="form-control" id="event_date" name="event_date" required>
            </div>

            <div class="mb-3">
                <label for="event_location" class="form-label">Event Location</label>
                <input type="text" class="form-control" id="event_location" name="event_location" required>
            </div>

            <div class="mb-3">
                <label for="event_description" class="form-label">Event Description</label>
                <textarea class="form-control" id="event_description" name="event_description" rows="3" required></textarea>
            </div>

            <!-- temporary club dropdown until clubs  is established  -->
            <div class="mb-3">
                <label for="club_id" class="form-label">Select Your Club</label>
                <select class="form-select" id="club_id" name="club_id" required>
                    <option value="">Select a club</option>
                    <?php 
                    if (mysqli_num_rows($clubs_result) > 0) {
                        while ($club = mysqli_fetch_assoc($clubs_result)): ?>
                            <option value="<?php echo $club['club_id']; ?>">
                                <?php echo htmlspecialchars($club['club_name']); ?>
                            </option>
                        <?php endwhile;
                    } else {
                        echo "<option value='' disabled>No clubs found</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Add Event</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
mysqli_close($con);
?>