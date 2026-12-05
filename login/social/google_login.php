<?php
session_start();

const GOOGLE_CLIENT_ID = "429962791126-p9vd18ctt6gdfs61csp379j2iu5efu5n.apps.googleusercontent.com";
const GOOGLE_REDIRECT_URI = "http://localhost/EduLearn/login/social/google_callback.php";

$state = bin2hex(random_bytes(16));
$_SESSION['google_oauth_state'] = $state;

$params = [
    "client_id" => GOOGLE_CLIENT_ID,
    "redirect_uri" => GOOGLE_REDIRECT_URI,
    "response_type" => "code",
    "scope" => "openid email profile",
    "state" => $state,
    "prompt" => "select_account"
];

$url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query($params);
header("Location: " . $url);
exit;