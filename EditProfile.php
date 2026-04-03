<?php 
session_start();
include("PHP/connect.php");
 
$user = $_SESSION['username'];


if ($_SESSION['username'] != true || !isset($_SESSION['username'])) {
    header('location:login.php');
    exit();
}
$Query = "SELECT * FROM users WHERE email= '$user'";
$data = $conn -> query($Query);
$result = mysqli_fetch_assoc($data);

if(isset($_POST['update2'])){
    $Email = $_POST['email'];
    $Fname = $_POST['fname'];
    $Lname = $_POST['lname'];
    $Gender = $_POST['gender'];
    $Address = $_POST['address'];
    $Phno = $_POST['phno'];
    $Dob = $_POST['DOB'];

    $update_Query = "UPDATE users SET fname = '$Fname',lname = '$Lname', email = '$Email',gender = '$Gender', address= '$Address',dob ='$Dob', phno='$Phno'  WHERE email = '$user'";
    $update_Result = $conn -> query($update_Query);
    if($update_Result){

        echo "<script> alert('Profile Updated Successfully!')</script>";
        header("location:profile.php");
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Edit Account Details</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="BOOTSTRAP/bootstrap.css">
    <script src="BOOTSTRAP/bootstrap.js"></script>
    <!--External css--> 
    <link rel="stylesheet" href="CSS/nav.css">
    <script src="JS/Signup.js"></script>
     <!-- font awesome css -->
     <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
    <style>
        body{margin-top:20px;
    /* #f2f6fc color before changing*/
    background-color:   #e9f2ff;
    color:#69707a;
    }
    .img-account-profile {
        height: 10rem;
    }
    .rounded-circle {
        border-radius: 50% !important;
    }
    .card {
        box-shadow: 0 0.15rem 1.75rem 0 rgb(33 40 50 / 15%);
    }
    .card .card-header {
        font-weight: 500;
    }
    .card-header:first-child {
        border-radius: 0.35rem 0.35rem 0 0;
    }
    .card-header {
        padding: 1rem 1.35rem;
        margin-bottom: 0;
        background-color: rgba(33, 40, 50, 0.03);
        border-bottom: 1px solid rgba(33, 40, 50, 0.125);
    }
    .form-control, .dataTable-input {
        display: block;
        width: 100%;
        padding: 0.875rem 1.125rem;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 1;
        color: #69707a;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #c5ccd6;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        border-radius: 0.35rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .nav-borders .nav-link.active {
        color: #0061f2;
        border-bottom-color: #0061f2;
    }
    .nav-borders .nav-link {
        color: #69707a;
        border-bottom-width: 0.125rem;
        border-bottom-style: solid;
        border-bottom-color: transparent;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        padding-left: 0;
        padding-right: 0;
        margin-left: 1rem;
        margin-right: 1rem;
    }
    </style>
</head>
<body>
    
        <!-- nav start-->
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
            <img src="<?php echo $result['profile_pic'];?>" alt="profile"
                class="profile-pic" onclick="toggleMenu()">
            <div class="sub-menu-wrap" id="sub-menu-wrap">
                <div class="sub-menu">
                    <div class="user-info">
                        <img src="<?php echo $result['profile_pic'];?>" alt="profile">
                        <h3 class="text-center"><?php  echo $result['fname']." ".$result['lname'];?></h3>
                    </div>
                    <hr>

                    <a href="profile.php" class="sub-menu-link">
                        <i class="fa-regular fa-user"></i>
                        <p>view profile</p>
                        <span>></span>
                    </a>

                    <a href="#" class="sub-menu-link">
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

        <div class="container-xl px-4 mt-4">
        <hr class="mt-0 mb-4">
        
        <div class="row">
            <div class="col-xl-4">
                <!-- Profile picture card-->
                <div class="card mb-4 mb-xl-0">
                    <div class="card-header">Profile Picture</div>
                    <div class="card-body text-center">
                        <!-- Profile picture image-->
                        <img class="img-account-profile rounded-circle mb-2" src='<?php echo $result['profile_pic'];?>'>
                        <!-- Profile picture help block-->
                        <div class="small font-italic text-muted mb-4">JPG or PNG no larger than 5 MB</div>
                        <!-- Profile picture upload button-->
                        <input type="file" name="profile" class="btn btn-primary" value="Upload new Profile">
                        
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <!-- Account details card-->
                <div class="card mb-4">
                    <div class="card-header">Account Details</div>
                    <div class="card-body">
                        <form action="#" method='POST'>
                            <!-- Form Group (username)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="inputUsername">Username or Email are same,</label>
                                <input class="form-control" id="inputUsername" type="text" placeholder="Enter your username" value="<?php  echo $result['email'];?>" name="username">
                            </div>
                            <!-- Form Row-->
                            <div class="row gx-3 mb-3">
                                <!-- Form Group (first name)-->
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputFirstName">First name</label>
                                    <input class="form-control" id="inputFirstName" type="text" placeholder="Enter your first name" value="<?php  echo $result['fname'];?>" name="fname">
                                </div>
                                <!-- Form Group (last name)-->
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputLastName">Last name</label>
                                    <input class="form-control" id="inputLastName" type="text" placeholder="Enter your last name" value="<?php  echo $result['lname'];?>" name="lname">
                                </div>
                            </div>
                            <!-- Form Row        -->
                            <div class="row gx-3 mb-3">
                                <!-- Form Group (organization name)-->
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputOrgName">Gender</label>
                                    <input class="form-control" id="inputOrgName" type="text" placeholder="Gender" value="<?php  echo $result['gender'];?>" name="gender">
                                </div>
                                <!-- Form Group (location)-->
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputLocation">Location</label>
                                    <input class="form-control" id="inputLocation" type="text" placeholder="Enter your location" value="<?php  echo $result['address'];?>" name="address">
                                </div>
                            </div>
                            <!-- Form Group (email address)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="inputEmailAddress">Email address</label>
                                <input class="form-control" id="inputEmailAddress" type="email" placeholder="Enter your email address" value="<?php  echo $result['email'];?>" name="email">
                            </div>
                            <!-- Form Row-->
                            <div class="row gx-3 mb-3">
                                <!-- Form Group (phone number)-->
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputPhone">Phone number</label>
                                    <input class="form-control" id="inputPhone" type="tel" placeholder="Enter your phone number" value="<?php  echo $result['phno'];?>" name="phno">
                                </div>
                                <!-- Form Group (birthday)-->
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputBirthday">Birthday</label>
                                    <input class="form-control" id="inputBirthday" type="text"  placeholder="Enter your birthday" value="<?php  echo $result['dob'];?>" name="DOB">
                                </div>
                            </div>
                            <!-- Save changes button-->
                            <input type="submit" class="btn btn-primary" name="update2" value="Save Changes">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>