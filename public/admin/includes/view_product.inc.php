<?php
$propath1 = "../upload/itm_image/";
$usrpath1 = "../upload/user_img/profile_30/";
$strAction = (isset($_GET['id']) != '') ? 'E' : 'A';
$arrCountry = $objData->getAll("SELECT ctr_id,ctr_name FROM countries WHERE ctr_status = '1'");
if ($strAction == "E"):
$arrEditData = $objData->getAll("SELECT i.*,u.u_name,u.u_id as uid,u.u_image,c.c_name,s.i_subctname FROM tbl_item i
                                    LEFT JOIN users u ON u.u_id = i.i_userid
									LEFT JOIN tbl_category as c ON c.c_id=i.i_catid
									LEFT JOIN tbl_subcat as s ON s.i_id=i.i_subct 
                                     WHERE i.i_id='".$_REQUEST['id']."'");
    $uname = $arrEditData[0]['u_name'];
	$uid= $arrEditData[0]['uid'];
	$uimage = $arrEditData[0]['u_image'];
    $catnm = $arrEditData[0]['c_name'];
	$sbctnm = $arrEditData[0]['i_subctname'];
	$pname = $arrEditData[0]['i_name'];
	$idesc = $arrEditData[0]['i_desc'];
    $cdate = date("d M Y",strtotime($arrEditData[0]['i_crdate']));
    if($arrEditData[0]['i_status'] == '1'){$status = "Active";}else{$status = "Inactive";};
endif;
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                     <?php if ($strAction == "A"): echo "Add User"; else: echo strtoupper($pname);   endif; ?>               
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="list_product.php">List Product</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li><?php if ($strAction == "A"): echo ""; else:   echo ucfirst($pname);  endif; ?>      </li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="list_product.php"><button id="sample_editable_1_new" class="btn green">
                                List Product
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
                        <?php if ($strAction == "E"): ?><li class="<?php if ($strAction == "E"):echo 'active'; endif; ?>"><a  href="#tab_1_2" data-toggle="tab">Product Detail</a></li><?php endif; ?>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane <?php if ($strAction == "E"):echo 'active'; endif; ?> profile-classic row-fluid" id="tab_1_2">
                            <div class="span2">
                                <?php
								if ($strAction == "E" && $arrEditData[0]['img1']!='' && file_exists($propath1.$arrEditData[0]['img1'])): ?>
                                 <img src="<?php echo $propath1.$arrEditData[0]['img1']; ?>" height="75px" width="113px""/>
                                  
                                <?php endif; ?> 
                                <?php /* ?>
								if ($strAction == "E" && file_exists($usrpath1.$uimage) && $uimage != ''): ?>
                                 <img src="<?php echo $usrpath1.$uimage; ?>"/>
                                  <?php else:?>
                                <img src="<?php echo $usrpath1."default_pic.png"; ?>">
                                <?php endif; ?> 
								<?php */ ?>
                                <!--  <a href="#" class="profile-edit">edit</a> --></div>
                            <ul class="unstyled span10">
                                <style>
                                    .dvlabel{width: 150px; float: left; }
                                </style>
                                <li><span><div class="dvlabel">Product Name :</div></span> <?php echo ucfirst($pname); ?></li>
                                <li><span><div class="dvlabel">By:</div></span><a href="user_add.php?id=<?php echo $uid;?>"><?php echo $uname; ?></a></li>
                                <li><span><div class="dvlabel">Category:</div></span> <?php echo $catnm; ?></li>
                                <li><span><div class="dvlabel">Subcategory:</div></span> <?php echo $sbctnm; ?></li>
                                <li><span><div class="dvlabel">Description:</div></span><?php echo stripslashes($idesc); ?></li>
                                <li><span><div class="dvlabel">Inserted Date:</div></span><?php echo $cdate; ?></li>
                                <li><span><div class="dvlabel">Status:</div></span><?php echo $status; ?></li>
                                <li><span><div class="dvlabel">Product Images:</div></span><div class="controls" style="margin-top:20px;">
                                <?php 
								for($i=1;$i<=5;$i++){
									if($arrEditData[0]['img'.$i]!='' && $arrEditData[0]['img'.$i]!="default.png" && file_exists($propath1.$arrEditData[0]['img'.$i] )) {
								?><div class="prodctimg"><?php
                                		echo '<img src="'.$propath1.$arrEditData[0]['img'.$i].'" height="75px" width="113px" /><br/>';
								?></div>
								<?php	}else{}
								}
								?>
                                </div>
                                </li>
                             </ul>
                        </div> <!-- END span2 -->
                        
                        </div><!-- End Tab 12 -->
                       
                       
                       
                    </div> <!-- End tab-content -->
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
    function deleteImg(intId, strPhoto, strFileId, strImageId, linkId)
    {
        var strClass = jQuery("#" + linkId).hasClass("ajax");
        if (strClass == true)
        {
            var r = confirm("Are you sure want to delete ?");
            if (r == true)
            {
                jQuery("#delete_image").val(1);
                jQuery("#list1").hide();
                jQuery("#link1").hide();
                jQuery('#image').val('');
            }
        }
        else
        {
            jQuery("#list").attr("src", "");
            jQuery("#list").hide();
            jQuery("#link").hide();
            jQuery('#image').val('');
        }
    }
    jQuery(document).ready(function() {
        jQuery(".img_hide").hide();
<?php if ($strAction == "E"): ?>
            jQuery('#sample_1').dataTable({
                "aLengthMenu": [
                    [50, 100, 200, -1],
                    [50, 100, 200, "All"] // change per page values here
                ],
                "iDisplayLength": 50,
            });
<?php endif; ?>
        jQuery("#chkCopy").click(function() {
            var strFlag = jQuery("#chkCopy").prop("checked");
            if (strFlag == true)
            {
                if (jQuery("#u_email").length > 0) {
                    jQuery("#cmpEmail").val(jQuery("#u_email").val());
                }
                else
                {
                    jQuery("#cmpEmail").val('<?php echo $arrEditData[0]['u_email']; ?>');
                }
                jQuery("#cmpName").val(jQuery("#u_name").val());
                jQuery("#cmpPhone").val(jQuery("#u_phone").val());
                jQuery("#cmpAddr").val(jQuery("#u_addr").val());
                jQuery("#cmpZip").val(jQuery("#u_zip").val());
                var strVal = jQuery("#u_country").val();
                jQuery('#cmpCountry option:eq(' + strVal + ')').prop('selected', 'selected');
            }
            else
            {
                jQuery("#delievery input,textarea").val('');
                jQuery('#cmpCountry option:eq(0)').prop('selected', 'selected');
            }
        });
    });
    var _URL = window.URL || window.webkitURL;
    $(".invalid_file").change(function(event, e) {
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
                alert("not a valid file: " + file.type);
            };
            img.src = _URL.createObjectURL(file);
        }
    });
</script>