<?php 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']))
{
	$objData->getAll("delete from countries where ctr_id = '".(int)$_POST['id']."'");
	$objModule->redirect('country_list.php');	
}
$country = $objData->getAll("select ctr_id,ctr_name,ctr_code,ctr_pid, case ctr_status when '1' then 'Active' else 'Inactive' end as ctr_status from countries order by ctr_name");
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
                   Country list
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Country list
                    </li>
                    <div class="btn-group" style="float:right; margin-top:-7px;">
                    <a href="country_add.php"><button id="sample_editable_1_new" class="btn green">
                    Add New <i class="icon-plus"></i>
                    </button></a>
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
                        <div class="caption"><i class="icon-globe"></i>Country list</div>
                        
                    </div>
                    
                    <div class="portlet-body">
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="display:none"></th>
                                    <th width="25px">#</th>
                                    <th>Country Name</th>
                                    <th>Country Code</th>
                                    <th>Mobile Code</th>
                                    <th>Status</th>
                                    <th>Manage</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $i=1; foreach($country as $values) { ?>
                                <tr class="odd gradeX">
                                	<td style="display:none"></td>
                                    <td><?= $i;?></td>
                                    <td><?= $values['ctr_name'];?></td>
                                    <td><?= $values['ctr_code'];?></td>
                                    <td><?= $values['ctr_pid'];?></td>
                                    <td><?php if($values['ctr_status']=="Active"){ echo '<a href="javascript:;" class="btn mini green">'."Active".'</a>';}else { echo '<a href="#" class="btn mini orange">'."Inactive".'</a>';} ?></td>
                                    <td><a href="country_add.php?id=<?= $values['ctr_id'];?>" class="btn mini purple"><i class="icon-edit"></i></a>
                                   <a href="javascript:;" onclick="doYouWantTo('<?= $values['ctr_id'];?>')" class="btn mini red"><i class="icon-trash"></i></a></td>                                </tr>
                                <? $i++; }?>                              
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
	function doYouWantTo(id){ pcgPost('country_list.php', id); }
</script>

