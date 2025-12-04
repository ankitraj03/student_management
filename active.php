<?php
require('server.inc.php');
$email=$_GET['email'];

$query="UPDATE student_details SET status='Active' WHERE sd_email=$email";
$result=mysqli_query($conn, $query);

if(mysqli_num_rows($result)){
    echo "Status Updated";
}else{
    echo "There is something wrong";
}

?>