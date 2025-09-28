<?php include("config-file.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Form</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f9; }
        .container { width: 80%; margin: 30px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0px 4px 8px rgba(0,0,0,0.1);}
        h2 { text-align: center; color:#333; }
        form { display: flex; flex-wrap: wrap; gap:15px; }
        input, select { padding:10px; width:calc(50% - 20px); border:1px solid #ccccccff; border-radius:5px;}
        button { padding:10px 20px; background:#4CAF50; color:white; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#45a049; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        table th, table td { padding:12px; border:1px solid #ddddddff; text-align:center; }
        table th { background:#4CAF50; color:white; }
        a { text-decoration:none; padding:6px 10px; border-radius:5px; }
        .edit { background:#2196F3; color:white; }
        .delete { background:#f44336; color:white; }
    </style>
</head>
<body>
<div class="container">
    <h2>User Form</h2>

    <!-- User Form -->
    <form method="POST" action="">
        <input type="text" name="Name" placeholder="Enter Name" required>
        <input type="number" name="Age" placeholder="Enter Age" required>
        <input type="email" name="Email" placeholder="Enter Email" required>
        <select name="Gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <button type="submit" name="save">Save</button>
    </form><br>

    <!-- Search -->
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by name or email ">
        <br><br>
        <button type="submit">Search</button>
    </form>

    <?php
    // Insert Data
    if(isset($_POST['save'])){
        $name = $_POST['Name'];
        $age = $_POST['Age'];
        $email = $_POST['Email'];
        $gender = $_POST['Gender'];

        $sql = "INSERT INTO php (Name,Age,Email,Gender) VALUES ('$name','$age','$email','$gender')";
        if(mysqli_query($conn, $sql)){
            echo "<p style='color:green'>User Added Successfully</p>";
        }
    }

    // Search query
    $search = "";
    if(isset($_GET['search'])){
        $search = $_GET['search'];
        $result = mysqli_query($conn, "SELECT * FROM php WHERE name LIKE '%$search%' OR email LIKE '%$search%'");
    } else {
        $result = mysqli_query($conn, "SELECT * FROM php");
    }

    // Show Data
    echo "<table>
            <tr>
                <th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Gender</th><th>Action</th>
            </tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
                <td>".$row['Id']."</td>
                <td>".$row['Name']."</td>
                <td>".$row['Age']."</td>
                <td>".$row['Email']."</td>
                <td>".$row['Gender']."</td>
                <td>
                    <a class='edit' href='edit.php?Id=".$row['Id']."'>Edit</a>
                    <a class='delete' href='delete.php?Id=".$row['Id']."'>Delete</a>
                 

                </td>
              </tr>";
    }
    echo "</table>";
    ?>
</div>
</body>
</html>


