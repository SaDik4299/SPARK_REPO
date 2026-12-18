<?php

$name=$_GET['file'];
header("content-disposition:attachment;filename=".basename($name).";");
readfile("images/$name");

?>