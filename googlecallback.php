<?php
require_once 'google-api-php-client/src/Google_Client.php';
require_once 'google-api-php-client/src/contrib/Google_Oauth2Service.php';

session_start();

$con = mysqli_connect("db.luddy.indiana.edu", "i494f24_team21", "sorbs3135chary", "i494f24_team21");
if (!$con) {
    die("Connection Failed: " . mysqli_connect_error());
}

$client = new Google_Client();
$client->setClientId('662519343619-9drff989r4eqfjgjsveu837ut2de5360.apps.googleusercontent.com');
$client->setClientSecret('519343619-9drff989r4eqfjgjsveu837ut2de5360.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('https://cgi.luddy.indiana.edu/~team21/googlecallback.php');

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    $oauth = new Google_Service_Oauth2($client);
    $userInfo = $oauth->userinfo->get();

    $email = $userInfo->email;
    $name = $userInfo->name;

    // Check if student already exists in the users table
    $check_user = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check_user) > 0) {
        $user = mysqli_fetch_assoc($check_user);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['first_name']; // assuming name field exists
        $_SESSION['user_email'] = $user['email'];
    } else {
        // New student - insert into DataBase
        $insert = mysqli_query($con, "INSERT INTO users (email, first_name) VALUES ('$email', '$name')");
        $new_id = mysqli_insert_id($con);
        $_SESSION['user_id'] = $new_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
    }

    // Redirect back to student dashboard
    header("Location: student_dashboard.php");
    exit();
} else {
    echo "Authorization failed.";
}
?>
