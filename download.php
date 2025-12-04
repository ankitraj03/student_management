<?php

require('server.inc.php');

$id=$_GET['id'];


$doc_query="SELECT file FROM document WHERE id=$id";
$get_docs=mysqli_query($conn, $doc_query);

$docs=mysqli_fetch_assoc($get_docs);
$file=$docs['file'];

// echo $file;

$file_name=basename($file);
$file_path='docs/'.$file_name;

if(!empty($file_name)){
    header('Cache-Control:public');
    header('Content-Description: File Transfer');
    header('Content-Disposition:attachment;filename=$file_name');
    header('Content-Type: application/zip');
    header('Content-Transfer-Emcoding:binary');
    readfile($file_path);
}

header('location:student-listing.php');

?>
