<?php

	$name=$_GET['file'];
	if(file_exists("images/$name")){
		header("content-disposition:attachment;filename=".basename($name).";");
		readfile("images/$name");
	}
	else{
		echo"file not found";
	}


?>