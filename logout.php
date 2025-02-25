<?php
session_start();

// Destroys  current session and logs users out
session_unset();
session_destroy();

//Need to add message for a few seconds then redirect to index.php

header("Location: login.php"); 
exit();
?>