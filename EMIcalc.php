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
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EMI Calculator</title>
  <link rel="stylesheet" href="BOOTSTRAP/bootstrap.css">
  <link rel="stylesheet" href="CSS/nav.css">
  <!-- font awesome css -->
  <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
  <script src="JS/Signup.js"></script>
  <script src="BOOTSTRAP/bootstrap.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.6.2/dist/chart.min.js"></script>
  <script src="JS/EMIcalc.js"></script>
  <style>
    .loan-calculator {
      font-family: "Roboto", sans-serif;
      width: 600px;
      margin: 24px auto;
      background: #fff;
      box-shadow: 0 12px 50px -11px rgba(0, 0, 0, 0.2);
      border-radius: 8px;
      color: #14213d;
      overflow: hidden;
    }

    .loan-calculator,
    .loan-calculator * {
      box-sizing: border-box;
    }

    .loan-calculator .top {
      background: #2c3abb;
      color: #fff;
      padding: 32px;
    }

    .loan-calculator .top h2 {
      margin-top: 0;
    }

    .loan-calculator form {
      display: flex;
      gap: 8px;
      justify-content: space-between;
    }

    .loan-calculator .title {
      margin-bottom: 16px;
    }

    .loan-calculator form input {
      font-size: 20px;
      padding: 8px 24px;
      width: 100%;
    }

    .loan-calculator .result {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .loan-calculator .result .left {
      width: 100%;
      padding: 8px 32px;
    }

    .loan-calculator .left h3 {
      font-size: 16px;
      font-weight: 400;
      margin-bottom: 8px;
    }

    .loan-calculator .result .value {
      font-size: 30px;
      font-weight: 900;
      padding-bottom: 10px;
      border-bottom: 1px solid rgba(20, 33, 61, 0.2);
    }

    .loan-calculator .result .value::before {
      content: "₹";
      font-size: 24px;
      font-weight: 400;
      margin-right: 6px;
      opacity: 0.4;
    }

    .loan-calculator .calculate-btn {
      background: #e63946;
      color: #fff;
      border: none;
      padding: 8px 32px;
      border-radius: 8px;
      font-size: 18px;
      font-weight: 900;
      cursor: pointer;
      margin: 24px 0;
    }

    .loan-calculator .right {
      width: 50%;
    }

    @media (max-width: 650px) {
      .loan-calculator {
        width: 90%;
        max-width: 500px;
      }

      .loan-calculator form {
        flex-direction: column;
        gap: 20px;
      }

      .loan-calculator .result {
        flex-direction: column;
        text-align: center;
      }
    }
  </style>
</head>

<body>




  <nav class="bank-nav">
    <a href="home(after_login).php" class="navbar-brand">
      <img src="images/logo.png" class="d-inline-block align-top" width="150px" height="60px">
    </a>
    <ul>
      <li><a href="home(after_login).php">Home</a></li>
      <li><a href="FundTransfer.php">Fund Transfer</a></li>
      <li><a href="#">EMI Calculator</a></li>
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





  <div class="loan-calculator">
    <div class="top">
      <h2>Loan Calculator</h2>

      <form action="#">
        <div class="group">
          <div class="title">Amount</div>
          <input type="text" value="30000" class="loan-amount" />
        </div>

        <div class="group">
          <div class="title">Interest Rate</div>
          <input type="text" value="8.5" class="interest-rate" />
        </div>

        <div class="group">
          <div class="title">Tenure (in months)</div>
          <input type="text" value="240" class="loan-tenure" />
        </div>
      </form>
    </div>

    <div class="result">
      <div class="left">
        <div class="loan-emi">
          <h3>Loan EMI</h3>
          <div class="value">123</div>
        </div>

        <div class="total-interest">
          <h3>Total Interest Payable</h3>
          <div class="value">1234</div>
        </div>

        <div class="total-amount">
          <h3>Total Amount</h3>
          <div class="value">12345</div>
        </div>

        <button class="calculate-btn">Calculate</button>
      </div>

      <div class="right">
        <canvas id="myChart" width="400" height="400"></canvas>
      </div>
    </div>


</body>

</html>