<?php
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])){
    $objData->getAll("DELETE from tbl_category where c_id = '".(int)$_POST['id']."'");  // Delete from User Table
    $objModule->redirect('cat_list.php');  
}
$db_member = $objData->getAll("select * from tbl_category ");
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
                   Exhibition Hall
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Exhibition Hall
                    </li>
                    <div class="btn-group" style="float:right; margin-top:-7px;">
                         <a href="cat_csv.php" style="margin-right:5px;">
                            <button id="sample_editable_1_new" class="btn green">
                                Upload csv <i class="icon-plus"></i>
                                </button></a>
                    <a href="cat_add.php"><button id="sample_editable_1_new" class="btn green">
                    Add New <i class="icon-plus"></i>
                    </button></a>
                    </div>
                </ul>
            </div>
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-globe"></i>Exhibition Hall list</div>
                    </div>
                    <div class="portlet-body">
                        <?php echo $objModule->getMessage();?>
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="display:none"></th>
                                    <th width="25px">#</th>
                                    <th>Name</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th width="150px">Manage</th>
                                </tr>
                            </thead>                             
                            <tbody>
                            <?php foreach($db_member as $intKey=>$strValue): ?>
                                <tr class="odd gradeX">
                                    <td style="display:none"></td>
                                    <td><?php echo $intKey+1;?></td>
                                    <td><?php echo $strValue['c_name'];?></td>
                                    <?php
                                    if($strValue['c_img']!='')
                                    {
                                        ?>
                                        <td><img src="../upload/cat_pic/thumb/<?php echo $strValue['c_img']; ?>" height="67" width="67"></td>
                                    <?php
                                    }
                                    else{
                                        ?>
                                        <td><img src="../upload/cat_pic/thumb/default_cat.png" height="67" width="67"></td>
                                    <?php
                                    }
                                    ?>

                                    <td><?php if($strValue['c_status']=="1"){ echo '<a href="javascript:;" class="btn mini green">'."Active".'</a>';}else { echo '<a href="#" class="btn mini orange">'."Inactive".'</a>';} ?></td>
                                    <td><a href="cat_add.php?id=<?php echo $strValue['c_id']; ?>" class="btn mini purple"><i class="icon-edit"></i></a>
                                      <a href="javascript:;" onclick="doYouWantTo('<?php echo $strValue['c_id'];?>')" class="btn mini red"><i class="icon-trash"></i></a></td> </tr>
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
	function doYouWantTo(id){ pcgPost('cat_list.php', id); }
</script>
<style>
.size
{
	width:50px;
	height:50px;
}
</style>