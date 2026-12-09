<?php
if ($_GET['id'] != '') {
    $strAction = 'E';
} else {
    $strAction = 'A';
}
if (isset($_POST['submit'])) 
    {
    if (trim($_POST['name']) != '' && trim($_POST['code']) != '') {
        $cond = "";
        if ($strAction == 'E') {
            $cond = " and ctr_id!='" . $_POST['ctr_id'] . "'";
        }
        $objData->getAll("select ctr_name from countries where ctr_name='" . ucfirst(trim($_POST['name'])) . "' " . $cond . "");
        $total = $objData->intTotalRows;
        if ($total == 0) {
            $var1 = "";
           /* if ($_FILES['ctr_pic']['name'] != '') {
                $allowed = array('gif', 'png', 'jpg', 'jpeg');
                $filename_chk = $_FILES['ctr_pic']['name'];
                $ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
                if (!in_array($ext, $allowed)) {
                    $objModule->redirect("./country_add.php");
                    $objModule->setMessage("Not valid image", "error");
                } else {
                    $filename1 = $_FILES['ctr_pic']['name'];
                    $image12 = str_replace(" ", "_", $filename1);
                    $var1 = time() . "_" . $image12;
                    $imageInformation = getimagesize($_FILES['ctr_pic']['tmp_name']);
                    $width = $imageInformation[0];
                    $height = $imageInformation[1];
                    if (move_uploaded_file($_FILES['ctr_pic']['tmp_name'], "../upload/country/" . $var1)) {
                        list($width, $height, $type, $attr) = getimagesize("../upload/country/" . $var1);
                        if ($width > 30 && $height > 30) {
                            $objImg = new SimpleImage();
                            $objImg->load("../upload/country/" . $var1);
                            $objImg->resize(30, 30);
                            $objImg->save("../upload/country/country_30/" . $var1);
                        } else {
                            $objImg = new SimpleImage();
                            $objImg->load("../upload/country/" . $var1);
                            $objImg->save("../upload/country/country_30/" . $var1);
                        }
                        if ($_REQUEST['hdnImage'] != '') {
                            $strDel = "../upload/country/" . $_REQUEST['hdnImage'];
                            $strDel1 = "../upload/country/country_30/" . $_REQUEST['hdnImage'];
                            unlink($strDel);
                            unlink($strDel1);
                        }
                        unset($objImg);
                        unset($_FILES['ctr_pic']['tmp_name']);
                    }
                }
            }*/
            $objData->setTableDetails('countries', 'ctr_id');
            $objData->setFieldValues('ctr_name', $_POST['name']);
            $objData->setFieldValues('ctr_code', $_POST['code']);
			$objData->setFieldValues('ctr_pid', $_POST['pcode']);
            //$objData->setFieldValues("rid",$_POST['cmbRegion']);
            //$objData->setFieldValues('ctr_scost', $_POST['ctr_scost']);
            //$objData->setFieldValues('fuel_cost', $_POST['fuel_cost']);    
            $objData->setFieldValues('ctr_status', $_POST['status']);
            if ($_FILES['ctr_pic']['name'] != '') {
                $objData->setFieldValues("ctr_image", $var1);
            }
            if ($strAction == 'E') {
                if ($_POST["delete_image"] == '1') {
                    $objData->setFieldValues("ctr_image", "");
                    $strDel1 = "../upload/country/" . $_REQUEST['hdnImage'];
                    $strDel11 = "../upload/country/country_30/" . $_REQUEST['hdnImage'];
                    unlink($strDel1);
                    unlink($strDel11);
                }
                $objData->setWhere("ctr_id='" . $_POST['ctr_id'] . "'");
                $objData->update();
            } else {
                $objData->insert();
            }
            $objModule->redirect('country_list.php');
        } else {
            $objModule->setMessage('Country name alredy exist', 'error');
        }
    } else {
        $objModule->setMessage('Fill all required field', 'error');
    }
}
if ($strAction == 'E') 
    {
    $con_det = $objData->getAll("SELECT * FROM countries where ctr_id = '" . $_GET['id'] . "'");
    $total = $objData->intTotalRows;
    //echo "<pre>";print_r($con_det);die;
    if ($total > 0) {
        $ctr_name = $con_det[0]['ctr_name'];
        $ctr_code = $con_det[0]['ctr_code'];
		$ctr_pcode = $con_det[0]['ctr_pid'];
        $ctr_scost = $con_det[0]['ctr_scost'];
        $fuel_cost = $con_det[0]['fuel_cost'];
        
        $ctr_pic = $con_det[0]['ctr_image'];
        $ctr_status = $con_det[0]['ctr_status'];
        $btn_nm = "Edit";
    } else {
        $objModule->redirect('country_list.php');
    }
} else {
    $ctr_name = $_POST['name'];
    $ctr_code = $_POST['code'];
	$ctr_pcode = $_POST['pcode'];
    $ctr_scost = $_POST['ctr_scost'];
    $fuel_cost = $_POST['fuel_cost'];
    $ctr_pic = $_POST['ctr_pic'];
    $ctr_status = $_POST['status'];
    $btn_nm = "Add";
}
$arrRegion =  $objModule->getAll("select * from tbl_region ORDER BY rname asc");
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    Add Country                    
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="country_list.php">List Country</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>Add Country</li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="country_list.php"><button id="sample_editable_1_new" class="btn green">
                                List Country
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
                        <div class="caption"><i class="icon-reorder"></i>Add Country</div>
                    </div>
                    <div class="portlet-body form">
                        <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal" enctype="multipart/form-data">
                        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                            <input type="hidden" name="hdnImage" value="<?php echo $ctr_pic; ?>" />
                            <input type="hidden" name="ctr_id" value="<?= $con_det[0]['ctr_id']; ?>">
<?= $objModule->getMessage(); ?>
                            <div class="alert alert-error hide">
                                <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                            </div> 
                            
<!--                            <div class="control-group">
                                <label class="control-label">Select Region</label>
                                <div class="controls">
                                    <select name="cmbRegion" class=" span6 m-wrap">
                                        <option value="0">-Select Region-</option>
                                        <?php foreach($arrRegion as $intKey=>$strValue):?>
                                            <option value="<?php echo $strValue['rid'];?>" <?php if($con_det[0]['rid']==$strValue['rid']): echo 'selected';endif; ?>><?php echo $strValue['rname']?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>                               
                            </div>-->
                            <div class="control-group">
                                <label class="control-label">Name<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="name" value="<?= $ctr_name; ?>" class="span6 m-wrap required"/>
                                </div>                               
                            </div>
                            <div class="control-group">
                                <label class="control-label">Country Code<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="code" value="<?= $ctr_code; ?>" class="span6 m-wrap required" maxlength="3"/>
                                </div>                               
                            </div>
                             <div class="control-group">
                                <label class="control-label">Mobile Code<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" name="pcode" value="<?= $ctr_pcode; ?>" class="span6 m-wrap required" maxlength="10"/>
                                </div>                               
                            </div>
<!--                            <div class="control-group">
                                <label class="control-label">Shipping Cost<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" id="ctr_scost"  name="ctr_scost" value="<?= $ctr_scost; ?>" class="span6 m-wrap required" maxlength="4"/>
                                </div>                               
                            </div>
                            
                            <div class="control-group">
                                <label class="control-label">Fuel Cost<span class="required">*</span></label>
                                <div class="controls">
                                    <input type="text" id="fuel_cost" name="fuel_cost" value="<?= $fuel_cost; ?>" class="span6 m-wrap required" />
                                </div>                               
                            </div>                    -->
                            
                            <div class="control-group">
                                <label class="control-label">Status</label>
                                <div class="controls">
                                    <select name="status" class="span6 m-wrap required">
                                        <option value="1" <?php if ($ctr_status == '1') { ?> selected="selected" <?php } ?>>Active</option>
                                        <option value="0" <?php if ($ctr_status == '0') { ?> selected="selected" <?php } ?>>Inctive</option>
                                    </select>
                                </div>                               
                            </div>
                            <?php /*  ?>
                            <div class="control-group">
                                <label class="control-label">Image</label>
                                <div class="controls">
                                    <input type="file" name="ctr_pic" id="ctr_pic" class="invalid_file" />
                                    <input type="hidden" name="delete_image" id="delete_image" value="0"><br/>
                                    <br/>
                                    <div class="edit-photo">
<?php if (file_exists("../upload/country/country_30/" . $ctr_pic) && $ctr_pic != ''): ?>
                                            <img id="list1" src="<?php echo "../upload/country/country_30/" . $ctr_pic; ?>" width="100" height="100" />
                                            <a id="link1"  href="javascript://" class="del-img-btn ajax" onclick="deleteImg('', '', 'list1', '', 'link1')"></a>
<?php endif; ?>
                                        <input type="hidden" id="delImg" value="0" name="delImg" />
                                        <img src="" id="list" class="img_hide" />
                                        <a id="link" style="display:none;" href="javascript://" class="del-img-btn" onclick="deleteImg('', '', 'list', '', 'link')"></a>
                                    </div>   
                                </div> 
                            </div><?php */ ?>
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
