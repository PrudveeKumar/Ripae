<?php
include("PHP/connect.php");
session_start();
if (isset($_POST["submit"])) {
    $Email = $_POST["email"];
    $Phno = $_POST["phno"];
    $Fname = $_POST["fname"];
    $Lname = $_POST["lname"];
    $Dob = $_POST['dob'];
    $Gender = $_POST['gender'];
    $Address = $_POST['address'];
    $Pass_word = $_POST['password'];
    $Tpin = $_POST['tpin'];
    //session variable passes to login_message.php to display personalized messages to customer
    $_SESSION['fname'] = $_POST['fname'];
    $_SESSION['lname'] = $_POST['lname'];
    $_SESSION['gender'] = $_POST['gender'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['phno'] = $_POST['phno'];
    $filename = $_FILES["profile"]["name"];
    $tempname = $_FILES["profile"]["tmp_name"];
    $folder = "profiles/" . $filename;
    move_uploaded_file($tempname, $folder);
    $Query = "INSERT INTO users (fname,lname,email,phno,pass_word,tpin,profile_pic,gender,dob,address) VALUES ('$Fname','$Lname','$Email','$Phno','$Pass_word','$Tpin','$folder','$Gender','$Dob','$Address')";
    $result = mysqli_query($conn, $Query);
    if ($result) {
        ?>
        <meta http-equiv="refresh" content="0; url = http://localhost/login_message.php" />
        <?php
    }
    $conn->close();
}
?>