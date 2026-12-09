<?php
$itm_path1 = "../upload/subcat_img/";
$itm_path30 = "../upload/subcat_img/thumb/";
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])){
    $user_img =$objData->getAll("SELECT * from tbl_item where i_id = '".(int)$_POST['id']."'");
    if($user_img[0]['i_image'] != ''){
        $strDel4 = $itm_path1.$user_img[0]['i_image'];
        $strDel5 = $itm_path30.$user_img[0]['i_image'];
        unlink($strDel4);
        unlink($strDel5);
    }
    $objData->getAll("DELETE from tbl_item where i_id = '".(int)$_POST['id']."'");  
    $objModule->redirect('subcat_list.php');
}
$db_uitem = $objData->getAll("SELECT s.*,c.c_name FROM tbl_subcat AS s LEFT JOIN tbl_category AS c ON c.c_id=s.i_catid");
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
                    Discussion room
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home </a>
                        <i class="icon-angle-right"></i>
                    </li>

                    <li>
                        <?php if($_GET['sid']){ ?>Swap Request <?php } else{ ?>Discussion room <?php } ?>
                    </li>
                    <div class="btn-group" style="float:right; margin-top:-7px;">
                        <a href="subcat_csv.php" style="margin-right:5px;">
                            <button id="sample_editable_1_new" class="btn green">
                            Upload csv <i class="icon-plus"></i>
                            </button></a>
                        <a href="subcat_add.php"><button id="sample_editable_1_new" class="btn green">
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
                    <div class="caption"><i class="icon-globe"></i>Discussion room List</div>
                    <div class="tools">
                        <a href="javascript:;" class="reload"></a>
                        <a href="javascript:;" class="remove"></a>
                    </div>
                </div>
                <div class="portlet-body">
                <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                <thead>
                <tr>
                    <th>Exhibition Hall</th>
                    <th>Discussion room</th>
                    <?php /* ?><th class="hidden-480" width="125">Description</th><?php */ ?>
                    <th class="hidden-480">Image</th>
                    <th class="hidden-480">Status</th>
                    <th class="hidden-480">Manage</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($db_uitem as $intKey=>$strValue): ?>   
                <tr>
                    <td><?php echo $strValue['c_name'];?></td>
                     <td><?php echo $strValue['i_subctname'];?></td>
                    <?php /* ?><td><?php echo $strValue['i_desc'];?></td><?php */ ?>
                    <td class="hidden-480"><?php
                    if($strValue['i_image'] != "" && file_exists($itm_path30.$strValue['i_image'])){?>
                        <img src="<?php echo $itm_path30.$strValue['i_image']; ?>" alt="" id="Photo" style="width:50px"/>
                    <?php }else{ //echo "No image available";?>
                        <img src="<?php echo $itm_path30.'default_cat.png'; ?>" alt="" id="Photo" style=""/>
                    <?php } ?>
                    </td>
                    <td class="hidden-480"><?php if($strValue['i_status']=="1"){ echo '<a href="javascript:;" class="btn mini green">'."Active".'</a>';}else { echo '<a href="#" class="btn mini orange">'."Inactive".'</a>'; } ?></td>
                    <td class="hidden-480"><a href="subcat_add.php?id=<?php echo $strValue['i_id']; ?>" class="btn mini purple"><i class="icon-edit"></i></a>
                    <a href="javascript:;" onclick="doYouWantTo('<?php echo $strValue['i_id'];?>')" class="btn mini red"><i class="icon-trash"></i></a></td>
                </tr>
                <?php endforeach; ?>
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
    function doYouWantTo(id){ pcgPost('subcat_list.php', id); }
</script>
<style>
    .size
    {
        width:50px;
        height:50px;
    }
</style>