<?php
include("./config-file.php"); // $conn = mysqli connection

// Initialize variables to avoid undefined variable warnings
// $name = $age = $email = $gender = $id = "";

if (isset($_GET['Id'])) {
    $id = $_GET['Id'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM php WHERE Id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $name   = $row['Name'];
        $age    = $row['Age'];
        $email  = $row['Email'];
        $gender = $row['Gender'];
    }
    mysqli_stmt_close($stmt);
}

// Handle form submission
if (isset($_POST['submit'])) {
    $id     = $_POST['Id'];
    $name   = $_POST['Name'];
    $age    = $_POST['Age'];
    $email  = $_POST['Email'];
    $gender = $_POST['Gender'];

    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, "UPDATE php SET Name=?, Age=?, Email=?, Gender=? WHERE Id=?");
    mysqli_stmt_bind_param($stmt, "sissi", $name, $age, $email, $gender, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: user-form.php");
        exit(); // Important: stop script execution after redirect
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User Form</title>
</head>
<body>
    <!-- User form -->
    <form action="" method="post">
        <!-- Hidden field to pass the ID -->
        <input type="hidden" name="Id" value="<?php echo htmlspecialchars($id); ?>" />
        
        <label for="Name">Name: </label>
        <input type="text" name="Name" id="Name" value="<?php echo htmlspecialchars($name); ?>" required /><br><br>

        <label for="Age">Age: </label>
        <input type="number" name="Age" id="Age" value="<?php echo htmlspecialchars($age); ?>" required /><br><br>

        <label for="Email">Email: </label>
        <input type="email" name="Email" id="Email" value="<?php echo htmlspecialchars($email); ?>" required /><br><br>

        <label for="Gender">Gender: </label>
        <input type="text" name="Gender" id="Gender" value="<?php echo htmlspecialchars($gender); ?>" required /><br><br>

        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>