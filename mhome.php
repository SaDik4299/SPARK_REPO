<?php

include 'mdb.php';
include'h.php';
include 'navbar.php';
if(isset($_POST['signup'])){
	$sid=$_POST['uid'];
	$sname=$_POST['uname'];
	$spassword=$_POST['upassword'];
	$semail=$_POST['uemail'];
	$sphone=$_POST['unumber'];


	// echo $sid,$sname,$spassword,$semail,$sphone;
	$csql="SELECT * FROM `students` WHERE `sid`='$sid'";
	$gr=mysqli_query($con,$csql);
	if(mysqli_num_rows($gr)>0){
		echo "<div style='margin-top:100px; min-height:300px; font-size:30px; margin-left:15px;'>Your are already Registered user.<br>Please Login by <a href='mlogin.php' >Click here</a></div>";
		include'footer.php';
		exit();
	}
	$sql="INSERT INTO `students`(`sno`, `sid`, `sname`, `spassword`, `semail`, `sphone`) VALUES ('','$sid','$sname','$spassword','$semail','$sphone')"	;

	$r=mysqli_query($con,$sql);
	if($r){
		$psql="INSERT INTO `permission`(`sno`, `sid`, `stype`, `slogin`) VALUES ('','$sid','student','0')";
		$p=mysqli_query($con,$psql);

		echo "<div style='margin-top:100px; font-size:30px; margin-left:15px;'>Registration is successful</div>";
		echo "<div style='margin-top:20px; min-height:300px; font-size:30px; margin-left:15px;'><p>You can now login by <a href='mlogin.php' >Click here</a></p></div>";
		include'footer.php';
		
	}

}
else{
	header('Location:mregistration.php');
}

?>