 <?php 
error_reporting(E_ALL);
$servername = "localhost";
$username ="root";
$password = "";
$dbname = "ripae";

// Create connection
$conn = new mysqli($servername, $username, $password,$dbname);

// Check connection
if ($conn) {
  
}
else {
  echo "connection failed...";
}


?>
