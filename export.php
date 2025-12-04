<?php
require('server.inc.php');



header("Content-Type:text/csv;charset=utf-8");
header("Content-Disposition: attachment; filename=data.csv");

$output = fopen("php://output", "w");
fputcsv($output, array('Id', 'First Name', 'Last Name', 'Date of Birth', 'Email', 'Phone', 'password', 'gender', 'Address',  'City', 'State', 'Country', 'Pincode', 'Hobbies', 'Course', 'X board', 'X Percentage', 'X Year of Passing', 'XII board', 'XII Percentage', 'XII Year of Passing'));

$query1 = "SELECT sd.sd_student_id, sd.sd_first_name, sd.sd_last_name, sd.sd_dob, sd.sd_email, sd.sd_phone,'', sd.sd_gender, sd.sd_address, sd.sd_city, sd.sd_state,  sd.sd_country,sd.sd_zip_code, sd.sd_hobbies, sd.sd_applied_course, sad.sad_board as x_board, sad.sad_percentage as x_perc, sad.sad_year_of_passing as x_yop, sadd.sad_board as xii_board, sadd.sad_percentage as xii_perc, sadd.sad_year_of_passing as xii_yop FROM student_details as sd LEFT JOIN student_acedemic_details as sad ON sd.sd_student_id=sad.sad_student_id AND sad.sad_course_name='X' LEFT JOIN student_acedemic_details as sadd ON sd.sd_student_id=sadd.sad_student_id AND sadd.sad_course_name='XII'";
$result1 = mysqli_query($conn, $query1);

// $id=mysqli_insert_id($conn);

$student = mysqli_fetch_all($result1, MYSQLI_ASSOC);
// print_r($student);
// die();




foreach ($student as $stud) {
    fputcsv($output, $stud);
}

// foreach($x_result as $x){
//     fputcsv($output,$x);
// }

// foreach($xii_result as $xii){
//     fputcsv($output,$xii);
// }




fclose($output);

?>
