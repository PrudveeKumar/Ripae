<?php
session_start();
include("PHP/connect.php");
$user = $_SESSION['username'];
if ($_SESSION['username'] != true || !isset($_SESSION['username'])) {
  header('location:login.php');
  exit();
}
$Query = "SELECT * FROM users WHERE email= '$user'";
$data = $conn->query($Query);
$result = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<!-- Coding by CodingLab | www.codinglabweb.com -->
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <!-- Swiper CSS -->
  <link rel="stylesheet" href="css/aboutUs2.css">
  <!-- CSS -->
  <link rel="stylesheet" href="CSS/nav.css">
  <link rel="stylesheet" href="BOOTSTRAP/bootstrap.css">
  <script src="JS/Signup.js"></script>
  <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
  <style>
    /* Google Fonts - Poppins */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    .cont {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #EFEFEF;
    }

    .slide-container {
      max-width: 1120px;
      width: 100%;
      padding: 40px 0;
    }

    .slide-content {
      margin: 0 40px;
      overflow: hidden;
      border-radius: 25px;
    }

    .card {
      border-radius: 25px;
      background-color: #FFF;
    }

    .image-content,
    .card-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 10px 14px;
    }

    .image-content {
      position: relative;
      row-gap: 5px;
      padding: 25px 0;
    }

    .overlay {
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 100%;
      background-color: #4070F4;
      border-radius: 25px 25px 0 25px;
    }

    .overlay::before,
    .overlay::after {
      content: '';
      position: absolute;
      right: 0;
      bottom: -40px;
      height: 40px;
      width: 40px;
      background-color: #4070F4;
    }

    .overlay::after {
      border-radius: 0 25px 0 0;
      background-color: #FFF;
    }

    .card-image {
      position: relative;
      height: 150px;
      width: 150px;
      border-radius: 50%;
      background: #FFF;
      padding: 3px;
    }

    .card-image .card-img {
      height: 100%;
      width: 100%;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #4070F4;
    }

    .name {
      font-size: 18px;
      font-weight: 500;
      color: #333;
    }

    .description {
      font-size: 14px;
      color: #707070;
      text-align: center;
    }

    .button {
      border: none;
      font-size: 16px;
      color: #FFF;
      padding: 8px 16px;
      background-color: #4070F4;
      border-radius: 6px;
      margin: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .button:hover {
      background: #265DF2;
    }

    .swiper-navBtn {
      color: #6E93f7;
      transition: color 0.3s ease;
    }

    .swiper-navBtn:hover {
      color: #4070F4;
    }

    .swiper-navBtn::before,
    .swiper-navBtn::after {
      font-size: 35px;
    }

    .swiper-button-next {
      right: 0;
    }

    .swiper-button-prev {
      left: 0;
    }

    .swiper-pagination-bullet {
      background-color: #6E93f7;
      opacity: 1;
    }

    .swiper-pagination-bullet-active {
      background-color: #4070F4;
    }

    @media screen and (max-width: 768px) {
      .slide-content {
        margin: 0 10px;
      }

      .swiper-navBtn {
        display: none;
      }
    }

    .heading {
      position: absolute;
      top: 20%;
    }

    .btn-div{
      position: absolute;
      top: 95%;
      left: 47%;
      z-index: 5;
    }
  </style>
</head>

<body>
  <!-- nav start -->
  <nav>
    <a href="home(after_login).php" class="navbar-brand">
      <img src="images/logo.png" class="d-inline-block align-top" width="150px" height="60px">
    </a>
    <ul>
      <li><a href="home(after_login).php">Home</a></li>
      <li><a href="FundTransfer.php">Fund Transfer</a></li>
      <li><a href="EMIcalc.php">EMI Calculator</a></li>
      <li><a href="AboutUs.php">About Us</a></li>
    </ul>
    <img src="<?php echo $result['profile_pic']; ?>" alt="profile" class="profile-pic" onclick="toggleMenu()">
    <div class="sub-menu-wrap" id="sub-menu-wrap">
      <div class="sub-menu">
        <div class="user-info">
          <img src="<?php echo $result['profile_pic']; ?>" alt="profile">
          <h3 class="text-center">
            <?php echo $result['fname'] . " " . $result['lname']; ?>
          </h3>
        </div>
        <hr>

        <a href="profile.php" class="sub-menu-link">
          <i class="fa-regular fa-user"></i>
          <p>view profile</p>
          <span>></span>
        </a>

        <a href="EditProfile.php" class="sub-menu-link">
          <i class="fa-solid fa-user-pen"></i>
          <p>Edit profile</p>
          <span>></span>
        </a>
        <a href="debitCard.php" class="sub-menu-link">
          <i class="fa-solid fa-credit-card"></i>
          <p>Virtual Debit Card</p>
          <span>></span>
        </a>

        <a href="logout.php" class="sub-menu-link">
          <i class="fa-solid fa-right-from-bracket"></i>
          <p>Log out</p>
          <span>></span>
        </a>
      </div>
    </div>
  </nav>
  <!-- nav end -->

  <div class="cont">
    <h1 class="heading">Our Team</h1>
    <div class="slide-container swiper mt-4">
      <div class="slide-content">
        <div class="card-wrapper swiper-wrapper">
          <!-- card1 -->
          <div class="card swiper-slide">
            <div class="image-content">
              <span class="overlay"></span>

              <div class="card-image">
                <img src="images/prudvee.jpg" alt="" class="card-img">
              </div>
            </div>

            <div class="card-content">
              <h2 class="name">Prudvee</h2>
              <p class="description">The lorem text the section that contains header with having open functionality.
                Lorem dolor sit amet consectetur adipisicing elit.</p>


            </div>
          </div>

          <!-- card2 -->
          <div class="card swiper-slide">
            <div class="image-content">
              <span class="overlay"></span>

              <div class="card-image">
                <img src="images/adil.jpg" alt="" class="card-img">
              </div>
            </div>

            <div class="card-content">
              <h2 class="name">Adil</h2>
              <p class="description">The lorem text the section that contains header with having open functionality.
                Lorem dolor sit amet consectetur adipisicing elit.</p>


            </div>
          </div>

          <!-- card 3 -->
          <div class="card swiper-slide">
            <div class="image-content">
              <span class="overlay"></span>

              <div class="card-image">
                <img src="images/pallavi.jpg" alt="" class="card-img">
              </div>
            </div>
            <div class="card-content">
              <h2 class="name">Pallavi</h2>
              <p class="description">The lorem text the section that contains header with having open functionality.
                Lorem dolor sit amet consectetur adipisicing elit.</p>


            </div>
          </div>

          <!-- card 4 -->
          <div class="card swiper-slide">
            <div class="image-content">
              <span class="overlay"></span>
              <div class="card-image">
                <img src="images/vinay.jpg" alt="" class="card-img">
              </div>
            </div>
            <div class="card-content">
              <h2 class="name">Vinay</h2>
              <p class="description">The lorem text the section that contains header with having open functionality.
                Lorem dolor sit amet consectetur adipisicing elit.</p>


            </div>
          </div>

          <!-- card 5 -->
          <div class="card swiper-slide">
            <div class="image-content">
              <span class="overlay"></span>
              <div class="card-image">
                <img src="images/lokesh.jpg" alt="" class="card-img">
              </div>
            </div>
            <div class="card-content">
              <h2 class="name">Lokesh</h2>
              <p class="description">The lorem text the section that contains header with having open functionality.
                Lorem dolor sit amet consectetur adipisicing elit.</p>

            </div>
          </div>
          <!-- card 6  -->
          <div class="card swiper-slide">
            <div class="image-content">
              <span class="overlay"></span>
              <div class="card-image">
                <img src="images/bharath.jpg" alt="" class="card-img">
              </div>
            </div>
            <div class="card-content">
              <h2 class="name">Bharath</h2>
              <p class="description">The lorem text the section that contains header with having open functionality.
                Lorem dolor sit amet consectetur adipisicing elit.</p>

            </div>
          </div>

        </div>
      </div>

      <div class="swiper-button-next swiper-navBtn"></div>
      <div class="swiper-button-prev swiper-navBtn"></div>
      <div class="swiper-pagination"></div>

      
    </div>
  </div>
  <div class="btn-div">
        <a href="ContactUs.php"><button class="btn btn-primary">Contact Us</button></a>
      </div>
</body>

<!-- Swiper JS -->
<script src="js/aboutUs2.js"></script>

<!-- JavaScript -->
<script src="js/aboutUs.js"></script>

</html>