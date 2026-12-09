<?php
error_reporting(1);
if(isset($_POST['update']))
{	
	$logo_cond="";
	$fevicon_cond = "";
	if($_FILES['site_logo']['name']!='')
	{
		$site_logo = "site_logo.jpg";
		$arrLogo = @getimagesize($_FILES['site_logo']['tmp_name']);
		if($arrLogo && in_array($arrLogo['mime'], array('image/jpeg','image/png')) && move_uploaded_file($_FILES['site_logo']['tmp_name'],"../upload/site/".$site_logo))
		{
			$logo_cond = ",Site_logo='".$site_logo."'";
		}
	}
	if($_FILES['fevicon']['name']!='')
	{
		$fevicon = "fevicon.ico";
		$strFevExt = strtolower(pathinfo($_FILES['fevicon']['name'], PATHINFO_EXTENSION));
		if(in_array($strFevExt, array('ico','png')) && move_uploaded_file($_FILES['fevicon']['tmp_name'],"../upload/site/".$fevicon))
		{
			$fevicon_cond = ",Fevicon='".$fevicon."'";
		}
	}
	
	$update_page="UPDATE tbl_sitename SET Name = ".$objData->escape($_POST['site_name'])." ".$logo_cond." ".$fevicon_cond."";
	$db_updatepage=$objData->getAll($update_page); 
  
	unset($_SESSION['site_name']);
	$_SESSION['site_name'] = $_POST['site_name'];
   
	$objModule->redirect('dashboard.php');
}
$db_site = $objData->getAll("select * from tbl_sitename");
?>
<div class="page-content">
    <!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    <div id="portlet-config" class="modal hide">
        <div class="modal-header">
            <button data-dismiss="modal" class="close" type="button"></button>
            <h3>portlet Settings</h3>
        </div>
        <div class="modal-body">
            <p>Here will be a configuration form</p>
        </div>
    </div>
    <!-- END SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    <!-- BEGIN PAGE CONTAINER-->
    <div class="container-fluid">
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="btn-group" style="margin-bottom:10px; float:right">
                 </div>
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-reorder"></i>Site Name</div>
                        
                    </div>
                    <div class="portlet-body form">
                        <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal" enctype="multipart/form-data">
                        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
							<div class="alert alert-error hide">
                                <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
							</div>
                            
                            <div class="control-group">
                                <label class="control-label">Site Name<span class="required">*</span></label>
                                <div class="controls">
                                	<input type="text" name="site_name" value="<?php echo $db_site[0]['Name']; ?>" class="span6 m-wrap required"/>
                                </div>                               
                            </div>
                            <div class="control-group">
                                <label class="control-label">Site logo</label>
                                <div class="controls">
                                	<input type="file" name="site_logo">
                                </div>                               
                            </div>
                            <div class="control-group">
                                <label class="control-label">Fevicon</label>
                                <div class="controls">
                                	<input type="file" name="fevicon">
                                </div>                               
                            </div>
                            <div class="form-actions">
	                            <input type="submit" name="update" class="btn blue" value="Update">                                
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