<div class="col-sm-12 edit_profile_div">
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <button type="button" class="btn color-11 size-2 hover-11 margin0" id='save_business_edit' edit_id='{{isset($user) && $user['user_id'] ? $user['user_id'] : ''}}' data-url='{{ route('updateBusiness',array('userId' => $user['user_id'])) }}'><i class="fa fa-save"></i>Save</button>
        <button type="button" class="btn color-10 size-2 hover-2 margin0" id='back'><i class="fa fa-reply"></i>Back</button>
    </div>
    <form id='user_business_edit_form'>
        <div class="col-sm-12">
            <legend>Business Information</legend>
            <div class="form-group col-sm-6">
                <label class="control-label">Company Name</label>            
                <input type="text" class="form-input" name="c_name" id="c_name" value="{{isset($user) && $user['c_name'] ? $user['c_name'] : '' }}"/>            
            </div>
            <div class="form-group col-sm-6">
                <label class="control-label">Phone</label>            
                <input type="text" class="form-input" name="c_phone" id="c_phone" value="{{isset($user) && $user['c_phone'] ? $user['c_phone'] : '' }}"/>
                <span class="error" id="c_phone_error"></span>
            </div>
            <div class="clearfix"></div>
            <div class="form-group col-sm-6">
                <label class="control-label">Email</label>
                <input type="text" class="form-input" name="c_mail" id="c_mail" value="{{isset($user) && $user['mail'] ? $user['mail'] : '' }}"/>
                <span class="error" id="c_mail_error"></span>
            </div>
            <div class="form-group col-sm-6">
                <label class="control-label">Fax</label>
                <input type="text" class="form-input" name="c_fax" id="c_fax" value="{{isset($user) && $user['c_fax'] ? $user['c_fax'] : '' }}"/>            
            </div>
            <div class="clearfix"></div>            
            <div class="form-group col-sm-6">
                <label class="control-label">Website</label>
                <input type="text" class="form-input" name="c_web" id="c_web" value="{{isset($user) && $user['web'] ? $user['web'] : '' }}"/>            
            </div>
            <div class="form-group col-sm-6">
                <label class="control-label">About</label>            
                <textarea class="form-input" rows="3" name="c_about" id="c_about">{{isset($user) && $user['about'] ? $user['about'] : '' }}</textarea>
            </div>
            <div class="clearfix"></div>
            <div class="form-group col-sm-6">
                <label class="control-label">Company Address</label>
                <textarea class="form-input" rows="3" name="c_address" id="c_address">{{isset($user) && $user['c_address'] ? $user['c_address'] : '' }}</textarea>
            </div>                        
            <div class="form-group col-sm-6">
                <label class="control-label">City</label>
                <input type="text" class="form-input" name="c_city" id="c_city" value="{{isset($user) && $user['c_city'] ? $user['c_city'] : '' }}"/>                        
            </div>
            <div class="clearfix"></div>
            <div class="form-group col-sm-6">
                <label class="control-label">Zip</label>
                <input type="text" class="form-input" name="c_zip" id="c_zip" value="{{isset($user) && $user['c_zip'] ? $user['c_zip'] : '' }}"/>                        
            </div>            
            <div class="form-group col-sm-6">
                <label class="control-label">State</label>
                <input type="text" class="form-input" name="c_state" id="c_state" value="{{isset($user) && $user['c_state'] ? $user['c_state'] : '' }}"/>                        
            </div>
            <div class="clearfix"></div>
            <div class="form-group col-sm-6">
                <label class="control-label">Country</label>
                <div class="be-custom-select-block">
                    <select class="be-custom-select" autocomplete="off" id="c_country" name="c_country">
                        <option value="" disabled selected>Country</option>
                        @if(isset($countries) && !empty($countries))
                        @foreach($countries as $c)
                        <option value="{{$c['ctr_id']}}" data-pc="{{$c['ctr_pid']}}" {{isset($user) && $user['c_country'] == $c['ctr_id'] ? 'selected' : '' }}>{{$c['ctr_name']}}</option>
                        @endforeach
                        @endif                                            
                    </select>                
                </div>            
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </form>
</div>
<div class="clearfix"></div>