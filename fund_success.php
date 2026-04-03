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
    <title>Fund Transfer</title>
    <link rel="stylesheet" href="CSS/nav.css">
    <!-- font awesome css -->
    <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
    <script src="JS/Signup.js"></script>
    <style>
        .message-div {
            background-color: aliceblue;
            border-radius: 30px;
            width: 80vw;
            height: 60vh;
            margin: auto;
            margin-top: 5%;


        }

        .message-div .image {
            position: absolute;
            top: 14%;
            right: 47%;
            border: solid;
            border-color: white;
            border-width: 8px;
            border-radius: 50%;
        }

        .heading {
            text-align: center;
            padding-top: 70px;
            font-size: 50px;
        }

        .button1 {
            cursor: pointer;
            width: 200px;
            height: 50px;
            border-radius: 18px;
            background-color: rgb(90, 90, 239);
            position: absolute;
            top: 65%;
            left: 53%;
        }

        .button2 {
            cursor: pointer;
            width: 200px;
            height: 50px;
            border-radius: 18px;
            background-color: rgb(90, 90, 239);
            position: absolute;
            top: 65%;
            left: 33%;
        }

        .confetti-piece {
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: green;
            animation: fall linear infinite;
            border-radius: 30%;
        }

        @keyframes fall {
            from {
                top: 0%;
            }

            to {
                top: 100%;
            }
        }

        .message{
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

       
    </style>
</head>

<body>

    <div class="cont">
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
            <img src="<?php echo $result['profile_pic']; ?>" alt="profile" onclick="toggleMenu()" class="profile-pic">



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


        <div id="confetti"></div>
        <div class="message-div ">
            <img src="images/tick.png" alt="" width="100px" height="100px" class="image">
            <h1 class="heading">Fund Transfer Successful</h1>


            <div class="message">
                <h3 class="success_msg">
                    <?php
                    echo "Rupees " . $_SESSION['amount'] . " Sent to " . $_SESSION['receiver_name'] . "," . $_SESSION['receiver_no'];
                    unset($_SESSION['amount']);
                    unset($_SESSION['receiver_no']);
                    unset($_SESSION['receiver_name']);
                    ?>
                </h3>

            </div>


            <a href="home(after_login).php"><button type="button" class="button1">Back TO Home</button></a>
            <a href="checkBalance.php"><button type="button" class="button2">Check Balance</button></a>
        </div>
    </div>


    <script>
        window.onload = function () {
            var confetti = document.getElementById('confetti');
            for (var i = 0; i < 100; i++) {
                var confettiPiece = document.createElement('div');
                confettiPiece.className = 'confetti-piece';
                confettiPiece.style.left = Math.random() * 100 + '%';
                confettiPiece.style.top = Math.random() * 110 - 10 + '%';
                confettiPiece.style.animationDuration = Math.random() * 3 + 2 + 's';
                confettiPiece.style.animationDelay = Math.random() + 's';
                confetti.appendChild(confettiPiece);
            }

            // Remove confetti after 2 seconds
            setTimeout(function () {
                while (confetti.firstChild) {
                    confetti.removeChild(confetti.firstChild);
                }
            }, 4000);
        };
    </script>


</body>

</html>