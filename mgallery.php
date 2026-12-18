<?php
include 'h.php';
	// $images=array("hulk.jpg","Japan.jpg","losAngeles.jpg");
	$files=scandir("images");
	$files=array_diff($files,array(".",".."));
	$images=array();
	foreach($files as $image){
		array_push($images,$image);
	}

	// print_r($images);
	echo "<h1><center>Gallery of Images</center></h1>";
	echo "<div class='container-fluid'>";
	echo "<div class='row g-4 p-3'>";
	foreach($images as $image){
		//echo '<div style="display:inline-block; text-align:center; margin-left:10px;">';
		//echo '<img src="images/'.$image.'" width="450px" height="300px" style="border-radius:20px;">';
		echo '<div class="col-lg-4 col-md-6 col-12 text-center">';
		echo '<img src="images/'.$image.'" class="img-fluid rounded" style="height:200px; width:100%; object-fit:cover;" alt="Gallery image">';
		echo '<p class="mt-2"><a href="mdownload.php?file='.$image.'" class="btn btn-primary">Download</a></p>';
		echo '</div>';
	}
echo '</div>';
echo '</div>';


?>