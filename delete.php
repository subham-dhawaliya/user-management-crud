<?php
include("./config-file.php");
if(isset($_GET['Id'])){
$id = $_GET['Id'];
$sql = ("DELETE FROM php WHERE Id=$id");
if($conn->query($sql)){
    echo "Delete data successfully";
    header("location: user-form.php");
    exit();
}
}

// include("./config-file.php");
// $student = "SELECT * from php";
// $results = $conn->query($student);

// if($results->num_rows > 0)

// echo "<table border = '1'>";

// echo "<tr>
// <th>Id</th>
// <th>Name</th>
// <th>Age</th>
// <th>Email</th>
// <th>Gender</th>
// <th>Delete</th>
// <th>Edit</th>

// </tr>";
// foreach($results as $fetch){
//     echo "<tr>
//             <td>". $fetch['Id']."</td>
//             <td>". $fetch['Name']."</td>
//             <td>". $fetch['Age']."</td>
//             <td>". $fetch['Email']."</td>
//             <td>". $fetch['Gender']."</td>

//             <td>
//             <form method = 'post'>
//             <button name = Delete value =".$fetch['Id'].">Delete</button>
//             </form>
//             </td>
//             <td> <a href='edit.php?Id=".$fetch['Id']."'>Edit</a>
//             </td>
//     </tr>";
// }
// echo "</table>";

// }
?>


<?php
//  include("config-file.php"); 
// //delete query
// $id = $_GET['Id'];
// mysqli_query($conn, "DELETE FROM php WHERE id=$id");

?>


<!-- // <form action="" method="post">
// <input type = "text" name = "name" placeholder = "search name "/><br></br>
// <button name = "search" >search</button>
// </form> -->
<?php
// include("./config-file.php");
// if(isset($_POST['name'])){
//     $search = $_POST['name'];
// $data = $conn->prepare("SELECT * from php where name like '%$search%'");
// $data->execute();
// $results = $data->fetchAll();

// echo "<table border = '1'>";
// echo "<tr>
//     <th>Name</th>
//     <th>Age</th>
//     <th>Email</th>
//     <th>Gender</th>
// </tr>";
// foreach($results as $stu){
//     echo "<tr>
//     <td>".$stu['Name']."</td>
//     <td>".$stu['Age']."</td>
//     <td>".$stu['Email']."</td>
//     <td>".$stu['Gender']."</td>
//     </tr>";
// }
// }
// echo "</table"; 
?>
