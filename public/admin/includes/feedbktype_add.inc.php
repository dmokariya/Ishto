<?php
if ($_GET['id'] != '') {
    $strAction = 'E';
} else {
    $strAction = 'A';
}
if (isset($_POST['submit'])) 
    {
    if (trim($_POST['name']) != '' && trim($_POST['fstatus']) != '') {
        $cond = "";
        if ($strAction == 'E') {
            $cond = " and fid!='" . $_POST['fid'] . "'";
        }
        $objData->getAll("select ftype from tbl_feedbktype where 	ftype='" . ucfirst(trim($_POST['name'])) . "' " . $cond . "");
        $total = $objData->intTotalRows;
        if ($total == 0) {
            $objData->setTableDetails('tbl_feedbktype', 'fid');
            $objData->setFieldValues('ftype', $_POST['name']);
            $objData->setFieldValues('fstatus', $_POST['fstatus']);
            if ($strAction == 'E') {
                $objData->setWhere("fid='" . $_POST['fid'] . "'");
                $objData->update();
            } else {
                $objData->insert();
            }
            $objModule->redirect('feedbktype_list.php');
        } else {
            $objModule->setMessage('Type alredy exist', 'error');
        }
    } else {
        $objModule->setMessage('Fill all required field', 'error');
    }
}
if ($strAction == 'E') 
    {
    $con_det = $objData->getAll("SELECT * FROM tbl_feedbktype  where fid = '" . $_GET['id'] . "'");
    $total = $objData->intTotalRows;
    //echo "<pre>";print_r($con_det);die;
    if ($total > 0) {
        $ftype = $con_det[0]['ftype'];
        $fstatus = $con_det[0]['fstatus'];
        $fid = $con_det[0]['fid'];
        $btn_nm = "Edit";
    } else {
        $objModule->redirect('feedbktype_list.php');
    }
} else {
    $ftype = $_POST['name'];
    $fstatus = $_POST['fstatus'];
    $fid = $_POST['fid'];
    $btn_nm = "Add";
}
//$arrRegion =  $objModule->getAll("select * from tbl_region ORDER BY rname asc");
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    Feedback Type                   
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="feedbktype_list.php">Feedback Type</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>Add Feedback Type</li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="feedbktype_list.php"><button id="sample_editable_1_new" class="btn green">
                                List Feedback Type
                            </button></a>
                    </div>
                </ul>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-reorder"></i>Add Feedback Type</div>
                    </div>
                    <div class="portlet-body form">
                        <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal" enctype="multipart/form-data">
                        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                            <input type="hidden" name="fid" value="<?= $fid; ?>">
<?= $objModule->getMessage(); ?>
                            <div class="alert alert-error hide">
                                <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                            </div>
                            <div class="control-group">
                                <label class="control-label">Type<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="name" value="<?= $ftype; ?>" class="span6 m-wrap required"/>
                                 </div>                               
                             </div>
                            <div class="control-group">
                                <label class="control-label">Status</label>
                                <div class="controls">
                                    <select name="fstatus" class="span6 m-wrap required">
                                        <option value="1" <?php if ($fstatus == '1') { ?> selected="selected" <?php } ?>>Active</option>
                                        <option value="0" <?php if ($fstatus == '0') { ?> selected="selected" <?php } ?>>Inctive</option>
                                    </select>
                                </div>                               
                            </div>
                            <div class="form-actions">
                                <input type="submit" name="submit" class="btn blue" value="<?= $btn_nm; ?>">
                            </div>
                        </form>
                        <!-- END FORM-->
                    </div>
                </div>
                <!-- END VALIDATION STATES-->
            </div>
        </div>
        <!-- END PAGE CONTENT-->         
    </div>
    <!-- END PAGE CONTAINER-->
</div>
<script type="text/javascript">
    jQuery(document).ready(function(){
        jQuery("#ctr_scost").blur(function(){
           var intCost = parseFloat(jQuery.trim(jQuery("#ctr_scost").val()));
           var intFuelCost = 0;
           if(intCost!='')
           {
               intFuelCost = (intCost * 16.5)/100;
               jQuery("#fuel_cost").val(intFuelCost);
           }
        });
    });
</script>    
