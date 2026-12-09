<div class="col-sm-12 edit_profile_div">
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <button type="button" class="btn color-11 size-2 hover-11 margin0" id='save_profile_edit' edit_id='{{isset($user) && $user['user_id'] ? $user['user_id'] : ''}}' data-url='{{ route('updateProfile',array('userId' => $user['user_id'])) }}'><i class="fa fa-save"></i>Save</button>
        <button type="button" class="btn color-10 size-2 hover-2 margin0" id='back'><i class="fa fa-reply"></i>Back</button>
    </div>
    <form id='user_profile_edit_form'>
        <div class="col-sm-12">
            <legend>Personal Information</legend>
            <div class="form-group col-sm-6">
                <label class="control-label">First Name</label>
                <input type="text" class="form-input" name="first_name" id="first_name" value="{{isset($user) && $user['u_firstnm'] ? $user['u_firstnm'] : '' }}"/>
            </div>
            <div class="form-group col-sm-6">
                <label class="control-label">Last Name</label>
                <input type="text" class="form-input" name="last_name" id="last_name" value="{{isset($user) && $user['u_lastnm'] ? $user['u_lastnm'] : '' }}"/>
            </div>
            <div class="clearfix"></div>
            <div class="col-sm-6">
                <div class='form-group'>
                    <label class="control-label">Email</label>
<!--                    <div class="input-group">                                                   -->
<!--                        <span class='none' id='email_hidden'>{{isset($user) && $user['u_email'] ? $user['u_email'] : '' }}</span>-->
                        <input class="form-input" autocomplete="off" type="text" name="email" id="email" placeholder="Email" value="{{isset($user) && $user['u_email'] ? $user['u_email'] : '' }}">
<!--                        <span class="input-group-addon verify email_verify" id="basic-addon1">Verified</span>-->
<!--                    </div>-->
<!--                    <input type="hidden" name="email_verified" id="email_verified" value='true'>-->
                    <span class="error" id="email_error"></span>
<!--                    <span class="error" id="email_verified_error"></span>
                    <a href="javascript:void(0)" id="change_email" class="change theme_color" data-type="email" data-url="{{route('verifyEmail')}}">Change</a>
                    <div class='otp_div'>
                        <p><span>We have sent a 6 digit verification code to this email address</span></p>
                        <span>Don't get E-Mail? </span><a href='javascript:void(0)' id='resend_code' data-type="email" data-url="{{route('verifyEmail')}}" class="theme_color resend">Resend Code</a><br/>
                        <label class='control-label'><span>CODE</span></label>
                        <input class='form-input' autocomplete="off" type='text' name='ev_code' id='ev_code' maxlength="6" placeholder="Enter 6 digit CODE..">
                        <span class='error' id='ev_code_error'></span><br/>
                        <button type="button" class="btn color-10 size-2 hover-2" id="ev_code_submit" style="margin: 10px 0 0;">Submit</button>
                    </div>     -->
                </div>
            </div>
            <div class="form-group col-sm-6">
                <label class="control-label">Work Email</label>
                <input type="text" class="form-input" name="work_email" id="work_email" value="{{isset($user) && $user['u_wrkemail'] ? $user['u_wrkemail'] : '' }}"/>
            </div>
            <div class="clearfix"></div>
            <div class="col-sm-6">
                <label class="control-label">Phone</label>
                <div class="form-group">
                    <div class="input-group">
<!--                        <span class='none' id='phone_hidden'>{{isset($user) && $user['u_phone'] ? $user['u_phone'] : '' }}</span>-->
                        <span class="input-group-addon user_profile_country_pc" id="basic-addon1">{{isset($user) && $user['userPhoneCode'] ? $user['userPhoneCode'] : '' }}</span>
                        <input class="form-input" autocomplete="off" type="text" id="phone" name="phone" placeholder="Mobile Number" aria-describedby="basic-addon1" value="{{isset($user) && $user['u_phone'] ? $user['u_phone'] : '' }}">
<!--                        <span class="input-group-addon verify phone_verify" id="basic-addon1">Verified</span>-->
                    </div>
<!--                    <input type="hidden" name="phone_verified" id="phone_verified" value="true">-->
                    <span class="error" id="phone_error"></span>
<!--                    <span class="error" id="phone_verified_error"></span>
                    <a href="javascript:void(0)" id="change_phone" class="change" data-type="phone" data-url="{{route('verifyPhone')}}">Change</a>
                    <div class='otp_div'>
                        <p><span>We have sent a 6 digit verification code to this number</span></p>
                        <span>Don't get SMS? </span><a href='javascript:void(0)' id='resend_otp' data-type="phone" data-url="{{route('verifyPhone')}}" class="resend">Resend Code</a><br/>
                        <label class='control-label'><span>OTP</span></label>
                        <input class='form-input' autocomplete="off" type='text' name='otp' id='otp' maxlength="6" placeholder="Enter 6 digit OTP..">
                        <span class='error' id='otp_error'></span><br/>
                        <button type="button" class="btn color-10 size-2 hover-2" id="otp_submit" style="margin: 10px 0 0;">Submit</button>
                    </div>                                        -->
                </div>            
            </div>
            <div class="form-group col-sm-6">
                <label class="control-label">Address</label>
                <textarea class="form-input" rows="3" name="address" id="address">{{isset($user) && $user['u_addr'] ? $user['u_addr'] : '' }}</textarea>
            </div>
            <div class="clearfix"></div>
            <div class='col-sm-6 form-group'>
                <label for="profile_image">Profile Image</label><br />
                <div class="upload_image_container" id="profile_image">
                    <div class="image_preview">
                        <?php if (isset($user) && $user["u_image"]) { ?>
                            <a href="<?php echo asset("upload/user_img/" . $user["u_image"]) ?>" data-lightbox='image' class="popup-link" title="<?php echo $user['u_image'] ?>">
                                <img src="<?php echo asset("upload/user_thumb/thumb_" . $user["u_image"]) ?>" />
                            </a>
                        <?php } else { ?>
                            <i class="fa fa-picture-o fa-2x"></i>
                        <?php } ?>
                    </div>
                    <div class="image_detail">
                        <?php if (isset($user) && $user["u_image"]) { ?>
                            <?php echo $user["u_image"]; ?>
                        <?php } else { ?>
                            No Image Uploaded.
                        <?php } ?>
                    </div>
                    <div class="image_button">
                        <span class="btn size-2 color-11 hover-11 margin0 fileinput-button" id="add_upload_file">                                    
                            <span>Add File</span>
                            <input type="file" name="file" id="profileFileupload" />
                        </span>
                        <?php if (isset($user) && $user["u_image"]) { ?>
                            <span class="btn size-2 color-10 hover-2 margin0" id="delete_upload" delete_file_name="<?php echo (isset($user) && $user['u_image']) ? $user['u_image'] : '' ?>" delete_thumb_file_path="<?php echo "upload/user_thumb/"; ?>" delete_id="<?php echo $user['user_id'] ?>" image_type="main" delete_file_path="<?php echo "upload/user_img/"; ?>">
                                <i class="fa fa-cross"></i>
                                <span>Delete</span>
                            </span>
                        <?php } ?>
                    </div>                        
                    <input type='hidden' name='profile_image' id='profile_image_hidden' value=''/>
                    <input type='hidden' name='profile_image_path' id='profile_image_path_hidden' value=''/>
                    <input type='hidden' name='profile_image_edit' id='profile_image_hidden_edit' value='{{(isset($user) && $user["u_image"]) ? $user["u_image"] : ""}}'/>
                    <input type='hidden' name='profile_image_path_edit' id='profile_image_path_hidden_edit' value='{{(isset($user) && $user["u_image"]) ? "upload/user_img/" : ""}}'/>
                    <input type='hidden' name='profile_thumb_path_edit' id='profile_thumb_path_hidden_edit' value='{{(isset($user) && $user["u_image"]) ? "upload/user_thumb/" : ""}}'/>
                    <div class="clearfix"></div>
                </div>
                <span class="error" id="profile_image_error"></span>
            </div>
            <!-- <div class='col-sm-6 form-group'>
                <label for="cover_image">Cover Image</label><br />
                <div class="upload_image_container" id="cover_image">
                    <div class="image_preview">
                        <?php if (isset($user) && $user["cover_img"]) { ?>
                            <a href="<?php echo asset("upload/cover_img/" . $user["cover_img"]) ?>" data-lightbox='cover' class="popup-link" title="<?php echo $user['cover_img'] ?>">
                                <img src="<?php echo asset("upload/cover_img/" . $user["cover_img"]) ?>" />
                            </a>
                        <?php } else { ?>
                            <i class="fa fa-picture-o fa-2x"></i>
                        <?php } ?>
                    </div>
                    <div class="image_detail">
                        <?php if (isset($user) && $user["cover_img"]) { ?>
                            <?php echo $user["cover_img"]; ?>
                        <?php } else { ?>
                            No Image Uploaded.
                        <?php } ?>
                    </div>
                    <div class="image_button">
                        <span class="btn fileinput-button size-2 color-11 hover-11 margin0" id="add_upload_file">
                            <span>Add File</span>
                            <input type="file" name="file" id="coverFileupload" />
                        </span>
                        <?php if (isset($user) && $user["cover_img"]) { ?>
                            <span class="btn size-2 color-10 hover-2 margin0" id="delete_upload" delete_file_name="<?php echo (isset($user) && $user['cover_img']) ? $user['cover_img'] : '' ?>" delete_thumb_file_path='<?php echo "upload/cover_img/"; ?>' delete_id="<?php echo $user['user_id'] ?>" image_type="cover" delete_file_path="<?php echo "upload/cover_img/"; ?>">
                                <i class="fa fa-cross"></i>
                                <span>Delete</span>
                            </span>
                        <?php } ?>
                    </div>
                    <input type='hidden' name='cover_image' id='cover_image_hidden' value=''/>
                    <input type='hidden' name='cover_image_path' id='cover_image_path_hidden' value=''/>
                    <input type='hidden' name='cover_image_edit' id='cover_image_hidden_edit' value='{{(isset($user) && $user["cover_img"]) ? $user["cover_img"] : ""}}'/>
                    <input type='hidden' name='cover_image_path_edit' id='cover_image_path_hidden_edit' value='{{(isset($user) && $user["cover_img"]) ? "upload/cover_img/" : ""}}'/>
                    <input type='hidden' name='cover_thumb_path_edit' id='cover_thumb_path_hidden_edit' value='{{(isset($user) && $user["cover_img"]) ? "upload/cover_img/" : ""}}'/>
                    <div class="clearfix"></div>
                </div> 
                <span class="error" id="cover_image_error"></span>
            </div> -->
            <div class="form-group col-sm-6">
                <label class="control-label">City</label>
                <input type="text" class="form-input" name="city" id="city" value="{{isset($user) && $user['u_city'] ? $user['u_city'] : '' }}"/>
            </div>
            <div class="clearfix"></div>
            <div class="form-group col-sm-6">
                <label class="control-label">Zip</label>
                <input type="text" class="form-input" name="zip" id="zip" value="{{isset($user) && $user['u_zip'] ? $user['u_zip'] : '' }}"/>
            </div>
            <div class="form-group col-sm-6">
                <label class="control-label">State</label>
                <input type="text" class="form-input" name="state" id="state" value="{{isset($user) && $user['u_state'] ? $user['u_state'] : '' }}"/>            
            </div>
            <div class="clearfix"></div>
            <div class="form-group col-sm-6">
                <label class="control-label">Country</label>
                <div class="be-custom-select-block">
                    <select class="be-custom-select" autocomplete="off" id="user_profile_country" name="country">
                        <option value="" disabled selected>Country</option>
                        @if(isset($countries) && !empty($countries))
                        @foreach($countries as $c)
                        <option value="{{$c['ctr_id']}}" data-pc="{{$c['ctr_pid']}}" {{isset($user) && $user['u_country'] == $c['ctr_id'] ? 'selected' : '' }}>{{$c['ctr_name']}}</option>
                        @endforeach
                        @endif                                            
                    </select>
                    <input type="hidden" name="user_profile_country_hidden" id="user_profile_country_hidden" value="{{isset($user) && $user['u_country'] ? $user['u_country'] : '' }}">
                </div>
                <span class="error" id="user_profile_country_hidden_error"></span>
            </div>
        </div>
        <div class="clearfix"></div>
    </form>
</div>
<div class="clearfix"></div>
<script>
    $(document).ready(function () {
        var newedit_file = false;
        var oldProfileImageDelete = false;
        $('#profileFileupload').fileupload({
            url: '{{route("upload")}}',
            maxFileSize: 30 * 1024 * 1024,
            autoUpload: true,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png|tiff|bmp|png|svg)$/i,
            pasteZone: null,
            submit: function (e, data) {
                if (($("#profile_image_hidden_edit").val() != '' && $("#profile_image_path_hidden_edit").val() != '') || ($("#profile_image_hidden").val() != '' && $("#profile_image_path_hidden").val() != '')) {
                    oldProfileImageDelete = true;
                    $("#profile_image #delete_upload").click();
                }
                $("#profile_image").find(".image_detail").html("<p>" + data.files[0].name + "</p>");
                $("#profile_image").find(".image_detail").append('<div class="progress progress-striped active"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">0%</div></div>');
            },
            progress: function (e, data) {
                var percent = parseInt(data.loaded / data.total * 100, 10);
                $("#profile_image").find(".progress .progress-bar").attr("aria-valuenow", percent).css("width", percent + "%").html(percent + "%");
            },
            done: function (e, data) {
                newedit_file = true;
                var new_filename = data._response.result.filename;
                var path = data._response.result.path;
                if (newedit_file) {
                    $('#profile_image #delete_upload').attr('delete_file_name', new_filename)
                    $('#profile_image #delete_upload').attr('delete_file_path', path)
                }
                $("#profile_image").find(".progress").remove();
                $("#profile_image").find(".image_preview").html("<img src='<?php echo asset(""); ?>" + path + new_filename + "'/>");
                $("#profile_image").find("#profile_image_hidden").val(new_filename);
                $("#profile_image").find("#profile_image_path_hidden").val(path);
                if ($("#profile_image").find("#delete_upload").length)
                    $("#profile_image").find("#delete_upload").attr("delete_file_name", new_filename);
                else {
                    var button = '<span class="btn size-2 color-10 hover-2 margin0" id="delete_upload" delete_file_name="' + new_filename + '" delete_file_path="' + path + '"><i class="fa fa-cross"></i><span>Delete</span></span>';
                    $("#profile_image").find(".image_button").append(button);
                }
            },
            fail: function (e, data) {
                console.log(data);
            }
        });

        var newCoverEdit_file = false;
        var oldCoverImageDelete = false;
        $('#coverFileupload').fileupload({
            url: '{{route("upload")}}',
            maxFileSize: 30 * 1024 * 1024,
            autoUpload: true,
            acceptFileTypes: /(\.|\/)(gif|jpe?g|png|tiff|bmp|png|svg)$/i,
            dropZone: $('.upload_image_container'),
            pasteZone: null,
            submit: function (e, data) {
                if (($("#cover_image_hidden_edit").val() != '' && $("#cover_image_path_hidden_edit").val() != '') || ($("#cover_image_hidden").val() != '' && $("#cover_image_path_hidden").val() != '')) {
                    oldCoverImageDelete = true;
                    $("#cover_image #delete_upload").click();
                }
                $("#cover_image").find(".image_detail").html("<p>" + data.files[0].name + "</p>");
                $("#cover_image").find(".image_detail").append('<div class="progress progress-striped active"><div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">0%</div></div>');
            },
            progress: function (e, data) {
                var percent = parseInt(data.loaded / data.total * 100, 10);
                $("#cover_image").find(".progress .progress-bar").attr("aria-valuenow", percent).css("width", percent + "%").html(percent + "%");
            },
            done: function (e, data) {
                newCoverEdit_file = true;
                var new_filename = data._response.result.filename;
                var path = data._response.result.path;
                if (newCoverEdit_file) {
                    $('#cover_image #delete_upload').attr('delete_file_name', new_filename)
                    $('#cover_image #delete_upload').attr('delete_file_path', path)
                }
                $("#cover_image").find(".progress").remove();
                $("#cover_image").find(".image_preview").html("<img src='<?php echo asset(""); ?>" + path + new_filename + "'/>");
                $("#cover_image").find("#cover_image_hidden").val(new_filename);
                $("#cover_image").find("#cover_image_path_hidden").val(path);
                if ($("#cover_image").find("#delete_upload").length)
                    $("#cover_image").find("#delete_upload").attr("delete_file_name", new_filename);
                else {
                    var button = '<span class="btn size-2 color-10 hover-2 margin0" id="delete_upload" delete_file_name="' + new_filename + '" delete_file_path="' + path + '"><i class="fa fa-cross"></i><span>Delete</span></span>';
                    $("#cover_image").find(".image_button").append(button);
                }
            },
            fail: function (e, data) {
                console.log(data);
            }
        });

        $(document).off("click", "#profile_image #delete_upload").on("click", "#profile_image #delete_upload", function () {
            var file = $(this).attr('delete_file_name');
            var path = $(this).attr('delete_file_path');
            var thumbPath = $(this).attr('delete_thumb_file_path');
            var id = $(this).attr('delete_id');
            if (typeof file != "undefined") {
                $.ajax({
                    url: '{{route("deleteUpload")}}',
                    type: 'post',
                    data: {file: file, path: path, thumbPath: thumbPath, withTableRecord: 'update', idColumn: 'u_id', tableColumn1: 'u_image', table: 'users', tableId: id ? id : false},
                    beforeSend: function () {
                    },
                    success: function (result) {
                        if (result) {
                            if (!oldProfileImageDelete) {
                                $("#profile_image").find(".image_preview").html('<i class="fa fa-picture-o fa-2x"></i>');
                                $("#profile_image").find("#profile_image_hidden").val("");
                                $("#profile_image").find("#profile_image_hidden_edit").val("");
                                $("#profile_image").find("#profile_image_path_hidden").val("");
                                $("#profile_image").find("#profile_image_path_hidden_edit").val("");
                                $("#profile_image").find(".image_detail").html("<p>No Image Uploaded!</p>");
                                if ($("#profile_image #delete_upload").length)
                                    $("#profile_image #delete_upload").remove();
                            }
                            oldProfileImageDelete = false;
                        } else {
                            alert(result);
                        }
                    },
                    error: function (xhr, status, error) {
                        $("#system_error").html("Some Error! Please Try again.");
                    },
                });
            } else {
                $("#profile_image").find(".image_preview").html('<i class="hi hi-picture fa-2x"></i>');
                $("#profile_image").find("#profile_image_hidden").val("");
                $("#profile_image").find("#profile_image_hidden_edit").val("");
                $("#profile_image").find("#profile_image_path_hidden").val("");
                $("#profile_image").find("#profile_image_path_hidden_edit").val("");
                $("#profile_image").find(".image_detail").html("<p>No Image Uploaded!</p>");
                if ($("#profile_image #delete_upload").length)
                    $("#profile_image #delete_upload").remove();
            }
        });

        $(document).off("click", "#cover_image #delete_upload").on("click", "#cover_image #delete_upload", function () {
            var file = $(this).attr('delete_file_name');
            var path = $(this).attr('delete_file_path');
            var thumbPath = $(this).attr('delete_thumb_file_path');
            var id = $(this).attr('delete_id');
            if (typeof file != "undefined") {
                $.ajax({
                    url: '{{route("deleteUpload")}}',
                    type: 'post',
                    data: {file: file, path: path, thumbPath: thumbPath, withTableRecord: 'update', idColumn: 'u_id', tableColumn1: 'cover_img', table: 'users', tableId: id ? id : false},
                    beforeSend: function () {
                    },
                    success: function (result) {
                        if (result) {
                            if (!oldCoverImageDelete) {
                                $("#cover_image").find(".image_preview").html('<i class="fa fa-picture-o fa-2x"></i>');
                                $("#cover_image").find("#cover_image_hidden").val("");
                                $("#cover_image").find("#cover_image_hidden_edit").val("");
                                $("#cover_image").find("#cover_image_path_hidden").val("");
                                $("#cover_image").find("#cover_image_path_hidden_edit").val("");
                                $("#cover_image").find(".image_detail").html("<p>No Image Uploaded!</p>");
                                if ($("#cover_image #delete_upload").length)
                                    $("#cover_image #delete_upload").remove();
                            }
                            oldCoverImageDelete = false;
                        } else {
                            alert(result);
                        }
                    },
                    error: function (xhr, status, error) {
                        $("#system_error").html("Some Error! Please Try again.");
                    },
                });
            } else {
                $("#cover_image").find(".image_preview").html('<i class="hi hi-picture fa-2x"></i>');
                $("#cover_image").find("#cover_image_hidden").val("");
                $("#cover_image").find("#cover_image_hidden_edit").val("");
                $("#cover_image").find("#cover_image_path_hidden").val("");
                $("#cover_image").find("#cover_image_path_hidden_edit").val("");
                $("#cover_image").find(".image_detail").html("<p>No Image Uploaded!</p>");
                if ($("#cover_image #delete_upload").length)
                    $("#cover_image #delete_upload").remove();
            }
        });
    });
</script>