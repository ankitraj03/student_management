<?php include 'header2.php'; ?>

<?php
require('server.inc.php');

if (!isset($_SESSION['username'])) {
	header("location: login.php");
	exit();
}


$query1 = "SELECT * FROM student_details as sd";
$result = mysqli_query($conn, $query1);

$alldata = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query2 = "SELECT * FROM student_acedemic_details WHERE sad_course_name='X'";
$result2 = mysqli_query($conn, $query2);

$acedemic_details_x = mysqli_fetch_all($result2, MYSQLI_ASSOC);

$query3 = "SELECT * FROM student_acedemic_details WHERE sad_course_name='XII'";
$result3 = mysqli_query($conn, $query3);

$acedemic_details_xii = mysqli_fetch_all($result3, MYSQLI_ASSOC);


if (isset($_GET['page'])) {
	$curr_page = $_GET['page'];
} else {
	$curr_page = 1;
}

$row_per_page = 10;
$limit = ($curr_page - 1) * $row_per_page;


$get_query = "SELECT sd.sd_student_id, sd.sd_first_name,sd.sd_dob,sd.sd_email, sd.sd_phone, sd.sd_address, sd.sd_city, sd.sd_zip_code, sd.sd_gender,sd_state, sd.sd_country, sd.sd_applied_course,sd.sd_image FROM student_details as sd LIMIT $limit,$row_per_page";

$searched = false;

$number_of_rows = mysqli_num_rows($result);

$count = 0;

$get_result = mysqli_query($conn, $get_query);
$find_string = "";


if (isset($_GET['submit'])) {
	$find_string = $_GET['find'];
	$searched = true;
}

//csv upload
if (isset($_POST['upload'])) {
	if (isset($_FILES['file'])) {
		$csv_file = $_FILES['file'];
		$csv_temp = $csv_file['tmp_name'];
		$csv_name = $csv_file['name'];
		$upload_csv = fopen($csv_temp, "r");
		$errors = [];
		$index = 0;
		$count = 0;
		if ($upload_csv) {
			while (($row = fgetcsv($upload_csv)) !== false) {
				echo $row[0] . ",";
				echo "<br/>";

				$query1 = "SELECT * FROM student_details as sd";
				$result = mysqli_query($conn, $query1);

				$alldata = mysqli_fetch_all($result, MYSQLI_ASSOC);

				$query2 = "SELECT * FROM student_acedemic_details WHERE sad_course_name='X'";
				$result2 = mysqli_query($conn, $query2);

				$acedemic_details_x = mysqli_fetch_all($result2, MYSQLI_ASSOC);

				$query3 = "SELECT * FROM student_acedemic_details WHERE sad_course_name='XII'";
				$result3 = mysqli_query($conn, $query3);

				$acedemic_details_xii = mysqli_fetch_all($result3, MYSQLI_ASSOC);

				if ($index == 0) {
					$index++;
				} else {
					$first_name = ($row[1]) ? $row[1] : '';
					if (empty($first_name))
						$errors[] = "Row $index: First name cant be blank";
					else if (!ctype_alpha($first_name))
						$errors[] = "Row $index: First name is invalid";

					$last_name = ($row[2]) ? $row[2] : '';
					if (empty($last_name))
						$errors[] = "Row $index: Last name cant be blank";
					else if (!ctype_alpha($last_name))
						$errors[] = "Row $index: Last name is invalid";

					$dob = ($row[3]) ? $row[3] : '';
					if (empty($dob)) {
						$errors[] = "Row $index: Date of Birth cant be blank";
					} else {
						$dob = date('Y-m-d', strtotime($dob));
					}
					$email = ($row[4]) ? $row[4] : '';

					if (empty($email))
						$errors[] = "Row $index: Email cant be blank";
					else {
						if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
							$errors[] = "Row $index: Enter Valid Email";
						} else {
							foreach ($alldata as $al) {
								if ($al['sd_email'] == $email && $al['sd_student_id'] != $row[0]) {
									$errors[] = "Row $index: Duplicate email found";
									break;
								}
							}
						}
					}
					$phone = ($row[5]) ? $row[5] : '';
					if (empty($phone)) {
						$errors[] = "Row $index: Phone number is blank";
					} else if (!ctype_digit($phone)) {
						$errors[] = "Row $index:Please enter valid contact number";
					} else if (strlen($phone) != 10) {
						$errors[] = "Row $index: Please enter a valid contact number";
					}
					$password = ($row[6]) ? $row[6] : '';

					$gender = ($row[7]) ? $row[7] : '';
					if (empty($gender))
						$errors[] = "Row $index: Please enter a gender type";

					$address = ($row[8]) ? $row[8] : '';
					// echo $address;
					if (empty($address))
						$errors[] = "Row $index: Please enter a address";

					$city = ($row[9]) ? $row[9] : '';
					if (empty($city))
						$errors[] = "Row $index: Please enter a city";

					$state = ($row[10]) ? $row[10] : '';
					if (empty($state))
						$errors[] = "Row $index: Please enter a state ";

					$country = ($row[11]) ? $row[11] : '';
					if (empty($country))
						$errors[] = "Row $index: Please enter a country";

					$pincode = ($row[12]) ? $row[12] : '';
					if (empty($pincode))
						$errors[] = "Row $index: Please enter a pincode";

					$hobbies = ($row[13]) ? $row[13] : '';
					if (empty($hobbies))
						$errors[] = "Row $index: Please enter a hobby";

					$course = ($row[14]) ? $row[14] : '';
					if (empty($course))
						$errors[] = "Row $index: Please enter a course";
					$x_board = ($row[15]) ? $row[15] : '';
					if (empty($x_board))
						$errors[] = "Row $index: X board cant be empty";
					$x_perc = ($row[16]) ? $row[16] : '';
					if (empty($x_perc))
						$errors[] = "Row $index: X percent cant be empty";
					$x_yop = ($row[17]) ? $row[17] : '';
					if (empty($x_yop))
						$errors[] = "Row $index: X year of passing cant be empty";
					$xii_board = ($row[18]) ? $row[18] : '';
					if (empty($xii_board))
						$errors[] = "Row $index: XII board cant be empty";
					$xii_perc = ($row[19]) ? $row[19] : '';
					if (empty($xii_perc))
						$errors[] = "Row $index: XII percent cant be empty";
					$xii_yop = ($row[20]) ? $row[20] : '';
					// echo $xii_yop;
					if (empty($xii_yop))
						$errors[] = "Row $index: XII year of passing cant be empty";
					$found = false;
					foreach ($acedemic_details_x as $x) {
						if ($x['sad_student_id'] == $row[0]) {
							$student_id = $row[0];
							echo $student_id;
							$found = true;
							break;
						}
					}

					// echo $first_name;
					if ($found == true) {
						$x_query = "UPDATE student_acedemic_details SET
						 sad_board='$x_board',
						 sad_percentage='$x_perc',
						 sad_year_of_passing='$x_yop' WHERE sad_student_id=$student_id AND sad_course_name='X'
						";
					} else {
						$x_query = "INSERT INTO student_acedemic_details(sad_student_id,sad_course_name, sad_board, sad_percentage, sad_year_of_passing) VALUES($student_id,'X', '$x_board','$x_perc','$x_yop')
						";
					}
					$found = false;


					foreach ($acedemic_details_xii as $xii) {
						if ($xii['sad_student_id'] == $row[0]) {
							$student_id = $row[0];
							$found = true;
							break;
						}
					}

					if ($found == true) {
						$xii_query = "UPDATE student_acedemic_details SET
						 sad_board='$xii_board',
						 sad_percentage='$xii_perc',
						 sad_year_of_passing='$xii_yop' WHERE sad_student_id=$student_id AND sad_course_name='XII'
						";
					} else {
						$xii_query = "INSERT INTO student_acedemic_details(sad_student_id,sad_course_name, sad_board, sad_percentage, sad_year_of_passing) VALUES($student_id,'XII', '$xii_board','$xii_perc','$xii_yop')
						";
					}
					$found = false;


					foreach ($alldata as $data) {
						if ($data['sd_student_id'] == $row[0]) {
							$student_id = $row[0];
							$found = true;
							break;
						}
					}
					// print_r($alldata);
					if ($found == true) {
						// echo $student_id;
						$stud_query = "UPDATE student_details SET
						 sd_first_name='$first_name',
						 sd_last_name='$last_name',
						 sd_dob='$dob',
						 sd_email='$email',
						 sd_phone=$phone,
						 sd_gender='$gender',
						 sd_address='$address',
						 sd_city='$city',
						 sd_zip_code=$pincode,
						 sd_state='$state',
						 sd_country='$country',
						 sd_hobbies='$hobbies',
						 sd_applied_course='$course'
						 WHERE sd_student_id=$student_id
						";
					} else {
						$password = md5($password);
						$stud_query = "INSERT INTO student_details (sd_first_name, sd_last_name, sd_dob, sd_email, sd_phone,sd_password, sd_gender,sd_address, sd_city, sd_zip_code, sd_state, sd_country,sd_hobbies, sd_applied_course ) VALUES ('$first_name','$last_name', '$dob', '$email', $phone,'$password', '$gender', '$address','$city', $pincode, '$state','$country', '$hobbies', '$course') ";
					}

					if (count($errors) == 0) {

						$result3 = mysqli_query($conn, $stud_query);
						$result1 = mysqli_query($conn, $x_query);
						$result2 = mysqli_query($conn, $xii_query);


						if ($result1 && $result2 && $result3) {
							echo "Updated $row[0] <br/>";
						}
					}
				}
			}
		}
		// print_r($errors);
		// $data = fgetcsv($upload_csv);
		// print_r($data);
	} else {
		echo "Please upload a file";
	}
}





$query2 = "SELECT sad_student_id,sad_course_name FROM student_acedemic_details";
$result2 = mysqli_query($conn, $query2);


$student2 = mysqli_fetch_all($get_result, MYSQLI_ASSOC);


if ($searched == true) {
	$get_query = "SELECT sd.sd_student_id, sd.sd_first_name,sd.sd_dob,sd.sd_email, sd.sd_phone, sd.sd_address, sd.sd_city, sd.sd_zip_code, sd.sd_gender,sd_state, sd.sd_country, sd.sd_applied_course, sd.sd_image FROM student_details as sd WHERE sd.sd_first_name='$find_string' or sd.sd_email='$find_string' LIMIT $limit,$row_per_page";
	$searched = true;

	$get_count = "SELECT sd_student_id FROM student_details as sd WHERE sd_first_name='$find_string' or sd_email='$find_string' ";



	$getcount = mysqli_query($conn, $get_count);
	$count = mysqli_num_rows($getcount);
	$get_result = mysqli_query($conn, $get_query);
	$student2 = mysqli_fetch_all($get_result, MYSQLI_ASSOC);
	$number_of_rows = $count;
}


$num_per_page = ceil($number_of_rows / $row_per_page);
$student_details = mysqli_fetch_all($result2, MYSQLI_ASSOC);





// print_r($docs);


?>



<div class="container">
	<div class="ManagementSystem">
		<h1 class="form-title">Student Detail</h1>
		<div class="option-buttons">
			<div class="row">
				<div class="col-lg-8 col-md-8 col-sm-8">
					<form action="" method="POST" enctype="multipart/form-data">
						<span class="btn btn-green btn-file">
							Import CSV <input type="file" id="file" name="file">
						</span>
						<button class="btn btn-green" name="upload" type="submit" style="background-color: green;">Upload</button>
					</form>
					<a href="export.php" class="btn btn-orange"><i class="fa fa-plus-circle"></i> Export CSV </a>
				</div>

				<div class="col-lg-4 col-md-4 col-sm-4">
					<form action="" method="GET">
						<div class="input-group">
							<input type="text" name="find" class="form-control" placeholder="Search for...">
							<span class="input-group-btn">
								<button class="btn btn-search btn-green" name="submit" value="submit" type="submit"><i class="fa fa-search fa-fw"></i> Search</button>
							</span>
						</div>
					</form>
				</div>
			</div>


		</div>
		<div class="table-responsive">
			<table class="user-detail">
				<thead>
					<tr>
						<th><input type="checkbox" name="all-selected" value="" /></th>
						<th>Student Id</th>
						<th>Student</th>
						<th>Course</th>
						<th>Email id</th>
						<th>Qualification</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ($student2 as $stud) {
						$course = 'X';
						// echo $stud['sd_image'];
						foreach ($student_details as $sd) {
							if ($sd['sad_student_id'] == $stud['sd_student_id'] && $sd['sad_course_name'] == 'XII')
								$course = 'XII';
						}
					?>
						<tr>
							<td><input type="checkbox" name="selected1" value="" /></td>
							<td><?php echo $stud['sd_student_id'] ?></td>
							<td>
								<div class="image">
									<img src="images/<?php if (!empty($stud['sd_image'])) echo $stud['sd_image'];
														else echo 'user.png' ?>" class="img-responsive" />
								</div>
								<h4 class="user-name"><?php echo $stud['sd_first_name'] ?></h4>
								<h5 class="user-gender"><?php echo $stud['sd_gender'] ?></h5>
								<h5 class="user-dob"><?php echo $stud['sd_dob'] ?></h5>
								<div class="user-address">
									<p><?php echo $stud['sd_address'] ?>,<?php echo $stud['sd_city'] ?></p>
								</div>
							</td>
							<td><?php echo $stud['sd_applied_course'] ?></td>
							<td><?php echo $stud['sd_email'] ?></td>
							<td><?php echo $course ?> Passout</td>
							<td><a href="download.php?id=<?php echo $stud['sd_student_id']; ?>" class="btn btn-green"><i class="fa fa-download"></i> Document</a>
								<div class="user-actions">
									<a href="student-detail.php?id=<?php echo $stud['sd_student_id']; ?>" class="btn btn-orange" title="View"><i class="fa fa-eye"></i> </a>
									<a href="delete.php?id=<?php echo $stud['sd_student_id']; ?>" class="btn btn-orange"
										title="Delete"><i class="fa fa-trash"></i> </a>
									<a href="index.php?id=<?php echo $stud['sd_student_id']; ?>" class="btn btn-orange" title="Edit">
										<i class="fa fa-pencil"></i> </a>
								</div>
							</td>
						</tr>
					<?php
					}
					?>
				</tbody>
			</table>
		</div>
		<div class="pager-navigation">
			<ul class="pagination">
				<?php
				for ($page = 1; $page <= $num_per_page; $page++) {
				?>
					<li class="<?php if ($curr_page == $page) echo 'active'; ?>">
						<a href="student-listing.php?page=<?php echo $page; ?>"><?php echo $page; ?></a>
					</li>

				<?php
				}
				?>

			</ul>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>