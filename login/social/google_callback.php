<?php
session_start();
require_once "../connect.php";

//GOOGLE APP CONFIG
$client_id = "429962791126-p9vd18ctt6gdfs61csp379j2iu5efu5n.apps.googleusercontent.com";
$client_secret = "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";
$redirect_uri = "http://localhost/EduLearn/login/social/google_callback.php";

//validate code
if (!isset($_GET['code'])) {
    die("Error: No authorization code received.");
}

$code = $_GET['code'];

//exchange code for token
$token_url = "https://oauth2.googleapis.com/token";

$data = [
    'code'          => $code,
    'client_id'     => $client_id,
    'client_secret' => $client_secret,
    'redirect_uri'  => $redirect_uri,
    'grant_type'    => 'authorization_code'
];

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$token = json_decode($response, true);

if (!isset($token['access_token'])) {
    die("Google OAuth token error.");
}

//get user info
$user_info_url = "https://www.googleapis.com/oauth2/v2/userinfo?access_token=" . $token['access_token'];
$user_json = file_get_contents($user_info_url);
$user = json_decode($user_json, true);

//Extract Google data
$google_id    = $user['id'] ?? null;
$google_email = $user['email'] ?? null;
$google_name  = $user['name'] ?? "";

//SPLIT FULL NAME PROPERLY
$first = "";
$last = "";
if (!empty($google_name)) {
    $parts = explode(" ", $google_name, 2);
    $first = $parts[0];
    $last  = $parts[1] ?? "";
}

$full_name = trim("$first $last");

//check if user exists
$sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $google_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    //Login existing user
    $row = $result->fetch_assoc();

    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['email']   = $row['email'];
    $_SESSION['name']    = $row['full_name'];
    $_SESSION['role']    = $row['role'];

    if ($row['role'] === "admin") {
        header("Location: ../../portal/admin.php");
    } elseif ($row['role'] === "faculty") {
        header("Location: ../../portal/faculty.php");
    } else {
        header("Location: ../../portal/student.php");
    }
    exit;
}

//NEW USER - save name fields
$_SESSION['oauth_first'] = $first;
$_SESSION['oauth_last'] = $last;
$_SESSION['oauth_email'] = $google_email;
$_SESSION['oauth_provider'] = "google";
$_SESSION['oauth_provider_id'] = $google_id;

header("Location: complete_oauth_signup.php");
exit;

?>
