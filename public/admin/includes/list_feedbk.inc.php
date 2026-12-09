<?php
$arrData = $objData->getAll("SELECT f.*,tu.u_name,ft.ftype as f_type FROM tbl_feedbk f
                                    LEFT JOIN users tu ON tu.u_id = f.uid
									LEFT JOIN tbl_feedbktype as ft ON ft.fid=f.ftype 
                                     ORDER BY f.id DESC");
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
                   Feedback
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Feedback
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
                        <div class="caption"><i class="icon-globe"></i>Feedback</div>                        
                    </div>
                    <div class="portlet-body">
                   <?php  $objModule->getMessage(); ?>
                      <!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1"> -->
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th width="25px">#</th>
                                    <th>Feedback</th>
                                    <th>Feedback Type</th>
                                    <th>User Name</th>
                                    <th>Date</th>
                                </tr>
                            </thead>                             
                            <tbody>
                            <?php foreach($arrData as $intKey=>$strValue): ?>                             
                                <tr class="odd gradeX">
                                    <td><?= $intKey+1;?></td>                                    
                                    <td><?php echo $strValue['comment'];?></td>
                                    <td><?php echo $strValue['f_type'];?></td>
                                    <td><?php echo ucfirst($strValue['u_name']);?></td>
                                    <td><?php echo date("d M Y h:i A",strtotime($strValue['cdate'])) ?></td>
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
