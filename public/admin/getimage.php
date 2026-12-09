<?php
        // Only a logged in admin may drop files into the temporary upload folder.
        @session_start();
        if(!isset($_SESSION['pcb_admin_id']) || (int)$_SESSION['pcb_admin_id'] < 1){
            echo "error";
            exit;
        }
        $strToken = isset($_POST['_csrf']) && is_string($_POST['_csrf']) ? $_POST['_csrf'] : '';
        if(!isset($_SESSION['pcg_csrf_token']) || $strToken == '' || !hash_equals($_SESSION['pcg_csrf_token'], $strToken)){
            echo "error";
            exit;
        }
        if(!isset($_FILES['uploadfile']) || $_FILES['uploadfile']['error'] != 0 || !is_uploaded_file($_FILES['uploadfile']['tmp_name'])){
            echo "error";
            exit;
        }

        $upldDirPath = 'images/tmpupload/';

        $strExt    = strtolower(pathinfo($_FILES['uploadfile']['name'], PATHINFO_EXTENSION));
        $arrAllow  = array('jpg', 'jpeg', 'png', 'gif');
        $arrMime   = array('image/jpeg', 'image/png', 'image/gif');
        $arrInfo   = @getimagesize($_FILES['uploadfile']['tmp_name']);
        if(!in_array($strExt, $arrAllow) || !$arrInfo || !in_array($arrInfo['mime'], $arrMime) || $_FILES['uploadfile']['size'] > 5 * 1024 * 1024){
            echo "error";
            exit;
        }

        // The name is only used as a safe base for the file, the extension comes from the list above.
        $strName = isset($_POST['test']) ? preg_replace("/[^a-zA-Z0-9_-]/", "", $_POST['test']) : "";
        if($strName == ""){
            $strName = "tmp_" . md5(uniqid(mt_rand(), true));
        }
        $strFile   =   $upldDirPath.$strName.'.'.$strExt;
        if (move_uploaded_file($_FILES['uploadfile']['tmp_name'], $strFile)) {
            echo "success";
        } 
		else
		 {
            echo "error";
        }
    ?>
