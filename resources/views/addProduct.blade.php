@extends('layouts.default')
@section('head')
<title>Add Product to Showcase | Free online showcase and brochure | Ishto</title>
<meta name="keywords" content="wholesalers, Social network, Showcase, Add product, buyers, apparel, finding customers, modern marketplace, import and export, ishto ">
<meta name="description" content="Add Product in your Showcase. This will allow other users to discover your products on Ishto and on search engines.">
<meta name="robots" content="follow, noarchive">


@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container be-detail-container">
        <div class="row">            
            <div class="col-sm-12 _editor-content_" id="add_product_div">
                <ol class="breadcrumb mainbc">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li class="active">Add Product</li>
                </ol>
                <div id="basic-information">
                    <div class="be-large-post">
                        <div class="info-block style-2">
                            <div class="be-large-post-align col-sm-12 padding0 text-center">
                                <h2 class="info-block-label theme_color">Add New Product - Free Ad for your Products</h2>
                            </div>                            
                            <div class="clearfix"></div>
                        </div>                        
                        <div class="be-large-post-align">
                            <form class="form-horizontal" id="add_product_form">
                                <div class="form-group">
                                    <label for="inputEmail3" class="col-sm-2 control-label">Product Name</label>
                                    <div class="col-sm-10">
                                        <input class="form-input" type="text" name='name' id="product_name" placeholder="Enter Product Title: XYZ Product with XYZ qualities - ideally, 5 to 7 words.">
                                        <p class="help-block text-muted" id="name_counter">70 characters left</p>
                                        <span class='error' id='name_error'></span>
                                    </div>
                                </div>
                                @if(Auth::check() && Auth::user()->u_country == '')
                                <div class="form-group">
                                    <label for="inputPassword3" class="col-sm-2 control-label">Country</label>
                                    <div class="col-sm-10">
                                        <input type="hidden" name="country" id="country" style="width:100%;border: 1px solid #edeff2;border-radius: 0px;">
                                        <span class='error' id='country_error'></span>
                                    </div>
                                </div>                                
                                @endif
                                <div class="form-group">
                                    <label for="inputPassword3" class="col-sm-2 control-label">Category</label>
                                    <div class="col-sm-10">
                                        <input type="hidden" name="category" id="category" style="width:100%;border: 1px solid #edeff2;border-radius: 0px;">
                                        <span class='error' id='category_error'></span>
                                    </div>
                                </div>                                
                                <div class="form-group">
                                    <label for="inputPassword3" class="col-sm-2 control-label">Sub Category</label>
                                    <div class="col-sm-10">
                                        <input type="hidden" name="subCategory" id="subCategory" style="width:100%;border: 1px solid #edeff2;border-radius: 0px;">
                                        <span class='error' id='subCategory_error'></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="inputEmail3" class="col-sm-2 control-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea class="form-input" id="description" name='description' placeholder="Enter as much details possible. Origin, Packing, Quantity available, Qualities, Timeline etc. Use # hashtags also."></textarea>
                                        <p class="help-block text-muted" id="counter">700 characters left</p>
                                        <span class='error' id='description_error'></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="inputEmail3" class="col-sm-2 control-label">Photos</label>
                                    <div class="col-sm-10">
                                        <span style="margin: 0;margin-top: 10px;" class="btn color-11 size-2 hover-11 fileinput-button" id="add_upload_file">
                                            <span style='padding:10px;'><i class='fa fa-image'></i> &nbsp;Add Photos</span>
                                            <input type="file" name="files" id="productfileupload" multiple="TRUE"/>
                                        </span><br/>
                                        <span class="text-danger error" id="image_error"></span>
                                    </div>
                                </div>
                                <div class="form-group product_upload_images" id="photo">
                                    <div class="col-sm-10 col-sm-offset-2" id="upload_container">
                                        <div class="upload_image_container default_container" id="product_image" style="float: left;width: 250px;height: 188px;margin-left: 15px;margin-top: 15px;display: none;">
                                            <div class="form-group" style="margin-bottom: 0px !important;">
                                                <div class="product-image">
                                                    <div class="dummy"></div>
                                                    <div class="img-container">
                                                        <div class="centerer"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                    
                                        <?php
                                        if (isset($product) && count($product['property_images'])) {
                                            foreach ($property["property_images"] as $file) {
                                                ?>
                                                <div class="upload_image_container" id="product_image" style="float: left;width: 174px;height: 105px;margin-left: 15px;margin-top: 15px;">
                                                    <div class="text-right delete_upload_image"><i class="image_close fa fa-trash" style='padding:4px;cursor:pointer;' delete_file_name='//<?php echo $file['image_name'] ?>' delete_file_path='<?php echo ('assets/attachments/property/original/'); ?>' delete_thumb_file_path='<?php echo ('assets/attachments/property/thumb/'); ?>' delete_attachment_id='<?php echo $file['id']; ?>' onclick='delete_item_image(this);'></i></div>                                
                                                    <div class="product-image">
                                                        <div class="dummy"></div>
                                                        <div class="img-container">
                                                            <div class="centerer"></div>
                                                            <a href="<?php echo asset('assets/attachments/property/original/' . $file['image_name']); ?>" data-lightbox='image-1'>
                                                                <img src="<?php echo asset('assets/attachments/property/thumb/thumb_list_' . $file['image_name']); ?>" />
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </div>                
                                    <div class="clearfix"></div>                                    
                                </div>
                                <div class="form-group">
                                    <div class="col-sm-offset-2 col-sm-10">
                                        <button type="button" data-url="{{route('insertProduct')}}" id="addProduct" class="btn color-10 size-1 hover-2 btn-block margin0">ADD</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-12">                
                <div class="card_section">
                    <div class="col-xs-12">
                        <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
                        <!-- Profile Page -->
                        <ins class="adsbygoogle"
                             style="display:block"
                             data-ad-client="ca-pub-4191856576518578"
                             data-ad-slot="9510969923"
                             data-ad-format="auto"></ins>
                        <script>
                                                        (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>
                    </div>    
                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<script>
    var totalUploads = 0;
    var maxUploads = 8;
    var country_id = '{{Auth::check() ? Auth::user()->u_country : false}}';
    $(document).ready(function () {
        var lastResults = [];
        if (!country_id) {
            $('#country').select2({
                placeholder: "Select Country...",
                ajax: {
                    url: "{{ 'getCountry' }}",
                    dataType: "json",
                    type: "POST",
                    quietMillis: 500,
                    data: function (term, page) {
                        return {
                            json: JSON.stringify(lastResults),
                            str: term,
                            pageLimit: 100,
                            page: page
                        };
                    },
                    results: function (data, page) {
                        var more = (page * 100) < data.total;
                        lastResults = data.results;
                        return {results: data.results, more: more};
                    }
                },
                allowClear: true,
            }).one('select2-focus', select2Focus).on("select2-blur", function () {
                $(this).one('select2-focus', select2Focus);
            }).on('change', function () {
                $('#category').select2('data', null);
                $('#subCategory').select2('data', null);
            });
        }
        $('#category').select2({
            placeholder: "Select Category...",
            ajax: {
                url: "{{ 'getCategory' }}",
                dataType: "json",
                type: "POST",
                quietMillis: 500,
                data: function (term, page) {
                    return {
                        json: JSON.stringify(lastResults),
                        str: term,
                        status: '1',
                        country_id: $('#country').val() ? $('#country').val() : country_id,
                        pageLimit: 100,
                        page: page
                    };
                },
                results: function (data, page) {
                    var more = (page * 100) < data.total;
                    lastResults = data.results;
                    return {results: data.results, more: more};
                }
            },
            allowClear: true,
        }).one('select2-focus', select2Focus).on("select2-blur", function () {
            $(this).one('select2-focus', select2Focus);
        }).on('change', function () {
            $('#subCategory').select2('data', null);
        });

        $('#subCategory').select2({
            placeholder: "Select Sub Category...",
            ajax: {
                url: "{{ 'getSubCategory' }}",
                dataType: "json",
                type: "POST",
                quietMillis: 500,
                data: function (term, page) {
                    return {
                        json: JSON.stringify(lastResults),
                        str: term,
                        status: '1',
                        category_id: $('#category').val(),
                        pageLimit: 100,
                        page: page
                    };
                },
                results: function (data, page) {
                    var more = (page * 100) < data.total;
                    lastResults = data.results;
                    return {results: data.results, more: more};
                }
            },
            allowClear: true,
        }).one('select2-focus', select2Focus).on("select2-blur", function () {
            $(this).one('select2-focus', select2Focus);
        });

        var html = $("<div />").append($("#product_image").clone()).html();
        $("#productfileupload").each(function () {
            var ele = $(this);
            $(this).fileupload({
                url: '{{route("upload")}}',
                autoUpload: true,
                dropZone: $('.upload_image_container'),
                pasteZone: null,
                limitMultiFileUploads: 8,
                acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
                //maxFileSize: 30 * 1024 * 68, //2 mb
                maxFileSize: 1024 * 1024 * 5, //5 mb
                change: function (e, data) {
                    console.log(totalUploads);
                    totalUploads += data.files.length;
                    if ((data.files.length > maxUploads) || ($(".delete_upload_image").length > (maxUploads - 1)) || (totalUploads > maxUploads)) {
                        totalUploads = totalUploads - data.files.length;
                        if (totalUploads == maxUploads) {
                            generate_modal({
                                element: ele,
                                role: 'info',
                                index: 1,
                                header: 'Error!',
                                body: 'Sorry, you cannot upload more image(s) as the max limit is ' + maxUploads
                            });
                        } else {
                            generate_modal({
                                element: ele,
                                role: 'info',
                                index: 1,
                                header: 'Error!',
                                body: 'Sorry, you can only upload ' + (maxUploads - totalUploads) + ' more image(s) as the max limit is ' + maxUploads
                            });
                        }
                        return false;
                    }
                },
                processfail: function (e, data) {
                    generate_modal({
                        element: ele,
                        role: 'info',
                        index: 1,
                        header: 'Error!',
                        body: data.files[data.index].name + "\n" + data.files[data.index].error
                    });
                },
                submit: function (e, data) {
                    //append loader
                    var loader = '<div class="large_loader text-center" style="float: left;width: 250px;height: 188px;margin-left: 15px;margin-top: 15px;border:1px solid #eee;">' +
                            '<i class="fa fa-circle-o-notch fa-spin fa-2x" style="margin:20% 0;"></i>' +
                            '</div>';
                    $("#upload_container").prepend(loader);

                },
                progress: function (e, data) {
                    var percent = parseInt(data.loaded / data.total * 100, 10);
                },
                done: function (e, data) {
                    var new_filename = data._response.result.filename;
                    var path = data._response.result.path;

                    // Each uploaded image carries its own hidden fields, so the
                    // form posts every filename in the order it was added.
                    var block = $("<div class='upload_image_container uploaded_image' style='float: left;width: 174px;height: 105px;margin-left: 15px;margin-top: 15px;'>" +
                            "<div class='text-right delete_upload_image'>" +
                            "<i class='image_close fa fa-trash' style='padding:4px;cursor:pointer;' delete_file_name='" + new_filename + "' delete_file_path='" + path + "' onclick='delete_product_image($(this))'></i>" +
                            "</div>" +
                            "<a href='{{asset('/')}}" + path + new_filename + "' data-lightbox='image' class='popup-link'>" +
                            "<img src='{{asset('/')}}" + path + new_filename + "' style='max-width:100%;' />" +
                            "</a>" +
                            "<input type='hidden' name='product_image[image][]' value='" + new_filename + "'>" +
                            "<input type='hidden' name='product_image[path][]' value='" + path + "'>" +
                            "</div>");

                    $("#upload_container").find('.large_loader').first().remove();
                    $("#product_image").after(block);
                },
                fail: function (e, data) {
                    totalUploads--;
                    $("#photo").find('.large_loader').first().remove();
                }
            });
        });

        var max = 700;
        $('#description').keyup(function () {
            var left = max - $(this).val().length;
            if (left < 0) {
                left = 0;
            }
            if ($(this).val().length > max) {
                $(this).val($(this).val().substr(0, max));
            }
            $('#counter').text(left + ' characters left');
        });

        var name_max = 70;
        $('#product_name').keyup(function () {
            var left = name_max - $(this).val().length;
            if (left < 0) {
                left = 0;
            }
            if ($(this).val().length > name_max) {
                $(this).val($(this).val().substr(0, name_max));
            }
            $('#name_counter').text(left + ' characters left');
        });

    });

    function delete_product_image(ele) {
        totalUploads--;
        var file = $(ele).attr('delete_file_name');
        var path = $(ele).attr('delete_file_path');
        var thumb_path = $(ele).attr('delete_thumb_file_path');
        var attachment_id = $(ele).attr('delete_attachment_id');

        if (typeof file != "undefined" && typeof path != 'undefined') {
            $.ajax({
                url: '{{route("deleteUpload")}}',
                type: 'post',
                data: {file: file, path: path, thumbPath: thumb_path},
                beforeSend: function () {
                },
                success: function (result) {
                    if (result) {
                        $(ele).parents('.upload_image_container').fadeOut().remove();
                    } else {
                        //alert(result);
                    }
                },
                error: function (xhr, status, error) {
                    $("#system_error").html("Some Error! Please Try again.");
                },
            });
        } else {
            $("#system_error").html("Some Error! Please Try again.");
        }

    }

</script>
@endsection
