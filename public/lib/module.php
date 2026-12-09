<?php
@session_start();
/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
/*if(!defined("DBHOST")){
    
    include_once './config.php';
}*/


include_once 'base.php';
class Module extends PCGDb
{
    public $objDB   =   null;
   
    function __consturct($strHost='', $strDB='', $strUser='', $strPass='')
    {
        parent::__construct($strHost, $strDB, $strUser, $strPass);
    }
    function getRequest($strKey, $strDefault='', $strGlobal='REQUEST')
    {
        switch(strtoupper(trim($strGlobal)))
        {
            case 'REQUEST': 
                    if(isset($_REQUEST[$strKey]))
                    {return trim($_REQUEST[$strKey]);}
                    else{return $strDefault;}
                break;
            case 'POST': 
                    if(isset($_POST[$strKey]))
                    {return trim($_POST[$strKey]);}
                    else{return $strDefault;}
                break;
            case 'GET': 
                    if(isset($_GET[$strKey]))
                    {return trim($_GET[$strKey]);}
                    else{return $strDefault;}
                break;
            default: return $strDefault;
        }
    }
    
    function setSession($strKey, $strValue){
        $_SESSION[session_id().'_admin'][$strKey] = $strValue;
    }
    function resetSession($strKey){
        if(isset($_SESSION[session_id().'_admin']))
                unset($_SESSION[session_id().'_admin'][$strKey]);
    }
    function getSession($strKey, $strDefault='')
    { 
        if(isset($_SESSION[session_id().'_admin'][$strKey]))
        {
            return $_SESSION[session_id().'_admin'][$strKey];
        }
        else
        {
            return $strDefault;
        }
    }
    function getConfig($strFlag)
    {
        if(isset($_SESSION[session_id().'_CONFIG'][$strFlag]))
        {
            return $_SESSION[session_id().'_CONFIG'][$strFlag];
        }
        return '';
    }
  
    function getEditData(&$arrEditData, $strKey)
    {
        if(trim($strKey) != '' && isset($arrEditData[$strKey]))
        {
            return stripslashes(htmlspecialchars($arrEditData[$strKey]));
        }
        return '';
    }
    
    /**
     * @param type $strMsg
     * @param type $strType (success/error/danger/info)
     * 
     */
  function setMessage($strMsg, $strType="sucess")
    { 
        if(trim($strMsg) != '')
        {
            $_SESSION[session_id().'_admin']["system_message"] = $strMsg;
            $_SESSION[session_id().'_admin']["system_message_type"] = $strType;
        }
    }
    function getMessage()
    {
        if(isset($_SESSION[session_id().'_admin']["system_message"]) && $_SESSION[session_id().'_admin']["system_message"]!=''):
            $strHtml = "<div class='alert alert-".$_SESSION[session_id().'_admin']['system_message_type']."'>";
           // $strHtml .="<button data-dismiss='alert' type='button' class='close'></button>";
            $strHtml .=$_SESSION[session_id().'_admin']['system_message'];
            $strHtml .='<span></span>';
            $strHtml .="</div>";
            unset($_SESSION[session_id().'_admin']['system_message']);
            unset($_SESSION[session_id().'_admin']['system_message_type']);
            return $strHtml;
        endif;
        return '';
    }
    function redirect($strPath)
    {
        if(!headers_sent()):
            header("location: ".$strPath);exit;
        else:
            echo "<script type='text/javascript'>window.location.href='".$strPath."'</script>";exit;
        endif;
    }

    // One token per admin session, put into every form and checked on every post.
    function getCsrfToken()
    {
        if(empty($_SESSION['pcg_csrf_token']))
        {
            if(function_exists('openssl_random_pseudo_bytes'))
            {
                $_SESSION['pcg_csrf_token'] = bin2hex(openssl_random_pseudo_bytes(16));
            }
            else
            {
                $_SESSION['pcg_csrf_token'] = md5(uniqid(mt_rand(), true));
            }
        }
        return $_SESSION['pcg_csrf_token'];
    }

    function checkCsrf($strFailPath = 'login.php')
    {
        $strToken = isset($_POST['_csrf']) && is_string($_POST['_csrf']) ? $_POST['_csrf'] : '';
        $strValid = $this->getCsrfToken();
        if($strToken == '' || !hash_equals($strValid, $strToken))
        {
            $this->setMessage('Your session has expired, please try again.','error');
            $this->redirect($strFailPath);
        }
        return true;
    }
	
    function get_country()
    {
            return $objData->getAll("select ctr_id,ctr_name from countries where ctr_status='1'");
    }
    
}   
$objModule = new Module();

// No post is accepted unless it came from one of our own forms.
if(isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) == 'POST')
{
    $strFailPath = (strpos($_SERVER['SCRIPT_NAME'], '/ajax/') !== false) ? '../login.php' : 'login.php';
    $objModule->checkCsrf($strFailPath);
}
?>
