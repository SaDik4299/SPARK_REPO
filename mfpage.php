<?php
include 'mdb.php';
session_start();

if (!isset($_SESSION['sid']) || !isset($_SESSION['stype']) || $_SESSION['stype'] != 'faculty') {
    header("Location: mlogin.php");
    exit();
}

include 'navbar.php';
echo "<h1 style='margin-left:20px'>Faculty page</h1>";
echo "<h4  style='margin-left:20px'>Here all the students will be displayed with update option.</h4>";
include 'h.php';
echo "<div style='margin-top:30px; min-height:100px; margin-left:15px;'><h3>Login successful<br> Welcome ".strtoupper($_SESSION['cname'])."</h3></div>";

$sql="SELECT `sno`, `sid`, `sname`, `spassword`, `semail`, `sphone` FROM `students` ";
$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result)>0){
	?>
	<div calss="container">
		<h3><center>Details of Users</center></h3>
	<table class="table table-bordered table-hover table-responsive table-light">
		<thead>
			<tr style="text-align: center;">
				<th>S.NO</th><th>SID</th><th>NAME</th><th>EMAIL</th><th>PHONE</th><th>UPDATE</th><th>ADD MARKS</th>
			</tr>
		</thead>
		<tbody>
	<?php
	$i=0;
	while($row=mysqli_fetch_assoc($result)){
		$i++;
		?>
		<tr>
			<td><?php echo $i; ?></td><td><?php echo $row['sid']; ?></td><td><?php echo $row['sname']; ?></td><td><?php echo $row['semail']; ?></td><td><?php echo $row['sphone']; ?></td>
			<td ><a href="mrupdate.php?s=<?php echo $row['sid']; ?>" class="btn btn-primary">Update</a></td>
            <td>
           <a href="mmarks.php?s=<?php echo $row['sid']; ?>"
           class="btn btn-success">Add / Update Marks</a>
           </td>
		</tr>
		<?php
	}
	?>
	</tbody>
</table>
</div>

	<?php
}
else{
	echo "No data exists";
}

include 'mgallery.php';
echo "<div style='margin:10px 30px; font-size:30px; margin-left:15px;'><a class='btn btn-success' href='mlogout.php'>Logout</a></div>";
include'footer.php';
?>