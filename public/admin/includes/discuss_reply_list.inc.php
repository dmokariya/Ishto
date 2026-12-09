<?php 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])){
    $objData->getAll("DELETE from   discuss_answer where id = '".(int)$_POST['id']."'");  // Delete from User Table
    $objModule->redirect('discuss_reply_list.php');  
}
$getTags = $objData->getAll("select * from  discuss_answer");
?>
<div class="page-content">
    <!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    <div id="portlet-config" class="modal hide">
        <div class="modal-header">
            <button data-dismiss="modal" class="close" type="button"></button>
            <h3>portlet Settings</h3>
        </div>
        <div class="modal-body">
            <p>Here will be a configuration form</p>
        </div>
    </div>
    <!-- END SAMPLE PORTLET CONFIGURATION MODAL FORM-->
    <!-- BEGIN PAGE CONTAINER-->        
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN PAGE TITLE & BREADCRUMB-->
                <h3 class="page-title">
                   Discuss Reply
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <i class="icon-angle-right"></i>
                    </li>
                    <li>
                       Discuss Reply
                    </li>
                    <div class="btn-group" style="float:right; margin-top:-7px;">
                    
                </div>
                </ul>
                <!-- END PAGE TITLE & BREADCRUMB-->
            </div>
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN EXAMPLE TABLE PORTLET-->
               
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption"><i class="icon-globe"></i>Discuss Reply list</div>
                    </div>
                    
                    <div class="portlet-body">
                        <?php echo $objModule->getMessage();?>
                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_1">
                            <thead>
                                <tr>
                                    <th style="display:none"></th>
                                    <th width="25px">#</th>
                                    <th>Reply ID</th>
                                    <th>User Name</th>
                                    <th width="400">Post Title</th>
                                    <th>Reply Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                             
                            <tbody>
                            <?php foreach($getTags as $intKey=>$strValue): ?>
                                <tr class="odd gradeX">
                                    <td style="display:none"></td>
                                    <td><?php echo $intKey+1; ?></td> 
                                    <td><?php echo strtoupper($strValue['id']); ?></td>
                                    <td>
                                        <?php
                                            $getUser = $objData->getAll("select u_firstnm, u_lastnm from users where u_id =".$strValue['user_id']);
                                            echo $getUser[0]['u_firstnm']." ".$getUser[0]['u_lastnm'];  
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            $getUser = $objData->getAll("select title from forum_discussion where id =".$strValue['post_id']);
                                            echo $getUser[0]['title'];  
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(strlen($strValue['text']) > 150) {
                                                echo substr($strValue['text'], 0, 150) . '.....';
                                            } else {
                                                echo $strValue['text'];
                                            }
                                        ?>
                                    </td>
                                    <td><a href="discuss_reply_edit.php?id=<?php echo $strValue['id'];?>" class="btn mini purple"><i class="icon-edit"></i></a>
                                   <a href="javascript:;" onclick="doYouWantTo('<?php echo $strValue['id'];?>')" class="btn mini red"><i class="icon-trash"></i></a></td></tr>
                                <?php endforeach;?>                              
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
        </div>
        <!-- END PAGE CONTENT-->
    </div>
    <!-- END PAGE CONTAINER-->
</div>
<script type="text/javascript">
	function doYouWantTo(id){ pcgPost('discuss_reply_list.php', id); }
	
	
</script>