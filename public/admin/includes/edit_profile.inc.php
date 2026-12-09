<?php
// An admin only ever edits their own row, whatever id the address bar carries.
$edit_admin_id = isset($_SESSION['pcb_admin_id']) ? (int)$_SESSION['pcb_admin_id'] : 0;
$sql_member = "select * from admin where id = '".$edit_admin_id."'";
$db_member = $objData->getAll($sql_member);
if(isset($_POST['update']))
{ 	
  $pwd_cond = "";
  if(rtrim($_POST['password'])!='')
  {
		$pwd_cond = ",password='".md5($_POST['password'])."'"; 
  }  
  $strUsername = isset($_POST['username']) ? trim($_POST['username']) : '';
  $strEmail = isset($_POST['email']) ? trim($_POST['email']) : '';
  $update_blog = "UPDATE `admin` SET `username` = ".$objData->escape($strUsername)." ".$pwd_cond.",
`email` = ".$objData->escape($strEmail)."  WHERE id = '".$edit_admin_id."'"; 
	$db_updatepage=$objData->getAll($update_blog);	
	if($_FILES["file"]["name"] != '')
	{
		$edit_user_id = $edit_admin_id;
		$sel_user_photo = "SELECT * FROM admin WHERE id='".$edit_admin_id."'";
		$db_user_photo = $objData->getAll($sel_user_photo);	
		
		$allowed =  array('gif','png' ,'jpg', 'jpeg'); 
		$filename_chk = $_FILES['file']['name'];
		$ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
		if(!in_array($ext,$allowed) ) {
			echo "<script>window.location='edit_profile.php?msg=Errfiletype&id=$edit_user_id'</script>";
		}else{
			$imageInformation = getimagesize($_FILES['file']['tmp_name']);		
			$width = $imageInformation[0];
			$height = $imageInformation[1];
			if ($width < 30 || $height < 30)
			{	
        $Errfilesize = "File size Should be grater than 30x30";
				echo "<script>window.location='edit_profile.php?msg=$Errfilesize&id=$edit_user_id'</script>";			
			}else{ 						
				$filename1 = $_FILES['file']['name'];
				$image12 = str_replace( " ", "_", $filename1 );
				$var1 = time()."_".$image12;				
				if(move_uploaded_file($_FILES['file']['tmp_name'],"images/admin_profile/".$var1))
				{				
					list($width, $height, $type, $attr) = getimagesize("images/admin_profile/".$var1);
					if($width > 30 && $height > 30)
					{								
						$objImg = new SimpleImage();
						$objImg->load("images/admin_profile/".$var1);
						$objImg->resize(30,30);
						$objImg->save('images/admin_profile/profile_30/'.$var1);
					}else{
						$objImg = new SimpleImage();
						$objImg->load("images/admin_profile/".$var1);
						$objImg->save('images/admin_profile/profile_30/'.$var1);
					}
				 	$update = "update admin set image = '".$var1."' where id =".$edit_admin_id; 
					$db_update = $objData->getAll($update);	
					unset($objImg);				
					unset($_FILES['file']['tmp_name']);	
					if($db_update){
						$file_unlink = $db_user_photo[0]['image'];
						$file_unlink_1 = unlink("images/admin_profile/".$file_unlink);
						$file_unlink_2 = unlink("images/admin_profile/profile_30/".$file_unlink);
						 echo "<script>window.location.href='dashboard.php?msg=Updated'</script>"; 
					}else{   
						echo "<script>window.location='edit_profile.php?msg=Error&id=$edit_user_id'</script>"; 
					}
				}else{
					echo "<script>window.location='edit_profile.php?msg=Error&id=$edit_user_id'</script>"; 
				}			
			}
		}
	}
   echo "<script>window.location.href='dashboard.php?msg=Updated'</script>"; 
}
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
<!-- BEGIN PAGE HEADER-->
<div class="row-fluid">
  <div class="span12"> 
    
    
    <h3 class="page-title"> My Profile </h3>
    <ul class="breadcrumb">
      <li> <i class="icon-home"></i> <a href="dashboard.php">Home</a> <span class="icon-angle-right"></span> </li>
      <li> Edit Profile </li>
     <!--  <li><a href="#">My Profile</a></li> -->	
    </ul>
  </div>
</div>
<!-- END PAGE HEADER--> 
<!-- BEGIN PAGE CONTENT-->
<div class="row-fluid">
<div class="span12">
<div class="tabbable tabbable-custom boxless">  
  <div class="tab-content">
    <div class="tab-pane active" id="tab_1">
      <div class="portlet box blue">
        <div class="portlet-title">
          <div class="caption"><i class="icon-reorder"></i> Edit Profile</div>
          <div class="tools"  style="display:none"> <a href="javascript:;" class="collapse"></a> <a href="#portlet-config" data-toggle="modal" class="config"></a> <a href="javascript:;" class="reload"></a> <a href="javascript:;" class="remove"></a> </div>
        </div>
        <div class="portlet-body form">
          <div style="color:#930"> <?php if(isset($_GET['msg'])){ echo htmlspecialchars($_GET['msg']); }?></div>
          <form action="" method="post" id="form_sample_2" class="form-horizontal" enctype="multipart/form-data">
          <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
            <div class="alert alert-error hide">
              <button class="close" data-dismiss="alert"></button>
              You have some form errors. Please check below. </div>
            <div class="alert alert-success hide">
              <button class="close" data-dismiss="alert"></button>
              Your form validation is successful! </div>
            
            <h3 style="color:#C33">Personal Details</h3>
           
            <div class="control-group">
              <label class="control-label">Username<span class="required">*</span></label>
              <div class="controls">
                <input type="text" name="username" data-required="1" value="<?php echo $db_member[0]['username']; ?>" class="span6 m-wrap required"/>
              </div>
            </div>
            <div class="control-group">
              <label class="control-label">Email Id<span class="required">*</span></label>
              <div class="controls">
                <input type="text" name="email" data-required="1" 
                        value="<?php echo $db_member[0]['email']; ?>" onchange="check_email(this.value);"
                         id="newemail" class="span6 m-wrap required email" />
              </div>
            </div>
            <div class="control-group">
              <label class="control-label">Password</label>
              <div class="controls">
                <input type="password" name="password" data-required="1" class="span6 m-wrap"/><br/>
                Leave blank in case of no change
              </div>
            </div>
            <div class="control-group">
              <label class="control-label">Image<span class="required"></span></label>
              <div class="controls">
                <input type="file" name="file" class="span6 m-wrap" style="color:black; border:none;" />
                <div style="padding-top:10px;">
                	<?php if($db_member[0]['image'] == "default_profile_pic.png" || $db_member[0]['image'] == "" || $db_member[0]['image'] == 'NULL'){?>
                		<div class="edit-photo"><img src="images/user_admin.png" alt="" id="Photo" style="width:30px"/> </div>
                	<?php }else{ ?>
                		<div class="edit-photo"><img src="images/admin_profile/profile_30/<?php echo $db_member[0]['image']; ?>" alt="" id="Photo" style="width:30px"/></div>
                	<?php } ?>
                </div>
              </div>
            </div>
            <div class="form-actions">
              <input type="submit" name="update" class="btn blue" value="Edit" >
              
              <!--<button type="submit" class="btn green">Validate</button>
                                <button type="button" class="btn">Cancel</button>--> 
              
            </div>
          </form>
          
          <!-- END FORM--> 
          
        </div>
      </div>
      
      <!-- END VALIDATION STATES--> 
      
    </div>   
    
    <!-- END PAGE CONTENT--> 
    
  </div>
  
  <!-- END PAGE CONTAINER--> 
  
</div>
