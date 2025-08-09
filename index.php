<?php


$con = mysqli_connect('localhost', 'root', '','abi');

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$dob = $_POST['dob'];
$username = $_POST['username'];
$password = $_POST['password'];
$gender = $_POST['gender'];


$sql = "INSERT INTO `details` (`FirstName`, `LastName`,`Email`, `Dob` , `Username` , `Password`, `Gender` ) VALUES ('$first_name', '$last_name', '$email' , '$dob' , '$username' ,'$password' ,'$gender' )";

$rs = mysqli_query($con, $sql);

if($rs)
{
	echo "Contact Records Inserted";
}

?>