<?php
$arrSpam = $objData->getAll("SELECT tu.u_id,tu.u_name,sp.cdate  FROM users AS tu LEFT JOIN tbl_spam AS sp ON tu.u_id = sp.by WHERE  sp.to= '" . $_REQUEST['id'] . "'");       
$path1 = "../upload/user_img/";
$path2 = "../upload/user_img/profile_30/";
$cpath = "../upload/cover_img/";
$copath = "../upload/company/";
$strAction = (isset($_GET['id']) != '') ? 'E' : 'A';
$arrCountry = $objData->getAll("SELECT ctr_id,ctr_name FROM countries WHERE ctr_status = '1'");
if (isset($_POST['submit'])) {
	$strCond = "";
    $arrShiping = $_POST['shipping'];
    if ($strAction == 'E') {
        $strCond = " AND u_id != '" . $_REQUEST['hdnId'] . "'";
    }
    $arrExist = $objData->getAll("users", array("*"), "u_email = '" . $_REQUEST['email'] . "' "  . $strCond . "");
    $intToatal = $objData->intTotalRows;
	$arrExist1 = $objData->getAll("users", array("*"), "u_name='" . trim(strtolower($_REQUEST['name'])) . "'"  . $strCond . "");
    $intToatal1 = $objData->intTotalRows;
    if ($intToatal == 0 && $intToatal1 == 0) {
        $objData->setTableDetails("users", "u_id");
        if ($_FILES['image']['name'] != '') {
            $allowed =  array('gif','png' ,'jpg', 'jpeg'); 
            $filename_chk = $_FILES['image']['name'];
            $ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
            if(!in_array($ext,$allowed)){
                  $objModule->setMessage("Not valid image", "Error");      
            }else{
                $filename1 = $_FILES['image']['name'];
                $image12 = str_replace( " ", "_", $filename1 );
                $var1 = time()."_".$image12;
                $imageInformation = getimagesize($_FILES['image']['tmp_name']);
                $width = $imageInformation[0];
                $height = $imageInformation[1];
                if(move_uploaded_file($_FILES['image']['tmp_name'],$path1.$var1)){
                    list($width, $height, $type, $attr) = getimagesize($path1.$var1);
                    if($width > 157 || $height > 157){                               
                        $objImg = new SimpleImage();
                        $objImg->load($path1.$var1);
                        $objImg->resize(157,157);
                        $objImg->save($path2.$var1);
                    }else{
                        $objImg = new SimpleImage();
                        $objImg->load($path1.$var1);
                        $objImg->save($path2.$var1);
                    }
                    if($_REQUEST['hdnImage']!='' || $_POST["delete_image"]=='1'){
                        $strDel = $path1.$_REQUEST['hdnImage'];
                        $strDel1 = $path2.$_REQUEST['hdnImage'];   
                        $objData->setFieldValues("u_image", "");
                        if($_REQUEST['hdnImage'] != "default_pic.png"){
                            unlink($strDel);
                            unlink($strDel1);   
                        }
                    } 
                    unset($objImg);
                    $objData->setFieldValues("u_image", $var1);
                    $pimage =  $var1;
                }else{
                    $objData->setFieldValues("u_image","userpic.png");
                }
            }
        }
		if ($_FILES['image1']['name'] != '') {
            $allowed =  array('gif','png' ,'jpg', 'jpeg'); 
            $filename_chk = $_FILES['image1']['name'];
            $ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
            if(!in_array($ext,$allowed)){
                  $objModule->setMessage("Not valid image", "Error");      
            }else{
                $filename1 = $_FILES['image1']['name'];
                $image12 = str_replace( " ", "_", $filename1 );
                $var1 = time()."_".$image12;
                $imageInformation = getimagesize($_FILES['image1']['tmp_name']);
                $width = $imageInformation[0];
                $height = $imageInformation[1];
                if(move_uploaded_file($_FILES['image1']['tmp_name'],$cpath.$var1)){
                    list($width, $height, $type, $attr) = getimagesize($cpath.$var1);
                    if($width > 530 || $height > 274){                               
                        $objImg = new SimpleImage();
                        $objImg->load($cpath.$var1);
                        $objImg->resize(530,274);
                        $objImg->save($cpath.$var1);
                    }else{
                        $objImg = new SimpleImage();
                        $objImg->load($cpath.$var1);
                        $objImg->save($cpath.$var1);
                    }
                    if($_REQUEST['hdnImage1']!='' || $_POST["delete_image1"]=='1'){
                        $strDel = $cpath.$_REQUEST['hdnImage1'];
                        $objData->setFieldValues("cover_img", "");
                        if($_REQUEST['hdnImage1'] != "default_cover.png"){
                            unlink($strDel);
                        }
                    } 
                    unset($objImg);
                    $objData->setFieldValues("cover_img", $var1);
                    $pimage =  $var1;
                }else{
                    $objData->setFieldValues("cover_img","default_cover.png");
                }
            }
        }
		
		
		
		/*else{

            $objData->setFieldValues("u_image","userpic.png");
        }*/
            /*$strFile = uniqid() . preg_replace('/[^.a-zA-Z0-9_-]/s', '', $_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'],$path2.$strFile);
            if ($_REQUEST['hdnImage'] != '') {
                $strDel = $path2.$_REQUEST['hdnImage'];
                unlink($strDel);
            }*/
        $objData->setFieldValues("u_name", trim(strtolower($_REQUEST['name']))); 
		$objData->setFieldValues("u_firstnm",trim($_REQUEST['fname']));
		$objData->setFieldValues("u_lastnm",trim($_REQUEST['lname']));
		$objData->setFieldValues("u_wrkemail", trim($_REQUEST['wemail']));
        $objData->setFieldValues("u_phone", trim($_REQUEST['phone']));
        $objData->setFieldValues("u_country", $_REQUEST['country']);
        $objData->setFieldValues("u_addr", trim($_REQUEST['addr']));
		$objData->setFieldValues("u_city", trim($_REQUEST['city']));
		$objData->setFieldValues("u_state", trim($_REQUEST['state']));
        $objData->setFieldValues("u_status", $_REQUEST['status']);
		$objData->setFieldValues("login_status", 1);
        $objData->setFieldValues("u_zip", trim($_REQUEST['zipcode']));
        if ($strAction == 'E'):
            if($_POST["delete_image"]=='1'){
                $strDel = $path1.$_REQUEST['hdnImage'];
                $strDel1 = $path2.$_REQUEST['hdnImage'];   
                $objData->setFieldValues("u_image", "");
                if($_REQUEST['hdnImage'] != "userpic.png"){
                    unlink($strDel);
                    unlink($strDel1);   
                }
            } 
			 if($_POST["delete_image1"]=='1'){
                $strDel = $cpath.$_REQUEST['hdnImage1'];
                $objData->setFieldValues("cover_img", "");
                if($_REQUEST['hdnImage1'] != "default_cover.png"){
                    unlink($strDel);  
                }
            }
            if ($_REQUEST['password'] != '') {
                $objData->setFieldValues("u_pass", md5($_REQUEST['password']));
            }
            $objData->setWhere("u_id = '" . $_REQUEST['hdnId'] . "'");
            $objData->update();
			$lastuid = $_REQUEST['hdnId'];
			//$objModule->setMessage("User Update Sucessfully", "success");
        else:
            $objData->setFieldValues("created_at", date("Y-m-d H:i:s"));
            $strCode = base64_encode(rand());
            $objData->setFieldValues("u_email", trim($_REQUEST['email']));
            $objData->setFieldValues("u_pass", md5($_REQUEST['password']));
            if($_FILES['image']['name'] == '') { $objData->setFieldValues("u_image","userpic.png"); }
            $objData->setFieldValues("u_verify", $strCode);
            $objData->insert();
			$lastuid = $objData->intLastInsertedId;
			
			try {
				$mandrill = new Mandrill('5MURbv-5VKN6UB3A3U2C1Q');
				$message = array(
				'html' => "<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
<html>
<body>
<table style='width:100%;height:100%; font-size:15px;font-family:Arial, Helvetica, sans-serif;margin:0;padding:0 0'>
  <tbody>
    <tr>
      <td>
      <table width='100%' border='0' cellspacing='0' cellpadding='0' style='color:#fff; background:#ee1c25; text-align:left; width:600px; margin:10px auto; padding:35px 20px;'>
  <tr>
    <td style='width:100%; text-align:center; float:left;'><a href='#'><img src='".$objData->SITEURL."images/logo.png' alt=''/></a></td>
  </tr>
  <tr>
    <td style='width:100%; font-weight:bold; display:inline-block; color:#fff; font-size:35px; padding:20px 0; text-transform:none;  text-align:center; margin-top:25px; float:left;'>Account Verification</td>
  </tr>
  <tr>
    <td style='margin:0px auto; text-align:center; color:#000; background:#fff; padding:10px; width:425px; overflow:hidden; border-radius:3px; font-size:20px; line-height:28px; float:none'>Hi, ".$_REQUEST['email']."<br />
            <p>Thank you for your registration with us.<br />
              Please tap below for verify your account.</p></td>
  </tr>
  <tr>
    <td  align='center' style='padding:20px 0 0; float:left; text-align:center; width:100%;'><a href='".$objData->SITEURL.'verify_email.php?act_code=' . $strCode . "'><img src='".$objData->SITEURL."images/click_here_btn.png' alt=''/></a></td>
  </tr>
</table>
</td>
    </tr>
  </tbody>
</table>
</body>
</html>",
			
					'text' => 'Example text content',
					'subject' => 'Account Verification',
					'from_email' => $objData->INFO_MAIL,
					'from_name' => 'Ishto',
					'to' => array(
						array(
							'email' => $_REQUEST['email'],
							'name' => $_REQUEST['fname'],
							'type' => 'to'
						)
					),
					'headers' => array('Reply-To' => $objData->INFO_MAIL),
					'important' => true,
				);
				$async = false;
				$ip_pool = 'Main Pool';
				$result = $mandrill->messages->send($message, $async);
				} catch(Mandrill_Error $e) {
					// Mandrill errors are thrown as exceptions
					echo 'Email delivery failed: ' . get_class($e) . ' - ' . $e->getMessage();
					// A mandrill error occurred: Mandrill_Unknown_Subaccount - No subaccount exists with the id 'customer-123'
					throw $e;
			}
            
        endif;
		unset($objData); 
			$objData = new PCGData();
			$selcomp = $objData->getAll("SELECT * FROM tbl_companydet WHERE u_id = ".$lastuid."");	
			$selusr = $objData->getAll("SELECT * FROM users WHERE u_id =". $lastuid."");
			if(count($selusr) != 0){  
				// Company Update
				$coname = $_REQUEST['coname'];
				$cophone = 	$_REQUEST['cophone'];
				$coemail = 	$_REQUEST['coemail'];
				$cofax = $_REQUEST['cofax'];
				$coregyr = 	$_REQUEST['coregyr'];
				$conemp = 	$_REQUEST['conemp'];
				$coweb = $_REQUEST['coweb'];
				$coabout = 	$_REQUEST['coabout']; 
				$cointrest = implode(",",$_REQUEST['cointrest']); 
				$coaddr = 	$_REQUEST['coaddr'];
				$cocity = 	$_REQUEST['cocity'];
				$cozip = $_REQUEST['cozip'];
				$costate = 	$_REQUEST['costate'];
				$cocountry = $_REQUEST['cocountry'];
				
				$objData->setTableDetails("tbl_companydet", "c_id");
				$objData->setFieldValues("u_id", $lastuid);
				$objData->setFieldValues("c_name", trim($coname));
				$objData->setFieldValues("c_address", trim($coaddr));
				$objData->setFieldValues("c_phone", trim($cophone));
				$objData->setFieldValues("c_fax", trim($cofax));
				$objData->setFieldValues("c_city", trim($cocity));
				$objData->setFieldValues("c_zip", trim($cozip));
				$objData->setFieldValues("c_state", trim($costate));
				$objData->setFieldValues("c_country", trim($cocountry));
				$objData->setFieldValues("`int`",$cointrest);
				$objData->setFieldValues("c_regyr",$coregyr);
				$objData->setFieldValues("c_noemp",$conemp);
				$objData->setFieldValues("web",$coweb);
				$objData->setFieldValues("about",$coabout);
				$objData->setFieldValues("mail", $coemail);
				if ($_FILES['coimage']['name'] != '') {
					$allowed =  array('gif','png' ,'jpg', 'jpeg'); 
					$filename_chk = $_FILES['coimage']['name'];
					$ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
					if(!in_array($ext,$allowed)){
						  $objModule->setMessage("Not valid image", "Error");      
					}else{
						$filename1 = $_FILES['coimage']['name'];
						$image12 = str_replace( " ", "_", $filename1 );
						$var1 = time()."_".$image12;
						$imageInformation = getimagesize($_FILES['coimage']['tmp_name']);
						$width = $imageInformation[0];
						$height = $imageInformation[1];
						if(move_uploaded_file($_FILES['coimage']['tmp_name'],$copath.$var1)){
							list($width, $height, $type, $attr) = getimagesize($copath.$var1);
							if($width > 530 || $height > 274){                               
								$objImg = new SimpleImage();
								$objImg->load($copath.$var1);
								$objImg->resize(530,274);
								$objImg->save($copath.$var1);
							}
							if($_REQUEST['hdnImagecomp']!='' || $_POST["codelete_image"]=='1'){
								$strDel = $copath.$_REQUEST['hdnImagecomp'];
								$objData->setFieldValues("img", "");
								if($_REQUEST['hdnImagecomp'] != "default.png"){
									@unlink($strDel);
								}
							} 
							unset($objImg);
							$objData->setFieldValues("img", $var1);
						}else{
							$objData->setFieldValues("img","default.png");
						}
					}
				}
				if(count($selcomp) == 0 ){
				$objData->insert();
				}else{
					if($_REQUEST['hdnImagecomp']!='' && $_POST["codelete_image"]=='1'){
						$strDel = $copath.$_REQUEST['hdnImagecomp'];
						$objData->setFieldValues("img", "");
						if($_REQUEST['hdnImagecomp'] != "default.png"){
							@unlink($strDel);
						}
					} 
					$objData->setWhere("u_id = '" . $_REQUEST['hdnId'] . "'");
					$objData->update();
				}
			}
        $objModule->redirect("./user_list.php");
    }else  if($intToatal != 0){
		$objModule->setMessage("Email already exist", "error");
	}else  if($intToatal1 != 0){
		$objModule->setMessage("Username already exist", "error");
	}else {
        $objModule->setMessage("Please check details", "error");
    }
}
if ($strAction == "E"):
	$arrEditData = $objData->getAll("SELECT u.*,co.c_id,co.c_name,co.c_address,co.c_city,co.c_zip,co.c_state,co.c_country,co.c_phone,co.c_fax,co.int,co.mail,co.img, co.web,co.c_regyr,co.about,co.c_noemp,c.ctr_name FROM users AS u LEFT JOIN countries as c ON c.ctr_id =u.u_country LEFT JOIN tbl_companydet as co ON co.u_id =u.u_id WHERE u.u_id = '" . $_REQUEST['id'] . "'");
    $remail = $arrEditData[0]['u_email'];
	$wemail = $arrEditData[0]['u_wrkemail'];
    $uname = $arrEditData[0]['u_name'];
	$unqid = $arrEditData[0]['u_uniqid'];
	$fname = $arrEditData[0]['u_firstnm'];
	$lname = $arrEditData[0]['u_lastnm'];
    $phone = $arrEditData[0]['u_phone'];
    $country = $arrEditData[0]['u_country'];
    $ctr_name = $arrEditData[0]['ctr_name'];
    $address = $arrEditData[0]['u_addr'];
    $zip =  $arrEditData[0]['u_zip'];
    $city = $arrEditData[0]['u_city'];
	$state = $arrEditData[0]['u_state'];
	$uimage = $arrEditData[0]['u_image'];
	$uimage = $arrEditData[0]['u_image'];
    $cimage = $arrEditData[0]['cover_img'];
	
	$coname = $arrEditData[0]['c_name'];
	$cophone = $arrEditData[0]['c_phone'];
	$coemail = $arrEditData[0]['mail'];
	$cofax = $arrEditData[0]['c_fax'];
	$coregyr = $arrEditData[0]['c_regyr'];
	$conemp = $arrEditData[0]['c_noemp'];
	$coweb = $arrEditData[0]['web'];
	$coabout = $arrEditData[0]['about']; 
	$cointrest = $arrEditData[0]['int'];
	$coaddr = $arrEditData[0]['c_address'];
	$cocity =$arrEditData[0]['c_city'];
	$cozip = $arrEditData[0]['c_zip'];
	$costate = $arrEditData[0]['c_state'];
	$cocountry = $arrEditData[0]['c_country'];
	$coimage = $arrEditData[0]['img'];
	
    $regdate = date("d M Y",strtotime($arrEditData[0]['created_at']));
    $btn = "Update User";
	$dbblist = $objData->getAll("select group_concat(By_User) as u from block_user where To_User='" . $_REQUEST['id'] . "'");
    $bllist = explode(",", $dbblist[0]['u']);
    $arrData = $objData->getAll("SELECT tu.u_id,tu.u_name,tu.u_firstnm,tu.u_lastnm,f.cdate  FROM users AS tu LEFT JOIN tbl_follower AS f ON tu.u_id = f.frm_uid WHERE  f.to_uid = '" . $_REQUEST['id'] . "'"); 
	$arrFlowng = $objData->getAll("SELECT tu.u_id,tu.u_name,tu.u_firstnm,tu.u_lastnm,f.cdate FROM  tbl_follower AS f RIGHT JOIN users AS tu ON tu.u_id = f.to_uid WHERE  f.frm_uid = '" . $_REQUEST['id'] . "'");
	$arrBlock = $objData->getAll("SELECT tu.u_id,tu.u_name,sp.cdate  FROM users AS tu LEFT JOIN tbl_spam AS sp ON tu.u_id = sp.by WHERE  sp.to= '" . $_REQUEST['id'] . "'");
	$arrProd = $objData->getAll("SELECT i.*,i.i_id as pids,c.*,s.* FROM tbl_item as i LEFT JOIN tbl_category as c ON c.c_id=i.i_catid LEFT JOIN tbl_subcat as s ON s.i_id=i.i_subct WHERE i_userid='" . $_REQUEST['id'] . "'");
	else:
    $pemail = $_POST['email'];
    $uname = $_POST['name'];
    $pwd = $_POST['password'];
	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$wemail = $_POST['wemail'];
    $phone = $_POST['phone'];
    $country = $_POST['country'];
    $address = $_POST['addr'];
    $zip = $_POST['zipcode'];
   	$city = $_POST['city'];
	$state = $_POST['state'];
    $status = $_POST['status'];
	
	$coname = $_REQUEST['coname'];
	$cophone = 	$_REQUEST['cophone'];
	$coemail = 	$_REQUEST['coemail'];
	$cofax = $_REQUEST['cofax'];
	$coregyr = 	$_REQUEST['coregyr'];
	$conemp = 	$_REQUEST['conemp'];
	$coweb = $_REQUEST['coweb'];
	$coabout = 	$_REQUEST['coabout']; 
	$cointrest = $_REQUEST['cointrest'];
	$coaddr = 	$_REQUEST['coaddr'];
	$cocity = 	$_REQUEST['cocity'];
	$cozip = $_REQUEST['cozip'];
	$costate = 	$_REQUEST['costate'];
	$cocountry = $_REQUEST['cocountry'];
	$btn = "Add User";
endif;
function time_diff($date1,$date2)
{
	$dateF = new DateTime($date1);
	$dateL = new DateTime($date2);
	$interval = $dateF->diff($dateL);
	$years = $interval->y;
	$days = $interval->d;
	$hours = $interval->h;
	$mins = $interval->i;
	$sec = $interval->s;
	$diff = abs(strtotime($date2) - strtotime($date1));
	$weeks = floor($diff/604800);
	$str='';
	if($years>0)
	{
		   $str= chk_gtr2($years,'year');
	}
	else if($weeks>0)
	{
			$str=chk_gtr2($weeks,'week');
	}
	else if($days>0)
	{
			$str=chk_gtr2($days,'day');
	}
	else if($hours>0)
	{
			$str=chk_gtr2($hours,'hour');
	}
	else if($mins>0)
	{
			$str=chk_gtr2($mins,'minute');
	}
	else if($sec>0)
	{
			$str = chk_gtr2($sec,'second');
	}
	else
	{
			$str = "1second ago";
	}
    return $str;
}
function chk_gtr2($count,$attr)
{
    if($count>1){return $count.' '.$attr.'s ago';}
    else{return $count.' '.$attr.' ago';}
}
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                     <?php if ($strAction == "A"): echo "Add User"; else: echo strtoupper($uname);  endif; ?>               
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="user_list.php">List User</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li><?php if ($strAction == "A"): echo "Add User"; else: echo $uname;  endif; ?>      </li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                    <?php if(count($arrSpam)>4){ ?>
                    	<a href="javascript:;" onclick="pcgPost('user_list.php', <?php echo (int)$_REQUEST['id']; ?>, 'Mark this user as spam and delete them?', 'spam'); return false;" style="margin-right:5px;"><button id="sample_editable_1_new" class="btn red">
                                Spam User
                            </button></a>
                    <?php } ?>
                         <a href="user_list.php"><button id="sample_editable_1_new" class="btn green">
                                List User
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
                        <?php if ($strAction == "E"): ?><li class="<?php if ($strAction == "E"):echo 'active'; endif; ?>"><a  href="#tab_1_2" data-toggle="tab">Profile Info</a></li><?php endif; ?>
                        <li class="<?php if ($strAction == "A"):echo 'active'; endif; ?>"><a href="#tab_1" data-toggle="tab">Edit Detail</a></li>
                <?php if ($strAction == "E"): ?><li><a  href="#tab_7" data-toggle="tab">Product</a></li><?php endif; ?>
       			<?php if ($strAction == "E"): ?><li><a  href="#tab_2" data-toggle="tab">Follower</a></li><?php endif; ?>
                <?php if ($strAction == "E"): ?><li><a  href="#tab_3" data-toggle="tab">Following</a></li><?php endif; ?>
                <?php if ($strAction == "E"): ?><li><a  href="#tab_5" data-toggle="tab">Review</a></li><?php endif; ?>
                <?php if ($strAction == "E"): ?><li><a  href="#tab_4" data-toggle="tab">Block List</a></li><?php endif; ?>
                <?php if ($strAction == "E"): ?><li><a  href="#tab_6" data-toggle="tab">Report to Spam</a></li><?php endif; ?>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane <?php if ($strAction == "E"):echo 'active'; endif; ?> profile-classic row-fluid" id="tab_1_2">
                            <div class="span2">
                                <?php if ($strAction == "E" && file_exists($path2.$uimage) && $uimage != ''): ?>
                                 <img src="<?php echo $path2.$uimage; ?>"/>
                                  <?php else:?>
                                <img src="<?php echo $path1."default_pic.png"; ?>">
                                <?php endif; ?> 
                                <!--  <a href="#" class="profile-edit">edit</a> --></div>
                            <ul class="unstyled span10">
                                <style>
                                    .dvlabel{width: 150px; float: left; }
                                </style>
                                <li><span><div class="dvlabel">User Id:</div></span><?php if($unqid == ""){ echo "---";}else{ echo strtoupper($unqid); } ?></li>
                                <li><span><div class="dvlabel">Username:</div></span><?php if($uname == ""){ echo "---";}else{ echo ucfirst($uname); } ?></li>
                                <li><span><div class="dvlabel">First Name:</div></span> <?php  if($fname == ""){ echo "---";}else{ echo ucfirst($fname); } ?></li>
                                <li><span><div class="dvlabel">Last Name:</div></span> <?php if($lname == ""){ echo "---";}else{ echo ucfirst($lname); } ?></li>
                                <li><span><div class="dvlabel">Email:</div></span><?php if($remail == ""){ echo "---"; }else{ ?> <a href="mailto:<?php echo $remail; ?>"><?php echo $remail;  ?></a><?php } ?></li>
                                <li><span><div class="dvlabel">Work Email:</div></span><?php if($wemail == ""){ echo "---"; }else{ ?><a href="mailto:<?php echo $wemail; ?>"><?php echo $wemail; ?></a><?php } ?></li>
                                <li><span><div class="dvlabel">Mobile:</div></span>  <?php if($phone == ""){ echo "---";}else{ echo $phone; } ?></li>
                                <li><span><div class="dvlabel">Address:</div></span> <?php  if($address == ""){ echo "---";}else{ echo $address; } ?></li>
                                <li><span><div class="dvlabel">City:</div></span> <?php if($city == ""){ echo "---";}else{ echo $city;  } ?></li>
                                <li><span><div class="dvlabel">Zipcode:</div></span> <?php if($zip == ""){ echo "---";}else{ echo $zip; } ?></li>
                                <li><span><div class="dvlabel">State:</div></span> <?php if($state == ""){ echo "---";}else{ echo $state;  }?></li>
                                <li><span><div class="dvlabel">Counrty:</div></span> <?php if($ctr_name == ""){ echo "---";}else{ echo $ctr_name; } ?></li>
                                <li><span><div class="dvlabel">Status:</div></span> <?php  if($arrEditData[0]['u_status']=='1'): echo "Active";else: echo "Inactive"; endif; ?></li>
                                <li><span><div class="dvlabel">Registration Date:</div></span> <?php if($regdate == ""){ echo "---";}else{ echo $regdate; } ?></li><br/>
           <?php /* ?>                     <li><span><div class="dvlabel">Follower :</div></span> <?php echo count($arrData); ?></li>
                                <li><span><div class="dvlabel">Following :</div></span> <?php echo count($arrFlowng); ?></li>
                                <li><span><div class="dvlabel">Block User :</div></span> <?php echo count($arrBlock); ?></li><?php */ ?>
                            </ul>
                        </div>
                        <div class="tab-pane <?php if ($strAction == "1"):echo 'active'; endif; ?>" id="tab_1">
                            <div class="portlet box green">
                                <div class="portlet-title">
                                    <div class="caption"><i class="icon-reorder"></i><?php if ($strAction == "A"): echo "Add User"; else: echo $uname;  endif; ?>      </div>
                                </div>
                                <div class="portlet-body form">
                                    <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal form_valid" enctype="multipart/form-data" autocomplete="off">
                                    <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
<?php echo $objModule->getMessage(); ?>
                                        <div class="alert alert-error hide">
                                            <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                                        </div> 
<?php if ($strAction == "E"): ?>
                                        <div class="control-group">
                                            <label class="control-label">Email</label>
                                            <div class="controls">
                                                <span class="text"><?php echo $remail; ?></span>
                                            </div>                               
                                        </div>
                                        <?php endif; ?>
                                        <div class="control-group">
                                            <label class="control-label">Username<span class="required">*</span></label>
                                            <div class="controls">
                                                <input type="text" id="u_name" name="name" value="<?php echo $uname; ?>" class="span6 m-wrap required" onkeypress="return onlyAlphabets(event,this);"/>
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">First Name<span class="required">*</span></label>
                                            <div class="controls">
                                            <input type="text" id="u_firstnm" name="fname" value="<?php echo $fname; ?>" class="span6 m-wrap required" onkeypress="return onlyAlphabets(event,this);"/>
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Last Name<span class="required">*</span></label>
                                            <div class="controls">
                                            <input type="text" id="u_lastnm" name="lname" value="<?php echo $lname; ?>" class="span6 m-wrap required" onkeypress="return onlyAlphabets(event,this);" />
                                            </div>                               
                                        </div>
<?php if ($strAction == "A"): ?>
                                            <div class="control-group">
                                                <label class="control-label">Email<span class="required">*</span></label>
                                                <div class="controls">
                                                    <input type="text" id="u_email" name="email" value="<?php echo $pemail; ?>" class="span6 m-wrap required email"/>
                <!--                                    <span class="error_class"></span>-->
                                                </div>                               
                                            </div>
<?php endif; ?>
                                     <div class="control-group">
                                        <label class="control-label">Work Email</label>
                                        <div class="controls">
                                            <input type="text" id="u_wemail" name="wemail" value="<?php echo $wemail; ?>" class="span6 m-wrap email" autocomplete="off"/>
        <!--<span class="error_class"></span>-->
                                        </div>                               
                                    </div>

                                        <div class="control-group">
                                            <label class="control-label">Password <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                                            <div class="controls">
                                                <input type="password" name="password" value="" class="span6 m-wrap <?php if ($strAction == 'A'): echo 'required'; endif; ?> " autocomplete="off"/>
                                                <?php if ($strAction == "E"): ?><br/>
                                                    <span class="help-inline">Leave blank if no change in password</span>
                                                <?php endif; ?>
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Mobile</label>
                                            <div class="controls">
                                                <input type="text" id="u_phone" name="phone" value="<?php echo $phone; ?>" class="span6 m-wrap phone" onkeypress="return isNumber(event);"/>
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Address</label>
                                            <div class="controls">
                                                <textarea name="addr" id="u_addr" rows="5" class="span6 m-wrap"><?php echo $address; ?></textarea>
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">City <span class="required">*</span></label>
                                            <div class="controls">
                                                <input type="text" id="u_city" name="city" value="<?php echo $city; ?>" class="span6 m-wrap required" />
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Postal Code</label>
                                            <div class="controls">
                                                <input type="text" class="span6 m-wrap"  id="u_zip" name="zipcode" value="<?php echo $zip; ?>"/>
                                            </div>
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">State <span class="required">*</span></label>
                                            <div class="controls">
                                                <input type="text" id="u_state" name="state" value="<?php echo $state; ?>" class="span6 m-wrap required"/>
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Country <span class="required">*</span></label>
                                            <div class="controls">
                                                <select name="country" id="u_country" class="required span6 m-wrap required">
                                                    <option value="">Select country</option>
                                                    <?php foreach ($arrCountry as $intKey => $strValye): ?>
                                                        <option value="<?php echo $strValye['ctr_id']; ?>" <?php if ($strValye['ctr_id'] == $country): echo 'selected'; endif; ?>><?php echo $strValye['ctr_name']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Profile Pic</label>
                                            <div class="controls">
                                                <input type="file" name="image" class="invalid_file" id="image"/>
                                                <input type="hidden" name="delete_image" id="delete_image" value="0"><br/>
                                                <br/>
                                                <div class="edit-photo">
<?php if ($strAction == "E" && file_exists($path2.$uimage) && $uimage != ''): ?>
                                                        <img id="list1" src="<?php echo $path2.$uimage; ?>" width="80" height="80" />
                                                        <a id="link1"  href="javascript://" class="del-img-btn ajax" onclick="deleteImg('', '', 'list1', '', 'link1')"></a>
<?php endif; ?>
                                                    <input type="hidden" id="delImg" value="0" name="delImg" />
                                                    <img src="" id="list" class="img_hide" />
                                                    <a id="link" style="display:none;" href="javascript://" class="del-img-btn" onclick="deleteImg('', '', 'list', '', 'link')"></a>
                                                </div>    
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Cover Image</label>
                                            <div class="controls">
                                                <input type="file" name="image1" class="covinvalid_file" id="image1"/>
                                                <input type="hidden" name="delete_image1" id="delete_image1" value="0"><br/>
                                                <br/>
                                                <div class="edit-photo">
<?php if ($strAction == "E" && file_exists($cpath.$cimage) && $cimage != ''): ?>
                                                        <img id="list11" src="<?php echo $cpath.$cimage; ?>" width="80" height="80" />
                                                        <a id="link11"  href="javascript://" class="del-img-btn ajax" onclick="deleteImg1('', '', 'list11', '', 'link11')"></a>
<?php endif; ?>
                                                    <input type="hidden" id="delImg1" value="0" name="delImg1" />
                                                    <img src="" id="list2" class="img_hide" />
                                                    <a id="link2" style="display:none;" href="javascript://" class="del-img-btn" onclick="deleteImg1('', '', 'list', '', 'link')"></a>
                                                </div>    
                                            </div>                               
                                        </div>
                                        <div class="control-group">
                                            <label class="control-label">Status</label>
                                            <div class="controls">
                                                <select name="status" class="span6 m-wrap">
                                                    <option value="0" <?php if ($status  == '0') { ?> selected="selected" <?php } ?>>Inctive</option>
                                                    <option value="1" <?php if ($status  == '1') { ?> selected="selected" <?php } ?>>Active</option>
                                                </select>
                                            </div>                               
                                        </div>
                                        <input type="hidden" name="hdnImage" value="<?php echo $uimage; ?>" />
                                        <input type="hidden" name="hdnImage1" value="<?php echo $cimage; ?>" />
                                        <input type="hidden" name="hdnId" id="hdnId"  value="<?php echo $_REQUEST['id']; ?>" />								
                 <hr/>
                 <div class="caption"><h3>Company Detail</h3></div>
                 <hr/>
                 
                <div class="control-group">
                    <label class="control-label">Company Name <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                <div class="controls">
                    <input type="text" id="coname" name="coname" value="<?php echo $coname; ?>" class="span6 m-wrap  <?php if ($strAction == 'A'): ?>required <?php endif; ?>" />
                </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Phone <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                    <div class="controls">
                    <input type="text" id="cophone" name="cophone" value="<?php echo $cophone; ?>" class="span6 m-wrap <?php if ($strAction == 'A'): ?>required <?php endif; ?>" onkeypress="return isNumber(event);"/>
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Email <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                    <div class="controls">
                        <input type="text" id="coemail" name="coemail" value="<?php echo $coemail; ?>" class="span6 m-wrap <?php if ($strAction == 'A'): ?>required <?php endif; ?> email" />
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Fax</label>
                    <div class="controls">
                        <input type="text" id="cofax" name="cofax" value="<?php echo $cofax; ?>" class="span6 m-wrap phone" onkeypress="return isNumber(event);"/>
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Register Year <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                    <div class="controls">
                       <input type="text" id="coregyr" name="coregyr" value="<?php echo $coregyr; ?>" class="span6 m-wrap <?php if ($strAction == 'A'): ?>required <?php endif; ?>" onkeypress="return isNumber(event);" />
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Number of employee <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                    <div class="controls">
                       <input type="text" id="conemp" name="conemp" value="<?php echo $conemp; ?>" class="span6 m-wrap <?php if ($strAction == 'A'): ?>required <?php endif; ?>" onkeypress="return isNumber(event);" />
                    </div>                               
                </div>
               
                <div class="control-group">
                    <label class="control-label">Website</label>
                    <div class="controls">
                       <input type="text" id="coweb" name="coweb" value="<?php echo $coweb; ?>" class="span6 m-wrap"  />
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">About</label>
                    <div class="controls">
                        <textarea name="coabout" id="coabout" rows="5" class="span6 m-wrap"><?php echo $coabout; ?></textarea>
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Interest</label>
                    <div class="controls">
                    	<select name="cointrest[]" id="cointrest"  class="span6 m-wrap" Multiple="multiple">
                        <?php
						$cnarr = explode(",",$cointrest);
						$selint = $objData->getAll("SELECT * FROM tbl_interest WHERE 1");
						foreach($selint AS $valInt){
						?>
                        <option value="<?php echo $valInt['id']; ?>" <?php if(in_array($valInt['id'],$cnarr)){   echo "Selected='selected'"; } ?>><?php echo $valInt['iname']; ?></option>
                        <?php } ?>
                        </select>
                    </div>                               
                </div>
                 <div class="control-group">
                    <label class="control-label">Company Address</label>
                    <div class="controls">
                        <textarea name="coaddr" id="coaddr" rows="5" class="span6 m-wrap"><?php echo $coaddr; ?></textarea>
                    </div>                               
                </div>
                 <div class="control-group">
                    <label class="control-label">City <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                    <div class="controls">
                        <input type="text" id="cocity" name="cocity" value="<?php echo $cocity; ?>" class="span6 m-wrap <?php if ($strAction == 'A'): ?>required <?php endif; ?>" />
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Zip</label>
                    <div class="controls">
                        <input type="text" class="span6 m-wrap"  id="cozip" name="cozip" value="<?php echo $cozip; ?>"/>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label">State <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                    <div class="controls">
                        <input type="text" id="costate" name="costate" value="<?php echo $costate; ?>" class="span6 m-wrap <?php if ($strAction == 'A'): ?>required <?php endif; ?>"/>
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Country <?php if ($strAction == 'A'): ?><span class="required">*</span><?php endif; ?></label>
                    <div class="controls">
                        <select name="cocountry" id="cocountry" class="<?php if ($strAction == 'A'): ?>required <?php endif; ?> span6 m-wrap <?php if ($strAction == 'A'): ?>required<?php endif; ?>">
                            <option value="">Select country</option>
                            <?php foreach ($arrCountry as $intKey => $strValye): ?>
                                <option value="<?php echo $strValye['ctr_id']; ?>" <?php if ($strValye['ctr_id'] == $cocountry): echo 'selected'; endif; ?>><?php echo $strValye['ctr_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>                               
                </div>                 
                <div class="control-group">
                    <label class="control-label">Company Image</label>
                    <div class="controls">
                        <input type="file" name="coimage" class="coinvalid_file" id="coimage"/>
                        <input type="hidden" name="codelete_image" id="codelete_image" value="0"><br/>
                        <br/>
                        <div class="edit-photo">
<?php if ($strAction == "E" && file_exists($copath.$coimage) && $coimage != ''): ?>
                                <img id="colist1" src="<?php echo $copath.$coimage; ?>" width="80" height="80" />
                                <a id="colink1"  href="javascript://" class="del-img-btn ajax" onclick="deleteImgco('', '', 'list1', '', 'link1')"></a>
<?php endif; ?>
                            <input type="hidden" id="codelImg" value="0" name="codelImg" />
                            <img src="" id="colist" class="img_hide" />
                            <a id="colink" style="display:none;" href="javascript://" class="del-img-btn" onclick="deleteImgco('', '', 'list', '', 'link')"></a>
                        </div>    
                    </div>                               
                </div>
                <input type="hidden" name="hdnImagecomp" value="<?php echo $coimage; ?>" />
                <input type="hidden" name="hdnId" id="hdnId"  value="<?php echo $_REQUEST['id']; ?>" />
                                         
                 <div class="form-actions">
                    <input type="submit" name="submit" class="btn blue" value="<?php echo $btn; ?>">
                </div>
            </form>
        </div>
        <!-- END FORM-->
    </div>
</div>
                      
                        <?php  if ($strAction == "E"): ?>
                       
                            <div class="tab-pane " id="tab_2">
                                <div class="portlet box green">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-globe"></i>Follower list</div>
                                    </div>
                                    <div class="portlet-body">
                                        <table class="table table-striped table-bordered table-hover table-full-width" <?php if(count($arrData)>0){ echo "id='sample_2'"; } ?>>
                                            <thead>
                                                <tr>
                                                    <th style="display:none"></th>
                                                    <th width="25px">#</th>
                                                    <th>Name</th>
                                                    <th>Started Following</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
											if(count($arrData)>0){
											$i =1; 
											foreach ($arrData as $intKey => $strValue):
											 if (!in_array($strValue['u_id'], $bllist)) {
											 ?>
                                                <tr class="odd gradeX">
                                                    <td style="display:none"></td>
                                                    <td><?php echo $i; ?></td>
                                                    <td><a href="user_add.php?id=<?php echo $strValue['u_id']; ?>"><?php echo ucfirst($strValue['u_firstnm'])." ".ucfirst($strValue['u_lastnm']); ?></a></td>
                                                    <td><?php echo time_diff($strValue['cdate'],date('Y-m-d H:i:s'));?></td>
                                                </tr>
                                                <?php
                                                $i++;
											 }
											endforeach;
											 }
                                                    else
                                                    { ?>
                                                    <tr>
                                                        <td colspan=5>No Record found </td>
                                                    </tr>
                                                    <?php } ?>                               
                                            </tbody>
                                        </table>
                                    </div>
                                </div> 
                            </div>
                        <?php endif; ?>
                        <?php  if ($strAction == "E"): ?>
                       
                            <div class="tab-pane " id="tab_3">
                                <div class="portlet box green">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-globe"></i>Following list</div>
                                    </div>
                                    <div class="portlet-body">
                                        <table class="table table-striped table-bordered table-hover table-full-width" <?php  if(count($arrFlowng)>0){ echo "id='sample_3'"; }?>>
                                            <thead>
                                                <tr>
                                                    <th style="display:none"></th>
                                                    <th width="25px">#</th>
                                                    <th>Name</th>
                                                    <th>Started Following</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php 
                                                if(count($arrFlowng)>0){
													$i=1;
                                                foreach ($arrFlowng as $intKey => $strValue):
												 if (!in_array($strValue['u_id'], $bllist)) { ?>
                                            <tr class="odd gradeX">
                                                <td style="display:none"></td>
                                                <td><?php echo $i; ?></td>
                                                <td><a href="user_add.php?id=<?php echo $strValue['u_id']; ?>"><?php echo ucfirst($strValue['u_firstnm'])." ".ucfirst($strValue['u_lastnm']); ?></a></td>
                                                <td><?php echo time_diff($strValue['cdate'],date('Y-m-d H:i:s')); ?></td>
                                            </tr>
                                                    <?php
												 	$i++;
												 }
													 endforeach;                                                   
                                                    }
                                                    else
                                                    { ?>
                                                    <tr>
                                                        <td colspan=5>No Record found </td>
                                                    </tr>
                                                    <?php } ?>                              
                                            </tbody>
                                        </table>
                                    </div>
                                </div> 
                            </div>
                        <?php endif; ?>
                        <?php  if ($strAction == "E"): ?>
                        <?php
				 $arrData1 = $objData->getAll("SELECT tu.u_id,tu.u_name,tu.u_firstnm,tu.u_lastnm,b.Cdate FROM block_user as b RIGHT JOIN users as tu ON b.To_User=tu.u_id WHERE b.By_User= '" . $_REQUEST['id'] . "'");
                 //$arrData1 = $objData->getAll("SELECT tu.u_id,tu.u_name,b.Cdate  FROM users AS tu LEFT JOIN block_user AS b ON tu.u_id = b.To_User WHERE  b.By_User= '" . $_REQUEST['id'] . "'");                          
                 ?>
                            <div class="tab-pane " id="tab_4">
                                <div class="portlet box green">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-globe"></i>Block list</div>
                                    </div>
                                    <div class="portlet-body">
                                         <table class="table table-striped table-bordered table-hover table-full-width" <?php if(count($arrData1)>0){ echo "id='sample_7'"; }?>>
                                            <thead> 
                                                <tr>
                                                    <th style="display:none"></th>
                                                    <th width="25px">#</th>
                                                    <th>Name</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php 
                                                if(count($arrData1)>0){
                                                foreach ($arrData1 as $intKey => $strValue): ?>
                                                    <tr class="odd gradeX">
                                                        <td style="display:none"></td>
                                                        <td><?php echo $intKey + 1; ?></td>
                                                        <td><a href="user_add.php?id=<?php echo $strValue['u_id']; ?>"><?php echo ucfirst($strValue['u_firstnm'])." ".ucfirst($strValue['u_lastnm']); ?></a></td>
                                                        <td><?php echo time_diff($strValue['Cdate'],date('Y-m-d H:i:s')); ?></td>
                                                    </tr>
                                                    <?php endforeach;                                                   
                                                    }
                                                    else
                                                    { ?>
                                                    <tr>
                                                        <td colspan=5>No Record found </td>
                                                    </tr>
                                                    <?php } ?>                              
                                            </tbody>
                                        </table>
                                    </div>
                                </div> 
                            </div>
                        <?php endif; ?> 
                        <?php  if ($strAction == "E"): ?>
                        
                            <div class="tab-pane " id="tab_7">
                                <div class="portlet box green">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-globe"></i>Product</div>
                                    </div>
                                    <div class="portlet-body">
                                        <table class="table table-striped table-bordered table-hover table-full-width" <?php  if(count($arrProd)>0){ echo "id='sample_1'"; }?>>
                                            <thead>
                                                <tr>
                                                    <th style="display:none"></th>
                                                    <th width="25px">#</th>
                                                    <th>Product Name</th>
                                                    <th>Category</th>
                                                    <th>SubCategory</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php 
                                                if(count($arrProd)>0){
                                                foreach ($arrProd as $intKey => $strValue): ?>
        <tr class="odd gradeX">
            <td style="display:none"></td>
            <td><?php echo $intKey + 1; ?></td>
            <td><a href="view_product.php?id=<?php echo $strValue['pids']; ?>"><?php echo ucfirst($strValue['i_name']); ?></a></td>
            <td><?php echo $strValue['c_name']; ?></td>
            <td><?php echo $strValue['i_subctname']; ?></td>
            <td><?php echo time_diff($strValue['i_crdate'],date('Y-m-d H:i:s')); ?></td>
        </tr>
                                                    <?php endforeach;                                                   
                                                    }
                                                    else
                                                    { ?>
                                                    <tr>
                                                        <td colspan=5>No Record found </td>
                                                    </tr>
                                                    <?php } ?>                              
                                            </tbody>
                                        </table>
                                    </div>
                                </div> 
                            </div>
                        <?php endif; ?>
                         <?php  if ($strAction == "E"): ?>
                        
                            <div class="tab-pane " id="tab_6">
                                <div class="portlet box green">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-globe"></i>Report to Spam</div>
                                    </div>
                                    <div class="portlet-body">
                                        <table class="table table-striped table-bordered table-hover table-full-width" <?php  if(count($arrBlock)>0){ echo "id='sample_5'"; }?>>
                                            <thead>
                                                <tr>
                                                    <th style="display:none"></th>
                                                    <th width="25px">#</th>
                                                    <th>Name</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php 
                                                if(count($arrBlock)>0){
                                                foreach ($arrBlock as $intKey => $strValue): ?>
                                                    <tr class="odd gradeX">
                                                        <td style="display:none"></td>
                                                        <td><?php echo $intKey + 1; ?></td>
                                                        <td><a href="user_add.php?id=<?php echo $strValue['u_id']; ?>"><?php echo ucfirst($strValue['u_name']); ?></a></td>
                                                        <td><?php echo time_diff($strValue['cdate'],date('Y-m-d H:i:s')); ?></td>
                                                    </tr>
                                                    <?php endforeach;                                                   
                                                    }
                                                    else
                                                    { ?>
                                                    <tr>
                                                        <td colspan=5>No Record found </td>
                                                    </tr>
                                                    <?php } ?>                              
                                            </tbody>
                                        </table>
                                    </div>
                                </div> 
                            </div>
                        <?php endif; ?>   
                         <?php  if ($strAction == "E"): ?>
                        <?php 
						$arrData22 = $objData->getAll("SELECT tr.*,tu.u_name,tu.u_id FROM tbl_review tr
                                    RIGHT JOIN users tu ON tu.u_id = tr.re_from WHERE tr.re_to='".$_REQUEST['id']."'
                                     ORDER BY tr.re_id DESC"); 
                           // $arrData1 = $objData->getAll("SELECT tu.u_id,tu.u_name,b.Cdate  FROM users AS tu LEFT JOIN block_user AS b ON tu.u_id = b.To_User WHERE  b.By_User= '" . $_REQUEST['id'] . "'");                           
                        ?>
                            <div class="tab-pane " id="tab_5">
                                <div class="portlet box green">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-globe"></i>Review</div>
                                    </div>
                                    <div class="portlet-body">
                                        <table class="table table-striped table-bordered table-hover table-full-width" <?php if(count($arrData22)>0){ echo "id='sample_6'"; } ?>>
                                            <thead>
                                                <tr>
                                                    <th style="display:none"></th>
                                                    <th width="25px">#</th>
                                                    <th>User Name</th>
                                                    <th>Comment</th>
                                                    <th>Avarage Rating</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php 
							if(count($arrData22)>0){
							foreach ($arrData22 as $intKey => $strValue): ?>
                                                    <tr class="odd gradeX">
                                                        <td style="display:none"></td>
                                                        <td><?php echo $intKey + 1; ?></td>
                                                       <td><a href="user_add.php?id=<?php echo $strValue['u_id']; ?>"><?php echo ucfirst($strValue['u_name']); ?></a></td>
                                                        <td><?php echo stripslashes($strValue['re_text']);?></td>
                                                        <td><?php 
									 $rating =  $strValue['re_avg'];
									 $frt = ($rating*5)/100;
									 $finalratings =  round($frt,2);
									 if (strpos( $finalratings, '.' ) === 1 )
									 			$flag=1;
									 else
									 			$flag=0;
									 if($finalratings >0) 
									 {
										 $j=1;
										 for($j=1;$j<=$finalratings;$j++)
										 {
												echo "<img src=images/star2.gif>";	 
										 }
										 if($flag==1)
										 {
											 echo "<img src=images/star3.gif>";	
											 for($k=$finalratings;$j<5;$j++)
											 {
													echo "<img src=images/star1.gif>";	 
											 }
										 }
										 if($flag==0)
										 {
											 for($k=$finalratings;$j<=5;$j++)
											 {
													echo "<img src=images/star1.gif>";	 
											 }
										 }
									 }
									 else
									 {
										 $z=1;
										 for($z=1;$z<=5;$z++)
										 {
												echo "<img src=images/star1.gif>";	 
										 } 
									  }
									?></td>
                                          <td><?php echo time_diff($strValue['re_date'],date('Y-m-d H:i:s')); ?></td>                                          </tr>
                                                    <?php endforeach; 
													}
                                                    else
                                                    { ?>
                                                    <tr>
                                                        <td colspan=5>No Record found </td>
                                                    </tr>
                                                    <?php } ?>                                 
                                            </tbody>
                                        </table>
                                    </div>
                                </div> 
                            </div>
                        <?php endif; ?>
                    </div>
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
	function deleteImg1(intId, strPhoto, strFileId, strImageId, linkId)
    {
        var strClass = jQuery("#" + linkId).hasClass("ajax");
        if (strClass == true)
        {
            var r = confirm("Are you sure want to delete ?");
            if (r == true)
            {
                jQuery("#delete_image1").val(1);
                jQuery("#list11").hide();
                jQuery("#link11").hide();
                jQuery('#image1').val('');
            }
        }
        else
        {
            jQuery("#list2").attr("src", "");
            jQuery("#list2").hide();
            jQuery("#link2").hide();
            jQuery('#image1').val('');
        }
    }
	function deleteImgco(intId, strPhoto, strFileId, strImageId, linkId)
    {
		var strClass = jQuery("#" + linkId).hasClass("ajax");
        if (strClass == true)
        {
            var r = confirm("Are you sure want to delete ?");
            if (r == true)
            {
                jQuery("#codelete_image").val(1);
                jQuery("#colist1").hide();
                jQuery("#colink1").hide();
                jQuery('#coimage').val('');
            }
        }
        else
        {
            jQuery("#colist").attr("src", "");
            jQuery("#colist").hide();
            jQuery("#colink").hide();
            jQuery('#coimage').val('');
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
			jQuery('#sample_2').dataTable({
                "aLengthMenu": [
                    [50, 100, 200, -1],
                    [50, 100, 200, "All"] // change per page values here
                ],
                "iDisplayLength": 50,
            });
			jQuery('#sample_3').dataTable({
                "aLengthMenu": [
                    [50, 100, 200, -1],
                    [50, 100, 200, "All"] // change per page values here
                ],
                "iDisplayLength": 50,
            });
			jQuery('#sample_7').dataTable({
                "aLengthMenu": [
                    [50, 100, 200, -1],
                    [50, 100, 200, "All"] // change per page values here
                ],
                "iDisplayLength": 50,
            });
			jQuery('#sample_5').dataTable({
                "aLengthMenu": [
                    [50, 100, 200, -1],
                    [50, 100, 200, "All"] // change per page values here
                ],
                "iDisplayLength": 50,
            });
			jQuery('#sample_6').dataTable({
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
	$(".covinvalid_file").change(function(event, e) {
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
                    var output = document.getElementById('list2');
                    output.src = dataURL;
                    jQuery("#list2").show();
                    jQuery("#link2").show();
                };
                reader.readAsDataURL(input.files[0]);
            };
            img.onerror = function() {
                alert("not a valid file: " + file.type);
            };
            img.src = _URL.createObjectURL(file);
        }
    });
	 $(".coinvalid_file").change(function(event, e) {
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
                    var output = document.getElementById('colist');
                    output.src = dataURL;
                    jQuery("#colist").show();
                    jQuery("#colink").show();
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