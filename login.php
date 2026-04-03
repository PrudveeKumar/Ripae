<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!--Bootstrap-->
   <link rel="stylesheet" href="BOOTSTRAP/bootstrap.css">
   <script src="BOOTSTRAP/bootstrap.js"></script>
    <!--Font awesome -->
    <link rel="stylesheet" href="BOOTSTRAP/all.min.css">
    <link rel="stylesheet" href="CSS/nav.css">
    <style>
        .cont1{
            height: 100vh;
            width: 100vw;
            align-items: center;
            justify-content: center;
            text-align: center;
            
        }
        .form-div{
            border: 1px solid;
            position:absolute;
            left:50%;
            top: 50%;
            transform: translate(-50%,-50%);
            border-radius: 10px;
        }

        .login-btn{

            width: 100px;
        }

        .error-message{
            border-color: black solid;
            height: 30px;
            width: 460px;
            margin-bottom: 15px;
            background-color: rgba(255, 0, 0, 0.5);
                        
            border-radius: 10px;
            position: absolute;
            top: 34%;
            left: 34%;
            z-index: 5;
        }
    </style>
</head>
<body class="bg-light">
    <div class="cont1">
        <nav>
            <a href="index.php" class="navbar-brand">
                <img src="images/logo.png" class="d-inline-block align-top" width="150px" height="60px">
            </a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Fund Transfer</a></li>
                <li><a href="EMIcalc.php">EMI Calculator</a></li>
                <li><a href="AboutUS.php">About Us</a></li>
            </ul>
            <img src="images/profile.jpg" alt="profile" class="profile-pic">
        </nav>


        <?php 
        include("PHP/connect.php");
        session_start();
        if (isset($_POST['login'])) {

            $user = $_POST['email'];
            $pass = $_POST['password'];
            $statement = "SELECT * FROM users WHERE email = '$user' && pass_word = '$pass'";
            $data = $conn ->query($statement);

            if ($data -> num_rows > 0) {
                
                header("location:home(after_login).php");
                $_SESSION['username'] = $user;
            } else {
                
                header("location:login(error).php");
                
            }
        }

        
        ?>
        <div class="row">
            <div class="form-div col-4 rounded-5 m-auto bg-white">
                <h1 class="heading text-center">Login</h1>
                <form action="#" method="post" class="login-form">
                    
                <?php 
                       
                            function message(){
                                echo "<div class='error-message'><p>Username or Password is Incorrect</p></div>";
                            }
                    
                       
                    
                    ?>
                    <div class="input-group mb-4 mt-5">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="email" class="form-control" placeholder="Username" name="email">
                    </div>
                    <div class="input-group mb-4">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control" placeholder="Password" name="password">
                    </div>
                    <div class="text-center mb-4">
                        <input type="submit" class="btn btn-primary login-btn" value="Login" name="login">
                    </div>
                </form>
                <div>
                    <label for="">Forgot Password</label>
                </div>
                <hr>
                <div class="mb-4">
                    <label for="signup-link">Don't have an Account ?</label>
                    <a href="signup.html">Create Account</a>
                </div>
               
            </div>
        </div>
    </div>
</body>
</html>

