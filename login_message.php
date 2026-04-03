<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounted Created Successfully!</title>
    <link rel="stylesheet" href="CSS/nav.css">
    <style>


        .message-div{
            background-color: aliceblue;
            border-radius: 30px;
            width: 80vw;
            height: 60vh;
            margin: auto;
            margin-top: 5%;
            

        }
        .message-div .image{
            position: absolute;
            top: 14%;
            right: 47%;
            border: solid;
            border-color: white;
            border-width: 8px;
            border-radius: 50%;
        }
        .heading{
            text-align: center;
            padding-top: 70px;
            font-size:50px;
        }

        .button{
            cursor: pointer;
            width: 200px;
            height: 50px;
            border-radius: 18px;
            background-color: rgb(90, 90, 239);
            position: absolute;
            top: 65%;
            left: 43%;
        }
        .message{
            display: flex;
            justify-content: center;
            font-size: 25px;
            font-family: sans-serif;
            position:absolute;
            top: 37%;
            left: 28%;
        }
       
    </style>
</head>
<body>

    <div class="cont">
    <nav>
        <a href="#" class="navbar-brand">
            <img src="images/logo.png" class="d-inline-block align-top" width="150px" height="60px">
        </a>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Fund Transfer</a></li>
            <li><a href="#">EMI Calculator</a></li>
            <li><a href="#">About Us</a></li>
        </ul>
        <img src="images/profile.jpg" alt="profile" class="profile-pic"> <!--onclick="toggleMenu()-->
        <!--profile drop down div is disabled in signup page ,to enabel add above function call in img tag-->
    </nav>
    


    <div class="message-div">
        <img src="images/tick.png" alt="" width="100px" height="100px" class="image">
        <h1 class="heading">Thank You!</h1>


        <div class="message">
            <p class="message-p">
            <?php 
            
                session_start();
                if($_SESSION['gender']=='Male'){
                    echo nl2br("Mr. ".$_SESSION['fname'].$_SESSION['lname']." your account has been created succussfully with \n ");
                    echo "<br>";
                    echo nl2br("User Name: ".$_SESSION['email']."\n");
                    echo "<br>";
                    echo nl2br("Mobile Number: ".$_SESSION['phno']."\n");
                }

                else{
                    
                        
                    echo nl2br("Miss. ".$_SESSION['fname']." ".$_SESSION['lname']." your account has been created succussfully with \n");
                    echo "<br>";
                    echo nl2br("User Name: ".$_SESSION['email']."\n");
                    echo "<br>";
                    echo nl2br("Mobile Number: ".$_SESSION['phno']."\n");
                   
                }
                session_unset();
                ?> 
                </p>
        </div>


        <a href="login.php"><button type="button" class="button">Login To Continue</button></a>
    </div>
</div>
</body>
</html>