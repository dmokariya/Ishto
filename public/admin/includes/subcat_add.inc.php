<?php
$strAction = ($_GET['id'] != '') ? 'E' : 'A';
$img_path1 = "../upload/subcat_img/";
$img_path30 = "../upload/subcat_img/thumb/";
if (isset($_POST['submit'])) 
{
     $strCond="";
    if($strAction=='E')    
        $strCond = " AND i_id != '".$_REQUEST['hdnId']."'";
        $arrExist  = $objData->getAll("tbl_subcat",array("*"),"i_subctname = '".$_REQUEST['subctname']."'AND i_catid = '".$_REQUEST['i_cat']."' ".$strCond."");
        $intToatal  = $objData->intTotalRows;
    if($intToatal==0){
    $objData->setTableDetails("tbl_subcat", "i_id");
    if($_FILES['image']['name'] !=''){
        $var1 = "";
        // if($_FILES['image']['name']!=''){
        $allowed =  array('gif','png' ,'jpg', 'jpeg'); 
        $filename_chk = $_FILES['image']['name'];
        $ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
        if(!in_array($ext,$allowed)){
            $objModule->setMessage("Not valid image","error");    
            $objModule->redirect("./subcat_add.php");
        }else{
            $filename1 = $_FILES['image']['name'];
            $image121 = str_replace( " ", "_", $filename1 );
			$image12 = stripslashes($image121);
            $var1 = time()."_".$image12;
            $imageInformation = getimagesize($_FILES['image']['tmp_name']);      
            $width = $imageInformation[0];
            $height = $imageInformation[1]; 
            if(move_uploaded_file($_FILES['image']['tmp_name'],$img_path1.$var1)){
                list($width, $height, $type, $attr) = getimagesize($img_path1.$var1);
                if($width > 152 || $height > 152){                               
                    $objImg = new SimpleImage();
                    $objImg->load($img_path1.$var1);
                    $objImg->resize(152,152);
                    $objImg->save($img_path30.$var1);
                }else{
                    $objImg = new SimpleImage();
                    $objImg->load($img_path1.$var1);
                    $objImg->save($img_path30.$var1);
                }
                if($_REQUEST['hdnImage']!='' || $_POST["delete_image_usr"]=='1'){
                    $strDel = $img_path1.$_REQUEST['hdnImage'];
                    $strDel1 = $img_path30.$_REQUEST['hdnImage'];   
                    $objData->setFieldValues("i_image", "");
                    if($_REQUEST['hdnImage'] != "default_cat.png"){
                        unlink($strDel);
                        unlink($strDel1);   
                    }
                }
                $objData->setFieldValues("i_image",$var1);
                unset($objImg);             
                unset($_FILES['image']['tmp_name']); 
            }
        }
    }
	if($_FILES['gimage']['name'] !=''){
        $var2 = "";
        // if($_FILES['image']['name']!=''){
        $allowed =  array('gif','png' ,'jpg', 'jpeg'); 
        $filename_chk = $_FILES['gimage']['name'];
        $ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
        if(!in_array($ext,$allowed)){
            $objModule->setMessage("Not valid image","error");    
            $objModule->redirect("./subcat_add.php");
        }else{
            $filename1 = $_FILES['gimage']['name'];
            $image121 = str_replace( " ", "_", $filename1 );
			$image12 = stripslashes($image121);
            $var2 = time()."_".$image12;
            $imageInformation = getimagesize($_FILES['gimage']['tmp_name']);      
            $width = $imageInformation[0];
            $height = $imageInformation[1]; 
            if(move_uploaded_file($_FILES['gimage']['tmp_name'],$img_path1.$var2)){
                list($width, $height, $type, $attr) = getimagesize($img_path1.$var2);
                if($width > 152 || $height > 152){                               
                    $objImg = new SimpleImage();
                    $objImg->load($img_path1.$var2);
                    $objImg->resize(152,152);
                    $objImg->save($img_path30.$var2);
                }else{
                    $objImg = new SimpleImage();
                    $objImg->load($img_path1.$var2);
                    $objImg->save($img_path30.$var2);
                }
                if($_REQUEST['ghdnImage']!='' || $_POST["gdelete_image_usr"]=='1'){
                    $strDel = $img_path1.$_REQUEST['ghdnImage'];
                    $strDel1 = $img_path30.$_REQUEST['ghdnImage'];   
                    $objData->setFieldValues("gimg", "");
                    if($_REQUEST['ghdnImage'] != "default.png"){
                        unlink($strDel);
                        unlink($strDel1);   
                    }
                }
                $objData->setFieldValues("gimg",$var2);
                unset($objImg);             
                unset($_FILES['gimage']['tmp_name']); 
            }
        }
    }
    $objData->setFieldValues("i_catid",$_REQUEST['i_cat']);
    $objData->setFieldValues("i_subctname",stripslashes($_REQUEST['subctname']));
   // $objData->setFieldValues("i_desc", trim($_REQUEST['i_desc']));
    $objData->setFieldValues("i_status",$_REQUEST['i_status']);
    //if($_FILES['image']['name']!=''){ $objData->setFieldValues("i_image",$var1); }
    if($strAction=='E'):
        if($_POST["delete_image_usr"]=='1'){
            $objData->setFieldValues("i_image", "");
            $strDel = $img_path1.$_REQUEST['hdnImage'];
            $strDel1 = $img_path30.$_REQUEST['hdnImage'];                        
            unlink($strDel);
            unlink($strDel1);                        
        }
		 if($_POST["gdelete_image_usr"]=='1'){
            $objData->setFieldValues("gimg", "");
            $strDel = $img_path1.$_REQUEST['ghdnImage'];
            $strDel1 = $img_path30.$_REQUEST['ghdnImage'];                        
            unlink($strDel);
            unlink($strDel1);                        
        }
      // if($_FILES['image']['name']!=''){ $objData->setFieldValues("i_image",$var1); } */
        $objData->setWhere("i_id = '".$_REQUEST['hdnId']."'");
        $objData->update();
        $objModule->setMessage("Detail update sucessfully","success");
    else:
        $objData->setFieldValues("i_crdate",date("Y-m-d H:i"));
        $objData->insert();
        $objModule->setMessage("Detail added sucessfully","success");
    endif;
   $objModule->redirect("./subcat_list.php");
    }else{
        $objModule->setMessage("Discussion room already exist","error");
    } 
}
if($strAction=="E"):
    $arrEditData = $objData->getAll("SELECT * FROM tbl_subcat WHERE i_id = '".$_REQUEST['id']."'");
    $arrCommentData = $objData->getAll("SELECT c.*,u.name FROM tbl_comment AS c LEFT JOIN tbl_user AS u ON c.com_user = u.id WHERE c.com_item='".$_REQUEST['id']."'");
    $arrLikeData = $objData->getAll("SELECT l.* FROM tbl_like AS l WHERE l.l_item='".$_REQUEST['id']."'");
    
    $i_cat = $arrEditData[0]['i_catid'];
    $subctname = $arrEditData[0]['i_subctname'];
    $i_desc = $arrEditData[0]['i_desc'];
    $i_image = $arrEditData[0]['i_image'];
	$g_image = $arrEditData[0]['gimg'];
    $i_status = $arrEditData[0]['i_status'];
    $btn = "Edit";
else:
    $i_cat = $_REQUEST['i_cat'];
    $subctname = $_REQUEST['subctname'];
    $i_desc = $_REQUEST['i_desc'];
   // $i_image = $_REQUEST['hdnImage'];
    $i_status= $_REQUEST['i_status'];
    $btn= "Add";
endif; 
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    <?php if($strAction=="E"){echo "Edit Discussion room";}else{ echo "Add Discussion room"; } ?>                   
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <?php $burl = $_SERVER['HTTP_REFERER']; 
                        $burl1 = explode('/', $burl);
                        if($burl1[5] == "itemreq_list.php"){
                            echo "<a href='itemreq_list.php'>Swap Request</a>"; 
                        }else{
                            echo "<a href='subcat_list.php'>List Discussion room</a>";
                        }
                        ?>
                        <?php 
                       // if($_GET['sid']){ echo "<a href='itemreq_list.php'> Swap Request";  } else{ echo "<a href='item_list.php'> List Item</a>";  } 
                        ?>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li><?php if($strAction=="E"){echo "Edit Discussion room";}else{ echo "Add Discussion room"; } ?></li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="subcat_list.php"><button id="sample_editable_1_new" class="btn green">
                            List Discussion room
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
                        <li class="active"><a href="#tab_1" data-toggle="tab">Discussion room</a></li>
                        <?php 
                            if($strAction=="E" && count($arrCommentData) > 0):?><li><a href="#tab_2" data-toggle="tab">Comments</a></li> <?php endif;
                            if($strAction=="E" && count($arrLikeData) > 0):?><li><a href="#tab_3" data-toggle="tab">Likes</a></li> <?php endif;
                        ?>
                    </ul>
                    <div class="tab-content">
                    <div class="tab-pane active" id="tab_1">
                        <div class="portlet box green">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-reorder"></i><?php if($strAction=="E"){echo "Edit Discussion room";} else{ echo "Add Discussion room"; } ?></div>
                            </div>
                            <div class="portlet-body form">
            <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal form_valid" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                <input type="hidden" name="hdnId" id="hdnId"  value="<?php echo $_REQUEST['id'];?>" />
                <input type="hidden" name="delete_image_usr" id="delete_image_usr" value="0">
                 <input type="hidden" name="gdelete_image_usr" id="gdelete_image_usr" value="0">
                <?php echo $objModule->getMessage(); ?>
                <div class="alert alert-error hide">
                    <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                </div> 
                <div class="control-group">
                    <label class="control-label">Category<span class="required">*</span></label>
                    <div class="controls">
                        <select id="i_cat" name="i_cat" class="span6 m-wrap required">
                            <?php if($strAction !="E"): ?><option value="">----- Select Category -----</option><?php endif; ?>
                            <?php 
                            $cat_db =$objData->getAll("SELECT * FROM tbl_category"); 
                            foreach ($cat_db as $key => $value) { ?>
                            <option value="<?php echo $value['c_id']; ?>" <?php if($i_cat == $value['c_id']){ echo "Selected='selected'";}?> ><?php echo $value['c_name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>                               
                </div>
                 <div class="control-group">
                    <label class="control-label">Subcategory <span class="required">*</span></label>
                    <div class="controls">
                        <input type="text" name="subctname" value="<?php echo $subctname; ?>" class="span6 m-wrap required"/>
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Category Image</label>
                    <div class="controls">
                        <input type="file" name="image" class="invalid_file" id="image"/>
                        <input type="hidden" name="delete_image" id="delete_image" value="0"><br/>
                        <br/>
                        <div class="edit-photo">
                        <?php
                        if($strAction=="E" && file_exists($img_path30.$i_image) && $i_image!='' && $i_image!='default_cat.png'):?>
                            <img id="list1" src="<?php echo $img_path30.$i_image;?>" width="100" height="100" />
                            <a id="link1"  href="javascript://" class="del-img-btn ajax" onclick="deleteImg('','','list1','','link1')"></a>
                        <?php else: ?>
                            <?php /*?> <img id="list1" src="<?php echo $img_path30."default_cat.png";?>" width="100" height="100" /><?php */ ?>
                        <?php endif;?>
                            <input type="hidden" id="delImg" value="0" name="delImg" />
                            <img src="" id="list" class="img_hide" />
                            <a id="link" style="display:none;" href="javascript://" class="del-img-btn" onclick="deleteImg('','','list','','link')"></a>
                        </div>   
                    </div>                               
                </div>
                 <div class="control-group">
                    <label class="control-label">Room Image</label>
                    <div class="controls">
                        <input type="file" name="gimage" class="ginvalid_file" id="gimage"/>
                        <input type="hidden" name="gdelete_image" id="gdelete_image" value="0"><br/>
                        <br/>
                        <div class="edit-photo">
                        <?php
                        if($strAction=="E" && file_exists($img_path30.$g_image) && $g_image!='' && $g_image!='default.png'):?>
                            <img id="glist1" src="<?php echo $img_path30.$g_image;?>" width="100" height="100" />
                            <a id="glink1"  href="javascript://" class="del-img-btn ajax" onclick="gdeleteImg('','','glist1','','glink1')"></a>
                        <?php else: ?>
                            <?php /*?> <img id="list1" src="<?php echo $img_path30."default_cat.png";?>" width="100" height="100" /><?php */ ?>
                        <?php endif;?>
                            <input type="hidden" id="gdelImg" value="0" name="gdelImg" />
                            <img src="" id="glist" class="gimg_hide" />
                            <a id="glink" style="display:none;" href="javascript://" class="del-img-btn" onclick="gdeleteImg('','','glist','','glink')"></a>
                        </div>   
                    </div>                               
                </div>
                <?php /* ?><div class="control-group">
                    <label class="control-label">Description</label>
                    <div class="controls">
                        <textarea id="i_desc" name="i_desc" class="span6 m-wrap"><?php echo $i_desc; ?></textarea>
                    </div>                               
                </div><?php */ ?>
                <div class="control-group">
                    <label class="control-label">Status</label>
                    <div class="controls">
                        <select name="i_status" class="span6 m-wrap">
                            <option value="1" <?php if ($i_status == '1') { echo "selected='selected'"; } ?>>Active</option>
                            <option value="0" <?php if ($i_status == '0') { echo "selected='selected'"; } ?>>Inactive</option>
                        </select>
                    </div>                               
                </div>  
                 <input type="hidden" name="ghdnImage" value="<?php echo $g_image;?>" />
                <input type="hidden" name="hdnImage" value="<?php echo $i_image;?>" />
                <div class="form-actions">
                    <input type="submit" name="submit" class="btn blue" value="<?php echo $btn; ?>" >
                </div>
            </form>
                            </div>
                    <!-- END FORM-->
                    </div>
            </div>
                <!-- ENG tab1 -->
              
             <!-- Tab 2 -->
                <div class="tab-pane" id="tab_2">
                    <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-globe"></i>Logo list</div>
                    </div>
                    <div class="portlet-body">
                        <?php echo $objModule->getMessage();?>
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="display:none"></th>
                                    <th width="25px">#</th>
                                    <th>Comment by</th>
                                    <th>Comment</th>
                                    <th>Comment Date</th>
                                </tr>
                            </thead>                             
                            <tbody>
                            <?php foreach($arrCommentData as $intKey=>$strValue): ?>
                                <tr class="odd gradeX">
                                    <td style="display:none"></td>
                                    <td><?php echo $intKey+1;?></td>   
                                    <td><?php echo ucfirst($strValue['name']);?></td>
                                    <td><?php echo $strValue['com_desc'];?></td> 
                                    <td><?php echo date('d M Y H:i',strtotime($strValue['com_date']));?></td>
                                </tr>
                                <?php endforeach;?>                              
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
                    </div>
                    <!-- END Tab 2 -->
                    <!-- Tab 3 -->
                <div class="tab-pane" id="tab_3">
                    <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-globe"></i>Logo list</div>
                    </div>
                    <div class="portlet-body">
                        <?php echo $objModule->getMessage();?>
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="display:none"></th>
                                    <th width="25px">#</th>
                                    <th>Like by</th>
                                    <th>Like Date</th>
                                </tr>
                            </thead>                             
                            <tbody>
                            <?php foreach($arrLikeData as $intKey=>$strLike): ?>
                                <tr class="odd gradeX">
                                    <td style="display:none"></td>
                                    <td><?php echo $intKey+1;?></td>   
                                    <td><?php echo ucfirst($strLike['name']);?></td>
                                    <td><?php echo date('d M Y H:i',strtotime($strLike['l_date']));?></td>
                                </tr>
                                <?php endforeach;?>                              
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
                    </div>
                    <!-- END Tab 3 -->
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
	function gdeleteImg(intId,strPhoto,strFileId,strImageId,linkId)
    {
        var strClass = jQuery("#"+linkId).hasClass("ajax");
        if(strClass==true)
        {
            var r = confirm("Are you sure want to delete ?");
            if (r == true){
                jQuery("#gdelImg").val(1);
                jQuery("#glist1").hide();
                jQuery("#glink1").hide();
                jQuery('#gimage').val('');
                jQuery('#gdelete_image_usr').val(1);
            }
        }else{
            jQuery("#glist").attr("src","");
            jQuery("#glist").hide();
            jQuery("#glink").hide();
            jQuery('#gimage').val('');	
        }
    }
    jQuery(document).ready(function(){
        jQuery(".img_hide").hide();
		 jQuery(".gimg_hide").hide();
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
$(".ginvalid_file").change(function(event,e) {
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
			  var output = document.getElementById('glist');
			output.src = dataURL;
			  jQuery("#glist").show();
			  jQuery("#glink").show();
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