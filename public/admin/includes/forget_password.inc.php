<?php
if(isset($_POST['submit']))
{
	$strEmail = isset($_POST['email']) ? trim($_POST['email']) : '';
	$is_exist = "select * from admin where email = ".$objData->escape($strEmail);
	$db_exist_email = $objData->getAll($is_exist);
	if(!empty($db_exist_email))
	{
		$length = 12;
		$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
		$new_pass =  substr(str_shuffle($chars),0,$length);
		
		$update_page="UPDATE admin
					  SET 
					  	password = '".md5($new_pass)."'
					  where 
					  	id = ".(int)$db_exist_email[0]['id'];		
   	    $db_updatepage=$objData->getAll($update_page);	
		$to = $strEmail;
		$mandrill_key = getenv('MANDRILL_API_KEY');
		if($mandrill_key != '')
		{
			try {
				$mandrill = new Mandrill($mandrill_key);
				$message = array(
					'html' => 'Your Login Password is as follow: <br><br>Password = '.$new_pass,
					//'text' => 'Example text content',
					'subject' => 'ishto - Forgot Password',
					'from_email' => $objData->INFO_MAIL,
					'from_name' => 'Ishto',
					'to' => array(
						array(
							'email' => $to,
							'name' => '',
							'type' => 'to'
						)
					),
					'headers' => array('Reply-To' => $objData->INFO_MAIL),
					'important' => true,
				);
				$async = false;
				$ip_pool = 'Main Pool';
				$result = $mandrill->messages->send($message, $async);
				} catch(Mandrill_Error $e) {
					// Mandrill errors are thrown as exceptions
					echo 'Email delivery failed: ' . get_class($e) . ' - ' . $e->getMessage();
					// A mandrill error occurred: Mandrill_Unknown_Subaccount - No subaccount exists with the id 'customer-123'
					throw $e;
			}
		}
		else
		{
			$objModule->setMessage('Mail is not configured on this server.','error');
		}
		
		/*$subject = "ishto - Forgot Password";
		$message = "Your Login Password is as follow: <br><br>Password = ".$new_pass;
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";	
		$headers .= "From: Ishto <".$objData->INFO_MAIL.">";
		mail($to,$subject,$message,$headers);*/
		
		echo "<script> alert('Email Sent to your Email address.'); </script>";
		$objModule->redirect('login.php'); 
	}else{
    $objModule->setMessage('Invalid Email ','error'); 
  }
} 
?> 
<div class="content"> 
    <!-- BEGIN LOGIN FORM -->
    <form class="form-vertical login-form" name="login"  method="post">
    <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
      <h3 class="form-title">Forgot Password</h3>
      <?= $objModule->getMessage(); ?>
      <div style="color:#930"> <?php //echo $_GET['msg'];?></div>
      <div class="alert alert-error hide">
        <button class="close" data-dismiss="alert"></button>
        <span>Enter your Email address</span>
      </div>
      <div class="control-group">
        <!--ie8, ie9 does not support html5 placeholder, so we just show field title for that-->
        <label class="control-label visible-ie8 visible-ie9">Email Id</label>
        <div class="controls">
          <div class="input-icon left">
            <i class="icon-user"></i>
            <input class="m-wrap placeholder-no-fix required" type="text" placeholder="Email address" name="email"/>
          </div>
        </div> 
      </div>      
      <div class="form-actions">
        <button type="submit" style="margin-right:110px;" name="submit" class="btn green btn-block">
        Submit <i class="m-icon-swapright m-icon-white"></i>
        </button>    
        <a href="login.php">Move back to Login</a>               
      </div>
      
    </form>
    <!-- END LOGIN FORM -->        
    <!-- BEGIN FORGOT PASSWORD FORM -->
    
    <!-- END FORGOT PASSWORD FORM -->
    <!-- BEGIN REGISTRATION FORM -->
    
    <!-- END REGISTRATION FORM -->
  </div>