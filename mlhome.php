<?php
session_start();
include 'mdb.php';
include 'h.php';
if(isset($_POST['login'])){
	$sname=isset($_POST['uname'])?$_POST['uname']:$_SESSION['cname'];
	//$spassword=isset($_POST['upassword'])?$_POST['upassword']:$_SESSION['cpassword'];
    $spassword = $_POST['upassword'] ?? '';
	$c=isset($_POST['c'])?$_POST['c']:"";

	$sql="SELECT  `sid`, `spassword` FROM `students` where `sid`='$sname'";
	$result=mysqli_query($con,$sql);

	if(mysqli_num_rows($result)>0){

		$row=mysqli_fetch_assoc($result);
		$dsid=$row['sid'];
		$dspswd=$row['spassword'];
		// echo "data is:".$dsid,$dspswd;

		if($sname==$dsid && $spassword==$dspswd){

			$sql="SELECT `stype`,`slogin` FROM `permission` WHERE `sid`='$sname'";

			$sresult=mysqli_query($con,$sql);
            if(mysqli_num_rows($sresult)>0){
    			$srow=mysqli_fetch_assoc($sresult);
		}	
		else{
    		die("Permission record not found.");
		}
			//$srow=mysqli_fetch_assoc($sresult);
			if(isset($_POST['login'])){
			if($srow['slogin']==1){
				header('Location:salreadylogin.php');
				exit();
			}
			else{
				$usql="UPDATE `permission` SET `slogin`='1' WHERE `sid`='$sname';";
				if($c=="on"){
					setcookie("uname",$sname,time()+3600);
					setcookie("upassword","$spassword",time()+3600);
				}
                mysqli_query($con,$usql);
                session_regenerate_id(true);
                
                $_SESSION['sid'] = $row['sid'];
                $_SESSION['cname']=$sname;
				$_SESSION['cpassword']=$spassword;
				$_SESSION['stype']=$srow['stype'];
                
				if($srow['stype']=="student"){
					header('Location:mspage.php');
                    exit();
				}
				elseif($srow['stype']=="faculty"){
					header('Location:mfpage.php');
                    exit();
				}
				elseif($srow['stype']=="admin"){
					header('Location:mapage.php');
                    exit();
				}
				else{
					echo "<div style='margin-top:100px; min-height:300px; margin-left:15px; font-size:30px;'>Diffrent role person exists please login with correct details</div>  <br><a href='mlogin.php'>Try again</a></div>";
				}
			}
			}
		}
		else{
			echo "<div style='margin-top:100px; min-height:300px; margin-left:15px; font-size:30px;'>Please enter correct username or password <a href='mlogin.php'>Try again</a></div>";
		}
	}
	else{
		echo "<div style='margin-top:100px; min-height:300px; margin-left:15px; font-size:30px;'>Invalid Student Data<br> Please complete your Registration before login in <br><a href='mregistration.php'>Regestration link</a></div>";
	}
}
 else{
 	header('Location:mlogin.php');
     exit();
 }

?>