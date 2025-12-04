	<?php

	require('server.inc.php');


	function date_format_check($date, $month, $year)
	{
		if ($year < 1950 || $year > 2016) {
			return false;
		}

		if ($month > 12) {
			return false;
		}

		if ($year % 4 != 0) {
			if ($month == 2) {
				if ($date >= 29 || $date <= 0) {
					return FALSE;
				} else {
					return TRUE;
				}
			}

			if ($month != 2) {
				switch ($month) {
					case 1:  // January
					case 3: // March
					case 5: // May
					case 7: // July
					case 8: // august
					case 10: //October
					case 12: // December 
						if ($date <= 0 || $date > 31) {
							return false;
						} else {
							return true;
						}
						break;
					case 4: // April
					case 6: // June
					case 9: // September
					case 11: // November
						if ($date <= 0 || $date > 30) {
							return false;
						} else {
							return true;
						}
						break;
					default:
						echo "month is" . $month;
				}
			}
		}

		if ($year % 4 == 0 || $year % 400 == 0) {
			if ($month == 02) {
				if ($date > 29 || $date <= 00) {

					return FALSE;
				} else {

					return TRUE;
				}
			}

			if ($month != 2) {
				switch ($month) {
					case 1:  // January
					case 3: // March
					case 5: // May
					case 7: // July
					case 8: // august
					case 10: //October
					case 12: // December 
						if ($date <= 00 || $date > 31) {
							return false;
						} else {
							return true;
						}
						break;
					case 4: // April
					case 6: // June
					case 9: // September
					case 11: // November
						if ($date <= 00 || $date > 30) {
							return false;
						} else {
							return true;
						}
						break;
					default:
				}
			}
		}
	}



	function format($date, $month, $time)
	{
		return $ymd = DateTime::createFromFormat('m/d/Y', $month . '/' . $date . '/' . $time)->format('y/m/d');
	}


	function reformat($db_date)
	{
		$parts = explode("-", $db_date);
		$year = $parts[0];
		$month = $parts[1];
		$day = $parts[2];

		return ($day . "/" . $month . "/" . $year);
	}

	function check($email)
	{
		global $conn;
		$query1 = "SELECT sd_student_id FROM student_details WHERE sd_email='$email'";

		$result = mysqli_query($conn, $query1);

		$affected = mysqli_num_rows($result); //returns number of rows which are affected by the query.

		if ($affected != 0)
			return false;
		else
			return true;
	}

	// Fetch countries

	$query2 = 'SELECT name FROM country';

	$query_res = mysqli_query($conn, $query2);
	$result = ($query_res);

	if (isset($_GET['id'])) {   //if redirected from student listing page
		$update_id = $_GET['id'];

		$getquery1 = "SELECT * FROM student_details WHERE sd_student_id=$update_id";
		$result1 = mysqli_query($conn, $getquery1);

		$getquery2 = "SELECT * FROM student_acedemic_details WHERE sad_student_id=$update_id AND sad_course_name='X'";
		$getquery3 = "SELECT * FROM student_acedemic_details WHERE sad_student_id=$update_id AND sad_course_name='XII'";

		$result2 = mysqli_query($conn, $getquery2);   //query to get data of Xth board
		$result3 = mysqli_query($conn, $getquery3);	  // query to get data of XIIth board

		$getquery = "SELECT file FROM document WHERE id=$update_id";

		$doc_result = mysqli_query($conn, $getquery);

		$doc_var = mysqli_fetch_assoc($doc_result);





		if (mysqli_num_rows($result1) == 1) {
			$student = mysqli_fetch_assoc($result1);
			$student_details = mysqli_fetch_assoc($result2);
			$student_xii_details = mysqli_fetch_assoc($result3);

			$first_name = (isset($student['sd_first_name'])) ? $student['sd_first_name'] : '';
			$last_name  = (isset($student['sd_last_name'])) ? $student['sd_last_name'] : '';
			$email      = (isset($student['sd_email'])) ? $student['sd_email'] : '';
			$email_val = $email;
			$password   = "";   //hashed password, cant be fetched
			$confirm_password = "";
			$contact_no = (isset($student['sd_phone'])) ? $student['sd_phone'] : '';
			$gender     = (isset($student['sd_gender'])) ? $student['sd_gender'] : '';
			$address_line1 = (isset($student['sd_address'])) ? $student['sd_address'] : '';
			$city       = (isset($student['sd_city'])) ? $student['sd_city'] : '';
			$pincode    = (isset($student['sd_zip_code'])) ? $student['sd_zip_code'] : '';
			$state      = (isset($student['sd_state'])) ? $student['sd_state'] : '';

			$country    = (isset($student['sd_country'])) ? $student['sd_country'] : '';
			$date1      = (isset($student['sd_dob'])) ? reformat($student['sd_dob']) : '';
			$dateecho = $date1;
			// print_r($student['sd_hobbies']);



			$hobbies = (isset($student['sd_hobbies']) ?
				explode(",", $student['sd_hobbies']) : []);
			// print_r($hobbies);
			$other_hobby = "";
			$hobby_array = ['Drawing', 'Singing', 'Dancing', 'Sketching'];
			foreach ($hobbies as $hobby) {
				if (!in_array($hobby, $hobby_array)) {
					$other_hobby = $hobby;
				}
			}
			$x_board = (isset($student_details['sad_board'])) ? $student_details['sad_board'] : '';
			$x_perc = (isset($student_details['sad_percentage'])) ? $student_details['sad_percentage'] : '';
			$x_yop = (isset($student_details['sad_year_of_passing'])) ? $student_details['sad_year_of_passing'] : '';
			$xii_board = (isset($student_xii_details['sad_board'])) ? $student_xii_details['sad_board'] : '';
			$xii_perc = (isset($student_xii_details['sad_percentage'])) ? $student_xii_details['sad_percentage'] : '';
			$xii_yop = (isset($student_xii_details['sad_year_of_passing'])) ? $student_xii_details['sad_year_of_passing'] : '';
			$course = (isset($student['sd_applied_course'])) ? $student['sd_applied_course'] : '';
			// $other_hobby = "";
			$file_name = (isset($student['sd_image'])) ? $student['sd_image'] : '';
			$doc_name = (isset($doc_var['file'])) ? $doc_var['file'] : '';
			$passwordecho = "";
			$cp_echo = "";
		} else {
			echo "Student not found!";
			exit;
		}
	} else {   // register mode
		$first_name = "";
		$last_name  = "";
		$email      = "";
		$password   = "";
		$confirm_password = "";
		$contact_no = "";
		$gender     = "";
		$address_line1 = "";
		$city       = "";
		$pincode    = "";
		$state      = "";
		$country    = "";
		$dateecho = "";
		$date1       = "";
		$hobbies = [];
		$x_board = "";
		$x_perc = "";
		$x_yop = "";
		$xii_board = "";
		$xii_perc = "";
		$xii_yop = "";
		$course = "";
		$other_hobby = "";
		$passwordecho = "";
		$cp_echo = "";
		$file_name = "";
		$doc_name = "";
	}



	//reset the form
	if (isset($_POST['reset'])) {

		$first_name = "";
		$last_name  = "";
		$email      = "";
		$password   = "";
		$confirm_password = "";
		$contact_no = "";
		$gender     = "";
		$address_line1 = "";
		$city       = "";
		$pincode    = "";
		$state      = "";
		$country    = "";
		$date1       = "";
		$dateecho = "";
		$hobbies = [];
		$x_board = "";
		$x_perc = "";
		$x_yop = "";
		$xii_board = "";
		$xii_perc = "";
		$xii_yop = "";
		$course = "";
		$other_hobby = "";
		$passwordecho = "";
		$cp_echo = "";
		$file_name = "";
		$doc_name = "";
	}




	if (isset($_POST['submit']) && $_POST['submit'] == 'Submit') {
		global $update_id;
		global $email_val;

		$errors = [];
		$used = false;

		$first_name = $_POST['first_name'];
		$last_name  = $_POST['last_name'];
		if ($update_id) {
			if ($_POST['email'] != $email_val) {
				if (check($_POST['email'])) {
					$email = $_POST['email'];
				} else {
					$email = '';
					$used = true;
				}
			} else {
				$email = $_POST['email'];
			}
		} else {
			if (check($_POST['email'])) {
				$email = $_POST['email'];
			} else {
				$email = '';
				$used = true;
			}
		}

		if ($update_id) {
			if ($_POST['password'] == '') {
				$password = '';
			} else {
				$password = $_POST['password'];
			}
		} else {
			$password   = $_POST['password'];
		}
		$passwordecho = $password;
		$confirm_password = $_POST['confirm_password'];
		$cp_echo = $confirm_password;
		$contact_no = $_POST['contact_no'];
		$gender            = isset($_POST['gender']) ? $_POST['gender'] : '';
		$course           = isset($_POST['course']) ? $_POST['course'] : '';
		$country = isset($_POST['country']) ? $_POST['country'] : '';
		$address_line1 = $_POST['address_line1'];
		$city       = $_POST['city'];
		$pincode    = $_POST['pincode'];
		$state      = $_POST['state'];
		$country    = $_POST['country'];
		$hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];
		$date1 = $_POST['date1'];
		$other_hobby = $_POST['other_hobby'];

		if (!empty($hobbies)) {
			$hobby_string = implode(', ', $hobbies);
			if (!empty($other_hobby)) {

				$hobby_string = $hobby_string . "," . $other_hobby;
			}
		}



		$x_board = $_POST['x_board'];
		$x_perc = $_POST['x_perc'];
		$x_yop = $_POST['x_yop'];
		$xii_board = $_POST['xii_board'];
		$xii_perc = $_POST['xii_perc'];
		$xii_yop = $_POST['xii_yop'];
		$email = mysqli_real_escape_string($conn, $email);
		$password = mysqli_real_escape_string($conn, $password);
		$image_array = ['jpg', 'gif', 'png'];
		$document_array = ['docx', 'pdf'];
		$file_name = "";
		$doc_name = "";


		//image upload
		if (!isset($_FILES['image'])) {

			if (!$update_id)
				$errors[26] = "Please upload an image";
		} else {
			$files = $_FILES['image'];
			if ($files['name'] != "") {
				$file_name = $files['name'];
				$file_size = $files['size'];
				if ($file_name) {
					$types = explode('.', $file_name);
					$file_type = $types[1];
				} else {
					$file_type = "";
				}

				$file_temp = $files['tmp_name'];
				$folder = 'images/' . $file_name;
				if ($file_size > 104576) {
					if (!$update_id)
						$errors[26] = "Please upload image of max 2 mb size";
				} else if (!in_array($file_type, $image_array)) {
					if (!$update_id)
						$errors[26] = "Please upload a valid image";
				} else {
					if (move_uploaded_file($file_temp, $folder)) {
						echo "file uploaded successfully";
					}
				}
			}
		}

		//files upload
		if (!isset($_FILES['file'])) {
			if (!$update_id)
				$errors[27] = "Please upload documents";
			$doc_file = $_FILES['file'];
			$doc_name = $doc_file['name'];
			$doc_size = $doc_file['size'];
		} else {
			$doc_file = $_FILES['file'];
			if ($doc_file['name']!="") {
				$doc_name = $doc_file['name'];
				$doc_size = $doc_file['size'];
				if ($doc_name) {
					$types = explode('.', $doc_name);
					$doc_type = $types[1];
				} else {
					$doc_type = "";
				}

				$doc_temp = $doc_file['tmp_name'];
				$folder = 'docs/' . $doc_name;
				if (!in_array($doc_type, $document_array)) {
					if (!$update_id)
						$errors[27] = "Please upload a valid document";
				} else {
					if (move_uploaded_file($doc_temp, $folder)) {
						echo "file uploaded successfully";
					}
				}
			}
		}

		if ($update_id) {
			$file_name = $student['sd_image'];
			$doc_name = (isset($doc_var['file'])) ? $doc_var['file'] : '';
		}




		if (empty($first_name)) {
			$errors[0] = "Error: Please enter your first name:";
		} else if (!ctype_alpha($first_name)) {
			$errors[0] = "Please enter valid alphabets";
		}
		if (empty($last_name)) {
			$errors[1] = "Error: Please enter your last name:";
		} else if (!ctype_alpha($last_name)) {
			$errors[1] = "Please enter valid alphabets";
		}

		if (empty($email)) {
			$errors[2] = "Error: Please enter your email";
		} else {
			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$errors[2] = "Error: Please Enter a valid email";
			} else {
				if ($used == false) {
				} else {
					$errors[2] = "Error: Email is already in use";
				}
			}
		}


		if (empty($password)) {
			if (!$update_id)
				$errors[3] = "Error: Please enter your password:";
		}

		if (empty($confirm_password)) {
			if (!$update_id)
				$errors[4] = "Error: Please confirm your password";
		}

		if ($password != $confirm_password) {
			$errors[5] = "Password do not match";
		} else {
			if ($password != '')
				$password = md5($password);
			$confirm_password = $password;
		}

		if (empty($contact_no)) {
			$errors[6] = "Please enter your contact number";
		} else if (!ctype_digit($contact_no)) {
			$errors[6] = "Please enter valid contact number";
		} else if (strlen($contact_no) != 10) {
			$errors[6] = "Please enter a 10 digit number";
		}

		if (empty($gender)) {
			$errors[7] = "Please select your gender";
		}
		if (empty($address_line1)) {
			$errors[8] = "Please enter your address";
		}

		if (empty($city)) {
			$errors[9] = "Please enter your city";
		}
		if (empty($pincode)) {
			$errors[10] = "Please enter your pincode";
		} else if (!ctype_digit($pincode)) {
			$errors[10] = "Please enter your valid pincode";
		} else if (strlen($pincode) != 6) {
			$errors[10] = "Please enter your valid pincode";
		}

		if (empty($state)) {
			$errors[11] = "Please enter your state";
		}

		if (empty($country)) {
			$errors[12] = "Please select your country";
		}

		if (empty($date1)) {
			$errors[13] = "Please Enter Date-of-birth";
		} else {
			$dateecho = $date1;
			$date_parts = explode("/", $date1);
			if (count($date_parts) != 3) {
				$errors[13] = "Please Enter Valid Date-of-birth";
			} else {
				$year = (int)$date_parts[2];
				$month = (int)$date_parts[1];
				$day = (int)$date_parts[0];


				if (date_format_check($day, $month, $year)) {
					$date1 = format($day, $month, $year);
				} else {
					$errors[13] = "Please Enter Date-of-birth in given format";
				}
			}
		}

		if (empty($x_board)) {
			$errors[17] = "Error: Please enter 10th Board Name:";
		}

		if (empty($x_perc)) {
			$errors[18] = "Error: Please enter 10th Board percentage:";
		} else {
			if ($x_perc < 0 || $x_perc > 100) {
				$errors[18] = "Error: Please enter valid data:";
			}
		}
		if (empty($x_yop)) {
			$errors[19] = "Error: Please enter 10th Board year of passing:";
		} else {
			if ($x_yop < 1900 || $x_yop > 2025) {
				$errors[19] = "Error: Please enter valid data:";
			}
		}

		if (empty($xii_board)) {
			$errors[20] = "Error: Please enter 12th Board name:";
		}

		if (empty($xii_perc)) {
			$errors[21] = "Error: Please enter 12th Board percentage:";
		} else {
			if ($xii_perc < 0 || $xii_perc > 100) {
				$errors[21] = "Error: Please enter valid data:";
			}
		}

		if (empty($xii_yop)) {
			$errors[22] = "Error: Please enter 12th Board year of passing:";
		} else {
			if ($x_yop < 1900 || $xii_yop > 2025) {
				$errors[22] = "Error: Please enter valid data:";
			}
		}

		if (empty($course)) {
			$errors[23] = "Error: Please select a course:";
		}

		if (empty($hobby_string)) {
			$errors[25] = "Error: Please select at least one hobby";
		}







		$errors = array_filter($errors);

		if (count($errors) == 0) {
			if (empty($update_id)) {
				$id = 0;
				$save_query = "
				INSERT INTO student_details (sd_first_name, sd_last_name, sd_dob, sd_email, sd_password, sd_phone, sd_gender,sd_address, sd_city, sd_zip_code, sd_state, sd_country,sd_hobbies, sd_applied_course, sd_image ) VALUES ('$first_name', '$last_name', '$date1', '$email', '$password', $contact_no, '$gender', '$address_line1','$city', $pincode, '$state', '$country','$hobby_string', '$course', '$file_name')";

				$save_result = mysqli_query($conn, $save_query);
				// echo $save_result;
				if ($save_result) {
					$id = mysqli_insert_id($conn);
					$query3 = "INSERT INTO student_acedemic_details (sad_student_id, sad_course_name, sad_board, sad_percentage, sad_year_of_passing) VALUES($id,'X','$x_board', $x_perc, $x_yop)";
					$query4 = "INSERT INTO student_acedemic_details (sad_student_id, sad_course_name, sad_board, sad_percentage, sad_year_of_passing) VALUES($id,'XII', '$xii_board', $xii_perc, $xii_yop)";

					$doc_query = "INSERT INTO document (id,file) VALUES($id,'$doc_name') ";

					$result1 = mysqli_query($conn, $query3);
					$result2 = mysqli_query($conn, $query4);
					$doc_result = mysqli_query($conn, $doc_query);

					echo "Data Successfully Saved";
					header("location:activeMail.php?email=$email");
					// reset the form
					$first_name = "";
					$last_name  = "";
					$email      = "";
					$password   = "";
					$confirm_password = "";
					$contact_no = "";
					$gender     = "";
					$address_line1 = "";
					$city       = "";
					$pincode    = "";
					$state      = "";
					$country    = "";
					$date1       = "";
					$hobbies = [];
					$x_board = "";
					$x_perc = "";
					$x_yop = "";
					$xii_board = "";
					$xii_perc = "";
					$xii_yop = "";
					$course = "";
					$other_hobby = "";
					$dateecho = "";
					$passwordecho = "";
					$cp_echo = "";
					$file_name = "";
					$doc_name = "";
				} else {
					echo "There is some error in saving";
				}
			} else {
				$updatequery = "UPDATE student_details SET 
		sd_first_name = '$first_name',sd_last_name = '$last_name',sd_dob = '$date1',sd_email = '$email',sd_password = '$password',sd_phone = '$contact_no',sd_gender = '$gender',  sd_address = '$address_line1',sd_city = '$city',sd_zip_code = '$pincode',sd_state = '$state',sd_country = '$country',sd_hobbies = '$hobby_string',sd_applied_course = '$course', sd_image='$file_name'
						WHERE sd_student_id = $update_id";

				$updateResult = mysqli_query($conn, $updatequery);


				$updatedetails = "UPDATE student_acedemic_details SET sad_percentage='$x_perc',sad_year_of_passing='$x_yop' WHERE sad_student_id=$update_id AND sad_course_name='X' ";

				$updatedetails2 = "UPDATE student_acedemic_details SET sad_percentage='$xii_perc',sad_year_of_passing='$xii_yop' WHERE sad_student_id=$update_id AND sad_course_name='XII' ";

				$updatedocs = "UPDATE document SET file='$doc_name'WHERE id=$update_id";

				$updatedetailsResult = mysqli_query($conn, $updatedetails);
				$updatedetailsResult2 = mysqli_query($conn, $updatedetails2);
				$updatedocs = mysqli_query($conn, $updatedocs);


				if ($updateResult && $updatedetailsResult && $updatedetailsResult2 && $updatedocs) {
					echo "Record updated successfully";
					$first_name = "";
					$last_name  = "";
					$email      = "";
					$password   = "";
					$confirm_password = "";
					$contact_no = "";
					$gender     = "";
					$address_line1 = "";
					$city       = "";
					$pincode    = "";
					$state      = "";
					$country    = "";
					$date1       = "";
					$hobbies = [];
					$x_board = "";
					$x_perc = "";
					$x_yop = "";
					$xii_board = "";
					$xii_perc = "";
					$xii_yop = "";
					$course = "";
					$other_hobby = "";
					$passwordecho = "";
					$cp_echo = "";
					$file_name = "";
					$doc_file = "";
					header("location:student-listing.php");
				} else {
					echo "Error updating data";
				}
			}
		} else {
			$errors[24] = "Please see below for errors";
			// $date1=reformat($date1);
		}
	}


	?>


	<?php include 'header.php'; ?>
	<div class="container">
		<div class="ManagementSystem">
			<h1 class="form-title">Student Management System</h1>
			<?php if (isset($errors) && count($errors) > 0) { ?>
				<div class='form_error'>
					<font style="color:red" size="2px"><?php if (isset($errors[24])) echo $errors[24]; ?></font>
				</div>
			<?php } ?>
			<form id="sample" method="post" action="" enctype="multipart/form-data">
				<div class="row">
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 pull-right">
						<div class="profile-pic">
							<div class="form-group">
								<label>Upload Image</label>
								<img id='img-upload' src="images/<?php if ($file_name != "") {
																		echo $file_name;
																	} else echo 'user.png' ?>" />
								<div class="input-group">
									<span class="input-group-btn">
										<span class="btn btn-default btn-file">
											Browse… <input type="file" id="file" name="image">
										</span>
									</span>
									<input type="text" class="form-control" value="<?php echo $file_name ?>" readonly>
								</div>
								<div>
									<font style="color:red" size="2px"><?php if (isset($errors[26])) echo $errors[26]; ?></font>
								</div>

								<div class="form-group">
									<label>Upload Documents</label>
									<div class="box">
										<input type="file" name="file" id="file-1" class="inputfile inputfile-1" data-multiple-caption="{count} files selected" />
										<label for="file-1"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17">
												<path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z" />
											</svg> <span>Choose a file&hellip;</span></label>
										<!-- <input type="file"> -->
									</div>
									<div class="file_name">
										<?php
										if ($doc_name) {
											echo $doc_name;
										}
										?>
									</div>
								</div>
								<div>
									<font style="color:red" size="2px"><?php if (isset($errors[27])) echo $errors[27]; ?></font>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>First Name <span class="color-danger">*</span></label>
									<input type="text" class="form-control" id="first_name" name="first_name" data-rule-firstname="true" value="<?php echo $first_name ?>" />
									<div>
										<font style="color:red" size="2px"><?php if (isset($errors[0])) echo $errors[0]; ?></font>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Last Name <span class="color-danger">*</span></label>
									<input type="text" class="form-control" id="last_name" name="last_name" data-rule-lastname="true" value="<?php echo $last_name ?>" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[1])) echo $errors[1]; ?></span>
									</div>

								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Date of Birth <span class="color-danger">*</span></label>
									<input placeholder="DD/MM/YYYY" type="text" class="form-control" id="date1" name="date1"
										value="<?php echo $dateecho; ?>" data-rule-requiredmmddyy="true" />
									<font style="color:red" size="2px"><?php if (isset($errors[13])) echo $errors[13]; ?></font>



								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Email <span class="color-danger">*</span></label>
									<input type="text" id="email" name="email" class="form-control" value="<?php echo $email ?>" data-rule-email="true" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[2])) echo $errors[2]; ?></span>
									</div>

								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Password <span class="color-danger">*</span></label>
									<input type="password" class="form-control" id="password" name="password" value="<?php echo $passwordecho ?>" data-rule-passwd="true" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[3])) echo $errors[3]; ?></span>
									</div>
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[5])) echo $errors[5]; ?></span>
									</div>

								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Confirm Password <span class="color-danger">*</span></label>
									<input type="password" name="confirm_password" class="form-control" value="<?php echo $cp_echo ?>" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[4])) echo $errors[4]; ?></span>
									</div>

								</div>
							</div>



						</div>
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Mobile Number <span class="color-danger">*</span></label>
									<input type="text" id="contact_no" name="contact_no" value="<?php echo $contact_no ?>" class="form-control" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[6])) echo $errors[6]; ?></span>
									</div>

								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Gender <span class="color-danger">*</span></label>
									<div class="gender_controls">
										<label class="radio-inline" for="gender-0">
											<input name="gender" id="gender-0" value="male" type="radio"
												<?php if ($gender == "male") echo "checked"; ?>>
											Male
										</label>

										<label class="radio-inline" for="gender-1">
											<input name="gender" id="gender-1" value="female" type="radio"
												<?php if ($gender == "female") echo "checked"; ?>>
											Female
										</label>

									</div>
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[7])) echo $errors[7]; ?></span>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="form-group">
									<label>Address <span class="color-danger">*</span></label>
									<textarea class="form-control" id="address_line1" name="address_line1"><?php echo $address_line1 ?></textarea>
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[8])) echo $errors[8]; ?></span>
									</div>

								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>City <span class="color-danger">*</span></label>
									<input type="text" name="city" id="city" class="form-control" value="<?php echo $city ?>" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[9])) echo $errors[9]; ?></span>
									</div>

								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Zip Code<span class="color-danger">*</span></label>
									<input type="text" name="pincode" id="pincode" class="form-control" value="<?php echo $pincode ?>" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[10])) echo $errors[10]; ?></span>
									</div>

								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>State <span class="color-danger">*</span></label>
									<input type="text" name="state" id="state" class="form-control" value="<?php echo $state ?>" />
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[11])) echo $errors[11]; ?></span>
									</div>

								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6">
								<div class="form-group">
									<label>Country <span class="color-danger">*</span></label>
									<select name="country" class="form-control">
										<option value="">(please select a country)</option>
										<?php
										foreach ($result as $res) {
										?>
											<option value="<?php echo $res['name'] ?>" <?php if ($country ==  $res['name']) echo "selected"; ?>><?php echo $res['name'] ?></option>
										<?php
										}
										?>

									</select>
									<div>
										<span style="color:red" size="2px"><?php if (isset($errors[12])) echo $errors[12]; ?></span>
									</div>

								</div>

							</div>

						</div>

						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="form-group">
									<label>Hobbies</label>
									<div class="controls">
										<label class="checkbox-inline">
											<input type="checkbox" name="hobbies[]" value="Drawing"
												<?php if (in_array("Drawing", $hobbies)) echo "checked"; ?>>
											Drawing
										</label>

										<label class="checkbox-inline">
											<input type="checkbox" name="hobbies[]" value="Singing"
												<?php if (in_array("Singing", $hobbies)) echo "checked"; ?>>
											Singing
										</label>

										<label class="checkbox-inline">
											<input type="checkbox" name="hobbies[]" value="Dancing"
												<?php if (in_array("Dancing", $hobbies)) echo "checked"; ?>>
											Dancing
										</label>

										<label class="checkbox-inline">
											<input type="checkbox" name="hobbies[]" value="Sketching"
												<?php if (in_array("Sketching", $hobbies)) echo "checked"; ?>>
											Sketching
										</label>

										<label class="checkbox-inline">
											<input type="checkbox" name="hobbies[]" value=""
												<?php if (isset($other_hobby) && $other_hobby != "") echo "checked"; ?>>
											Others
										</label>

										<input type="text" name="other_hobby" class="form-control"
											style="width:200px; display:inline-block;"
											value="<?php echo $other_hobby ?>">
									</div>
									<div>
										<font style="color:red" size="2px"><?php if (isset($errors[25])) echo $errors[25]; ?></font>
									</div>
								</div>
							</div>

						</div>
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="form-group">
									<label>Qualification</label>
									<div class="table-responsive">
										<table>
											<thead>
												<tr>
													<th>Sr. No.</th>
													<th>Examination</th>
													<th>Board</th>
													<th>Percentage</th>
													<th>Year of Passing</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td>1</td>
													<td>Class X</td>
													<td><input type="text" class="form-control" name="x_board" id="x_board" value="<?php echo $x_board ?>">
														<div>
															<font style="color:red" size="2px"><?php if (isset($errors[17])) echo $errors[17]; ?></font>
														</div>
													</td>
													<td><input type="text" class="form-control" name="x_perc" id="x_perc" value="<?php echo $x_perc ?>">
														<div>
															<font style="color:red" size="2px"><?php if (isset($errors[18])) echo $errors[18]; ?></font>
														</div>
													</td>

													<td><input type="text" class="form-control" name="x_yop" id="x_yop" value="<?php echo $x_yop ?>">
														<div>
															<font style="color:red" size="2px"><?php if (isset($errors[19])) echo $errors[19]; ?></font>
														</div>
													</td>

												</tr>
												<tr>
													<td>2</td>
													<td>Class XII</td>
													<td><input type="text" class="form-control" name="xii_board" id="xii_board" value="<?php echo $xii_board ?>">
														<div>
															<font style="color:red" size="2px"><?php if (isset($errors[20])) echo $errors[20]; ?></font>
														</div>
													</td>

													<td><input type="text" class="form-control" name="xii_perc" id="xii_perc" value="<?php echo $xii_perc ?>">
														<div>
															<font style="color:red" size="2px"><?php if (isset($errors[21])) echo $errors[21]; ?></font>
														</div>
													</td>

													<td><input type="text" class="form-control" name="xii_yop" id="xii_yop" value="<?php echo $xii_yop ?>">
														<div>
															<font style="color:red" size="2px"><?php if (isset($errors[22])) echo $errors[22]; ?></font>
														</div>
													</td>

												</tr>

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="form-group">
									<label>Courses Applied for</label>
									<div class="controls">

										<label class="radio-inline" for="course-0">
											<input name="course" id="course-0" value="BCA" type="radio"
												<?php if ($course == "BCA") echo "checked"; ?>>
											BCA
										</label>

										<label class="radio-inline" for="course-1">
											<input name="course" id="course-1" value="B.Tech" type="radio"
												<?php if ($course == "B.Tech") echo "checked"; ?>>
											B.Tech
										</label>

										<label class="radio-inline" for="course-2">
											<input name="course" id="course-2" value="B.A" type="radio"
												<?php if ($course == "B.A") echo "checked"; ?>>
											B.A
										</label>

										<label class="radio-inline" for="course-3">
											<input name="course" id="course-3" value="B.Sc" type="radio"
												<?php if ($course == "B.Sc") echo "checked"; ?>>
											BSc.
										</label>
										<div>
											<font style="color:red" size="2px"><?php if (isset($errors[23])) echo $errors[23]; ?></font>
										</div>

									</div>
								</div>
							</div>

						</div>
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="action-button">
									<button type="submit" name="submit" class="btn btn-green submit-form" value="Submit">Submit</button>
									<button type="submit" class="btn btn-orange" name="reset" value="1">Reset</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
	<?php include 'footer.php'; ?>