<?php
session_start();
include('../../lib/module.php');
if(!isset($_SESSION['pcb_admin_id']) || (int)$_SESSION['pcb_admin_id'] < 1){
    $objModule->redirect('../login.php');
}
if(isset($_POST['status']) && $_POST['status'] != '' && $_POST['id'] != ''){
    $status =$_POST['status'];
    $sts = '';
    if($status == 'Active'){ $sts = 0;}
    if($status == 'Inactive'){ $sts = 1;}
    if($sts === ''){ exit; }
    $id = (int)$_POST['id'];
    $objData->setTableDetails("tbl_review ", "r_id");
    $objData->setFieldValues("r_status",$sts);
    $objData->setWhere("r_id = '".$id."'");
    $objData->update();
    // echo $objData->getSQL();die;
    $sel_status = $objData->getAll("SELECT * FROM tbl_review WHERE r_id='".$id."'"); 
    $updatests = $sel_status[0]['r_status'];
    if($updatests ==1){
        echo "Active";
    }else{
        echo "Inactive";
    }
}else{
    $objModule->setMessage("Fill all required field",'error'); 
}
?>
