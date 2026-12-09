<?php
	
	// Temporary images can only be removed by a logged in admin, and only from this folder.
	@session_start();
	if(!isset($_SESSION['pcb_admin_id']) || (int)$_SESSION['pcb_admin_id'] < 1){
		echo 0;
		exit;
	}
	$strToken = isset($_POST['_csrf']) && is_string($_POST['_csrf']) ? $_POST['_csrf'] : '';
	if(!isset($_SESSION['pcg_csrf_token']) || $strToken == '' || !hash_equals($_SESSION['pcg_csrf_token'], $strToken)){
		echo 0;
		exit;
	}
	if(!isset($_POST['imgname'])){
		echo 0;
		exit;
	}

	$strFileName = basename(trim($_POST['imgname']));
	$strDirPath = 'images/tmpupload/';
	if(!preg_match("/^[a-zA-Z0-9._-]+\.(jpg|jpeg|png|gif)$/i", $strFileName)){
		echo 0;
		exit;
	}
	$strRealDir  = realpath($strDirPath);
	$strRealFile = realpath($strDirPath . $strFileName);
	if($strRealDir === false || $strRealFile === false || strpos($strRealFile, $strRealDir . DIRECTORY_SEPARATOR) !== 0){
		echo 0;
		exit;
	}
	if (file_exists($strRealFile)) 
	{
		unlink($strRealFile);
		echo 1;
	} 
	else 
	{
		echo 0;
	}
?>
