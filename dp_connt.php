<?php

$sname = "localhost";
$uname = "root";
$password = "";

$db_name = "tt284.tma";

$conn = mysqli_connect($sname, $uname, $password, $db_name);

if (!$conn) {
	echo "CONNECTION FAILD";
	exit();
}
?>