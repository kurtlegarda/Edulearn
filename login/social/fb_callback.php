<?php
session_start();
require_once "../connect.php";

//FB Credentials
$FB_APP_ID = "861264176259310";
$FB_APP_SECRET = "70a663bf2e885b18cc428b253ec23bc4";
$FB_REDIRECT_URI = "http://localhost/EduLearn/login/social/fb_callback.php";

if (!isset($_GET['code'])) {
    die("Facebook login failed.");
}

$code = $_GET['code'];

//Exchange code for token
$token_url = "https://graph.facebook.com/v17.0/oauth/access_token?"
    . "client_id={$FB_APP_ID}"
    . "&redirect_uri=" . urlencode($FB_REDIRECT_URI)
    . "&client_secret={$FB_APP_SECRET}"
    . "&code={$code}";

$token_data = json_decode(file_get_contents($token_url), true);

if (!isset($token_data['access_token'])) {
    die("Failed to obtain Facebook access token.");
}

$access_token = $token_data['access_token'];

//Request name + email
$user_url = "https://graph.facebook.com/me?fields=id,first_name,last_name,email&access_token={$access_token}";
$user = json_decode(file_get_contents($user_url), true);

//Extract values
$fb_id     = $user["id"];
$first     = $user["first_name"] ?? "";
$last      = $user["last_name"] ?? "";
$fb_email  = $user["email"] ?? null;

$full_name = trim("$first $last");

//Check if Email Exists
if (!$fb_email) {
    die("Facebook account does not provide an email.");
}

//Check existing user
$sql = "SELECT * FROM users WHERE email=? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $fb_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['email']   = $row['email'];
    $_SESSION['name']    = $row['full_name'];
    $_SESSION['role']    = $row['role'];

    if ($row['role'] == "admin") {
        header("Location: ../../portal/admin.php");
    } elseif ($row['role'] == "faculty") {
        header("Location: ../../portal/faculty.php");
    } else {
        header("Location: ../../portal/student.php");
    }
    exit;
}

// NEW ACCOUNT - STORE CORRECT SESSION VARIABLES
$_SESSION['oauth_first']       = $first;
$_SESSION['oauth_last']        = $last;
$_SESSION['oauth_email']       = $fb_email;
$_SESSION['oauth_provider']    = "facebook";
$_SESSION['oauth_provider_id'] = $fb_id;

header("Location: complete_oauth_signup.php");
exit;
?>
