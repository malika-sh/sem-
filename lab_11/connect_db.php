<?Php
$servername= "localhost";
$username="root";
$password="";
$dbname="mydb1";

$con=mysqli_connect($servername, $username, $password,$dbname);
if(!$con){
    die("connection failed: ".mysqli_connect_error());
}
echo "connection successfull";
?>