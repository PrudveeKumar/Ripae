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
            <a href="#" class="navbar-brand">
                <img src="images/logo.png" class="d-inline-block align-top" width="150px" height="60px">
            </a>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#" data-bs-toggle="modal" data-bs-target="#signup">Fund Transfer</a></li>
                <li><a href="EMIcalc.php">EMI Calculator</a></li>
                <li><a href="AboutUs.html">About Us</a></li>
            </ul>
            <img src="images/profile.jpg" alt="profile" class="profile-pic">
        </nav>
        <!-- nav end -->


        <!-- banner 1 start -->
        <div class="temp1">
            <img src="images/credit.png" alt="" class="image1">

            <div class="temp1-inner-div">
                <p class="temp1_text">Hay! Create Account now and get 50k Instantly in your Account.</p>
                <a href="signup.html"><button type="button" class="temp1_btn">Create Now</button></a>
            </div>
        </div>
        <!-- banner1 end -->
        <!-- cards group start -->
        <div class="cards-group">
            <div class="card shadow">
                <img src="images/checkBalance.png" alt="png" height="50px" width="50px">
                <a href="#" class="stretched-link" data-bs-toggle="modal" data-bs-target="#signup">Check Balance</a>
            </div>

            <div class="card shadow">
                <img src="images/fundTransfer.png" alt="png" width="50px" height="50px">
                <a href="#" class="stretched-link" data-bs-toggle="modal" data-bs-target="#signup">Fund Transfer</a>
            </div>
            <div class="card shadow">
                <img src="images/debitCard.png" alt="png" width="50px" height="50px">
                <a href="#" class="stretched-link" data-bs-toggle="modal" data-bs-target="#signup">Virtual Debit Card</a>
            </div>
            <div class="card shadow">
                <img src="images/EMICalc.png" alt="png" width="50px" height="50px">
                <a href="EMIcalc.php" class="stretched-link">EMI Calculator</a>
            </div>
            <div class="card shadow">
                <img src="images/changePassword.png" alt="png" width="50px" height="50px">
                <a href="#" class="stretched-link" data-bs-toggle="modal" data-bs-target="#signup">Change
                    Password</a>
            </div>
            <div class="card shadow">
                <img src="images/changeTpin.png" alt="png" width="50px" height="50px">
                <a href="#" class="stretched-link" data-bs-toggle="modal" data-bs-target="#signup">Change Tpin</a>
            </div>
        </div>


        <!-- Counter up div start -->
           <h1>-Join In Our-</h1>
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


     

        <!-- Modal change tpin -->
        <div class="modal fade" id="signup" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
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
                            <input type="text" id="old_pin" class="form-control mb-4" name="old_pin">

                            <label for="new_pin">Enter New Tpin</label>
                            <input type="text" id="new_pin" class="form-control mb-4" name="new_pin">

                            <label for="new_pin2">Re-Enter Tpin</label>
                            <input type="text" id="new_pin2" class="form-control" name="new_pin2">

                            <input type="submit" class="btn btn-primary m-4" value="Change" name="change_pin">
                        </form>
                    </div>
                    <div class="modal-footer text-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- footer top -->
        <div class="footer text-center p-5 " style="height: 50vh;">
            <img src="images/logo.png" width="150px" height="60px" class="mb-4">
            <p style="color:white;">ripae@gmail.com</p>
            <p style="color:white;">© Copy Rights Reserved </p>

        </div>

        <!-- footer bottom -->
    </div>


    <script>
        let valueDisplays = document.querySelectorAll(".num");
        let interval = 3000;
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