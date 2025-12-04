<?php include 'header2.php'; ?>
<?php
require('server.inc.php');
if (isset($_GET['id'])) {
	$id = $_GET['id'];


	$getquery = "SELECT * FROM student_details WHERE sd_student_id=$id";
	$result = mysqli_query($conn, $getquery);
	$student_data = mysqli_fetch_assoc($result);
}
?>

<div class="container">
	<div class="ManagementSystem">
		<h1 class="form-title">Student Detail</h1>

		<div class="row">
			<div class="col-lg-2 col-md-3 col-sm-3 col-xs-12">
				<div class="profile-pic viewimage">
					<img src="images/<?php if ($student_data['sd_image']) {
											echo $student_data['sd_image'];
										} else echo 'user.png' ?>" />
				</div>
			</div>
			<div class="col-lg-10 col-md-9 col-sm-9 col-xs-12">
				<div class="user-detail-view">
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-12">
							<div class="user-data">
								<span class="grey">Student Id:</span>
								<span class="blue"><?php if ($student_data['sd_student_id']) echo $student_data['sd_student_id'];
													else echo '' ?></span>
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-12">
							<div class="user-data">
								<span class="grey">Name:</span>
								<span class="blue"><?php if ($student_data['sd_first_name']) echo $student_data['sd_first_name'];
													else echo '' ?></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="user-data full-width">
								<span class="grey">Address:</span>
								<span class="blue"><?php if ($student_data['sd_address']) echo $student_data['sd_address'];
													else echo '' ?></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-12">
							<div class="user-data">
								<span class="grey">Course:</span>
								<span class="blue"><?php if ($student_data['sd_applied_course']) echo $student_data['sd_applied_course'];
													else echo '' ?></span>
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-12">
							<div class="user-data">
								<span class="grey">Date of Birth:</span>
								<span class="blue"><?php if ($student_data['sd_dob']) echo $student_data['sd_dob'];
													else echo '' ?></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-12">
							<div class="user-data">
								<span class="grey">Gender:</span>
								<span class="blue"><?php if ($student_data['sd_gender']) echo $student_data['sd_gender'];
													else echo '' ?></span>
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-12">
							<div class="user-data">
								<span class="grey">Email:</span>
								<span class="blue"><?php if ($student_data['sd_email']) echo $student_data['sd_email'];
													else echo '' ?></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<div class="user-data">
								<span class="grey">Qualification:</span>
								<span class="blue">XII Passout</span>
							</div>
						</div>
					</div>
					<div class="print-actions">
						<div class="col-lg-12 col-md-12 col-sm-12">
							<a href="index.php" class="btn btn-green"><i class="fa fa-edit"></i> Edit</a>
							<a href="#" class="btn btn-orange"><i class="fa fa-print"></i> Print</a>
						</div>
					</div>


				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>