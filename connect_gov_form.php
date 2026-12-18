<?php
session_start();

$host = "sql310.infinityfree.com";
$user = "if0_43644250";
$port = 3306;
$password = "qbD5VVPmkoq";
$dbname = "if0_43644250_spark";


	$con=mysqli_connect($host, $user, $password, $dbname, $port);
	if(!$con){
		echo "Not Connected".mysqli_connect_error($con);
	}

	$gsql="SELECT  `sid`, `sname`, `mid1`, `mid2`, `mid3`,`sem` FROM `marks`";


include'h.php';
include 'navbar.php';
if(isset($_POST['submit'])){
	$sid=$_POST['uid'];
	$sname=$_POST['uname'];
	$mid1 = (int)$_POST['umid1'];
	$mid2 = (int)$_POST['umid2'];
	$mid3 = (int)$_POST['umid3'];
	$sem = (int)$_POST['usem'];

	$mids = [$mid1, $mid2, $mid3];
	rsort($mids); // sorts in descending order
	$best_two_sum = $mids[0] + $mids[1]; 
	$total = $best_two_sum + $sem;

	$grade = getGrade($total);

	$csql="SELECT * FROM `marks` WHERE `sid`='$sid'";
	$gr=mysqli_query($con,$csql);

	if (mysqli_num_rows($gr) > 0) {
        echo "<div style='margin-top:100px; margin-left:30px; font-size:30px;'>Student with SID $sid already exists.</div>";
    } else {
		$sql="INSERT INTO `marks`(`sid`, `sname`, `mid1`, `mid2`, `mid3`,`sem`,`grade`) VALUES ('$sid','$sname','$mid1','$mid2','$mid3','$sem','$grade')"	;
		if(mysqli_query($con,$sql)){
			echo "<div style='margin-top:50px; min-height:300px; margin-left:15px; font-size:30px;'>MR.$sid<br> Your data entered succesfully.</div>";
		}
		else{
			 echo "<div style='margin-top:50px; margin-left:15px; font-size:30px;'>Error inserting data: " . mysqli_error($con) . "</div>";
		}
	}
}

$csql="SELECT * FROM `marks` WHERE `sid`='$sid'";
$result=mysqli_query($con,$csql);
$row=mysqli_fetch_assoc($result);


function getGrade($total) {
    if ($total >= 90) return 'EX';
    else if ($total >= 80) return 'A';
    else if ($total >= 70) return 'B';
    else if ($total >= 60) return 'C';
    else if ($total >= 50) return 'D';
    else return 'F';
}


if(isset($row)){
		?>
	<div class="container"  style="margin-top:50px;">
		<h3><center>Details of Users</center></h3>
	<table class="table table-bordered table-hover table-responsive table-light">
		<thead>
			<tr style="text-align: center;">
				<th>SID</th><th>NAME</th><th>Mid 1</th><th>Mid 2</th><th>Mid 3</th><th>Sem</th><th>Grade</th>
			</tr>
		</thead>
		<tbody>
	<tr>
			<td><?php echo $row['sid']; ?></td><td><?php echo $row['sname']; ?></td><td><?php echo $row['mid1']; ?></td><td><?php echo $row['mid2']; ?></td><td><?php echo $row['mid3']; ?></td><td><?php echo $row['sem']; ?></td><td><?php echo $grade; ?></td>
	</tr>
	</tbody>
</table>
</div>
<div class="container">
	<button class="btn btn-primary" style="width: 70px; margin-bottom:150px ;"><a href="govt_form.php" style="color: white; text-decoration: none;">Exit</a></button>
</div>
		<?php
}
include 'footer.php';
?>