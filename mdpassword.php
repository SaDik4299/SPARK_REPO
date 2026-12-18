<?php
include 'mdb.php';
include 'h.php';
include 'navbar.php';
if(isset($_POST['change'])){
	$uname=$_POST['uname'];
	$phone=$_POST['uphone'];
	$npassword=$_POST['npassword'];
	$sql="SELECT `sno`, `sid`,`sphone` FROM `students` where `sid`='$uname' ";
	$result=mysqli_query($con,$sql);

	if(mysqli_num_rows($result)>0){
		// echo "allow to reset";
		$row=mysqli_fetch_assoc($result);
		$dsid=$row['sid'];
		$dphone=$row['sphone'];

		if($uname==$dsid && $phone==$dphone){
			$sql="UPDATE `students` SET `spassword`='$npassword' WHERE `sid`='$dsid'";
			$r=mysqli_query($con,$sql);
			if($r){
				echo "<div style='margin-top:100px; min-height:300px; margin-left:15px; font-size:30px;'>Password changed succesfully<br>Login with your new password <a href='mlogin.php'>Click here</a></div>";
		include'footer.php';
			}
			else{
				echo "<div style='margin-top:100px; min-height:300px; margin-left:15px; font-size:30px;'>Sorry!! something went wrong</div>";
			}
		}
		else{
			echo "<div style='margin-top:100px; min-height:300px; margin-left:15px; font-size:30px;'>Enter valid uname and phone number</div>";
		}
	}
	else{
		echo "<div style='margin-top:100px; min-height:300px; margin-left:15px; font-size:30px;'>enter valid details</div>";
	}

}
else{
	header('Location:mlogin.php');
}

?>