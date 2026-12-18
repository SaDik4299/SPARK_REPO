<?php

$host = "sql310.infinityfree.com";
$user = "if0_43644250";
$port = 3306;
$password = "qbD5VVPmkoq";
$dbname = "if0_43644250_spark";


	$con=mysqli_connect($host, $user, $password, $dbname, $port);
	if(!$con){
		echo "Not Connected".mysqli_connect_error($con);
	}

	$sql="SELECT `sno`, `sid`, `sname`, `spassword`, `semail`, `sphone` FROM `students`";

	$gsql="SELECT  `sid`, `sname`, `mid1`, `mid2`, `mid3`,`sem` FROM `marks`";

	// $result=mysqli_query($con,$sql);
	// if(mysqli_num_rows($result)>0){
	// 	while($row=mysqli_fetch_assoc($result)){
	// 	// print_r($row);
	// 	 echo $row['sno',$]row['sid']." ",$row['sname'];
	// 	}
	// }
	// else{
	// 	echo "student not exists";
	// }

?>
