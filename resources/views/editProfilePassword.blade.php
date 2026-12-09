<div class="col-sm-12 edit_profile_div">
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <button type="button" class="btn color-11 size-2 hover-11 margin0" id='save_password_edit' edit_id='{{isset($user) && $user['user_id'] ? $user['user_id'] : ''}}' data-url='{{ route('updatePassword',array('userId' => $user['user_id'])) }}'><i class="fa fa-save"></i>Save</button>
        <button type="button" class="btn color-10 size-2 hover-2 margin0" id='back'><i class="fa fa-reply"></i>Back</button>
    </div>
    <form id='user_password_edit_form'>
        <div class="col-sm-12">
            <legend>Change Password</legend>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Password</label>
                    <input class="form-input" autocomplete="off" type="password" name="password" placeholder="Password">
                    <span class="error" id="password_error"></span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Confirm Password</label>
                    <input class="form-input" autocomplete="off" type="password" name="password_confirmation" placeholder="Repeat Password">
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </form>
</div>
<div class="clearfix"></div>