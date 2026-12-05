<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

    <div class="container" id="signUp" style="display: none;">
        <h1 class="form-title">Register</h1>
        <form method="post" action="register.php">

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="full_name" id="full_name" placeholder=" " required>
                <label for="full_name">Full Name</label>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder=" " required>
                <label for="Email">Email</label>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder=" " required>
                <label for="password">Password</label>
            </div>

            <div class="radio">
                <i class="fas fa-user"></i>
                <input type="radio" name="role" id="student" value="student" required checked>
                <label for="student">Student</label>
                <br>
                <i class="fas fa-user"></i>
                <input type="radio" name="role" id="teacher" value="faculty" required>
                <label for="teacher">Teacher</label>
            </div>

            <input type="submit" class="btn" value="Sign Up" name="signUp">
        </form>

        <p class="or">Or</p>
        <div class="icons">
            <a href="social/google_login.php"><i class="fab fa-google"></i></a>
            <a href="social/fb_login.php"><i class="fab fa-facebook"></i></a>
        </div>
        <div class="links">
            <p>Already Have an Account?</p>
            <button id="signInButton">Sign In</button>
        </div>
    </div>

    <div class="container" id="signIn">
        <h1 class="form-title">Sign In</h1>

        <form method="post" action="register.php">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder="Email" required>
                <label for="Email">Email</label>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>

            <p class="recover"><a href="forgotpassword.php">Reset Password</a></p>
            <input type="submit" class="btn" value="Sign In" name="signIn">
        </form>

        <p class="or">Or</p>
        <div class="icons">
            <a href="social/google_login.php"><i class="fab fa-google"></i></a>
            <a href="social/fb_login.php"><i class="fab fa-facebook"></i></a>
        </div>

        <div class="links">
            <p>No Account Yet?</p>
            <button id="signUpButton">Sign Up</button>
        </div>
    </div>

    <script src="../assets/js/loginsignup.js"></script>

</body>
</html>
