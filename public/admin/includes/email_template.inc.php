<?php
    
    include('../lib/dbo.class.php'); // include database class
    $welcome_email_subject = $db->row_array("select * from email_templates where type = 'welcome_email_subject'");
    $welcome_email_subject = $welcome_email_subject['value'];
    
    $welcome_email = $db->row_array("select * from email_templates where type = 'welcome_email'");
    $welcome_email = $welcome_email['value'];
    
    $intro_email_subject = $db->row_array("select * from email_templates where type = 'intro_email_subject'");
    $intro_email_subject = $intro_email_subject['value'];
    
    $intro_email = $db->row_array("select * from email_templates where type = 'intro_email'");
    $intro_email = $intro_email['value'];
    

?>
<div class="page-content">
    <div class="container-fluid">
        <!-- BEGIN PAGE HEADER-->   
        <div class="row-fluid">
            <div class="span12">
                <h3 class="page-title">
                    Email Templates
                </h3>
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="dashboard.php">Home</a> 
                        <span class="icon-angle-right"></span>
                    </li>
                    <li>
                        <a href="email_templates.php">Email Templates</a>
                    </li>
                </ul>
                
                <div id="notification"></div>
                
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="tabbable tabbable-custom boxless">
                    <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab_1" data-toggle="tab">Email Templates</a></li>
                    </ul>
                    <div class="tab-content">
                    <div class="tab-pane active" id="tab_1">
                        <div class="portlet box green">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="icon-reorder"></i>
                                    Email Templates
                                </div>
                            </div>
                            <div class="portlet-body form">
            <form  method="post" id="et_form" class="form-horizontal form_valid" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
                
                <div class="control-group">
                    <label class="control-label">Welcome Email Subject<span class="required">*</span></label>
                    <div class="controls">
                        <input name="welcome_email_subject" class="span10 m-wrap required" placeholder="Welcome email subject" value="<?php echo $welcome_email_subject ?>" />
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">Welcome Email<span class="required">*</span></label>
                    <div class="controls">
                        <textarea name="welcome_email" id="welcome_email" rows="20" cols="80"><?php echo $welcome_email; ?></textarea>
                        Parameters: {name}
                    </div>                               
                </div>
                
                <div class="control-group">
                    <label class="control-label">Intro Email Subject<span class="required">*</span></label>
                    <div class="controls">
                        <input name="intro_email_subject" class="span10 m-wrap required" placeholder="Intro email subject" value="<?php echo $intro_email_subject; ?>" />
                    </div>                               
                </div>
                <div class="control-group">
                    <label class="control-label">3 days later<span class="required">*</span></label>
                    <div class="controls">
                        <textarea name="intro_email" id="intro_email" rows="20" cols="80"><?php echo $intro_email; ?></textarea>
                        Parameters: {name}
                    </div>                               
                </div>
                
               <div class="form-actions">
                   <input type="button" id="submit_btn" class="btn blue" value="Add">
                   <i id="submit_loader" class="fa fa-circle-o-notch fa-spin hide" style="margin-left: 10px;"></i>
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
    $(document).ready(function() {
        
        CKEDITOR.replace('welcome_email');
        CKEDITOR.config.height="500px";
        
        CKEDITOR.replace('intro_email');
        CKEDITOR.config.height="500px";
        
        
        $("#submit_btn").click(function(e) {
            e.preventDefault();
            
            var ckEditorValueService = $.trim(CKEDITOR.instances['welcome_email'].getData());
            $('#welcome_email').val(ckEditorValueService);
            
            var ckEditorValueService = $.trim(CKEDITOR.instances['intro_email'].getData());
            $('#intro_email').val(ckEditorValueService);
            
            var ele = $(this);
            $.ajax({
                url:"process_email_template.php",
                data:ele.parents("#et_form").serialize(),
                type:"post",
                dataType:"json",
                beforeSend:function() {
                    $('.error').text('');  
                    ele.prop('disabled', true);
                    $("#submit_loader").removeClass('hide');
                    $("#notification").html('');
                },
                success:function(data){
                    
                    ele.prop('disabled', false);
                    $("#submit_loader").addClass('hide');
                    
                    if(data.result == "validation_error"){
                        $.each(data.data, function(i,v){
                            $("#error_" + i).text(v);
                        });
                    }else if(data.result == "success"){
                        $("#notification").html('<div class="alert alert-success">'+data.message+'</div>');
                        $('html, body').animate({ scrollTop: $("html").offset().top }, 2000);
                    }else{
                        alert("Something went wrong. Please refresh the page !");
                    }
                    
                }
            });
            
        });
        
        
    });
</script>
