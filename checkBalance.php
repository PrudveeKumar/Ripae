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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Balance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="CSS/nav.css">
    <script src="JS/Signup.js"></script>
     <!-- font awesome css -->
     <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
    <style>
        body {
            background-color: #e9f2ff;
        }

        .outer-div {
            display: flex;
            width: 100%;
            height: 100%;
        }

        .div1 {
            width: 50%;
            height: 60%;
            position: absolute;
            top: 30%;
            left: 7%;
            display: inline-block;

        }

        .div2 {
            border-radius: 15px;
            background-color: white;
            position: absolute;
            top: 25%;
            right: 7%;
            width: 40%;
            height: 50%;
            display: inline-block;
            text-align: center;
            padding: 25px;
            border: solid black;
            border-radius: 10px;
        }

        .div2 h2 {
            margin: 25px;
        }


        #pin {
            padding-left: 15px;
            letter-spacing: 42px;
            border: 0;
            background-image: linear-gradient(to left, black 70%, rgba(255, 255, 255, 0) 0%);
            background-position: bottom;
            background-size: 50px 1px;
            background-repeat: repeat-x;
            background-position-x: 35px;
            width: 220px;
            outline: none;
        }

        .input1 {
            position: absolute;
            left: 33%;
            top: 60%;
        }

        .submit-btn {
            position: absolute;
            top: 80%;
            left: 43%;
            width: 100px;
        }
    </style>
</head>
<body>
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



    <div class="outer-div">
        <div class="div1">
            <img src="images/checkbalance .png" width="600px">
        </div>
        <div class="div2">
            <h1>Check Balance</h1>
            <?php
            if (isset($_POST['check'])) {

                $pin = $_POST['tpin'];

                if ($pin == $result['tpin']) {
                    echo "<h2>Balance : ₹" . $result['balance'] . "</h2>";
                    // sleep(5);
                    unset($_POST['check']);
                }

            } else {
                echo "<h2>Balance :xxxxxxx</h2>";
            }
            ?>

            <form action="#" method="post">
                <div class="input-div">
                    <input id="pin" type="text" maxlength="4" class="form-control input1" name="tpin" placeholder="Tpin" required>
                    <input type="submit" class="btn btn-primary submit-btn" name="check" value="Check">
                </div>

            </form>
        </div>
    </div>
</body>

</html>