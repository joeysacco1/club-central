<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $user_type = $_POST['user_type'];

    if (empty($email) || empty($password) || empty($user_type)) {
        $error_message = "Please fill in all fields.";
    } else {
        $email = mysqli_real_escape_string($con, htmlspecialchars($email));
        $password_hashed = password_hash($password, PASSWORD_BCRYPT); 
        
        // Secure password hashing 

        if ($user_type === 'club') {
            //  for the Clubs to  register
            $club_name = mysqli_real_escape_string($con, htmlspecialchars($_POST['club_name']));
            $description = mysqli_real_escape_string($con, htmlspecialchars($_POST['description']));
            $club_phone = mysqli_real_escape_string($con, htmlspecialchars($_POST['club_phone']));
            $club_president = mysqli_real_escape_string($con, htmlspecialchars($_POST['club_president']));
            $club_category = mysqli_real_escape_string($con, htmlspecialchars($_POST['club_category']));

            if (empty($club_name) || empty($description) || empty($club_phone) || empty($club_president) || empty($club_category)) {
                $error_message = "All club fields are required.";
            } else {
                $club_query = "INSERT INTO clubs (club_name, description, club_email, club_password, club_phone, club_president, club_category)
                   VALUES ('$club_name', '$description', '$email', '$password_hashed', '$club_phone', '$club_president', '$club_category')";

                if (mysqli_query($con, $club_query)) {
                    $success_message = "Club account created successfully!";
                } else {
                    $error_message = "Error creating club account: " . mysqli_error($con);
                }
            }

        } else {
            // Student registration
            $name = mysqli_real_escape_string($con, htmlspecialchars($_POST['name']));
            if (empty($name)) {
                $error_message = "Name is required for student registration.";
            } else {
                $student_query = "INSERT INTO users (users_name, users_email, users_password)
                                  VALUES ('$name', '$email', '$password_hashed')";
                if (mysqli_query($con, $student_query)) {
                    $success_message = "Student account created successfully!";
                } else {
                    $error_message = "Error creating student account: " . mysqli_error($con);
                }
            }
        }
    }
}

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <h1 class="text-center">Create an Account</h1>
<!-- error messages from W3, used in personal ITP -->
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?= $error_message ?></div>
    <?php endif; ?>

    <!--  normal Registration Form -->
    <form method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password:</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <div class="mb-3">
            <label for="user_type" class="form-label">Register as:</label>
            <select class="form-select" name="user_type" id="user_type" onchange="toggleFields()" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="club">Club</option>
            </select>
        </div>

        <!-- Student Fields   -->
        <div id="studentFields" class="mb-3" style="display: none;">
            <label for="name" class="form-label">Full Name:</label>
            <input type="text" class="form-control" id="name" name="name">
        </div>

        <!-- Club Fields    -->
        <div id="clubFields" style="display: none;">
            <div class="mb-3">
                <label for="club_name" class="form-label">Club Name:</label>
                <input type="text" class="form-control" id="club_name" name="club_name" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea class="form-control" id="description" name="description" required></textarea>
            </div>

            <div class="mb-3">
                <label for="club_phone" class="form-label">Club Phone:</label>
                <input type="text" class="form-control" id="club_phone" name="club_phone" required>
            </div>

            <div class="mb-3">
                <label for="club_president" class="form-label">Club President:</label>
                <input type="text" class="form-control" id="club_president" name="club_president" required>
            </div>

            <div class="mb-3">
                <label for="club_category" class="form-label">Club Category:</label>
                <input type="text" class="form-control" id="club_category" name="club_category" required>
            </div>
        </div>

        <button type="submit" class="btn btn-success w-100">Register</button>
    </form>
</div>

<!-- JavaScript that toggles available Fields depending on if student or club is selected  -->
<script>
function toggleFields() {
    const userType = document.getElementById("user_type").value;
    
    const studentFields = document.getElementById("studentFields");
    const clubFields = document.getElementById("clubFields");

    studentFields.style.display = (userType === "student") ? "block" : "none";
    clubFields.style.display = (userType === "club") ? "block" : "none";

    // Student fields
    document.getElementById("name").required = (userType === "student");

    // Club fields
    document.getElementById("club_name").required = (userType === "club");
    document.getElementById("description").required = (userType === "club");
    document.getElementById("club_phone").required = (userType === "club");
    document.getElementById("club_president").required = (userType === "club");
    document.getElementById("club_category").required = (userType === "club");
}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
