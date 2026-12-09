<?php
if(isset($_POST['send_email']))
{
	$_SESSION['bulk_mail'] = $_POST['chk_email'];
}
if(isset($_POST['submit']) && $_POST['mail_subject']!='' && $_POST['detail']!='')
{
		$to = implode(',',$_SESSION['bulk_mail']); 
    	$subject = $_POST['mail_subject'];
        $message = '<div style="width:98%;border:1px solid #ccc;padding:10px;border-radius:5px">';
        $message .= ''.$_POST['detail'] .'';                    
        $message.= "<br /><br /><strong>Thank You,</strong><br />";
        $message.= "<strong>PCBBUDDY.com</strong><br />";
        $message .= '</div>';                     
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";   
        $headers .= 'From: info@pcbbuddy.com';
        foreach($_SESSION['bulk_mail'] as $intKey=>$values)
		{
			mail($values,$subject,$message,$headers);
		}
		
		unset($_SESSION['bulk_mail']);
		$objModule->setMessage("Mail sent succesfully",'success'); 
		$objModule->redirect('list_usermail.php');
}
elseif(isset($_POST['submit']))
{
	$objModule->setMessage("Fill all required field",'error'); 
}
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    Send Mail                    
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="list_usermail.php">List User</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>Send Mail</li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="list_usermail.php"><button id="sample_editable_1_new" class="btn green">
                        List User
                        </button></a>
                    </div>
                </ul>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN VALIDATION STATES-->
                  <script type="text/javascript" src="../admin/assets/plugins/ckeditor/ckeditor.js" ></script>  
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-reorder"></i>Send Mail</div>
                    </div>
                    <div class="portlet-body form">
                        <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal" enctype="multipart/form-data">
                        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
							<?= $objModule->getMessage(); ?>
                            <div class="alert alert-error hide">
                                <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                           </div>                            
                            <div class="control-group">
                                <label class="control-label">Subject<span class="required">*</span></label>
                                <div class="controls">
                                	<input type="text" name="mail_subject" value="" class="span6 m-wrap required"/>
                                </div>                               
                            </div>
                           <div class="control-group">
                                <label class="control-label">Message<span class="required">*</span></label>
                                <div class="controls">
                                    <textarea cols="80" id="detail" name="detail" rows="10" class="span6 m-wrap required"><?php //echo $db_category[0]['detail']; ?></textarea>
                                        <script type="text/javascript">
                                            CKEDITOR.replace( 'detail' );
                                        </script>     
                                	
                                </div>                               
                            </div>                           
                            <div class="form-actions">
	                            <input type="submit" name="submit" class="btn blue" value="Send mail">
                            </div>
                        </form>
                        <!-- END FORM-->
                    </div>
                </div>
                <!-- END VALIDATION STATES-->
            </div>
        </div>
        <!-- END PAGE CONTENT-->         
    </div>
    <!-- END PAGE CONTAINER-->
</div>