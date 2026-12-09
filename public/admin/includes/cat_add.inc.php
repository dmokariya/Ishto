<?php
$strAction = ($_GET['id'] != '') ? 'E' : 'A';
$img_path1 = "../upload/cat_pic/";
$img_path30 = $img_path1."/thumb/";
if (isset($_POST['submit'])) 
{
    $strCond="";
    if($strAction=='E')    
        $strCond = " AND c_id != '".$_REQUEST['hdnId']."'";
        $arrExist  = $objData->getAll("tbl_category",array("*"),"c_name = '".$_REQUEST['c_name']."' ".$strCond."");
        $intToatal  = $objData->intTotalRows;
    if($intToatal==0){
        $objData->setTableDetails("tbl_category", "c_id");
        if($_FILES['c_img']['tmp_name'] != ''){
            $var1 = "";
            $allowed =  array('gif','png' ,'jpg', 'jpeg'); 
            $filename_chk = $_FILES['c_img']['name'];
            $ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
            if(!in_array($ext,$allowed)){
                $objModule->setMessage("Not valid image","error");    
                $objModule->redirect("./cat_add.php");
            }else{
                $filename1 = $_FILES['c_img']['name'];
                $image121 = str_replace( " ", "_", $filename1 );
				$image12 = stripslashes($image121);
                $var1 = time()."_".$image12;
                $imageInformation = getimagesize($_FILES['c_img']['tmp_name']);      
                $width = $imageInformation[0];
                $height = $imageInformation[1]; 
                if(move_uploaded_file($_FILES['c_img']['tmp_name'],$img_path1.$var1)){
                    list($width, $height, $type, $attr) = getimagesize($img_path1.$var1);
                    if($width > 50 || $height > 50){                               
                        $objImg = new SimpleImage();
                        $objImg->load($img_path1.$var1);
                        $objImg->resize(50,50);
                        $objImg->save($img_path30.$var1);
                    }else{
                        $objImg = new SimpleImage();
                        $objImg->load($img_path1.$var1);
                        $objImg->save($img_path30.$var1);
                    }
                    if($_REQUEST['hdnImage']!='' || $_POST["delete_image_usr"]=='1'){
                        $strDel = $img_path1.$_REQUEST['hdnImage'];
                        $strDel1 = $img_path30.$_REQUEST['hdnImage'];   
                        $objData->setFieldValues("c_img", "");
                        if($_REQUEST['hdnImage'] != "default_cat.png"){
                            unlink($strDel);
                            unlink($strDel1);   
                        }
                    }
                    $objData->setFieldValues("c_img",$var1);
                    unset($objImg);             
                    unset($_FILES['c_img']['tmp_name']); 
                }
            }
        }
        /*if($_FILES['c_img']['name']!='')
        {
            $filepath="../upload/cat_pic/";
            $tm=time();
            $str=substr($tm,strlen($tm),-5);
            $rnd=rand(0,999999);
            $filename=$str.$rnd.".jpg";
            if(move_uploaded_file($_FILES['c_img']['tmp_name'],$filepath.$filename))
            {
                $objImg = new SimpleImage();
                $objImg->load($filepath.$filename);
                $objImg->resize(50,50);
                $objImg->save($filepath."/thumb/".$filename);
                unset($objImg);
            }
        }*/
        
       // $objData->setFieldValues("c_img",$filename);
        $objData->setFieldValues("c_name", trim($_REQUEST['c_name']));
        $objData->setFieldValues("c_status",$_REQUEST['c_status']);
        if($strAction=='E'):
            if($_POST["delete_image_usr"]=='1'){
                $strDel = $img_path1.$_REQUEST['hdnImage'];
                $strDel1 = $img_path30.$_REQUEST['hdnImage'];   
                $objData->setFieldValues("c_img", "");
                if($_REQUEST['hdnImage'] != "default_cat.png"){
                    unlink($strDel);
                    unlink($strDel1);   
                }                    
            }
            $objData->setWhere("c_id = '".$_REQUEST['hdnId']."'");
            $objData->update();
            $objData->setTableDetails("tbl_category_country","Id");
            $objData->setWhere("cat_id = '".$_REQUEST['hdnId']."'");
            $objData->delete();
			if($_REQUEST['country'] != ""){
				foreach($_REQUEST['country'] as $val)
				{
					$objData->setTableDetails("tbl_category_country","Id");
					$objData->setFieldValues("ctr_id",$val);
					$objData->setFieldValues("cat_id",$_REQUEST['hdnId']);
					$objData->insert();
				}
			}
            $objModule->setMessage("Details update sucessfully","success");
        else:
            
            $objData->insert();
            $intCatid=$objData->intLastInsertedId;
            foreach($_REQUEST['country'] as $val)
            {
                $objData->setTableDetails("tbl_category_country","Id");
                $objData->setFieldValues("ctr_id",$val);
                $objData->setFieldValues("cat_id",$intCatid);
                $objData->insert();
            }
            $objModule->setMessage("Details added sucessfully","success");
        endif;
        $objModule->redirect("./cat_list.php"); 
    }
    else
    {
        $objModule->setMessage("Exhibition Hall already exist","error");
    }
}
if($strAction=="E"):
    $arrEditData = $objData->getAll("SELECT * FROM tbl_category WHERE c_id = '".$_REQUEST['id']."'");
    $arrCountry=$objData->getAll("SELECT * FROM tbl_category_country WHERE cat_id = '".$_REQUEST['id']."'");
    foreach($arrCountry as $count)
    {
       $aids.=$count['ctr_id'].","; 
    }
    $arrCountrylist=explode(",",rtrim($aids));
    $c_name = $arrEditData[0]['c_name'];
    $c_status = $arrEditData[0]['c_status'];
    $c_hdnId = $arrEditData[0]['c_id'];
    $c_img = $arrEditData[0]['c_img'];
    $sbtn = "Edit";
else:
    $c_name = $_REQUEST['c_name'];
    $c_status = $_REQUEST['c_status'];
    $c_hdnId = $_REQUEST['hdnId'];
    $sbtn = "Add";
endif; 
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    <?php if($strAction=="E"){echo "Edit Exhibition Hall";}else{ echo "Add Exhibition Hall"; } ?>                   
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="cat_list.php">List Exhibition Hall</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li><?php if($strAction=="E"){echo "Edit Exhibition Hall";}else{ echo "Add Exhibition Hall"; } ?></li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="cat_list.php"><button id="sample_editable_1_new" class="btn green">
                            List Exhibition Hall
                            </button></a>
                    </div>
                </ul>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="tabbable tabbable-custom boxless">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab_1" data-toggle="tab">Exhibition Hall</a></li>
                    </ul>
                    <div class="tab-content">
                    <div class="tab-pane active" id="tab_1">
                        <div class="portlet box green">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-reorder"></i><?php if($strAction=="E"){echo "Edit Exhibition Hall";}else{ echo "Add Exhibition Hall"; } ?></div>
                            </div>
                            <div class="portlet-body form">
            <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal form_valid" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                 <input type="hidden" name="hdnImage" value="<?php echo $c_img;?>" />
                 <input type="hidden" name="delete_image_usr" id="delete_image_usr" value="0">
                <input type="hidden" name="hdnId" id="hdnId"  value="<?php echo $_REQUEST['id'];?>" />
                <?php echo $objModule->getMessage(); ?>
                <div class="alert alert-error hide">
                    <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                </div> 
                <div class="control-group">
                    <label class="control-label">Name<span class="required">*</span></label>
                    <div class="controls">
                        <input type="text" id="c_name" name="c_name" value="<?php echo $c_name; ?>" class="span6 m-wrap required"  autocomplete="off" onchange="check_cname();"/>
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Image</label>
                    <div class="controls">
                        <!-- <input type="file" id="c_img" name="c_img" class="span6 m-wrap"/> -->
                        <input type="file" name="c_img" class="invalid_file" id="image"/>
                        <input type="hidden" name="delete_image" id="delete_image" value="0"><br/>
                        <br/>
                        <div class="edit-photo">
                        <?php
                        if($strAction=="E" && file_exists($img_path30.$c_img) && $c_img!='' && $c_img != 'default_cat.png'):?>
                            <img id="list1" src="<?php echo $img_path30.$c_img;?>" width="100" height="100" />
                            <a id="link1"  href="javascript://" class="del-img-btn ajax" onclick="deleteImg('','','list1','','link1')"></a>
                        <?php else: ?>
                            <?php /* ?><img id="list1" src="<?php echo $img_path30."default_cat.png";?>" width="100" height="100" /><?php */ ?>
                        <?php endif;?>
                            <input type="hidden" id="delImg" value="0" name="delImg" />
                            <img src="" id="list" class="img_hide" />
                            <a id="link" style="display:none;" href="javascript://" class="del-img-btn" onclick="deleteImg('','','list','','link')"></a>
                        </div>   
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Country</label>
                    <div class="controls">
                         <?php
                         $country=$objData->getAll("select * from countries order by ctr_name");    
                        /*foreach($country as $count)
                        {
                          var_dump(in_array($count['ctr_id'],$country));   

                        }*/
                        ?>
                        <select id="select2_sample1" name="country[]" class="span6 select2 required" multiple>
                            <?php
                           
                            foreach($country as $count)
                            {
                                ?>
                                <option <?php if(!empty($arrCountrylist) && in_array($count['ctr_id'],$arrCountrylist)){ ?> selected <?php } ?> value="<?php echo $count['ctr_id']; ?>"><?php echo ucfirst($count['ctr_name']); ?></option>
                            <?php
                                
                            }
                            ?>
                            
                        </select>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">Status</label>
                    <div class="controls">
                        <select name="c_status" class="span6 m-wrap">
                            <option value="1" <?php if ($c_status == '1') { echo "selected='selected'"; } ?>>Active</option>
                            <option value="0" <?php if ($c_status == '0') { echo "selected='selected'"; } ?>>Inactive</option>
                        </select>
                    </div>                               
                </div>  
               <div class="form-actions">
                        <input type="submit" name="submit" class="btn blue" value="<?php echo $sbtn; ?>">
                </div>
               </form>
                            </div>
                    <!-- END FORM-->
                    </div>
            </div>
                <!-- ENG tab1 -->
              
                </div>
                <!-- END VALIDATION STATES-->
            </div>
        </div>
        <!-- END PAGE CONTENT-->         
        </div>
        <!-- END PAGE CONTAINER-->
    </div>
<script type="text/javascript">
function deleteImg(intId,strPhoto,strFileId,strImageId,linkId)
    {
        var strClass = jQuery("#"+linkId).hasClass("ajax");
        if(strClass==true)
        {
            var r = confirm("Are you sure want to delete ?");
            if (r == true){
                jQuery("#delImg").val(1);
                jQuery("#list1").hide();
                jQuery("#link1").hide();
                jQuery('#image').val('');
                jQuery('#delete_image_usr').val(1);
            }
        }else{
            jQuery("#list").attr("src","");
            jQuery("#list").hide();
            jQuery("#link").hide();
            jQuery('#image').val('');   
        }
    }
    jQuery(document).ready(function(){
        <?php if($strAction=="E"):?>
        jQuery('#sample_1').dataTable({
"aLengthMenu": [
                    [50, 100, 200, -1],
                    [50, 100, 200, "All"] // change per page values here
                ],
 "iDisplayLength": 50,
});

<?php endif;?>
       jQuery("#chkCopy").click(function(){
          var strFlag = jQuery("#chkCopy").prop("checked");
          if(strFlag == true)
          {
           if (jQuery("#u_email").length > 0){
               jQuery("#cmpEmail").val(jQuery("#u_email").val());
           }
           else
           {
               jQuery("#cmpEmail").val('<?php echo $arrEditData[0]['u_email'];?>');
           }
            jQuery("#cmpName").val(jQuery("#u_name").val());
            jQuery("#cmpPhone").val(jQuery("#u_phone").val());
            jQuery("#cmpAddr").val(jQuery("#u_addr").val());
            jQuery("#cmpZip").val(jQuery("#u_zip").val());
            var strVal = jQuery("#u_country").val();
            jQuery('#cmpCountry option:eq('+strVal+')').prop('selected', 'selected');
         }
        else
        {
            jQuery("#delievery input,textarea").val('');
            jQuery('#cmpCountry option:eq(0)').prop('selected', 'selected');
        }
       });  
     });
     var _URL = window.URL || window.webkitURL;
$(".invalid_file").change(function(event,e) {
   var file, img;
    var name2 = this.name;
    var lastChar = name2.substr(name2.length - 1);
   if ((file = this.files[0])) {
       img = new Image();
       img.onload = function() {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function(event)
            {
              var dataURL = event.target.result;
              var output = document.getElementById('list');
            output.src = dataURL;
              jQuery("#list").show();
              jQuery("#link").show();
            };
            reader.readAsDataURL(input.files[0]);
        };
       img.onerror = function() {
           alert( "not a valid file: " + file.type);
       };
       img.src = _URL.createObjectURL(file);
    }
});  
</script>