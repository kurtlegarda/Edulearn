<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduLearn</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
  <section class="sub-header">
    <nav>
      <a href="index.php"><img src="images/logo.png"></a>
      <div class="nav-links" id="navLinks">
        <i class="fa fa-times" onclick="hideMenu()"></i>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="story&value.php">Story & Values</a></li>
          <li><a href="company.php">Company</a></li>
          <li><a href="contact.php">Contact Us</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="../login/loginsignup.php">Log In</a></li>
        </ul>
      </div>
      <i class="fa fa-bars" onclick="showMenu()"></i>
    </nav>
    <h1>About Us</h1>
  </section>

  <section class="about-us">
    <div class="row">
      <div class="about-col">
        <h1>Transforming Education</h1>
        <p>Our platform brings together educators and learners in a collaborative environment where knowledge flows freely. With thousands of active users and hundreds of courses, we're building the future of education today.
          <br>We believe that education is the foundation for personal and societal growth, and we're committed to removing barriers that prevent people from accessing quality learning resources.</p>
        <a href="../login/loginsignup.php" class="hero-btn red-btn">EXPLORE NOW</a>
      </div>
      <div class="about-col">
        <img src="images/about.jpg">
    </div>
  </section>

  <section class="footer">
    <h4>About Us</h4>
    <p>Discover our mission to make quality education accessible to everyone, everywhere.</p>
    <div class="icons">
      <a href="contact.php"><i class="fa fa-envelope"></i></a>
      <a href="contact.php"><i class="fa fa-phone"></i></a>
    </div>
  </section>

  <script>
    var navLinks = document.getElementById("navLinks");

    function showMenu() {
      navLinks.style.right = "0";
    }
    function hideMenu() {
      navLinks.style.right = "-200px";
    }
  </script>
</body>
</html>