<?php
function ProdAddtest()
{
    if(isset($_FILES['test']['error']))
{
    echo "error".$_FILES['test']['error'];
}
   
 //  echo "a".$_FILES['test']['error'];
if(isset($_FILES['test']['name']))
{
    $filename=$_FILES['test']['name'];
echo $filename;
}
else
{
echo "no file!";
}

}
//ProdAddtest();
date_default_timezone_set('Asia/Calcutta');
//set_time_limit(0);
error_reporting(0); 
//ini_set("upload_max_filesize", "100M");
// include('config.php');
// require_once('lib/openfireservice.php');
// include('lib/base.php');
// include('lib/simpleimage.php');
// include('classes/Apns.php');
// include('classes/DataService.php');
// include('classes/GCM.php');
// // include composer autoload
// require '../vendor/autoload.php';
// require '../mail_config.php';
// import the Intervention Image Manager Class
//use Intervention\Image\ImageManagerStatic as Image;
if(isset($_REQUEST['name']))
{
   ProdAdd(); 
}
else
{
ProdAddtest();
}

// Arc
function ProdAdd() {  
    $objData = new PCGData();
    $arrJson = array(); 
    $name = $_REQUEST['name'];
    $user_id = $_REQUEST['user'];
    $cat_id = $_REQUEST['cat'];
    $scat_id = $_REQUEST['scat'];
    $desc = $_REQUEST['desc'];
    $selusr = $objData->getAll("SELECT * FROM users WHERE u_id='".$user_id."'");
 
    if($user_id == "" || count($selusr) == 0){
        $arrReturn['m'] = "2";
    }else{
        $objData->setTableDetails("tbl_item", 'i_id');
        $objData->setFieldValues("i_catid", $cat_id);
        $objData->setFieldValues("i_subct", $scat_id);
        $objData->setFieldValues("i_name", $name);
        $objData->setFieldValues("i_desc", stripslashes(str_replace("strhashtag","#",$desc)));
        $objData->setFieldValues("i_userid", $user_id);
    echo json_encode("rt"."th");
        for ($img = 1; $img <= 5; $img++) {
            
            $allowed =  array('gif','png' ,'jpg', 'jpeg');
            $temp=$_FILES['avatar1']['name'];
            echo json_encode("th1".$temp);
            if(!isset($_FILES['avatar'.$img]['name'])) {continue;}            
            
            $filename_chk = $_FILES['avatar' . $img]['name'];
            echo json_encode("th1".$filename_chk);
            $ext = pathinfo($filename_chk, PATHINFO_EXTENSION);
            $path = "upload/itm_image/";
            $thumbPath = "upload/itm_thumb/";
            if ($_FILES['avatar' . $img]['name'] != '' && in_array($ext,$allowed)) {
                $filename = $user_id . '_' . time() . $img . '.jpg';
                move_uploaded_file($_FILES['avatar' . $img]['tmp_name'], $path . $filename);
                
                if(file_exists($path.$filename)) { 
                    // generate thumb images of the product
                    // open an image file
                    $pimg = Image::make($path.$filename);

                    // backup status
                    $pimg->backup();

                    // perform some modifications
                    $pimg->resize(250, 188, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    // finally we save the image as a new file
                    $pimg->save($thumbPath. 'thumb_list_' . $filename);

                    // reset image (return to backup state)
                    $pimg->reset();

                    // perform other modifications  
                    $pimg->resize(300, 300, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $pimg->save($thumbPath . 'thumb_detail_' . $filename);

                    // reset image (return to backup state)
                    $pimg->reset();

                    // perform other modifications  
                    $pimg->resize(100, 100, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $pimg->save($thumbPath . 'thumb_detail_carousel_' . $filename);
                
                }                
                $objData->setFieldValues("img" . $img, $filename);
            } else {
                $objData->setFieldValues("img" . $img, NULL);
            }
        }

        $objData->setFieldValues("i_crdate", date('Y-m-d H:i:s'));
        $objData->setFieldValues("i_status", 1);
        $objData->insert();
        //echo $objData->strSQL;
        $last_id = $objData->intLastInsertedId;
        $get_follower = $objData->getAll("select frm_uid from tbl_follower where to_uid='".$user_id."'");
        if(!empty($get_follower))
        {
            foreach($get_follower as $follower)
            {
                //insert into notification
                $objData->setTableDetails("tbl_notification","noti_id");
                $objData->setFieldValues("noti_type",'1');
                $objData->setFieldValues("noti_from",$user_id);
                $objData->setFieldValues("noti_to",$follower['frm_uid']);
                $objData->setFieldValues("noti_item",$last_id);
                $objData->setFieldValues("noti_time",date('Y-m-d H:i:s'));
                $objData->insert();
            }
        }
        if ($last_id > 0) {
            $arrReturn['m'] = "1";
            $arrReturn['img'] = $objData->SITEURL . "/upload/itm_image/" . $filename;
        } else {
            $arrReturn['m'] = "0";
        }
    }

    $arrJson = removeNULL($arrReturn);
    unset($objData);
    echo json_encode($arrJson);
}