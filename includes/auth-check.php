<?php

session_start();

if(!isset($_SESSION['username']) && !isset($_SESSION['ID'])){
	header("Location: login.php");
	exit();
}




?>