<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'google-api-php-client/src/Google_Client.php';
require_once 'google-api-php-client/src/contrib/Google_Oauth2Service.php';

session_start();

$client = new Google_Client();
$client->setClientId('662519343619-9drff989r4eqfjgjsveu837ut2de5360.apps.googleusercontent.com');
$client->setClientSecret('519343619-9drff989r4eqfjgjsveu837ut2de5360.apps.googleusercontent.com');
$client->setRedirectUri('https://cgi.luddy.indiana.edu/~team21/googlecallback.php');
$client->addScope("email");
$client->addScope("profile");

$auth_url = $client->createAuthUrl();
header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
exit();
?>
