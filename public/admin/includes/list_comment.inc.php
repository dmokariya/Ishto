<?php 
$strSql = "SELECT  trc.*,tu.u_name,tr.title
                FROM tbl_review tr
                    INNER JOIN tbl_review_comment trc  ON tr.r_id =  trc.rid
                    LEFT  JOIN users tu ON tu.u_id = trc.uid
           GROUP BY trc.id";
$arrData = $objData->getAll($strSql);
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
                   Comment List
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                      Comment List
                    </li>
                    <div class="btn-group" style="float:right; margin-top:-7px;">
<!--                    <a href="country_add.php"><button id="sample_editable_1_new" class="btn green">
                    Add New <i class="icon-plus"></i>
                    </button></a>-->
                </div>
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
                        <div class="caption"><i class="icon-globe"></i>Comment List</div>
                    </div>
                    <div class="portlet-body">
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="display:none"></th>
                                    <th width="25px">#</th>
                                    <th>User Name</th>
                                    <th>Review</th>
                                    <th>Comment</th>
                                </tr>
                            </thead>
                             
                            <tbody>
                            <?php foreach($arrData as $intKey=>$strValue) { ?>
                                <tr class="odd gradeX">
                                    <td style="display:none"></td>
                                    <td><?php echo $intKey+1;?></td>
                                    <td><?php echo $strValue['u_name'];?></td>
                                    <td><?php echo $strValue['title'];?></td>
                                    <td><?php echo $strValue['comment'];?></td>
                                <?php }?>                              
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