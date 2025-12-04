<?php 
include 'header.php';
require('server.inc.php');
session_start();

global $conn;

$email = "";
$password = "";
$errors = [];

/* -------------------------------
   NORMAL LOGIN
---------------------------------*/
if (isset($_POST['signin']) && $_POST['signin'] == 'Sign In') {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // email validation
    if (empty($email)) {
        $errors[1] = "Error: Please enter your email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[1] = "Error: Please enter a valid email";
    }

    // password validation
    if (empty($password)) {
        $errors[2] = "Error: Please enter your password";
    }

    if (empty($errors)) {

        $password = md5($password);

        // check account status
        $activeQuery = "SELECT status FROM student_details WHERE sd_email='$email'";
        $activeResult = mysqli_query($conn, $activeQuery);
        $status = mysqli_fetch_assoc($activeResult);

        if ($status && $status['status'] == 'Active') {

            // check user login
            $query = "SELECT sd_student_id, sd_first_name FROM student_details 
                      WHERE sd_email='$email' AND sd_password='$password'";

            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {

                $user = mysqli_fetch_assoc($result);

                $_SESSION['username'] = $user['sd_first_name'];
                $_SESSION['user_id'] = $user['sd_student_id'];

                header("Location: student-listing.php");
                exit;

            } else {
                $errors[3] = "Invalid email or password";
            }

        } else {
            $errors[3] = "Please activate your account first";
        }
    }
}

/* -------------------------------
   GOOGLE LOGIN CONFIG
---------------------------------*/
require_once 'vendor/autoload.php';

$clientID = '237979231016-a702p77845qksat4mm5ujqu7c4s131ug.apps.googleusercontent.com';
$clientSecret = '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';
$redirectUri = 'http://localhost/day10/Student_Management_System_HTML/login.php';

$client = new Google_Client();
$client->setClientId($clientID);
$client->setClientSecret($clientSecret);
$client->setRedirectUri($redirectUri);
$client->addScope("email");
$client->addScope("profile");

/* -------------------------------
   GOOGLE LOGIN PROCESS
---------------------------------*/
if (isset($_GET['code'])) {

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (!isset($token['error'])) {

        $client->setAccessToken($token['access_token']);

        $google_oauth = new Google_Service_Oauth2($client);
        $google_user = $google_oauth->userinfo->get();

        $google_email = $google_user->email;
        $google_name = $google_user->name;

        // check if Google email exists
        $check = mysqli_query($conn, 
            "SELECT sd_student_id, sd_first_name 
             FROM student_details 
             WHERE sd_email='$google_email'"
        );

        if (mysqli_num_rows($check) == 1) {

            // user exists → login
            $user = mysqli_fetch_assoc($check);

            $_SESSION['username'] = $user['sd_first_name'];
            $_SESSION['user_id'] = $user['sd_student_id'];

            header("Location: student-listing.php");
            exit;

        } else {
            echo "<script>alert('No account found with this Google email. Please sign up manually.');</script>";
        }
    }
}

?>

<!-- ======================
     LOGIN FORM (ALWAYS VISIBLE)
     ====================== -->

<div class="container">
    <div class="ManagementSystem">
        <h1 class="form-title">Sign In</h1>
        <div class="signup-content">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-lg-offset-3 col-md-offset-3 col-sm-offset-3">

                    <form id="sample" method="post" action="">
                        
                        <div>
                            <font style="color:red" size="2px">
                                <?php if (isset($errors[3])) echo $errors[3]; ?>
                            </font>
                        </div>

                        <div class="form-group">
                            <label>Email Address <span class="color-danger">*</span></label>
                            <input type="text" id="email" name="email" class="form-control" />

                            <font style="color:red" size="2px">
                                <?php if (isset($errors[1])) echo $errors[1]; ?>
                            </font>
                        </div>

                        <div class="form-group">
                            <label>Password <span class="color-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" />

                            <font style="color:red" size="2px">
                                <?php if (isset($errors[2])) echo $errors[2]; ?>
                            </font>
                        </div>

                        <div class="form-group" style="display: inline-block; width: 100%;">
                            <div class="rememberme_block pull-left">
                                <label for="rememberme">
                                    <input type="checkbox" name="rememberme" id="rememberme" value="yes"> Remember me
                                </label>
                            </div>
                            <div class="forgot_block pull-right">
                                <a href="forget.php">Forgot Password?</a>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="submit" name="signin" value="Sign In" class="btn btn-green sign_in">
                        </div>

                        <!-- GOOGLE LOGIN BUTTON -->
                        <div class="google-login">
                            <a href="<?php echo $client->createAuthUrl(); ?>">
                                Login with Google
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
