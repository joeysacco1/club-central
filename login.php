<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
//require_once 'vendor/autoload.php'; //  runs the google API client through PHP composer

// // used chatgpt for error handling -
// if (!file_exists('vendor/autoload.php')) {
//     die("Autoload file is missing!");
// } else {
//     echo "Autoload is loading fine!";
// }

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");

if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}


// Google Client Setup
$clientID = '662519343619-9drff989r4eqfjgjsveu837ut2de5360.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'https://cgi.luddy.indiana.edu/~team21/google-callback.php';


// $client = new Google_Client();
// $client->setClientId($clientID);
// $client->setClientSecret($clientSecret);
// $client->setRedirectUri($redirectUri);
// $client->addScope('email');
// $client->addScope('profile');

// $google_login_url = $client->createAuthUrl();
$error_message = "";

// handling the login 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $user_type = $_POST['user_type'];

    if (empty($email) || empty($password) || empty($user_type)) {
        $error_message = "Please fill in all fields.";
    } else {
        $email = mysqli_real_escape_string($con, htmlspecialchars($email));

        if ($user_type === 'club') {
           // looks only at clubs when toggled 
            $query = "SELECT * FROM clubs WHERE club_email = '$email'";
            $result = mysqli_query($con, $query);


                
                if ($result && mysqli_num_rows($result) == 1) {
                    $club = mysqli_fetch_assoc($result);
                    //checks database for a password, if null confirms its a google login
                    if (empty($club['club_password'])) {
                        $error_message = "This club account was made with Google. Please use Google Sign-In.";
    
                    } elseif (password_verify($password, $club['club_password'])) {
                        $_SESSION['club_id'] = $club['club_id'];
                        $_SESSION['club_name'] = $club['club_name'];
                        header("Location: clubdashboard.php");
                        exit();
                    } else {
                        $error_message = "Incorrect password for club.";
                    }
                } else {
                    $error_message = "Club account not found.";
                }
            } else {
                
                $query = "SELECT * FROM users WHERE users_email = '$email'";
                $result = mysqli_query($con, $query);
    
                if ($result && mysqli_num_rows($result) == 1) {
                    $user = mysqli_fetch_assoc($result); 
    
                    // Prevent manual login 
                    if (empty($user['users_password'])) {
                        $error_message = "This student account was registered with Google. Please use Google Sign-In.";
                    } elseif (password_verify($password, $user['users_password'])) {
                        $_SESSION['users_id'] = $user['users_id'];
                        $_SESSION['users_name'] = $user['users_name'];
                        header("Location: studentdashboard.php");
                        exit();
                    } else {
                        $error_message = "Incorrect password for student.";
                    }
                } else {
                    $error_message = "Student account not found.";
                }
            }
        }
    }
    
    mysqli_close($con);
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <h1 class="text-center">Login</h1>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?= $error_message ?></div>
    <?php endif; ?>

   <!-- login form   -->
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
            <label for="user_type" class="form-label">Login as:</label>
            <select class="form-select" name="user_type" id="user_type" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="club">Club</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <a href="googlelogin.php">
    <img src="https://developers.google.com/identity/images/btn_google_signin_light_normal_web.png" alt="Sign in with Google">
</a>

    <div class="text-center mt-3">
        <a href="register.php" class="btn btn-secondary w-100">Not a Member? Register Now </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>











<!--<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User login </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1 class="text-center my-4">Initial Login Page</h1>
    <a href ="" >Google Sign In </a>
    <div class="g-signin2" data-onsuccess="onSignIn"></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://apis.google.com/js/platform.js" async defer></script>
    <meta name="google-signin-client_id" content="662519343619-6c9c94cglu9ucomflmv8u075eco0ass6.apps.googleusercontent.com">
</body>
</html>

