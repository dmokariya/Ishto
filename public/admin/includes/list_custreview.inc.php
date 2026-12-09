<?php
$arrData = $objData->getAll("SELECT * FROM tbl_review WHERE 1 ORDER BY re_id DESC");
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
                   Customer Review
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Customer Review
                    </li>
<!--                    <div class="btn-group" style="float:right; margin-top:-7px;">
                   	    <a href="javascript:;"><input type="submit" class="btn green" name="btnststus" value="Active" onclick="return check_validate()"> <input type="submit" class="btn green" name="btnststus" value="Inactive" onclick="return check_validate()"></a>
                    </div>-->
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
                        <div class="caption"><i class="icon-globe"></i>Customer Review</div>                        
                    </div>
                    <div class="portlet-body">
                   <?php  $objModule->getMessage(); ?>
                      <!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1"> -->
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <?php /* ?><th width="25px"><input type="checkbox" name="chk_all" id="chk_all" value=""  /></th><?php */ ?>
                                    <th width="25px">#</th>
                                    <th width="350px">Comment</th>
                                    <th>From User</th>
                                    <th>To</th>
                                    <th>Quality</th>
                                    <th>Quantity</th>
                                    <th>Responce</th>
                                    <th>Avarage </th>
                                    <th>Date</th>
                                </tr>
                            </thead>                             
                            <tbody>
                            <?php foreach($arrData as $intKey=>$strValue): ?>                             
                                <tr class="odd gradeX">
                                    <?php /* ?><td><input type="checkbox" class="chk_email1" name="chk_email[]"  value="<?= $strValue['r_id'];?>" /></td>                 <?php */ ?>  
                                    <td><?= $intKey+1;?></td>                 
                                    <td><?php echo $strValue['re_text'];?></td>
                                    <td>
                                    	<?php
											$uid = $strValue['re_from'];
											$seluser = $objData->getAll("SELECT * FROM users WHERE u_id='".$uid."'");
											echo $seluser[0]['u_name'];
										?>
                                    </td>
                                    <td>
                                    	<?php
											$uid = $strValue['re_to'];
											$seluser = $objData->getAll("SELECT * FROM users WHERE u_id='".$uid."'");
											echo $seluser[0]['u_name'];
										?>
                                    </td>
                                    <td><?php echo round($strValue['re_quality'],4);?></td>
                                    <td><?php echo round($strValue['re_quanity'],4);?></td>
                                    <td><?php echo round($strValue['re_resp'],4);?></td>
                                    <td><?php echo round($strValue['re_avg'],4);?></td>
                                    <td><?php echo date("d M Y h:i A",strtotime($strValue['re_date'])) ?></td>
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
