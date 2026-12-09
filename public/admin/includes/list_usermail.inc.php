<?php 
$users = $objData->getAll("SELECT u_id,u_name,u_email,cn.ctr_name as cname FROM users tu INNER JOIN countries cn ON cn.ctr_id = tu.u_country where tu.u_status='1'");
?>
<div class="page-content">
    <!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    
    <!-- END SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    <!-- BEGIN PAGE CONTAINER-->   
    <form action="send_bulkmail.php" method="post">     
    <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->
        <div class="row-fluid">
            <div class="span12">
            
                <!-- BEGIN PAGE TITLE & BREADCRUMB-->
                <h3 class="page-title">
                   Bulk Email
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Bulk Email
                    </li>
                    <div class="btn-group" style="float:right; margin-top:-7px;">
                   	 <a href="javascript:;"><input type="submit" class="btn green" name="send_email" value="Send mail" onclick="return check_validate()"></a>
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
                        <div class="caption"><i class="icon-globe"></i>Select user</div>                        
                    </div>
                    <div class="portlet-body">
                   <?= $objModule->getMessage(); ?>
                      <!-- <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1"> -->
                        <table class="table table-striped table-bordered table-hover table-full-width" id="">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th width="25px"><input type="checkbox" name="chk_all" id="chk_all" value="" checked="checked" /></th>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>Country</th>
                                </tr>
                            </thead>                             
                            <tbody>
                            <?php foreach($users as $intKey=>$strValue): ?>                             
                                <tr class="odd gradeX">
                                	<td><?= $intKey+1; ?></td>
                                    <td><input type="checkbox" class="chk_email1" name="chk_email[]" checked="checked"  value="<?= $strValue['u_email'];?>" /></td>                                    <td><?= $strValue['u_name'];?></td>
                                    <td><?= $strValue['u_email'];?></td>
                                    <td><?= $strValue['cname'];?></td>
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
</div>
