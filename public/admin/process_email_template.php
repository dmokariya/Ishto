<?php

if (empty($_POST)) {
    exit();
}

@session_start();

// The email templates may only be changed by a logged in admin.
if(!isset($_SESSION['pcb_admin_id']) || (int)$_SESSION['pcb_admin_id'] < 1){
    echo json_encode(array("result" => "error", "message" => "Please login again.", "data" => ""));
    exit();
}
$strToken = isset($_POST['_csrf']) && is_string($_POST['_csrf']) ? $_POST['_csrf'] : '';
if(!isset($_SESSION['pcg_csrf_token']) || $strToken == '' || !hash_equals($_SESSION['pcg_csrf_token'], $strToken)){
    echo json_encode(array("result" => "error", "message" => "Your session has expired, please try again.", "data" => ""));
    exit();
}

include('../lib/dbo.class.php'); // include database class

$arrTemplates = array(
    "welcome_email_subject" => "welcome_email_subject",
    "welcome_email"         => "welcome_email",
    "intro_email_subject"   => "intro_email_subject",
    "intro_email"           => "intro_email"
);

foreach($arrTemplates as $strField => $strType){
    if(isset($_POST[$strField])){
        $db->update("email_templates", array("value" => $_POST[$strField]), array("type" => $strType));
    }
}

$return = array("result" => "success", "message" => "Records updated successfully!", "data" => "");
echo json_encode($return);
