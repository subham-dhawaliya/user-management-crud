<?php
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "crud";
// try{
//     $conn = new PDO("mysql:host=$servername;dbname=$dbname",$username,$password);
//     $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// }catch(PDOException $e){
//     echo "connection failed". $e->getMessage();
// }
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud";
$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error){
    die("connection failed". $conn->connect_error);
}
?>