<?php
session_start();
include 'mdb.php';

if(isset($_SESSION['sid'])){
	$sid=$_SESSION['sid'];
	$usql="UPDATE `permission` SET `slogin`='0' WHERE `sid`='$sid'";
	mysqli_query($con,$usql);
    
	setcookie("uname","",time()-60);
	setcookie("upassword","",time()-60);
    
	header('Location:mlogin.php');
    session_unset();
    session_destroy();
}
else{
	header('Location: mlogin.php');
}


?>