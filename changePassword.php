<?php
require('server.inc.php');
$email=$_GET['email'];

if(isset($_POST['submit'])){
    $password=$_POST['password'];
    $chnagePassword=$_POST['c_password'];
    echo $email;


    if($password!=$chnagePassword)
        echo "Passwords do not match";
    else{
        $password=md5($password);
        $query="UPDATE student_details SET sd_password = '$password' WHERE sd_email='$email'";
        $result=mysqli_query($conn, $query);

        if(mysqli_affected_rows($conn)>0){
            echo "Password successfully updated";
        }else{
            echo "There is somthing wrong";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="POST">
        <div class="container">
            <label for="password">Enter New Password</label>
            <input type="password" name="password" id="password">
            <label for="confirmPassword">Confirm Your password</label>
            <input type="password" name="c_password" id="c_password">
            <button name="submit" type="submit" value="submit">Submit</button>
        </div>
    </form>
</body>

</html>