<?php
@session_start();
include('../lib/module.php');
if($_SESSION['pcb_admin_id'] == '')
{
	echo "<script> window.location.href = 'login.php' </script>";	
}else{
	echo "<script> window.location.href = 'dashboard.php' </script>";	
}
?>
