<?php
$arrData = $objData->getAll("SELECT i.*,u.u_name,u.u_image,c.c_name,s.i_subctname FROM tbl_item i
                                    LEFT JOIN users u ON u.u_id = i.i_userid
									LEFT JOIN tbl_category as c ON c.c_id=i.i_catid
									LEFT JOIN tbl_subcat as s ON s.i_id=i.i_subct 
                                     ORDER BY i.i_id DESC");
									 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']))
{
	
	$selitems = $objData->getAll("SELECT * FROM tbl_item WHERE i_id='".(int)$_POST['id']."'");
	for ($img = 1; $img <= 5; $img++) {
		if($selitems[0]["img".$img] != "default.png" && file_exists("../upload/itm_image/".$selitems[0]["img".$img])){
			$strDel = "../upload/itm_image/".$selitems[0]["img".$img];
			unlink($strDel);
		}
		$delitm = $objData->getAll("DELETE FROM tbl_item WHERE i_id='".$selitems[0]['i_id']."'");
	}
	$objModule->redirect('list_product.php');	
}									 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rid']) && isset($_POST['intStatus']))
{
    $objData->setTableDetails("tbl_review","r_id");
    if((int)$_POST['intStatus']==0)
    {
        $objData->setFieldValues("status",1);
    }
    else
    {
        $objData->setFieldValues("status",0);
    }
    $objData->setWhere("r_id = '".(int)$_POST['rid']."'");
    $objData->update();
    $objModule->redirect("./list_custreview.php");
}
?>
<div class="page-content">
    <!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    <!-- END SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    <!-- BEGIN PAGE CONTAINER-->   
    <form action="chng_status.php" method="post">     
    <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN PAGE TITLE & BREADCRUMB-->
                <h3 class="page-title">
                   Product
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Product List
                    </li>
                </ul>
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
                        <div class="caption"><i class="icon-globe"></i>Product List</div>                        
                    </div>
                    <div class="portlet-body">
                   <?php  $objModule->getMessage(); ?>
                      <!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1"> -->
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th width="25px">#</th>
                                    <th>Name</th>
                                    <th>User Name</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Manage</th>
                                </tr>
                            </thead>                             
                            <tbody>
                            <?php foreach($arrData as $intKey=>$strValue): ?>                             
                                <tr class="odd gradeX">
                                    <td><?= $intKey+1;?></td>  
                                    <td><?php echo stripslashes(ucfirst($strValue['i_name']));?></td>
                                    <td><?php echo $strValue['u_name'];?></td>
                                    <td><?php echo $strValue['c_name'];?></td>
                                    <td><?php echo $strValue['i_subctname'];?></td>
                                    <td><?php echo date("d M Y",strtotime($strValue['i_crdate'])) ?></td>
                                    <td><?php if($strValue['i_status']=="1"){ echo '<a href="javascript:;" class="btn mini green">'."Active".'</a>';}else { echo '<a href="#" class="btn mini orange">'."Inactive".'</a>'; } ?></td>
                                    <td><a href="view_product.php?id=<?php echo $strValue['i_id'];?>" class="btn mini purple"><i class="icon-edit"></i></a>
                                     <a href="javascript:;" onclick="doYouWantTo('<?php echo $strValue['i_id'];?>')" class="btn mini red"><i class="icon-trash"></i></a>
                                  </td>
                                </tr>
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

<script type="text/javascript">
    function changeStatus(intReview,intStatus)
    {
        pcgPostFields('list_custreview.php', {rid: intReview, intStatus: intStatus}, 'Are you sure want to change status ?');
        return false;
    }
</script>
<script type="text/javascript">
	function doYouWantTo(id){ pcgPost('list_product.php', id); }
	
	
</script>