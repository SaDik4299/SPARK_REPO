<?php
session_start();
include 'mdb.php';
include 'h.php';
 // echo $_GET['s'];

if (!isset($_SESSION['sid']) || !isset($_SESSION['stype']) || $_SESSION['stype'] != 'faculty') {
    header("Location: mlogin.php");
    exit();
}

if(isset($_POST['update'])){
	$sid=$_POST['sid'];
	$sname=$_POST['sname'];
	$semail=$_POST['semail'];
	$sphone=$_POST['sphone'];

	$usql="UPDATE `students` SET `sname`='$sname',`semail`='$semail',`sphone`='$sphone' WHERE `sid`='$sid'";
	if(mysqli_query($con,$usql)){
		header( 'Location:mfpage.php');
	}
}
$sid=$_GET['s'];
$sql="SELECT `sid`, `sname`, `spassword`, `semail`, `sphone` FROM `students` WHERE `sid`='$sid'";
$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result)>0){
	$row=mysqli_fetch_assoc($result);

}
?>
<?php include'h.php'; ?>
<body>
	<?php include 'navbar.php'; ?>
	<h1 style="margin-top:80px;"><center>Spark Data Update</center></h1>
	<div class="fline">
		<div class="sline">

		</div>
	</div>

	<div style="margin-bottom:15px">
	<form method="post" action="" onsubmit="return validate();">
		<div class="m-3">
			<label for="name" class="form-label">Sid</label>
			<input type="text" class="form-control" id="sid" value='<?php echo $_GET['s']; ?>' name="sid" readonly>
		</div>
		<div class="m-3">
			<label for="name" class="form-label">Name</label>
			<input type="text" class="form-control" id="sname" name="sname" value='<?php echo $row['sname']; ?>' required>
		</div>
		<div class="m-3">
			<label for="name" class="form-label">email</label>
			<input type="email" class="form-control" name="semail" value='<?php echo $row['semail']; ?>'>
		</div>
		<div class="m-3">
			<label for="name" class="form-label">Phone number</label>
			<input type="text" class="form-control" name="sphone" placeholder="Used for forgot password" id="sphone" value='<?php echo $row['sphone']; ?>' required>
		</div>
		<div class="m-3">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
	<div style="margin-left:15px;">
		Are you already Registered? <a href="mlogin.php">Click Here</a>
	</div>
	</div>

	<?php include'footer.php'; ?>

		<!-- JS (must come AFTER Bootstrap if it uses Bootstrap components) -->
		<script type="text/javascript" src="mscript.js"></script>

</body>
</html>