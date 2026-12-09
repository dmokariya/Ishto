<?php
if ($_GET['id'] != '') {
    $strAction = 'E';
} else {
    $strAction = 'A';
}
if (isset($_POST['submit'])) 
{
    if (trim($_POST['msg']) != '' && trim($_POST['status']) != '') {
		$objData->setTableDetails('tbl_brdcastmsg', 'id');
		$objData->setFieldValues('msg', $_POST['msg']);
		$objData->setFieldValues('status', $_POST['status']);
		$objData->setFieldValues('cdate', date("Y-m-d H:i:s"));
		if ($strAction == 'E') {
			$objData->setWhere("id='" . $_POST['mid'] . "'");
			$objData->update();
		} else {
			$objData->insert();
		}
		$objModule->redirect('bmsg_list.php');
    } else {
        $objModule->setMessage('Fill all required field', 'error');
    }
}
if ($strAction == 'E') 
    {
    $con_det = $objData->getAll("SELECT * FROM tbl_brdcastmsg where id = '" . $_GET['id'] . "'");
    $total = $objData->intTotalRows;
    if ($total > 0) {
		$id= $con_det[0]['id'];
        $msg= $con_det[0]['msg'];
        $status = $con_det[0]['status'];
        $btn_nm = "Edit";
    } else {
        $objModule->redirect('bmsg_list.php');
    }
} else {
    $msg = $_POST['msg'];
    $status = $_POST['status'];
    $btn_nm = "Add";
}
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    Add Message                    
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="bmsg_list.php">List Message</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>Add Message</li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="bmsg_list.php"><button id="sample_editable_1_new" class="btn green">
                                List Message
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
                        <div class="caption"><i class="icon-reorder"></i>Add Message</div>
                    </div>
                    <div class="portlet-body form">
                        <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal" enctype="multipart/form-data">
                        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                            <input type="hidden" name="mid" value="<?= $con_det[0]['id']; ?>">
<?= $objModule->getMessage(); ?>
                            <div class="alert alert-error hide">
                                <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                            </div> 
                            <div class="control-group">
                                <label class="control-label">Message<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="msg" value="<?= $msg; ?>" class="span6 m-wrap required"/>
                                </div>                               
                            </div>
                            <div class="control-group">
                                <label class="control-label">Status</label>
                    <div class="controls">
                        <select name="status" class="span6 m-wrap required">
                            <option value="1" <?php if ($status == '1') { ?> selected="selected" <?php } ?>>Active</option>
                            <option value="0" <?php if ($status == '0') { ?> selected="selected" <?php } ?>>Inctive</option>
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
