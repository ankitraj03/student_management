<?php
require('server.inc.php');
if (isset($_POST['submit'])) {
    $email = $_POST['email'];

    $query = "SELECT sd_student_id FROM student_details WHERE sd_email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        header("location:mail.php?email=$email");
    } else {
        echo "Email not found";
    }
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/component.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker3.css">
    <title>Document</title>

    <style>
        * {
            margin: 0px;
            padding: 0px;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            height: 50%;
            width: 50%;
        }

        .addemail {
            display: flex;
            flex-direction: column;
        }

        .addemail input {
            width: 50%;
        }

        .addemail button {
            width: 50px;
            background-color: green;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <form action="" method="POST">
            <div class="addemail">
                <label for="email">Enter Your email address</label>
                <input type="text" name="email" id="email">
                <button name="submit" type="submit" value="submit">Submit</button>
            </div>
        </form>
    </div>
</body>

</html>