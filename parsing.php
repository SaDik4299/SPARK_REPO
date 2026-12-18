<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<form action="u.php" method="post" enctype="multipart/form-data">
		<input type="file" name="fn"><br><br>
		<input type="submit" name="sub" value="Upload File">	
		
	</form>


	<?php

	//create a direcoery - cse6

	// $d="cse6";
	// if(file_exists($d)){
	// 	echo "folder already exists";
	// }
	// else{
	// 	if(mkdir($d))
	// 		echo "created folder";
	// 	else
	// 		echo "there is a problem";

	// 	// echo "not a file";	
	// }

	// // copy("fotter.php","data.php");
	// $s="fotter.php";
	// $d="data.php";
	// if(file_exists($s))
	// 	if(copy($s,$d))
	// 		echo "copied";
	// 	else
	// 		echo "not copied";
	// else
	// 	echo "file not exists";
	// echo "ok";


	// $d="cse6";

	// function filesCheck($d){
	// if(is_dir($d)){

	// 	$files=scandir($d);//returns array 

	// 	$files=array_diff($files,array(".",".."));

	// 	foreach ($files as $k) {
	// 		if(is_file("$d/$k"))
	// 			echo $k."<br>";
	// 		elseif (is_dir("$d/$k")){
	// 			filesCheck("$d/$k");
	// 		}
	// 	}

	// }
	// else{
	// 	echo "not a directory";
	// }
// }
// filesCheck("cse6");

	?>
</body>
</html>