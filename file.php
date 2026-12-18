<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<?php
		$n=$_GET['n'];
		$age=$_GET['age'];

		if($age>5)
			include("careers.php");
		else
			include("about.php");
	?>
</body>
</html>