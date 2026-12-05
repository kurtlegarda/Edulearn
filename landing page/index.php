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
  <section class="header">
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

  <div class="text-box">
    <h1>Your Path to Excellence</h1>
    <p>Our platform brings together educators and learners in a collaborative environment where knowledge flows freely.</p>
    <a href="../login/loginsignup.php" class="hero-btn">Join our Community</a>
  </div>
  </section>

  <section class="about">
    <h2>Our Story & Values</h2>

    <div class="row">
      <div class="about-col">
        <h3>Accessibility</h3>
        <p>Education should be available to everyone, regardless of location or background.</p>
      </div>

       <div class="about-col">
        <h3>Innovation</h3>
        <p>We continuously improve our platform with cutting-edge technology.</p>
      </div>

       <div class="about-col">
        <h3>Collaboration</h3>
        <p>We foster a community where educators and learners grow together.</p>
      </div>
  </section>

  <section class="team">
    <h1>Our Team</h1>

    <div class="row">
      <div class="team-col">
        <img src="images/kurthniel.png">
        <div class="layer">
          <h3>Kurthniel Toscano <br>Founder & CEO</h3>
        </div>
      </div>

      <div class="team-col">
        <img src="images/harvey.png">
        <div class="layer">
          <h3>Harvey Luciano <br>Head of Education</h3>
        </div>
      </div>

      <div class="team-col">
        <img src="images/kenneth.jpg">
        <div class="layer">
          <h3>Kenneth Ildefonso <br>Tech Lead</h3>
        </div>
      </div>

      <div class="team-col">
        <img src="images/evelyn.png">
        <div class="layer">
          <h3>Evelyn Gatan <br> Community Manager</h3>
        </div>
      </div>
  </section>

  <section class="cta">
    <h1>Your platform for accessible education and learning resources.</h1>    
    <a href="contact.php" class="hero-btn">CONTACT US</a>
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