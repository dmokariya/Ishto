<?php
$strAction = ($_GET['id'] != '') ? 'E' : 'A';

if (isset($_POST['submit'])) {
    if (trim($_POST['name']) != '') {
        $cond = "";
        if ($strAction == 'E') {
            $cond = " and id!='" . $_POST['id'] . "'";
        }
        $objData->getAll("select name from forum_categories where name='" . ucfirst(trim($_POST['name'])) . "' " . $cond . "");
        $total = $objData->intTotalRows;
        if ($total == 0) {
            $var1 = "";
            $objData->setTableDetails('forum_categories', 'id');
            $objData->setFieldValues('slug', url_slug($_POST['name']));
            $objData->setFieldValues('name', $_POST['name']);
            $objData->setFieldValues('created_at', date("Y-m-d h:i:s"));

            if ($strAction == 'E') {
                $objData->setFieldValues('updated_at', date("Y-m-d h:i:s"));
                $objData->setWhere("id='" . $_POST['id'] . "'");
                $objData->update();
            } else {
                $objData->insert();
            }
            $objModule->redirect('categories_list.php');

        } else {
            $objModule->setMessage('Category name alredy exist', 'error');
        }
    } else {
        $objModule->setMessage('Fill all required field', 'error');
    }    
}

if($strAction=="E"):
    $catEditData = $objData->getAll("SELECT * FROM forum_categories WHERE id = '".$_REQUEST['id']."'");
    $id = $catEditData[0]['id'];
    $name = $catEditData[0]['name'];
    $sbtn = "Edit";
else:
    $name = $_REQUEST['name'];
    $sbtn = "Add";
endif; 

function url_slug($str, $replace=array(), $delimiter='-', $maxLength=200) 
    {

        if( !empty($replace) ) {
            $str = str_replace((array)$replace, ' ', $str);
        }

        $clean = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
        $clean = preg_replace("%[^-/+|\w ]%", '', $clean);
        $clean = strtolower(trim(substr($clean, 0, $maxLength), '-'));
        $clean = preg_replace("/[\/_|+ -]+/", $delimiter, $clean);
        return $clean;
    }
?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    <?php if($strAction=="E"){echo "Edit Categories";}else{ echo "Add Categories"; } ?>                   
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="cat_list.php">List Categories</a>
                        <span class="icon-angle-right"></span>
                    </li>
                    <li><?php if($strAction=="E"){echo "Edit Categories";}else{ echo "Add Categories"; } ?></li>
                    <div class="btn-group" style="margin-top:-7px; float:right">
                        <a href="categories_list.php"><button id="sample_editable_1_new" class="btn green">
                            List Categories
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
                        <li class="active"><a href="#tab_1" data-toggle="tab">Categories</a></li>
                    </ul>
                    <div class="tab-content">
                    <div class="tab-pane active" id="tab_1">
                        <div class="portlet box green">
                            <div class="portlet-title">
                                <div class="caption"><i class="icon-reorder"></i><?php if($strAction=="E"){echo "Edit Categories";}else{ echo "Add Categories"; } ?></div>
                            </div>
                            <div class="portlet-body form">
                                <form  method="post" id="form_sample_2" name="form_sample_3" class="form-horizontal form_valid" enctype="multipart/form-data">
                                <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                                    <input type="hidden" name="id" id="id"  value="<?php echo $_REQUEST['id'];?>" />
                                    <?php echo $objModule->getMessage(); ?>
                                    <div class="alert alert-error hide">
                                        <button class="close" data-dismiss="alert"></button>You have some form errors. Please check below.
                                    </div> 
                                    <div class="control-group">
                                        <label class="control-label">Name<span class="required">*</span></label>
                                        <div class="controls">
                                            <input type="text" id="name" name="name" value="<?php echo $name; ?>" class="span6 m-wrap required"  autocomplete="off"/>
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

     var _URL = window.URL || window.webkitURL;
 
</script>