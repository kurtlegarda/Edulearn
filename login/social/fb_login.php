<?php
session_start();

//Facebook App Credentials
$FB_APP_ID = '861264176259310';
$FB_REDIRECT_URI = 'http://localhost/EduLearn/login/social/fb_callback.php';

//Facebook OAuth URL
$fb_login_url =
    "https://www.facebook.com/v17.0/dialog/oauth?" .
    "client_id={$FB_APP_ID}" .
    "&redirect_uri=" . urlencode($FB_REDIRECT_URI) .
    "&scope=email";

header("Location: " . $fb_login_url);
exit;
?>