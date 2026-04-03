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
$sender = mysqli_fetch_assoc($data);


if (isset($_POST["transfer"])) {
    $Receiver = $_POST['receiver'];
    $Amount = $_POST['amount'];
    transfer($Receiver, $Amount);
}
function transfer($a, $Amount)
{
    global $user, $conn, $sender;
    $receive_query = "SELECT * FROM users WHERE phno = '$a'";
    $stmt = $conn->prepare("UPDATE users SET balance= ? WHERE email = ?");
    $stmt->bind_param("is", $balance, $person);


    $data_receive = $conn->query($receive_query);
    $receiver = mysqli_fetch_assoc($data_receive);

    if ($sender["balance"] > $Amount) {
        $balance = $sender["balance"] - $Amount;
        $person = $sender["email"];
        $stmt->execute();


        $balance = $receiver["balance"] + $Amount;
        $person = $receiver["email"];
        $stmt->execute();
        $_SESSION['amount'] = $Amount;
        $_SESSION['receiver_no'] = $receiver['phno'];
        $_SESSION['receiver_name'] = $receiver['fname'] . " " . $receiver['lname'];
        header("location:fund_success.php");
    }


}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fund Transfer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
        crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
    <link rel="stylesheet" href="CSS/nav.css">
    <script src="JS/Signup.js"></script>

    <style>
        body {
            background-color: #e9f2ff;
        }

        .input-fields-group {

            display: inline-block;
            background-color: white;
            justify-content: center;
            text-align: center;
            width: 50%;
            margin: auto;
            border: solid black;
            border-radius: 25px;
            height: 50vh;
            padding: 10px;
            position: absolute;
            top: 27%;
            left: 5%;
            transform: translate(top, left);

        }

        .input-fields-group h1 {
            margin-bottom: 20px;
        }

        .image-div {
            position: absolute;
            top: 10%;
            right: 3%;
            transform: translate(top, right);
        }

        .image {
            width: 40vw;
            height: 80vh;
        }

        .input-div1 {
            width: 70%;
            margin: auto;
            margin-top: 10px;
            margin-bottom: 15px;
        }

        .input-div2 {
            width: 70%;
            margin: auto;
            margin-top: 10px;
        }

        .transfer-btn {
            width: 100px;
            margin-top: 30px;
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
            <li><a href="#">Fund Transfer</a></li>
            <li><a href="EMIcalc.php">EMI Calculator</a></li>
            <li><a href="AboutUs.php">About Us</a></li>
        </ul>
        <img src="<?php echo $sender['profile_pic']; ?>" alt="profile" class="profile-pic" onclick="toggleMenu()">
        <div class="sub-menu-wrap" id="sub-menu-wrap">
            <div class="sub-menu">
                <div class="user-info">
                    <img src="<?php echo $sender['profile_pic']; ?>" alt="profile">
                    <h3 class="text-center">
                        <?php echo $sender['fname'] . " " . $sender['lname']; ?>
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

    <form action="#" method="post" id="transfer-form">
        <div class="input-fields-group">
            <h1>Fund Transfer</h1>
            <h4>Enter Recepient Mobile Number</h4>
            <div class="input-group input-div1">
                <span class="input-group-text"><i class="fa-solid fa-mobile"></i></span>
                <input type="tel" class="form-control" name="receiver" id="receiver" maxlength="10" required>
            </div>
            <h4>Enter Amount To Transfer</h4>
            <div class="input-group input-div2">
                <span class="input-group-text"><i class="fa-solid fa-indian-rupee-sign"></i></span>
                <input type="number" class="form-control" name="amount" id="amount" maxlength="10" required>
            </div>
            <input type="submit" class="btn btn-primary mt-4" value="Transfer" name="transfer">
        </div>
    </form>




    <div class="image-div">
        <img src="images/FundTransger.png" class="image">
    </div>



</body>

</html>