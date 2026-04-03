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
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8" />
  <title>Contact Us</title>
  <link rel="stylesheet" href="CSS/nav.css" />
  <script src="JS/Signup.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <!-- font awesome css -->
   <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap");

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      height: 100vh;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #00FFFF;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      height: 100%;
      width: 100%;
      left: 0;
      top: 0;
      background: #0096FF;
      clip-path: polygon(86% 0, 100% 0, 100% 100%, 60% 100%);
    }

    .container {
      z-index: 1;
      max-width: 1050px;
      width: 100%;
      background: #fff;
      border-radius: 12px;
      margin: 0 20px;
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
    }

    .container .content {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 25px 20px;
    }

    .content .image-box {
      max-width: 55%;
    }

    .content .image-box img {
      width: 100%;
    }

    .content .topic {
      font-size: 22px;
      font-weight: 500;
      color: black;
    }

    .content form {
      width: 40%;
      margin-right: 30px;
    }

    .content .input-box {
      height: 50px;
      width: 100%;
      margin: 16px 0;
      position: relative;
    }

    .content .input-box input {
      position: absolute;
      height: 100%;
      width: 100%;
      border-radius: 6px;
      font-size: 16px;
      outline: none;
      padding: 0 16px;
      background: #fae9fb;
      border: 2px solid transparent;
      transition: all 0.3s ease;
    }

    .content .input-box input:focus,
    .content .input-box input:valid {
      border-color: #ba24c2;
      background-color: #fff;
    }

    .content .input-box label {
      position: absolute;
      left: 18px;
      top: 50%;
      color: #636c72;
      font-size: 15px;
      pointer-events: none;
      transform: translateY(-50%);
      transition: all 0.3s ease;
    }

    .content .input-box input:focus~label,
    .content .input-box input:valid~label {
      top: 0;
      left: 12px;
      display: 14px;
      color: #ba24c2;
      background: #fff;
    }

    .content .message-box {
      min-height: 100px;
      position: relative;
    }

    .content .message-box textarea {
      position: absolute;
      height: 100%;
      width: 100%;
      resize: none;
      background: #fae9fb;
      border: 2px solid transparent;
      border-radius: 6px;
      outline: none;
      padding: 5px 16px;
      transition: all 0.3s ease;
    }

    .content .message-box textarea:focus {
      border-color: #ba24c2;
      background-color: #fff;
    }

    .content .message-box label {
      position: absolute;
      font-size: 16px;
      color: #636c72;
      left: 18px;
      top: 6px;
      pointer-events: none;
      transition: all 0.3s ease;
    }

    .content .message-box textarea:focus~label {
      left: 12px;
      top: -10px;
      color: #ba24c2;
      font-size: 14px;
      background: #fff;
    }

    .content .input-box input[type="submit"] {
      color: #fff;
      background: #ba24c2;
      padding-left: 0;
      font-size: 18px;
      font-weight: 500;
      cursor: pointer;
      letter-spacing: 1px;
      transition: all 0.3s ease;
    }

    .content .input-box input[type="submit"]:hover {
      background-color: #d43ddb;
    }

    @media (max-width: 1000px) {
      .content .image-box {
        max-width: 70%;
      }

      .content {
        padding: 10px 0;
      }
    }

    @media (max-width: 900px) {
      .content .image-box {
        display: none;
      }

      .content form {
        width: 100%;
        margin-left: 30px;
      }
    }

    .nav-div {
      width: 100%;
      position: absolute;
      top: 0px;
    }
  </style>
</head>

<body>
  <!-- nav start -->

  <div class="nav-div">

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
  </div>
  <!-- nav end -->
  <div class="container">
    <div class="content">
      <div class="image-box">
        <img src="images/contact.png" alt="" />
      </div>
      <form action="#">
        <div class="topic">Send us a message</div>
        <div class="input-box">
          <input type="text" required />
          <label>Enter your name</label>
        </div>
        <div class="input-box">
          <input type="text" required />
          <label>Enter your email</label>
        </div>
        <div class="message-box">
          <textarea></textarea>
          <label>Enter your message</label>
        </div>
        <div class="input-box">
          <input type="submit" value="Send Message" />
        </div>
      </form>
    </div>
  </div>
</body>

</html>