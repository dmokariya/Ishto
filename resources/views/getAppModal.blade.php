<div class="col-sm-12 getAppModal padding0">
    <div class="alert alert-info text-center" role="alert">        
        <strong>Oops!</strong> This feature is only available on mobile app. Download it now.
    </div>
    <div class="get_app text-center">
        <!-- android button -->
        <a target="_blank" class="android-btn" href="https://play.google.com/store/apps/details?id=com.ishto">
            <img src="{{asset('assets/img/google_play.png')}}">
        </a>
    </div>
    <div class="footer_slider">        
        <form class="form-inline" id="getAppModalForm" onsubmit="return false;">            
            <div class="form-group">                
                <h3>Get Download Link</h3>
            </div>            
            <div class="form-group">                
                <div class="be-custom-select-block">
                    <select class="be-custom-select" id="app_modal_country" autocomplete="off" name="app_country">
                        <option value="" disabled selected>Country</option>
                        @if(isset($countries) && !empty($countries))
                        @foreach($countries as $c)
                        <option value="{{$c['ctr_pid']}}" data-pc="{{$c['ctr_pid']}}">{{$c['ctr_name']}}</option>
                        @endforeach
                        @endif                                            
                    </select>
                    <input type="hidden" name="app_country_hidden" id="app_modal_country_hidden">
                </div>
                <span class="error" id="app_country_error"></span>
            </div>
            <div class="form-group">                
                <div style="position:relative;">
                    <div class="input-group">
                        <span class="input-group-addon app_modal_country_pc" id="basic-addon1"></span>
                        <input type="text" class="form-input" id="exampleInputPassword3" name="mobile_no" placeholder="Mobile no." aria-describedby="basic-addon1">
                    </div>
                </div>
                <span class="error" id="mobile_no_error"></span>
            </div>            
            <div class="form-group">                
                <div style="position:relative;">
                    <button type="button" class="btn color-1 size-1 hover-2" id="getAppModalSubmit" data-url="{{route('getApp')}}">Submit</button>
                </div>
                <span class="error" style="visibility: hidden;" id="dummy_error"></span>
            </div>
        </form>
    </div>
</div>
<div class="clearfix"></div>