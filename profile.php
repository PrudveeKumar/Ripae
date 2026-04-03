<?php 
session_start();
include("PHP/connect.php");
 

$user = $_SESSION['username'];

if ($_SESSION['username'] == true){
   
}
else{
    header('location:login.php');
}
$Query = "SELECT * FROM users WHERE email= '$user'";
$data = $conn -> query($Query);
$result = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <script src="JS/Signup.js"></script>
    <link rel="stylesheet" href="CSS/nav.css">
    <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <style>

        body{
            background-color: #e9f2ff;
        }
        .outer{
            width: 98vw;
            height: 80vh;
            display: flex;
            margin-top: 1%;
        }

        .inner-div1{
            background-color:white;
            height: 55vh;
            width: 25vw;
            border-radius: 25px;
            display:  flex;
            margin-left: 1%;
           
        }

       
        .image{
            border-radius: 50%;
            border: black solid;
            position: absolute;
            top: 30%;
            left:7%;
            transform: translate(top,left);
        }
        .heading{
            position: absolute;
            left: 10%;
            top: 18%;
            transform: translate(top,left);
        }
        .inner-div2{
            background-color: white;
            height: 85vh;
            width: 70vw;
            border-radius:25px;
            margin-left: 1%;
            
        }

        .edit-div{
            position: absolute;
            top: 16%;
            right: 5%;
            opacity: 0.7;
            width: 60px;
            display: flex;
            justify-content: space-between;
            cursor: pointer;
        }

        .edit-icon{
            margin-left: 15px;
        }

        .details-div{
            width: 60vw;
            height: 50vh;
            position: absolute;
            left: 35%;
            top: 25%;
            transform: translate(top,left);
            line-height: 50px;
            font-size: 30px;

        }

        .setting-div{
            position: absolute;
            top: 70%;
            width: 68%;
            opacity: 0.7;
            left: 28%;
        }

        .icon2{
            font-size: 30px;
            position: absolute;
            left: 8%;
        }
        .links-div{
            position: absolute;
            top: 80%;
            left: 35%;
           
        }
       
        .links-div a{
            text-decoration: none;
            color: rgba(255,0,0,0.5);
            line-height: 35px;
            font-size: larger;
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
        <img src="<?php echo $result['profile_pic'];?>" alt="profile" class="profile-pic" onclick="toggleMenu()">
        <div class="sub-menu-wrap" id="sub-menu-wrap">
            <div class="sub-menu">
                <div class="user-info">
                <img src="<?php echo $result['profile_pic'];?>" alt="profile">
                    <h3 class="text-center"><?php  echo $result['fname']." ".$result['lname'];?></h3>
                </div>
                <hr>

                <a href="Profile.php" class="sub-menu-link">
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
    <hr>
    <div class="outer">
        
        <div class="inner-div1">
            <h1 class="heading">Profile</h1>
            <div class="image-div">
            <img src="<?php echo $result['profile_pic'];?>" alt="profile" class="image" width="200px" height="200px">
            </div>

        </div>
        <div class="inner-div2">
            <div class="edit-div" id="edit-div" onclick="edit()">
                <p>Edit</p>
                <img src="images/edit.png" class="edit-icon" width="30px" height="30px">
            </div>
            <div class="details-div">
                <table>
                    <tbody>
                        <tr>
                            <td>Name</td>
                            <td>:</td>
                            <td><?php  echo $result['fname']." ".$result['lname'];?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>:</td>
                            <td><?php  echo $result['email'];?></td>
                        </tr>
                        <tr>
                            <td>Mobile No</td>
                            <td>:</td>
                            <td><?php  echo $result['phno'];?></td>
                        </tr>
                        <tr>
                            <td>Gender</td>
                            <td>:</td>
                            <td><?php  echo $result['gender'];?></td>
                        </tr>
                        <tr>
                            <td>Date Of Birth</td>
                            <td>:</td>
                            <td><?php  echo $result['dob'];?></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td>:</td>
                            <td><?php  echo $result['address'];?></td>
                        </tr>
                        
                    </tbody>
                </table>


            
            </div>
            
            
        </div>
        <div class="setting-div">
            <hr>
            <span class="icon2"><i class="fa-solid fa-gear"></i>Account Settings</span>
            
            
        </div>
        
        <div class="links-div">
          
        <a href="logout.php">Log Out</a>
        </div>

    </div>
    <script>
        function edit(){
            window.location.href = "EditProfile.php";
        }
    </script>
</body>
</html>