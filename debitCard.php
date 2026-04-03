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
<!-- Coding by CodingLab | www.codinglabweb.com-->
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Virtual Debit Card</title>
  <link rel="stylesheet" href="CSS/nav.css">
 <!-- font awesome css -->
 <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
  <script src="JS/Signup.js"></script>
  <style>
    /* Import Google Font - Poppins */
@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap");

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}
section {
  position: relative;
  min-height: 100vh;
  width: 100%;
  background: #121321;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  perspective: 1000px;
}
section::before {
  content: "";
  position: absolute;
  height: 240px;
  width: 240px;
  border-radius: 50%;
  transform: translate(-150px, -100px);
  background: linear-gradient(90deg, #5a35ff, #f3f5f5);
}
section::after {
  content: "";
  position: absolute;
  height: 240px;
  width: 240px;
  border-radius: 50%;
  transform: translate(150px, 100px);
  background: linear-gradient(90deg, #7841f1, #f3f5f5);
}
.container {
  position: relative;
  height: 225px;
  width: 375px;
  z-index: 100;
  transition: 0.6s;
  transform-style: preserve-3d;
}
.container:hover {
  transform: rotateY(180deg);
}
.container .card {
  position: absolute;
  height: 100%;
  width: 100%;
  padding: 25px;
  border-radius: 25px;
  backdrop-filter: blur(25px);
  background: rgba(255, 255, 255, 0.1);
  box-shadow: 0 25px 45px rgba(0, 0, 0, 0.25);
  border: 1px solid rgba(255, 255, 255, 0.1);
  backface-visibility: hidden;
}
.front-face header,
.front-face .logo {
  display: flex;
  align-items: center;
}
.front-face header {
  justify-content: space-between;
}
.front-face .logo img {
  width: 48px;
  margin-right: 10px;
}
h5 {
  font-size: 16px;
  font-weight: 400;
}
.front-face .chip {
  width: 50px;
}
.front-face .card-details {
  display: flex;
  margin-top: 40px;
  align-items: flex-end;
  justify-content: space-between;
}
h6 {
  font-size: 10px;
  font-weight: 400;
}
h5.number {
  font-size: 18px;
  letter-spacing: 1px;
}
h5.name {
  margin-top: 20px;
}
.card.back-face {
  border: none;
  padding: 15px 25px 25px 25px;
  transform: rotateY(180deg);
}
.card.back-face h6 {
  font-size: 8px;
}
.card.back-face .magnetic-strip {
  position: absolute;
  top: 40px;
  left: 0;
  height: 45px;
  width: 100%;
  background: #000;
}
.card.back-face .signature {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  margin-top: 80px;
  height: 40px;
  width: 85%;
  border-radius: 6px;
  background: repeating-linear-gradient(
    #fff,
    #fff 3px,
    #efefef 0px,
    #efefef 9px
  );
}
.signature i {
  color: #000;
  font-size: 12px;
  padding: 4px 6px;
  border-radius: 4px;
  background-color: #fff;
  margin-right: -30px;
  z-index: -1;
}
.card.back-face h5 {
  font-size: 8px;
  margin-top: 15px;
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
  <section>

    <div class="container">
      <div class="card front-face">
        <header>
          <span class="logo">
            <img src="images/logo.png" alt="" />
            <h5>Increment Card</h5>
          </span>
          <img src="images/chip.png" alt="" class="chip" />
        </header>

        <div class="card-details">
          <div class="name-number">
            <h6>Card Number</h6>
            <h5 class="number">8050 2030 3020 5040</h5>
            <h5 class="name">
              <?php echo $result['fname'] . " " . $result['lname']; ?>
            </h5>
          </div>

          <div class="valid-date">
            <h6>Valid Thru</h6>
            <h5>12/28</h5>
          </div>
        </div>
      </div>

      <div class="card back-face">
        <h6>
          For customer service call +977 4343 3433 or email at
          projectripae@gmail.com
        </h6>
        <span class="magnetic-strip"></span>
        <div class="signature"><i>005</i></div>
        <h5>
          Lorem ipsum dolor sit amet, consectetur adipisicing elit. Officia
          maiores sed doloremque nesciunt neque beatae voluptatibus doloribus.
          Libero et quis magni magnam nihil temporibus? Facere consectetur
          dolore reiciendis et veniam.
        </h5>
      </div>
    </div>
  </section>
</body>

</html>