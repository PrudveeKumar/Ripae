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
    <title>Ripae Home page</title>
    <!-- Bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <!-- font awesome css -->
    <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
    <!-- google font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
    <!-- Counter up animation links -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <style>
        .cards-group2 {
            width: 90vw;
            display: flex;
            justify-content: space-between;
            margin-left: 5%;
            margin-right: 3%;
            height: 350px;
            align-items: center;
        }

        .cont {
            width: 100%;
            min-height: 100vh;
            overflow: hidden;
            box-sizing: border-box;
        }

        /* nav bar css code */
        nav {
            display: flex;
            justify-content: space-around;
            align-items: center;
            width: 100%;
            padding: 10px 5%;
            padding-top: 1%;
            position: relative;
            z-index: 5;
        }

        nav ul {
            width: 100%;
            text-align: right;
        }

        nav ul li {
            list-style: none;
            display: inline-block;
            margin-right: 30px;
        }

        nav ul li a {
            text-decoration: none;
            color: #000;
            font-size: 14;
        }

        nav ul li a:hover {
            color: rgb(64, 91, 201);
        }

        .profile-pic {
            border-radius: 50%;
            margin-left: 30px;
            width: 50px;
            cursor: pointer;
        }

        .sub-menu-wrap {
            position: absolute;
            top: 100%;
            right: 10%;
            width: 320px;
            max-height: 0px;
            overflow: hidden;
            transition: max-height 0.5s;
            z-index: 3;
        }

        .open-menu {
            max-height: 380px;
        }

        .sub-menu {
            background: white;
            padding: 20px;
            margin: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-info h2 {
            font-weight: 500;
        }

        .user-info img {
            width: 60px;
            border-radius: 50%;
        }

        .sub-menu hr {
            height: 1px;
            border: 0;
            width: 100%;
            background: black;
            margin: 15px 0 10px;
        }

        .sub-menu-link {
            display: flex;
            align-items: center;
            text-decoration: none;
            margin: 12px 0;
            color: #000;
        }

        .sub-menu-link p {
            width: 100%;
        }

        .sub-menu-link i {
            width: 40px;
        }

        .sub-menu-link span {
            font-size: 22px;
            transition: transform 0.5s;
        }

        .sub-menu-link:hover span {
            transform: translateX(5px);
        }

        .sub-menu-link:hover p {
            font-weight: 600;
        }

        /* template 1 css code */
        .temp1 {
            height: 80vh;
            background-color: rgb(217, 217, 253);
            display: flex;
        }

        .image1 {
            position: absolute;
            top: 25%;
            left: 58%;
            transform: translate(top, left);
        }

        .temp1-inner-div {
            display: inline-block;
            position: absolute;
            top: 35%;
            right: 50%;
            transform: translate(top, right);
            margin-left: 100px;
            z-index: 1;
        }

        .temp1_text {
            font-size: 50px;
            font-weight: bolder;
        }

        .temp1_btn {
            margin-left: 250px;
            border: 1px solid blue;
            width: 200px;
            height: 50px;
            border-radius: 20px;
            transition: 0.3s ease-out;
        }

        .temp1_btn:hover {
            width: 210px;
            height: 55px;
        }

        .temp1_btn a {
            text-decoration: none;

        }

        /* cards css code */
        .cards-group {
            width: 90vw;
            display: flex;
            justify-content: space-between;
            margin-left: 5%;
            margin-right: 3%;
            height: 300px;
            align-items: center;
        }

        .cards-group a {
            text-decoration: none;
            color: black;
        }

        .card {
            width: 12%;
            height: 30%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition-duration: 0.5s;
        }

        .card:hover {
            width: 14%;
            height: 40%;
            box-shadow: 1px 1px black;
        }

        /*  template 2 css code*/
        .temp2 {
            width: 100vh;
            height: 90vh;
            background-color: blue;
        }

        .modal-div {
            z-index: 10;
        }

        .footer {
            background-color: rgb(40, 40, 40);
            width: 100%;
            height: 40vh;
        }

        /* counter animation css */

        .wrapper {
            position: relative;
            width: 80vw;
            transform: translate(-50%, -50%);
            top: 50%;
            left: 50%;
            display: flex;
            justify-content: space-around;
            gap: 10px;
            margin-top: 100px;
        }
        .counter-div{
            width: 100%;
            background-color: #7eb1fc;
        }
        .container {
            width: 28vmin;
            height: 28vmin;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            padding: 1em 0;
            position: relative;
            font-size: 16px;
            border-radius: 0.5em;
            background-color: #000000;
            border-bottom: 10px solid #427bf5;
        }

        .container i {
            font-size: 40px;
            text-align: center;
            color: #ffffff;
        }

        span.num {
            color: #ffffff;
            display: grid;
            place-items: center;
            font-weight: 600;
            font-size: 3em;
        }

        span.text {
            color: #ffffff;
            font-size: 1em;
            text-align: center;
            pad: 0.7em 0;
            font-weight: 400;
            line-height: 0;
        }

        @media screen and (max-width: 1024px) {
            .wrapper {
                width: 85vw;
            }

            .container {
                height: 26vmin;
                width: 26vmin;
                font-size: 12px;
            }
        }

        @media screen and (max-width: 768px) {
            .wrapper {
                width: 90vw;
                flex-wrap: wrap;
                gap: 30px;
            }

            .container {
                width: calc(50% - 40px);
                height: 30vmin;
                font-size: 14px;
            }
        }

        @media screen and (max-width: 480px) {
            .wrapper {
                gap: 15px;
            }

            .container {
                width: 100%;
                height: 25vmin;
                font-size: 8px;
            }
        }
    </style>
</head>

<body>
    <div class="cont">
        <!-- nav start -->
        <nav>
            <a href="home(after_login).php" class="navbar-brand">
                <img src="images/logo.png" class="d-inline-block align-top" width="150px" height="60px">
            </a>
            <ul>
                <li><a href="#">Home</a></li>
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


        <!-- banner 1 start -->
        <div class="temp1">
            <img src="images/credit.png" alt="" class="image1">

            <div class="temp1-inner-div">
                <p class="temp1_text">Volla! We are delighted to inform you that an 50k has been credited to your
                    account.</p>
                <a href="checkBalance.php"><button type="button" class="temp1_btn">Check Now</button></a>
            </div>
        </div>
        <!-- banner1 end -->
        <!-- cards group start -->
        <div class="cards-group">
            <div class="card shadow">
                <img src="images/checkBalance.png" alt="png" height="50px" width="50px">
                <a href="checkBalance.php" class="stretched-link">Check Balance</a>
            </div>

            <div class="card shadow">
                <img src="images/fundTransfer.png" alt="png" width="50px" height="50px">
                <a href="FundTransfer.php" class="stretched-link">Fund Transfer</a>
            </div>
            <div class="card shadow">
                <img src="images/debitCard.png" alt="png" width="50px" height="50px">
                <a href="debitCard.php" class="stretched-link">Virtual Debit Card</a>
            </div>
            <div class="card shadow">
                <img src="images/EMICalc.png" alt="png" width="50px" height="50px">
                <a href="EMIcalc.php" class="stretched-link">EMI Calculator</a>
            </div>
            <div class="card shadow">
                <img src="images/changePassword.png" alt="png" width="50px" height="50px">
                <a href="#" class="stretched-link" data-bs-toggle="modal" data-bs-target="#change_password">Change
                    Password</a>
            </div>
            <div class="card shadow">
                <img src="images/changeTpin.png" alt="png" width="50px" height="50px">
                <a href="#" class="stretched-link" data-bs-toggle="modal" data-bs-target="#change_tpin">Change Tpin</a>
            </div>
        </div>


        <!-- Counter up div start -->

        <div class="counter-div">
            <div class="wrapper">
                <div class="container">
                    <i class="fa-solid fa-building-columns"></i>
                    <span class="num" data-val="400">000</span>
                    <span class="text">Accounts Opened</span>
                </div>

                <div class="container">
                    <i class="fa-solid fa-credit-card"></i>
                    <span class="num" data-val="340">000</span>
                    <span class="text">Debit Cards Issued</span>
                </div>

                <div class="container">
                    <i class="fa-regular fa-face-smile"></i>
                    <span class="num" data-val="225">000</span>
                    <span class="text">Happy Customers</span>
                </div>

            </div>
        </div>
        <!-- counter up div end -->


        <!-- Modal change password-->
        <div class="modal fade" id="change_password" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Change Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <form action="#" method="post">
                            <label for="old_pass">Enter Old Password</label>
                            <input type="text" id="old_pass" class="form-control mb-4" name="old_pass" required>

                            <label for="new_pass">Enter New Password</label>
                            <input type="text" id="new_pass" class="form-control mb-4" name="new_pass" required>

                            <label for="new_pass">Re-Enter New Password</label>
                            <input type="text" id="new_pass2" class="form-control" name="new_pass2" required>

                            <input type="submit" class="btn btn-primary m-4" value="Change" name="change_pass">
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- php code to handle change password -->
        <?php
        if (isset($_POST['change_pass'])) {

            $old_pass = trim(strtolower($_POST['old_pass']));
            $new_pass = trim(strtolower($_POST['new_pass']));
            $new_pass2 = trim(strtolower($_POST['new_pass2']));

            if ($old_pass == $result['pass_word']) {
                if ($new_pass == $new_pass2) {
                    $change_pass = "UPDATE users SET pass_word = '$new_pass'  WHERE email= '$user'";
                    $change_result = $conn->query($change_pass);
                    if ($change_result) {
                        echo "<script type='text/javascript'>alert('Password Changed Successfully ! ')</script>";
                    } else {
                        echo "<script type='text/javascript'>alert('Can not Change Password !') </script>";
                    }
                } else {
                    echo "<script type='text/javascript'>alert('New Password did not match , re-try !')</script>";
                }
            } else {

                echo "<script type='text/javascript'>alert('Old password is incorrect') </script>";
            }
        }
        ?>
        <!-- modal change password complete -->

        <!-- Modal change tpin -->
        <div class="modal fade" id="change_tpin" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Change Tpin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <form action="#" method="post">
                            <label for="old_pin">Enter Old Tpin</label>
                            <input type="text" id="old_pin" class="form-control mb-4" name="old_pin" required maxlength="4" >

                            <label for="new_pin">Enter New Tpin</label>
                            <input type="text" id="new_pin" class="form-control mb-4" name="new_pin" required maxlength="4">

                            <label for="new_pin2">Re-Enter Tpin</label>
                            <input type="text" id="new_pin2" class="form-control" name="new_pin2" required maxlength="4">

                            <input type="submit" class="btn btn-primary m-4" value="Change" name="change_pin">
                        </form>
                    </div>
                    <div class="modal-footer text-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- php code to handle change pin -->
        <?php
        if (isset($_POST['change_pin'])) {

            $old_pin = trim(strtolower($_POST['old_pin']));
            $new_pin = trim(strtolower($_POST['new_pin']));
            $new_pin2 = trim(strtolower($_POST['new_pin2']));

            if ($old_pin == $result['tpin']) {
                if ($new_pin == $new_pin2) {
                    $change_pin = "UPDATE users SET tpin = '$new_pin'  WHERE email= '$user'";
                    $change_result = $conn->query($change_pin);
                    if ($change_result) {
                        echo "<script type='text/javascript'>alert('Tpin Changed Successfully ! ')</script>";
                    } else {
                        echo "<script type='text/javascript'>alert('Can not Change Tpin !') </script>";
                    }
                } else {
                    echo "<script type='text/javascript'>alert('New Tpin did not match , re-try !')</script>";
                }
            } else {

                echo "<script type='text/javascript'>alert('Old Tpin is incorrect') </script>";
            }
        }



        ?>

        <!-- modal change tpin complete -->

        <!-- footer top -->
        <div class="footer text-center p-5 " style="height: 50vh;">
            <img src="images/logo.png" width="150px" height="60px" class="mb-4">
            <p style="color:white;">ripae@gmail.com</p>
            <p style="color:white;">© Copy Rights Reserved </p>

        </div>

        <!-- footer bottom -->
    </div>


    <script>
        function toggleMenu() {
            document.getElementById("sub-menu-wrap").classList.toggle("open-menu");
        }

        let valueDisplays = document.querySelectorAll(".num");
        let interval = 4000;

        valueDisplays.forEach((valueDisplay) => {
            let startValue = 0;
            let endValue = parseInt(valueDisplay.getAttribute("data-val"));
            let duration = Math.floor(interval / endValue);
            let counter = setInterval(function () {
                startValue += 1;
                valueDisplay.textContent = startValue;
                if (startValue == endValue) {
                    clearInterval(counter);
                }
            }, duration);
        });


    </script>

</body>

</html>