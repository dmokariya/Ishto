<?php
include($_SERVER['DOCUMENT_ROOT'] . '/config.php');
include($_SERVER['DOCUMENT_ROOT'] . '/classes/Apns.php');
include($_SERVER['DOCUMENT_ROOT'] . '/classes/DataService.php');
include($_SERVER['DOCUMENT_ROOT'] . '/classes/GCM.php');

function new_push_Notification($messagesArray=array())
{
    $certificates = DataService::singleton()->getCertificates();
    foreach($certificates as $certificate)
	{
		if(count($messagesArray) == 0)
		{
			continue;
        }
		$certificatePath = $_SERVER['DOCUMENT_ROOT'] . '/certificates/' .$certificate->KeyCertFile;
        $server = DataService::singleton()->getCertificateServer($certificate->CertificateId, 1);

        $apns = new apns($server->ServerUrl, $certificatePath, $certificate->Passphrase);

        foreach($messagesArray as $message)
        {
			if($message['DeviceToken']!='' && $message['DeviceToken']!="(null)" )
            {
				$apns->sendMessage($message['DeviceToken'], $message['Message'],$message['Badge'],$message['Sound']);
            }
        }
		
		unset($apns);
    }
}

function test_push()
{
    $messagesArray[]=array(
        'DeviceToken'=>'9c2a5a0f161bef33783efc308702771f0c97e73fd57a8f285b0edea493c811c0',
        'Message'=>'Akshay has sent you a Global message',
        'Badge'=>'1',
        'Sound'=>'default'
    );

    new_push_Notification($messagesArray);
}

if ($_GET['id'] != '')
{
    $strAction = 'E';
}
else
{
    $strAction = 'A';
}

if(isset($_POST['submit'])) 
{	
	$msg = $_POST['msg'];
    if(trim($_POST['msg']) != '')
	{
		$objData->setTableDetails('tbl_push_notifications', 'id');
		$objData->setFieldValues('push_notifications_msg', $_POST['msg']);
		$objData->insert();

		$message = $objData->getAll("SELECT device_id, platform FROM users WHERE device_id <> ''");
		for($plcntrl=1;$lpcntrl<count($message);$lpcntrl++)
		{
			if($message[$lpcntrl]['platform']==1)
			{
				$messagesArray[] = array(
					'DeviceToken'=> '' . $message[$lpcntrl]['device_id'] . '',
					'Message'=> '' . $msg . '',
					'Badge'=> '1',
					'Sound'=> 'default'
				);
			}
			else if ($message[$lpcntrl]['platform']==2)
			{
				if($message[$lpcntrl]['device_id']!='')
				{
					$gcm_array[] = $message[$lpcntrl]['device_id'];
				}
				
				$gcm_message = array("msg" => $msg,"type"=>"3");
			}
		}
		
		if(count($messagesArray)>0)
		{
			new_push_Notification($messagesArray);
		}

		if(count($gcm_array)>0)
		{
			$gcm = new GCM();
			$result=$gcm->send_notification($gcm_array, $gcm_message);
		}

		$objModule->redirect('push_msg_list.php');
    }
	else
	{
        $objModule->setMessage('Fill all required field', 'error');
    }
}

if ($strAction == 'E') 
{
    $con_det = $objData->getAll("SELECT * FROM tbl_push_notifications where push_notifications_id = '" . $_GET['id'] . "'");
    $total = $objData->intTotalRows;
    if ($total > 0) {
		$id= $con_det[0]['push_notifications_id'];
        $msg= $con_det[0]['push_notifications_msg'];
        $btn_nm = "Send";
    }
	else
	{
        $objModule->redirect('push_msg_list.php');
    }
}
else
{
    $msg = $_POST['msg'];
    $btn_nm = "Send";
}
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    Send Push Notification
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="push_msg_list.php">List Push Notifications</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>Send Push Notification</li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="push_msg_list.php"><button id="sample_editable_1_new" class="btn green">
                                List Push Notification
                            </button></a>
                    </div>
                </ul>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-reorder"></i>Send Push Notification</div>
                    </div>
                    <div class="portlet-body form">
                        <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal" enctype="multipart/form-data">
                        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                            <input type="hidden" name="mid" value="<?= $con_det[0]['id']; ?>">
							<?= $objModule->getMessage(); ?>
                            <div class="alert alert-error hide">
                                <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                            </div> 
                            <div class="control-group">
                                <label class="control-label">Message<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="msg" value="<?= $msg; ?>" class="span6 m-wrap required"/>
                                </div>                               
                            </div>
                            <div class="form-actions">
                                <input type="submit" name="submit" class="btn blue" value="<?= $btn_nm; ?>">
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
<script type="text/javascript">
    jQuery(document).ready(function(){
        jQuery("#ctr_scost").blur(function(){
           var intCost = parseFloat(jQuery.trim(jQuery("#ctr_scost").val()));
           var intFuelCost = 0;
           if(intCost!='')
           {
               intFuelCost = (intCost * 16.5)/100;
               jQuery("#fuel_cost").val(intFuelCost);
           }
        });
    });
</script>    
