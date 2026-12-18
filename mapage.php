<?php
include 'mdb.php';
session_start();

if (!isset($_SESSION['sid']) || !isset($_SESSION['stype']) || $_SESSION['stype'] != 'admin') {
    header("Location: mlogin.php");
    exit();
}

include 'navbar.php';
echo "<h1 style='margin-left:20px'>Admin page</h1>";
include 'h.php';
echo "<div style='margin-left:20px; margin-top:30px; min-height:100px; margin-left:15px;'><h3>Login successful<br> Welcome ".strtoupper($_SESSION['cname'])."</h3></div>";
if(isset($_POST['sub'])){
	//Location ,destination
	$location=$_FILES['fn']['tmp_name'];
	$name=$_FILES['fn']['name'];
	$destination="images/".$name;
	$files=scandir("images");
	$files=array($files,array(".",".."));
	foreach ($files as $file) {
		if($file==$name){
			echo "Image already there with the same name.Upload Another Image";
			exit();
		}
	}
	move_uploaded_file($location,$destination);
}

if(isset($_POST['sdelete'])){
	// echo "clicked on adelete button";
	$sid=$_POST['sid'];
	// echo $sid;
	$sql="SELECT * FROM `students` WHERE `sid`='$sid'";
	$result=mysqli_query($con,$sql);
	if(mysqli_num_rows($result)){
		$dsql="DELETE FROM `students` WHERE `sid`='$sid'";
		$psql="DELETE FROM `permission` WHERE `sid`='$sid'";
		mysqli_query($con,$dsql);
		mysqli_query($con,$psql);
		echo "Deleted Successfully";

	}
	else{
		echo"student dosen't exists to delete";
	}
}


if(isset($_POST['aupdate'])){
	// echo "clicked on update roles";
	$sid=$_POST['sid'];
	$stype=$_POST['srole'];
	// echo $sid,$stype;
	$sql="SELECT * FROM `permission` WHERE `sid`='$sid'";
	$result=mysqli_query($con,$sql);
	if(mysqli_num_rows($result)){
		$usql="UPDATE `permission` SET `stype`='$stype' WHERE `sid`='$sid'";
		mysqli_query($con,$usql);
		echo "Updated";
	}
	else{
		echo "User Do not exists to Update";
	}

}

$sql = "SELECT s.sid, s.sname, s.semail, s.sphone, p.stype
        FROM students s
        INNER JOIN permission p ON s.sid = p.sid
        ORDER BY s.sno DESC";

$result = mysqli_query($con, $sql);
?>
<div class="aupload" style="border:5px solid;margin-left:20px; margin-bottom: 10px; padding-top:15px; border-radius:20px; padding-left: 10px; width:300px">

<form action="" method="post" enctype="multipart/form-data">
	Upload: <input type="file" name="fn" accept="image/*" style="border-radius:7px;">
	<input type="submit" name="sub" style="border-radius:7px;">
</form>
</div>
<div action="" class="adelete" style="width:300px;margin-left:20px; margin-bottom: 10px; border-radius:20px; border:5px solid; padding: 10px;	">
<form method="post">
	Sid: <input type="text" placeholder="Enter student Id" name="sid" style="border-radius:7px;"><br><br>
	<input type="submit" value="Delete" name="sdelete" style="border-radius:7px;">
</form>

</div>
<div class="aupdate" style="width:300px;margin-left:20px; margin-bottom: 10px;  border:5px solid; border-radius:20px;">
	<form action="" method="post" style="padding:15px;">
		Sid:<input type="text" name="sid" placeholder="Enter student id" name="sid" style="border-radius:7px;"><br><br>
		Select Role:<select name="srole">
			<option value="faculty">Faculty</option>
			<option value="admin">Admin</option>
		</select>
		<br><br>
	<input type="submit" value="Update Role" name="aupdate">

	</form>
</div>
<div class="container mt-4">
    <h3 class="mb-3">User Details</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                <?php
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['sid']); ?></td>
                        <td><?php echo htmlspecialchars($row['sname']); ?></td>
                        <td><?php echo htmlspecialchars($row['semail'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['sphone'] ?? ''); ?></td>
                        <td>
                            <?php echo htmlspecialchars(ucfirst($row['stype'])); ?>
                        </td>
                    </tr>
                <?php
                    }
                }
                else{
                    echo "<tr><td colspan='5'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'mgallery.php'; 
echo "<div style='margin:10px 30px; font-size:30px; margin-left:15px;'><a class='btn btn-success' href='mlogout.php'>Logout</a></div>";
include'footer.php';
?>