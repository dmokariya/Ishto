<?php 
include('../lib/module.php');

// Activation links arrive from an e-mail, so this page cannot require an
// admin session. The code itself is the credential: it is random, single use,
// and cleared as soon as the account is activated.
$strCode = isset($_REQUEST['act_code']) ? trim($_REQUEST['act_code']) : '';
if($strCode != '' && preg_match("/^[a-zA-Z0-9]{6,}$/", $strCode))
{
    $arrData   =    $objData->getAll("users",array("*"),"u_verify = ".$objData->escape($strCode)); 
    if(!empty($arrData))
    {
        $strAddr = isset($_REQUEST['addr']) ? trim($_REQUEST['addr']) : '';
        if($strAddr != '' && !filter_var($strAddr, FILTER_VALIDATE_EMAIL))
        {
            $strAddr = '';
        }
        $objData->setTableDetails("users", "u_id");
        $objData->setFieldValues("u_verify","");
        $objData->setFieldValues("u_addr",$strAddr);
        $objData->setFieldValues("u_status",1);
        $objData->setWhere("u_id = '".(int)$arrData[0]['u_id']."'");
        $objData->update();
    }
    else
    {
        echo $strMessage = "User not exist";
    } 
    $objModule->redirect("../");
}
else
{
    $objModule->redirect("../");
}
?>
