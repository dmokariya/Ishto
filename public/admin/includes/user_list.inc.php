<?php 
// Deleting a user also removes everything they own, so it only runs as a confirmed post.
if($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['id']) || isset($_POST['spam'])))
{
	$blnSpam = isset($_POST['spam']);
	$suid = $blnSpam ? (int)$_POST['spam'] : (int)$_POST['id'];
	$selusr = $objData->getAll("SELECT * FROM users WHERE u_id='".$suid."'");
	$selblkusr = $objData->getAll("DELETE FROM block_user WHERE By_User='".$suid."' OR To_User ='".$suid."'");
	$selflwr = $objData->getAll("DELETE FROM tbl_follower WHERE frm_uid='".$suid."' OR to_uid ='".$suid."'");
	$selblkusr = $objData->getAll("DELETE FROM tbl_feedbk WHERE uid='".$suid."'");
	$selitems = $objData->getAll("SELECT * FROM tbl_item WHERE i_userid='".$suid."'");
	foreach($selitems AS $valitm){
		for ($img = 1; $img <= 5; $img++) {
			if($valitm["img".$img] != "default.png" && file_exists("../upload/itm_image/".$valitm["img".$img])){
				$strDel = "../upload/itm_image/".$valitm["img".$img];
				unlink($strDel);
			}
		}
		$delitm = $objData->getAll("DELETE FROM tbl_item WHERE i_id='".(int)$valitm['i_id']."'");
	}
	$delnoti = $objData->getAll("DELETE FROM tbl_notification WHERE noti_from='".$suid."' OR noti_to ='".$suid."'");
	$delrev = $objData->getAll("DELETE FROM tbl_review WHERE re_from='".$suid."' OR re_to ='".$suid."'");
	$proimg = $selusr[0]['u_image'];
	$covimg = $selusr[0]['cover_img'];
	$strDel = "../upload/user_img/".$proimg;
	$strDel1 = "../upload/user_img/profile_30/" . $proimg;
	if($proimg != "" && $proimg != "default_pic.png" && file_exists($strDel)){
		unlink($strDel);
		unlink($strDel1);
	}
	$strcovr = "../upload/cover_img/".$covimg;
	if($covimg != "" && $covimg != "default_cover.png" && file_exists($strcovr)){
		unlink($strcovr);
	}
	$selcomp = $objData->getAll("SELECT * FROM tbl_companydet WHERE u_id='".$suid."'");
	$compimg = $selcomp[0]['img'];
	$strcomp = "../upload/company/".$compimg;
	if($compimg != "" && $compimg != "default_cover.png" && file_exists($strcomp)){
		unlink($strcomp);
	} 
	$delcomp = $objData->getAll("DELETE FROM tbl_companydet WHERE u_id='".$suid."'");
	$delitm = $objData->getAll("DELETE FROM users WHERE u_id='".$suid."'");
	if($blnSpam){
		$updtspam = $objData->getAll("UPDATE tbl_spam SET status='1' WHERE `to`='".$suid."'"); 
	}
	$objModule->redirect('user_list.php');
}
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : '';
$sort_cond = "";
if($sort == '0')
{
    $sort_cond = " WHERE tu.u_status='0'";  
}
if($sort == '1')
{
	$sort_cond = " WHERE tu.u_status='1'";	
}
$arrUser = $objData->getAll("SELECT u_id,u_name,u_uniqid,u_firstnm,u_lastnm,u_email,u_phone,cn.ctr_name as cname,u_image,u_addr, CASE u_status WHEN 0 THEN 'Inactive' ELSE 'Active' END AS status FROM users tu LEFT JOIN countries cn ON cn.ctr_id = tu.u_country ".$sort_cond." ORDER BY u_id DESC");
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
                <!-- BEGIN PAGE TITLE & BREADCRUMB-->
                <h3 class="page-title">
                   Users
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Users
                    </li>
                    <div class="btn-group" style="float:right; margin-top:-7px;">
                    <a href="user_add.php"><button id="sample_editable_1_new" class="btn green">
                    Add New <i class="icon-plus"></i>
                    </button></a>
                </div>
                </ul>
                Sort user
                <select onchange="sort_user(this.value)">
                	<option value="">All</option>
                	<option value="1" <?php echo ($sort=='1') ? 'selected="selected"' : "";  ?>>Active</option>
                    <option value="0" <?php echo ($sort=='0') ? 'selected="selected"' : "";  ?>>Inactive</option>
                </select>
                <!-- END PAGE TITLE & BREADCRUMB-->
            </div>
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
               
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-globe"></i>User list</div>
                    </div>
                    
                    <div class="portlet-body">
                        <?php echo $objModule->getMessage();?>
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="display:none"></th>
                                    <th width="25px">#</th>
                                    <th>User ID</th>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Country</th>
                                    <th>Report to spam</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                             
                            <tbody>
                            <?php foreach($arrUser as $intKey=>$strValue): ?>
                                <tr class="odd gradeX">
                                    <td style="display:none"></td>
                                    <td><?php echo $intKey+1; ?></td> 
                                    <td><?php echo strtoupper($strValue['u_uniqid']); ?></td>
                                    <td><?php echo $strValue['u_name'];?></td>
                                    <td><?php echo ucfirst($strValue['u_firstnm'])." ".ucfirst($strValue['u_lastnm']);?></td>
                                    <td><?php echo $strValue['u_email'];?></td>
                                    <td><?php echo $strValue['cname'];?></td>
                                    <td>
                                    	<?php
											$blklist = $objData->getAll("SELECT count(s.id) AS blkid FROM tbl_spam as s RIGHT JOIN users AS u ON u.u_id=s.by WHERE s.`to`='".$strValue['u_id']."'");
											if($blklist[0]['blkid'] > 0){ echo $blklist[0]['blkid'];}else{ echo "None"; }
										?>
                                    </td>
                                    <td><?php if($strValue['status']=="Active"){ echo '<a href="javascript:;" class="btn mini green">'."Active".'</a>';}else { echo '<a href="#" class="btn mini orange">'."Inactive".'</a>'; } ?></td>
                                    <td><a href="user_add.php?id=<?php echo $strValue['u_id'];?>" class="btn mini purple"><i class="icon-edit"></i></a>
                                   <a href="javascript:;" onclick="doYouWantTo('<?php echo $strValue['u_id'];?>')" class="btn mini red"><i class="icon-trash"></i></a></td></tr>
                                <?php endforeach;?>                              
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
        <!-- END PAGE CONTENT-->
    </div>
    <!-- END PAGE CONTAINER-->
</div>
<script type="text/javascript">
	function doYouWantTo(id){
	  pcgPost('user_list.php', id, 'Delete this user and every product, review and follow they own?');
	  return false;
	}
	
	function sort_user(sorting)
	{
		window.location.href = 'user_list.php?sort='+sorting;
	}
</script>