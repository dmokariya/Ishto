<?php
session_start();	
include('../lib/module.php');
unset($_SESSION['pcb_admin_id']);
$objModule->redirect('login.php');
?>

