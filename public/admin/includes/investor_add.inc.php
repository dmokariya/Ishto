<?php
if (isset($_REQUEST['submit'])) 
    {
  
		
		 $objData->setTableDetails("tbl_investor", "i_id");
		 $objData->setFieldValues("i_fname",$_REQUEST['fname']);
		 $objData->setFieldValues("i_lname",$_REQUEST['lname']);
		 $objData->setFieldValues("i_subject", $_REQUEST['subject']);
		 $objData->setFieldValues("i_mobile", $_REQUEST['mobile']);
		 $objData->setFieldValues("i_description", $_REQUEST['description']);
		 
		$objData->setWhere("i_id = '" . $_GET['id'] . "'");
		$objData->update();
		$objModule->redirect("./investor_list.php");

}
$arrRegion =  $objModule->getAll("select * from tbl_investor where i_id='".$_GET['id']."'");
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    Investor                   
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="investor_list.php">Investor</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>Investor</li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="investor_list.php"><button id="sample_editable_1_new" class="btn green">
                                List Investor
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
                        <div class="caption"><i class="icon-reorder"></i>Edit Investor</div>
                    </div>
                    <div class="portlet-body form">
                        <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal" enctype="multipart/form-data">
                        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                            <input type="hidden" name="fid" value="<?php echo $arrRegion[0]['i_id']; ?>">
<?= $objModule->getMessage(); ?>
                            <div class="alert alert-error hide">
                                <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                            </div>
                            <div class="control-group">
                                <label class="control-label">FirstName<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="fname" value="<?php echo $arrRegion[0]['i_fname']; ?>" class="span6 m-wrap required" onkeypress="return onlyAlphabets(event,this);"/>
                                 </div>                               
                             </div>
                             <div class="control-group">
                                <label class="control-label">LastName<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="lname" value="<?php echo $arrRegion[0]['i_lname']; ?>" class="span6 m-wrap required" onkeypress="return onlyAlphabets(event,this);"/>
                                 </div>                               
                             </div>
                             <div class="control-group">
                                <label class="control-label">Subject<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="subject" value="<?php echo $arrRegion[0]['i_subject']; ?>" class="span6 m-wrap required"/>
                                 </div>                               
                             </div>
                             <div class="control-group">
                                <label class="control-label">Email<span class="required">*</span></label>
                                <div class="controls">
                                    <input readonly="readonly" type="text" name="email" value="<?php echo $arrRegion[0]['i_email']; ?>" class="span6 m-wrap"/>
                                 </div>                               
                             </div>
                             <div class="control-group">
                                <label class="control-label">Mobile No<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="mobile" maxlength="11" value="<?php echo $arrRegion[0]['i_mobile']; ?>" class="span6 m-wrap required phone" onkeypress="return isNumber(event);"/>
                                 </div>                               
                             </div>
                             <div class="control-group">
                                <label class="control-label">Description<span class="required">*</span></label>
                                <div class="controls">
                                    <textarea name="description" class="required" style="width: 415px; height: 59px;"><?php echo $arrRegion[0]['i_description']; ?></textarea>
                                 </div>                               
                             </div>
                           
                            <div class="form-actions">
                                <input type="submit" name="submit" class="btn blue" value="Edit">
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
