<div class="col-sm-12 add_review_div">    
    <div class="col-sm-12" style="margin-bottom: 20px;">
        <button type="button" class="btn color-11 size-2 hover-11 margin0" id='save_review' data-url='{{ route('insertReview',array('toUserId' => $reviewToId)) }}'><i class="fa fa-save"></i>Save</button>
        <button type="button" class="btn color-10 size-2 hover-2 margin0" id='back'><i class="fa fa-reply"></i>Back</button>
    </div>
    <form id="add_review_form">
        <div class="col-sm-12">
            <div class="col-sm-4 form-group padding0">
                <label for="exampleInputEmail1">Trustworthiness</label>
                <div id="stars" class="starrr mandal_stars" data-rating='0' data-count-id="count" data-disabled="false"></div>
                <input type="hidden" name="response" id="count" value=""/>
                <span class='error' id='response_error'></span>
            </div>
            <div class="col-sm-4 form-group padding0">
                <label for="exampleInputEmail1">Product Quality</label>
                <div id="stars" class="starrr mandal_stars" data-rating='0' data-count-id="quality_count" data-disabled="false"></div>
                <input type="hidden" name="quality" id="quality_count" value=""/>
                <span class='error' id='quality_error'></span>
            </div>
            <div class="col-sm-4 form-group padding0">
                <label for="exampleInputEmail1">Reliability</label>
                <div id="stars" class="starrr mandal_stars" data-rating='0' data-count-id="quantity_count" data-disabled="false"></div>
                <input type="hidden" name="quantity" id="quantity_count" value=""/>
                <span class='error' id='quantity_error'></span>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
        <div class="col-sm-12 form-group">
            <textarea name="review" class="form-input" placeholder="Enter Your Review..."></textarea>
            <span class='error' id='review_error'></span>
        </div>
        <div class="clearfix"></div>
    </form>    
</div>
<div class="clearfix"></div>