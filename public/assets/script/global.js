/*-------------------------------------------------------------------------------------------------------------------------------*/
/*This is main JS file that contains custom style rules used in this template*/
/*-------------------------------------------------------------------------------------------------------------------------------*/
/* Template Name: Site Title*/
/* Version: 1.0 Initial Release*/
/* Build Date: 22-04-2015*/
/* Author: Unbranded*/
/* Website: http://moonart.net.ua/site/ 
 /* Copyright: (C) 2015 */
/*-------------------------------------------------------------------------------------------------------------------------------*/
/*--------------------------------------------------------*/
/* TABLE OF CONTENTS: */
/*--------------------------------------------------------*/
/* 01 - VARIABLES */
/* 02 - page calculations */
/* 03 - function on document ready */
/* 04 - function on page load */
/* 05 - function on page resize */
/* 06 - swiper sliders */
/* 07 - buttons, clicks, hovers */
/*-------------------------------------------------------------------------------------------------------------------------------*/

$(function () {

    "use strict";

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    /*================*/
    /* 01 - VARIABLES */
    /*================*/
    var swipers = [], winW, winH, winScr, _isresponsive, smPoint = 768, mdPoint = 992, lgPoint = 1200, addPoint = 1600, _ismobile = navigator.userAgent.match(/Android/i) || navigator.userAgent.match(/webOS/i) || navigator.userAgent.match(/iPhone/i) || navigator.userAgent.match(/iPad/i) || navigator.userAgent.match(/iPod/i), emailVcode = '', phoneVcode = '';

    /*========================*/
    /* 02 - page calculations */
    /*========================*/
    function pageCalculations() {
        winW = $(window).width();
        winH = $(window).height();
        if ($('.menu-button').is(':visible'))
            _isresponsive = true;
        else
            _isresponsive = false;
        if (winW <= 992)
            $(".header-menu").css({"max-height": winH - 20 + "px"});
    }

    /*=================================*/
    /* 03 - function on document ready */
    /*=================================*/
    pageCalculations();

    //center all images inside containers
    $('.center-image').each(function () {
        var bgSrc = $(this).attr('src');
        $(this).parent().addClass('background-block').css({'background-image': 'url(' + bgSrc + ')'});
        $(this).hide();
    });

    /*============================*/
    /* 04 - function on page load */
    /*============================*/
    $(window).load(function () {
        $(".be-loader").fadeOut("slow");
        //initSwiper();
        // notification();
        // $('.isotope-grid').isotope({
        //     itemSelector: '.isotope-item ',
        //     percentPosition: true
        // });
    });

    /*==============================*/
    /* 05 - function on page resize */
    /*==============================*/
    $(window).resize(function () {
        resizeCall();
        notification();
    });

    function resizeCall() {
        pageCalculations();

        $('.swiper-container.initialized[data-slides-per-view="responsive"]').each(function () {
            var thisSwiper = swipers['swiper-' + $(this).attr('id')], $t = $(this), slidesPerViewVar = updateSlidesPerView($t);
            thisSwiper.params.slidesPerView = slidesPerViewVar;
            thisSwiper.reInit();
            var paginationSpan = $t.find('.pagination span');
            var paginationSlice = paginationSpan.hide().slice(0, (paginationSpan.length + 1 - slidesPerViewVar));
            if (paginationSlice.length <= 1 || slidesPerViewVar >= $t.find('.swiper-slide').length)
                $t.addClass('pagination-hidden');
            else
                $t.removeClass('pagination-hidden');
            paginationSlice.show();
            updateSlidesPerView(this);
        });
        var a = $(window).height() - 70;
        $("#one").css("max-height", a + "px");
    }

    /*=====================*/
    /* 06 - swiper sliders */
    /*=====================*/
    function initSwiper() {
        var initIterator = 0;
        $('.swiper-container').each(function () {
            var $t = $(this);

            var index = 'swiper-unique-id-' + initIterator;

            $t.addClass('swiper-' + index + ' initialized').attr('id', index);
            $t.find('.pagination').addClass('pagination-' + index);

            var autoPlayVar = parseInt($t.attr('data-autoplay'));
            var centerVar = parseInt($t.attr('data-center'));
            var simVar = ($t.closest('.circle-description-slide-box').length) ? false : true;

            var slidesPerViewVar = $t.attr('data-slides-per-view');
            if (slidesPerViewVar == 'responsive') {
                slidesPerViewVar = updateSlidesPerView($t);
            } else
                slidesPerViewVar = parseInt(slidesPerViewVar);

            var loopVar = parseInt($t.attr('data-loop'));
            var speedVar = parseInt($t.attr('data-speed'));

            var slidesPerGroup = parseInt($t.attr('data-slides-per-group'));
            if (!slidesPerGroup) {
                slidesPerGroup = 1;
            }

            swipers['swiper-' + index] = new Swiper('.swiper-' + index, {
                speed: speedVar,
                pagination: '.pagination-' + index,
                loop: loopVar,
                paginationClickable: true,
                autoplay: autoPlayVar,
                slidesPerView: slidesPerViewVar,
                slidesPerGroup: slidesPerGroup,
                keyboardControl: true,
                calculateHeight: true,
                simulateTouch: simVar,
                centeredSlides: centerVar,
                roundLengths: true,
                onSlideChangeEnd: function (swiper) {
                    var activeIndex = (loopVar === 1) ? swiper.activeLoopIndex : swiper.activeIndex;
                    var qVal = $t.find('.swiper-slide-active').attr('data-val');
                    $t.find('.swiper-slide[data-val="' + qVal + '"]').addClass('active');
                },
                onSlideChangeStart: function (swiper) {
                    $t.find('.swiper-slide.active').removeClass('active');
                    if ($t.hasClass('thumbnails-preview')) {
                        var activeIndex = (loopVar === 1) ? swiper.activeLoopIndex : swiper.activeIndex;
                        swipers['swiper-' + $t.next().attr('id')].swipeTo(activeIndex);
                        $t.next().find('.current').removeClass('current');
                        $t.next().find('.swiper-slide[data-val="' + activeIndex + '"]').addClass('current');
                    }
                },
                onSlideClick: function (swiper) {
                    if ($t.hasClass('thumbnails')) {
                        swipers['swiper-' + $t.prev().attr('id')].swipeTo(swiper.clickedSlideIndex);
                    }
                },
                onResize: function (swiper) {
                    var browserWidthResize2 = $(window).width();
                    if (browserWidthResize2 < 750) {
                        swiper.params.slidesPerGroup = 1;
                    } else {
                        swiper.params.slidesPerGroup = slidesPerGroup;
                        swiper.resizeFix(true);
                    }
                }
            });
            swipers['swiper-' + index].reInit();
            if ($t.attr('data-slides-per-view') == 'responsive') {
                var paginationSpan = $t.find('.pagination span');
                var paginationSlice = paginationSpan.hide().slice(0, (paginationSpan.length + 1 - slidesPerViewVar));
                if (paginationSlice.length <= 1 || slidesPerViewVar >= $t.find('.swiper-slide').length)
                    $t.addClass('pagination-hidden');
                else
                    $t.removeClass('pagination-hidden');
                paginationSlice.show();
            }
            initIterator++;
        });

    }

    function updateSlidesPerView(swiperContainer) {
        if (winW >= addPoint)
            return parseInt($(swiperContainer).attr('data-add-slides'));
        else if (winW >= lgPoint)
            return parseInt($(swiperContainer).attr('data-lg-slides'));
        else if (winW >= mdPoint)
            return parseInt($(swiperContainer).attr('data-md-slides'));
        else if (winW >= smPoint)
            return parseInt($(swiperContainer).attr('data-sm-slides'));
        else
            return parseInt($(swiperContainer).attr('data-xs-slides'));
        // else return 0;
    }

    //swiper arrows
    $('.swiper-arrow-left.be-out').click(function () {
        swipers['swiper-' + $(this).parent().parent().find(".swiper-container").attr('id')].swipePrev();
        return false;
    });

    $('.swiper-arrow-right.be-out').click(function () {
        swipers['swiper-' + $(this).parent().parent().find(".swiper-container").attr('id')].swipeNext();
        return false;
    });

    $('.swiper-arrow-left').click(function () {
        if (!$(this).hasClass("be-out"))
            swipers['swiper-' + $(this).parent().attr('id')].swipePrev();
    });

    $('.swiper-arrow-right').click(function () {
        if (!$(this).hasClass("be-out"))
            swipers['swiper-' + $(this).parent().attr('id')].swipeNext();
    });

    /*==============================*/
    /* 07 - buttons, clicks, hovers */
    /*==============================*/

    // central images background
    $('.be-center-image').each(function () {
        var bgSrc = $(this).attr('src');
        $(this).parent().css({'background-image': 'url(' + bgSrc + ')'});
        $(this).hide();
    });

    // top menu
    $(".cmn-toggle-switch").on("click", function () {
        if ($(this).hasClass("active")) {
            $(this).removeClass("active");
            $('body').removeClass('menu-open')
        } else {
            $(this).addClass("active");
            $('body').addClass('menu-open')
        }
        $(".header-menu").stop().slideToggle();
        $(".large-popup").slideUp();
        return false;
    });

    $(".header-menu i").on("click", function () {
        if ($(window).width() < 1200) {
            if ($(this).hasClass("fa-angle-down")) {
                $(this).removeClass("fa-angle-down");
                $(this).addClass("fa-angle-up");
                $(this).parent().find("ul:first").stop().slideToggle();
            } else {
                $(this).removeClass("fa-angle-up");
                $(this).addClass("fa-angle-down");
                $(this).parent().find("ul:first").stop().slideToggle();
            }
        }
    });


    $(".filter-block a").on("click", function () {
        $(".filter-block li").removeClass("be-active");
        if ($(window).width() > 1199) {
            $(".be-popup").fadeOut();
            $(this).parent().find(".be-popup").fadeIn();
        } else {
            $(".be-popup").slideUp();
            $(this).parent().find(".be-popup").slideDown();
        }
        $(this).parent().addClass("be-active");
        $(".be-fixed-filter").addClass("active-fixed");
    });
    $(".be-fixed-filter, .be-popup .fa").on("click", function () {
        $(".filter-block li").removeClass("be-active");
        if ($(window).width() > 1199)
            $(".be-popup").fadeOut();
        else
            $(".be-popup").slideUp();
        $(".be-fixed-filter").removeClass("active-fixed");
    });

    //
    $(".color").on("click", function () {
        $(".color").removeClass("active-color");
        $(this).addClass("active-color");
    });

    $(".be-drop-down").on("click", function () {
        $(this).toggleClass("be-dropdown-active");
        $(this).find(".drop-down-list").stop().slideToggle();
    });
//    $(".drop-down-list li").on("click", function () {
//        var new_value = $(this).find("a").text();
//        $(this).parent().parent().find(".be-dropdown-content").text(new_value);
//        $.ajax({
//            type: "GET",
//            async: true,
//            url: 'ajax_for_index.html',
//            success: function (msg) {
//                $("._post-container_").html(msg).delay(100).animate({'opacity': 1}, 500, function () {
//                    updateContentFinish = 0;
//                });
//            }
//        });
//        return false;
//    });
//    $(".left-feild .creative_filds_block").on("click", function () {
//        $.ajax({
//            type: "GET",
//            async: true,
//            url: 'ajax_for_index.html',
//            success: function (msg) {
//                $("._post-container_").html(msg).delay(100).animate({'opacity': 1}, 500, function () {
//                });
//            }
//        });
//        return false;
//    })
    $(".left-feild .tags_block a").on("click", function () {
        $.ajax({
            type: "GET",
            async: true,
            url: 'ajax_for_index.html',
            success: function (msg) {
                $("._post-container_").html(msg).delay(100).animate({'opacity': 1}, 500, function () {
                });
            }
        });
        $(this).toggleClass("active");
        return false;
    })

    //
    $(document).on('mouseleave', '.be-drop-down.be-dropdown-active', function () {
        $(this).click();
    });

    $(".login_block .btn-login,.header-menu-block .btn-login").on("click", function () {
        $('#forgot_popup').slideUp();
        $('#login_popup').slideDown();
        if ($(".large-popup.register").length) {
            $(".large-popup.register").slideUp();
        }
        if ($(this).hasClass('btn-add-product')) {
            $('#login_popup').find('.add_product').show();
        } else {
            $('#login_popup').find('.add_product').hide();
        }
        $(".large-popup.login").slideToggle();
        return false;
    });

    $(".be-signup-link").on("click", function () {
        $(".large-popup.login").slideDown();
        return false;
    });
    $(".large-popup.login .close-button").on("click", function () {
        $(".large-popup.login").slideUp();
    });

    $(".be-register").on("click", function () {
        if ($(".large-popup.login").length) {
            $(".large-popup.login").slideUp();
        }
        $(".large-popup.register").slideToggle();
        return false;
    });
    $(".large-popup.register .close-button").on("click", function () {
        $(".large-popup.register").slideUp();
    });
    $(".btn-share").on("click", function () {
        $(".share-buttons").animate({width: 'toggle'}, 350);
    });
    $(".btn-message").on("click", function (event) {
        event.stopPropagation();
        var $tgt = jQuery(event.target);
        if ($tgt.is('.close-button')) {
            $(this).find(".message-popup").slideUp();
        } else {
            $(this).find(".message-popup").slideDown();
        }
    });
    $(".btn-rename").on("click", function (event) {
        event.stopPropagation();
        var $tgt = jQuery(event.target);
        if ($tgt.is('.close-button')) {
            $(this).find(".message-popup").slideUp();
        } else {
            $(this).find(".message-popup").slideDown();
        }
    });

    $(".edit-collection").on("click", function () {
        $(this).find(".c_edit").slideToggle();
        return false;
    });

    //scroll left menu
    if ($(window).width() > 992) {
//        $('#scrollspy').affix({
//            offset: {
//                top: function () {
//                    return (this.top = $('#scrollspy').offset().top - 85)
//                },
//                bottom: 130
//            }
//        });
    }

    $("#scrollspy li a[href^='#']").on('click', function (e) {
        e.preventDefault();
        var hash = this.hash;
        $('html, body').animate({
            scrollTop: $(this.hash).offset().top
        }, 1200, function () {
            window.location.hash = hash;
        });
        return false;

    });

    /*COLOR PICKER*/
    $(".cfix li").on("click", function () {
        $.ajax({
            type: "GET",
            async: true,
            url: 'ajax_for_index.html',
            success: function (msg) {
                $("._post-container_").html(msg).delay(100).animate({'opacity': 1}, 500, function () {
                    updateContentFinish = 0;
                });
            }
        });
    })
    $(".cfix li").on("click", function () {
        $.ajax({
            type: "GET",
            async: true,
            url: 'ajax_for_index.html',
            success: function (msg) {
                $("._post-container_").html(msg).delay(100).animate({'opacity': 1}, 500, function () {
                    updateContentFinish = 0;
                });
            }
        });
    })

    $(".s_keywords a").eq(0).on("click", function () {
        $(this).parent().find(".color-6").fadeOut();
    })

    $(".s_keywords i").on("click", function () {
        if ($(this).parent().index() != 0)
            $(this).parent().fadeOut();
    })
    /*notification*/
    $(".messages-popup").on("click", function () {
        $(".notofications-block").hide();
        $(".messages-block").slideToggle();
        return false;
    });
    $(".notofications-popup").on("click", function () {
        $(".messages-block").hide();
        $(".notofications-block").slideToggle();
        return false;
    });
    function notification() {
        $('.noto-body').css("max-height", winH - 150);
    }

    /*accordion*/
    $('.accordion').each(function () {
        $(this).find('.acc-title').on("click", function () {
            if ($(this).hasClass('active')) {
                $(this).removeClass('active');
                $(this).siblings('.acc-body').slideUp();
            } else {
                $(this).closest('.accordion').find('.active').removeClass('active');
                $(this).closest('.accordion').find('.acc-body').slideUp('slow');
                $(this).toggleClass('active');
                $(this).siblings('.acc-body').slideToggle('slow');
            }
        });
    });

    //statistic counters
    $('.number-counters').viewportChecker({
        classToAdd: 'counted',
        offset: 100,
        callbackFunction: function (elem, action) {
            elem.find('.stat-number').countTo();
        }
    });


    //Tabs
    var tabFinish = 0;
    $('.nav-tab-item').on('click', function () {
        var $t = $(this);
        if (tabFinish || $t.hasClass('active'))
            return false;
        tabFinish = 1;
        $t.closest('.nav-tab').find('.nav-tab-item').removeClass('active');
        $t.addClass('active');
        var index = $t.parent().parent().find('.nav-tab-item').index(this);
        $t.closest('.tab-wrapper').find('.tab-info:visible').fadeOut(500, function () {
            $t.closest('.tab-wrapper').find('.tab-info').eq(index).fadeIn(500, function () {
                tabFinish = 0;
            });
        });
    });

    /*table sorting*/
    $('.table-sotring').each(function () {
        $(this).tablesorter();
    });

    $('.select-all').change(function () {
        if ($(this).prop('checked')) {
            $(this).closest('form').find('.noto-entry .form-checkbox input').prop('checked', true);
        } else {
            $(this).closest('form').find('.noto-entry .form-checkbox input').prop('checked', false);
        }
    });

    var post_id = 1;
    $("a.add_section").on("click", function () {

        $(".creative_filds_block ul").append("<li><a href='#" + post_id + "'>New section</a>");
        $("._editor-content_").append('<div class="affix-block" id="' + post_id + '"><div class="be-large-post"><div class="info-block style-2"><div class="be-large-post-align"><h3 class="info-block-label">New section</h3></div><i class="fa fa-times close-w"></i></div><div class="be-large-post-align"><div class="row"><div class="input-col col-xs-12"><div class="form-group focus-2"><div class="form-label">Section Title</div><input class="form-input" type="text" placeholder="About Me"></div></div><div class="input-col col-xs-12"><div class="form-group focus-2"><div class="form-label">Description</div><textarea class="form-input" required="" placeholder="Something about you"></textarea></div></div></div></div></div></div>');
        $("#scrollspy li a[href^='#']").on('click', function (e) {
            e.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(this.hash).offset().top
            }, 1200, function () {
                window.location.hash = hash;
            });
            return false;
        });
        $(".creative_filds_block ul li:last-child a")[0].click();
        $(".close-w").on("click", function () {
            var id = $(this).parent().parent().parent().attr("id");
            $(this).parent().parent().parent().fadeOut();
            $(".creative_filds_block a").each(function () {
                if ($(this).attr("href") == "#" + id) {
                    $(this).parent().fadeOut();
                }
            });
        });
        post_id++;
    });

    //custom js
    $('#country').on('change', function () {
        var phone_code = $(this).find(':selected').data('pc');
        $('.country_pc').html(phone_code);
        $('#country_hidden').val($(this).val());
    });

    $('#app_country').on('change', function () {
        var phone_code = $(this).find(':selected').data('pc');
        $('.app_country_pc').html(phone_code);
        $('#app_country_hidden').val($(this).val());
    });

    $('#invite_country').on('change', function () {
        var phone_code = $(this).find(':selected').data('pc');
        $('.invite_country_pc').html(phone_code);
        $('#invite_country_hidden').val($(this).val());
    });

    $(document).off('change', '#app_modal_country').on('change', '#app_modal_country', function () {
        var phone_code = $(this).find(':selected').data('pc');
        $('.app_modal_country_pc').html(phone_code);
        $('#app_modal_country_hidden').val($(this).val());
    });

    $(document).off('change', '#user_profile_country').on('change', '#user_profile_country', function () {
        var phone_code = $(this).find(':selected').data('pc');
        $('.edit_profile_div .user_profile_country_pc').html(phone_code);
        $('#user_profile_country_hidden').val($(this).val());
    });

    $('.social-signup .btn,.social-login .btn').on('click', function (e) {
        e.preventDefault();
        $(this).parents('.sign-up').find('button').prop('disabled', true);
        $(this).html('<i class="fa fa-spin fa-circle-o-notch"></i>');
        window.location.href = $(this).attr('href');
    });

    $(document).off('click', '#signUp').on('click', '#signUp', function () {
        var ele = $(this);
        console.log(ele.parents());
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: ele.parents('.sign-up').find('#registerForm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                ele.parents('.sign-up').find('#registerForm .error').html('');
                ele.parents('.sign-up').find('button').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('SIGN UP');
                ele.parents('.sign-up').find('button').prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        console.log((ele.parents('.sign-up').find('#registerForm #' + i + '_error').length));
                        ele.parents('.sign-up').find('#registerForm #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    window.location.reload();
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#sSignupBtn').on('click', '#sSignupBtn', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: ele.parents('#signupbox').find('#signupform').serialize(),
            dataType: 'json',
            beforeSend: function () {
                ele.parents('#signupbox').find('#signupform .error').html('');
                ele.parents('#signupbox').find('button').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('SIGN UP');
                ele.parents('#signupbox').find('button').prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        ele.parents('#signupbox').find('#signupform #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    window.location.reload();
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#signIn').on('click', '#signIn', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: ele.parents('.login_block').find('#loginForm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                ele.parents('.login_block').find('#loginForm .error').html('');
                ele.prop('disabled', true);
                ele.parents('.large-popup').find('button').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('<i class="fa fa-user"></i>LOG IN');
                ele.prop('disabled', false);
                ele.parents('.large-popup').find('button').prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        ele.parents('.login_block').find('#loginForm #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    window.location.reload();
                } else if (result.result == 'userNotFound') {
                    ele.parents('.login_block').find('#other_error').html(result.message);
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#sLoginBtn').on('click', '#sLoginBtn', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: ele.parents('#loginbox').find('#loginform').serialize(),
            dataType: 'json',
            beforeSend: function () {
                ele.parents('#loginbox').find('#loginform .error').html('');
                ele.parents('#loginbox').find('button').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('LOG IN');
                ele.parents('#loginbox').find('button').prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        ele.parents('#loginbox').find('#loginform #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    window.location.reload();
                } else if (result.result == 'userNotFound') {
                    ele.parents('#loginbox').find('#other_error').html(result.message);
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#forgotSubmit').on('click', '#forgotSubmit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: ele.parents('.login_block').find('#forgotForm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                ele.parents('.login_block').find('#forgotForm .error').html('');
                ele.prop('disabled', true);
                ele.parents('.large-popup').find('button').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('<i class="fa fa-reply"></i> SUBMIT');
                ele.prop('disabled', false);
                ele.parents('.large-popup').find('button').prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        ele.parents('.login_block').find('#forgotForm #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Reset Password link has been sent succesfully.').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else if (result.result == 'userNotFound') {
                    ele.parents('.login_block').find('#forgotForm #email_error').html(result.message);
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#sForgotBtn').on('click', '#sForgotBtn', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: ele.parents('#loginbox').find('#forgotform').serialize(),
            dataType: 'json',
            beforeSend: function () {
                ele.parents('#loginbox').find('#forgotform .error').html('');
                ele.parents('#loginbox').find('button').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('SUBMIT');
                ele.parents('#loginbox').find('button').prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        ele.parents('#loginbox').find('#forgotform #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Reset Password link has been sent succesfully.').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else if (result.result == 'userNotFound') {
                    ele.parents('#loginbox').find('#forgotform #email_error').html(result.message);
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

//    $(document).off('keyup change blur', '.edit_profile_div #email').on('keyup change blur', '.edit_profile_div #email', function () {
//        if ($.trim($('.edit_profile_div #email_hidden').html()) === $.trim($(this).val())) {
//            $('.edit_profile_div .email_verify').css({'visibility': 'hidden'});
//            $('.edit_profile_div #email_verified').val(true);
//        } else {
//            $('.edit_profile_div .email_verify').css({'visibility': 'visible'});
//            $('.edit_profile_div #email_verified').val('');
//        }
//    });
//
//    $(document).off('keyup change blur', '.edit_profile_div #phone').on('keyup change blur', '.edit_profile_div #phone', function () {
//        if ($.trim($('.edit_profile_div #phone_hidden').html()) === $.trim($(this).val())) {
//            $('.edit_profile_div .phone_verify').css({'visibility': 'hidden'});
//            $('.edit_profile_div #phone_verified').val(true);
//        } else {
//            $('.edit_profile_div .phone_verify').css({'visibility': 'visible'});
//            $('.edit_profile_div #phone_verified').val('');
//        }
//    });

    $(document).off('click', '.verify a').on('click', '.verify a', function () {
        var ele = $(this);
        console.log(ele.parents());
        if (ele.data('type') == 'email') {
            emailVcode = '';
            if (ele.parents().eq(2).find('input').val() != '') {
                ele.parents().eq(2).find('#email_error').html('');
                $.ajax({
                    url: ele.data('url'),
                    type: 'post',
                    data: {email: ele.parents().eq(2).find('input').val()},
                    beforeSend: function () {
                        ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
                    },
                    success: function (result) {
                        if (result.result == 'validation_error') {
                            $.each(result.data, function (i, val) {
                                ele.parents().eq(2).find('#email_error').html(val);
                            });
                            ele.parent().html('<a href="javascript:void(0)" data-url="' + ele.data('url') + '" data-type="' + ele.data('type') + '">Verify</a>');
                        } else if (result.result == 'success') {
                            ele.parents().eq(2).find('.otp_div').slideDown();
                            ele.parent().html('Verify');
                            $('#email').prop('readonly', true);
                            $('#change_email').slideDown();
                            emailVcode = result.data;
                        } else {
                            $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                            $('.error_mesage_fixed_top').slideUp(5000);
                        }
                    }
                });
            } else {
                ele.parents().eq(2).find('#email_error').html('Please Provide Email Address.');
            }
        } else if (ele.data('type') == 'phone') {
            if (($('#country').val() != '' && $('#country').val() != null) || (ele.parents().eq(5).find('#user_profile_country').val() != '' && ele.parents().eq(5).find('#user_profile_country').val() != null)) {
                phoneVcode = '';
                if (ele.parents().eq(2).find('input').val() != '') {
                    ele.parents().eq(2).find('#phone_error').html('');
                    $.ajax({
                        url: ele.data('url'),
                        type: 'post',
                        data: {
                            phone: ele.parents().eq(2).find('input').val(),
                            country: ($('#country').find(':selected').data('pc') ? $('#country').find(':selected').data('pc') : $('#user_profile_country').find(':selected').data('pc'))
                        },
                        beforeSend: function () {
                            ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
                            ele.parents().eq(2).find('.error').html('');
                        },
                        success: function (result) {
                            if (result.result == 'validation_error') {
                                $.each(result.data, function (i, val) {
                                    ele.parents().eq(2).find('#phone_error').html(val);
                                });
                                ele.parent().html('<a href="javascript:void(0)" data-url="' + ele.data('url') + '" data-type="' + ele.data('type') + '">Verify</a>');
                            } else if (result.result == 'success') {
                                ele.parents().eq(2).find('.otp_div').slideDown();
                                ele.parent().html('Verify');
                                $('#phone').prop('readonly', true);
                                $('#country').prop('disabled', true);
                                $('#change_phone').slideDown();
                                phoneVcode = result.data;
                            } else {
                                ele.parents().eq(2).find('#phone_error').html(result.message);
                                ele.parent().html('<a href="javascript:void(0)" data-url="' + ele.data('url') + '" data-type="' + ele.data('type') + '">Verify</a>');
                            }
                        }
                    });
                } else {
                    ele.parents().eq(2).find('#phone_error').html('Please Provide Mobile Number.');
                }
            } else {
                ele.parents().eq(2).find('#phone_error').html('Please Select Country.');
            }
        }
    });

    $(document).off('click', '.resend').on('click', '.resend', function () {
        var ele = $(this);
        if (ele.data('type') == 'email') {
            $.ajax({
                url: ele.data('url'),
                type: 'post',
                data: {email: $('#email').val()},
                beforeSend: function () {
                    ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
                },
                success: function (result) {
                    if (result.result == 'success') {
                        ele.html('Sent');
                        setTimeout(function () {
                            ele.html('Resend Code');
                        }, 1500);
                        emailVcode = result.data;
                    } else {
                        $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                        $('.error_mesage_fixed_top').slideUp(5000);
                    }
                }
            });
        } else if (ele.data('type') == 'phone') {
            $.ajax({
                url: ele.data('url'),
                type: 'post',
                data: {phone: $('#phone').val()},
                beforeSend: function () {
                    ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
                },
                success: function (result) {
                    if (result.result == 'success') {
                        ele.html('Sent');
                        setTimeout(function () {
                            ele.html('Resend Code');
                        }, 1500);
                        phoneVcode = result.data;
                    } else {
                        $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                        $('.error_mesage_fixed_top').slideUp(5000);
                    }
                }
            });
        }
    });

    $(document).off('click', '#ev_code_submit').on('click', '#ev_code_submit', function () {
        if ($('#ev_code').val() != '') {
            if ($('#ev_code').val() == emailVcode) {
                $(this).parents().eq(1).find('.verify').html('Verified');
                $(this).parents().eq(1).find('.otp_div').slideUp();
                $('#ev_code').val('');
                $('#email_verified').val(true);
                $('#ev_code_error').html('');
                $('#email').prop('readonly', true);
            } else {
                $('#ev_code_error').html('Invalid Code.');
            }
        } else {
            $('#ev_code_error').html('Please Enter Code.');
        }
    });

    $(document).off('click', '#otp_submit').on('click', '#otp_submit', function () {
        if ($('#otp').val() != '') {
            if ($('#otp').val() == phoneVcode) {
                $(this).parents().eq(1).find('.verify').html('Verified');
                $(this).parents().eq(1).find('.otp_div').slideUp();
                $('#otp').val('');
                $('#phone_verified').val(true);
                $('#otp_error').html('');
                $('#phone').prop('readonly', true);
                $('#country').prop('disabled', true);
                $('#user_profile_country').prop('disabled', true);
            } else {
                $('#otp_error').html('Invalid Code.');
            }
        } else {
            $('#otp_error').html('Please Enter Code.');
        }
    });

    $(document).off('click', '.change').on('click', '.change', function () {
        var ele = $(this);
        ele.parents().eq(1).find('.otp_div').slideUp();
        ele.parents().eq(1).find('.verify').html('<a href="javascript:void(0)" data-url="' + ele.data('url') + '" data-type="' + ele.data('type') + '">Verify</a>');
        ele.parents().eq(1).find('input').prop('readonly', false);
        ele.parents().eq(1).find('input').val('');
        if (ele.data('type') == 'phone') {
            $('#country').prop('disabled', false);
            $('#user_profile_country').prop('disabled', false);
            $('#country').val('');
            $('#user_profile_country').val('');
            $('#country_hidden').val('');
            $('#user_profile_country_hidden').val('');
            $('.country_pc').html('');
            $('.user_profile_country_pc').html('');
        }
        ele.hide();
    });

    $(document).off('click', '#resetSubmit').on('click', '#resetSubmit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#resetPasswordForm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#resetPasswordForm .error').html('');
                ele.prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('RESET PASSWORD');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#resetPasswordForm #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    window.location.href = ele.data('redirect');
                } else {
                    window.location.href = ele.data('redirect');
                }
            }
        });
    });

    $(document).off('click', '#inviteEmailBtn').on('click', '#inviteEmailBtn', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#invite_email_form').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#invite_email_form .error').html('');
                ele.prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('SEND');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#invite_email_form #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    $('#invite_email_form')[0].reset();
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; E-mail has been sent successfully.').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#getAppSubmit').on('click', '#getAppSubmit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#getAppForm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#getAppForm .error').html('');
                ele.prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('SEND');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#getAppForm #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    $('#getAppForm')[0].reset();
                    $('#getAppForm .app_country_pc').html('');
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; You will now receive a link to Ishto app - on your mobile phone via, sms!.').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else if (result.result == 'invalid_no') {
                    $('#getAppForm #mobile_no_error').html(result.message);
                } else {
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#getAppModalSubmit').on('click', '#getAppModalSubmit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#getAppModalForm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#getAppModalForm .error').html('');
                ele.prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('SUBMIT');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#getAppModalForm #' + i + '_error').html(val);
                        $('#getAppModalForm #dummy_error').html('asd').css({visibility: 'hidden'});
                    });
                    if (!result.data.app_country) {
                        $('#getAppModalForm #app_country_error').html('asd').css({visibility: 'hidden'});
                    }
                    if (!result.data.mobile_no) {
                        $('#getAppModalForm #mobile_no_error').html('asd').css({visibility: 'hidden'});
                    }
                } else if (result.result == 'success') {
                    $('#getAppModalForm')[0].reset();
                    $('#getAppModalForm .app_country_pc').html('');
                    ele.closest('.modal').modal('hide');
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; You will now receive a link to Ishto app - on your mobile phone via, sms!.').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else if (result.result == 'invalid_no') {
                    $('#getAppModalForm #mobile_no_error').html(result.message);
                    $('#getAppModalForm #app_country_error').html('asd').css({visibility: 'hidden'});
                    $('#getAppModalForm #dummy_error').html('asd').css({visibility: 'hidden'});
                } else {
                    ele.closest('.modal').modal('hide');
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('keyup', '#registerForm').on('keyup', '#registerForm', function (e) {
        e.preventDefault();
        if (e.keyCode == 13) {
            $("#signUp").click();
        }
    });

    $(document).off('keyup', '#loginForm').on('keyup', '#loginForm', function (e) {
        e.preventDefault();
        if (e.keyCode == 13) {
            $("#signIn").click();
        }
    });

    $(document).off('keyup', '#forgotForm').on('keyup', '#forgotForm', function (e) {
        e.preventDefault();
        if (e.keyCode == 13) {
            $("#forgotSubmit").click();
        }
    });

    $(document).off('keyup', '#resetPasswordForm').on('keyup', '#resetPasswordForm', function (e) {
        e.preventDefault();
        if (e.keyCode == 13) {
            $("#resetSubmit").click();
        }
    });

    $(document).off('click', '#forgot_link').on('click', '#forgot_link', function () {
        $('#login_popup').slideUp();
        $('#forgot_popup').slideDown();
    });

    $(document).off('click', '#forgot_span').on('click', '#forgot_span', function () {
        $('.inline-login-form').addClass('hidden');
        $('.inline-forgot-form').removeClass('hidden');
    });

    $(document).off('click', '#back_login_link').on('click', '#back_login_link', function () {
        $('#forgot_popup').slideUp();
        $('#login_popup').slideDown();
    });

    $(document).off('click', '#back_to_login').on('click', '#back_to_login', function () {
        $('.inline-login-form').removeClass('hidden');
        $('.inline-forgot-form').addClass('hidden');
    });

    $(document).off('click', '#contactSubmit').on('click', '#contactSubmit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#contactUsForm').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#contactUsForm .error').html('');
                ele.prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('SUBMIT');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#contactUsForm #' + i + '_error').html(val);
                    });
                } else if (result.result == 'success') {
                    $('#contactUsForm')[0].reset();
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Your message has been sent successfully!.').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else {
                    ele.closest('.modal').modal('hide');
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#addProduct').on('click', '#addProduct', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#add_product_form').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#add_product_form .error').html('');
                ele.prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                ele.html('ADD');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#add_product_form #' + i + '_error').html(val);
                    });
                } else if (result.result == 'custom_validation_error') {
                    $.each(result.data, function (i, val) {
                        $("#add_product_form #" + val.result).html(val.message);
                    });
                } else if (result.result == 'success') {
                    totalUploads = 0;
                    $('#add_product_form')[0].reset();
                    $('#add_product_form #category').select2('data', null);
                    $('#add_product_form #subCategory').select2('data', null);
                    $('#add_product_form #upload_container .upload_image_container').not(':first').remove();
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Your product has been added successfully!.').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                } else {
                    ele.closest('.modal').modal('hide');
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '.edit_profile').on('click', '.edit_profile', function () {
        var id = $(this).data('user-id');
        var url = $(this).data('url');
        generate_modal({
            element: $(this),
            role: 'form',
            index: 1,
            header: 'Edit Personal Detail',
            callback: function () {
            },
            innercallback: function () {
            },
            view_path: url + '/' + id,
        });
    });

    $(document).off('click', '.edit_password').on('click', '.edit_password', function () {
        var id = $(this).data('user-id');
        var url = $(this).data('url');
        generate_modal({
            element: $(this),
            role: 'form',
            index: 1,
            header: 'Change Password',
            callback: function () {
            },
            innercallback: function () {
            },
            view_path: url + '/' + id,
        });
    });

    $(document).off('click', '.edit_business').on('click', '.edit_business', function () {
        var id = $(this).data('user-id');
        var url = $(this).data('url');
        generate_modal({
            element: $(this),
            role: 'form',
            index: 1,
            header: 'Edit Business Detail',
            callback: function () {
            },
            innercallback: function () {
            },
            view_path: url + '/' + id,
        });
    });

    $(document).off('click', '#back').on('click', '#back', function () {
        $(this).closest('.modal').modal('hide');
    });

    $(document).off('click', '#save_profile_edit').on('click', '#save_profile_edit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#user_profile_edit_form').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#user_profile_edit_form .error').html('');
                ele.prop('disabled', true);
                $('.edit_profile_div .btn').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                $('.edit_profile_div .btn').prop('disabled', false);
                ele.html('<i class="fa fa-save"></i>Save');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#user_profile_edit_form #' + i + '_error').html(val);
                    });
                } else if (result.result == 'custom_validation_error') {
                    $.each(result.data, function (i, val) {
                        $("#user_profile_edit_form #" + val.result).html(val.message);
                        if (val.result == 'profile_image_error') {
                            $("#user_profile_edit_form #profile_image").find(".image_preview").html('<i class="fa fa-picture-o fa-2x"></i>');
                            $("#user_profile_edit_form #profile_image").find("#profile_image_hidden").val("");
                            $("#user_profile_edit_form #profile_image").find(".image_detail").html("<p>No Image Uploaded!</p>");
                            if ($("#user_profile_edit_form #profile_image #delete_upload").length)
                                $("#user_profile_edit_form #profile_image #delete_upload").remove();
                        }
                        if (val.result == 'cover_image_error') {
                            $("#user_profile_edit_form #cover_image").find(".image_preview").html('<i class="fa fa-picture-o fa-2x"></i>');
                            $("#user_profile_edit_form #cover_image").find("#cover_image_hidden").val("");
                            $("#user_profile_edit_form #cover_image").find(".image_detail").html("<p>No Image Uploaded!</p>");
                            if ($("#user_profile_edit_form #cover_image #delete_upload").length)
                                $("#user_profile_edit_form #cover_image #delete_upload").remove();
                        }
                    });
                } else if (result.result == 'success') {
                    $('#user_profile_edit_form')[0].reset();
                    ele.closest('.modal').modal('hide');
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Personal Detail has been updated successfully').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                    window.location.reload();
                } else {
                    ele.closest('.modal').modal('hide');
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#save_business_edit').on('click', '#save_business_edit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#user_business_edit_form').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#user_business_edit_form .error').html('');
                ele.prop('disabled', true);
                $('.edit_profile_div .btn').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                $('.edit_profile_div .btn').prop('disabled', false);
                ele.html('<i class="fa fa-save"></i>Save');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#user_business_edit_form #' + i + '_error').html(val);
                    });
                } else if (result.result == 'custom_validation_error') {
                    $.each(result.data, function (i, val) {
                        $("#user_business_edit_form #" + val.result).html(val.message);
                    });
                } else if (result.result == 'success') {
                    $('#user_business_edit_form')[0].reset();
                    ele.closest('.modal').modal('hide');
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Business Detail has been updated successfully').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                    window.location.reload();
                } else {
                    ele.closest('.modal').modal('hide');
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '#save_password_edit').on('click', '#save_password_edit', function () {
        var ele = $(this);
        $.ajax({
            url: ele.data('url'),
            type: 'post',
            data: $('#user_password_edit_form').serialize(),
            dataType: 'json',
            beforeSend: function () {
                $('#user_password_edit_form .error').html('');
                ele.prop('disabled', true);
                $('.edit_profile_div .btn').prop('disabled', true);
                ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
            },
            success: function (result) {
                $('.edit_profile_div .btn').prop('disabled', false);
                ele.html('<i class="fa fa-save"></i>Save');
                ele.prop('disabled', false);
                if (result.result == 'validation_error') {
                    $.each(result.data, function (i, val) {
                        $('#user_password_edit_form #' + i + '_error').html(val);
                    });
                } else if (result.result == 'custom_validation_error') {
                    $.each(result.data, function (i, val) {
                        $("#user_password_edit_form #" + val.result).html(val.message);
                    });
                } else if (result.result == 'success') {
                    $('#user_password_edit_form')[0].reset();
                    ele.closest('.modal').modal('hide');
                    $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Password Detail has been updated successfully').slideDown();
                    $('.success_mesage_fixed_top').slideUp(5000);
                    window.location.reload();
                } else {
                    ele.closest('.modal').modal('hide');
                    $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                    $('.error_mesage_fixed_top').slideUp(5000);
                }
            }
        });
    });

    $(document).off('click', '.follow_btn').on('click', '.follow_btn', function () {
        var ele = $(this);
        var type = $(this).data('type');
        var url = $(this).data('url');
        var from_id = $(this).data('from-id');
        var to_id = $(this).data('to-id');
        var followUnfollowRequest = null;
        if (isLoginGlobal) {
            if (typeof (type) != 'undefined' && typeof (url) != 'undefined' && typeof (from_id) != 'undefined' && typeof (to_id) != 'undefined') {
                if (type === 'unfollow') {
                    generate_modal({
                        element: $(this),
                        role: 'confirm',
                        index: 2,
                        header: 'Are you sure ?',
                        body: "Do you really want to Unfollow ?",
                        on_confirm: function () {
                            followUnfollowRequest = $.ajax({
                                url: url + '/' + type + '/' + to_id + '/' + from_id,
                                type: 'post',
                                dataType: 'json',
                                beforeSend: function () {
                                    if (followUnfollowRequest != null) {
                                        followUnfollowRequest.abort();
                                    }
                                    ele.prop('disabled', true);
                                    ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
                                },
                                success: function (result) {
                                    ele.prop('disabled', false);
                                    ele.html('<i class="fa fa-user"></i>' + (type == 'follow' ? 'Unfollow' : 'follow'));
                                    if (result.result == 'success') {
                                        if (type === 'follow') {
                                            ele.removeClass('color-10 hover-2');
                                            ele.addClass('color-12 hover-12');
                                            ele.data('type', type == 'follow' ? 'unfollow' : 'follow');
                                        } else {
                                            ele.removeClass('color-12 hover-12');
                                            ele.addClass('color-10 hover-2');
                                            ele.data('type', type == 'follow' ? 'unfollow' : 'follow');
                                        }
                                    } else {
                                        $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                                        $('.error_mesage_fixed_top').slideUp(5000);
                                    }
                                }
                            });
                        },
                    });
                } else {
                    followUnfollowRequest = $.ajax({
                        url: url + '/' + type + '/' + to_id + '/' + from_id,
                        type: 'post',
                        dataType: 'json',
                        beforeSend: function () {
                            if (followUnfollowRequest != null) {
                                followUnfollowRequest.abort();
                            }
                            ele.prop('disabled', true);
                            ele.html('<i class="fa fa-spin fa-circle-o-notch"></i>');
                        },
                        success: function (result) {
                            ele.prop('disabled', false);
                            ele.html('<i class="fa fa-user"></i>' + (type == 'follow' ? 'Unfollow' : 'follow'));
                            if (result.result == 'success') {
                                if (type === 'follow') {
                                    ele.removeClass('color-1 hover-2');
                                    ele.addClass('color-12 hover-12');
                                    ele.data('type', type == 'follow' ? 'unfollow' : 'follow');
                                } else {
                                    ele.removeClass('color-12 hover-12');
                                    ele.addClass('color-1 hover-2');
                                    ele.data('type', type == 'follow' ? 'unfollow' : 'follow');
                                }
                            } else {
                                $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                                $('.error_mesage_fixed_top').slideUp(5000);
                            }
                        }
                    });
                }
            }
        } else {
            generate_modal({
                element: ele,
                role: 'info',
                index: 2,
                header: 'Alert!',
                body: 'Please login to follow people',
                callback: function () {
                    if (ele.hasClass('modal_follow_btn')) {
                        $('body').addClass('modal-open');
                    }
                }
            });
        }

    });

    $(document).off('click', '.addReview').on('click', '.addReview', function () {
        var ele = $(this);
        if (isLoginGlobal) {
            var id = $(this).data('user-id');
            var url = $(this).data('url');
            generate_modal({
                element: $(this),
                role: 'form',
                index: 1,
                header: 'Add Review',
                callback: function () {
                },
                innercallback: function () {
                    $(".starrr").starrr();
                },
                view_path: url + '/' + id,
            });
        } else {
            generate_modal({
                element: ele,
                role: 'info',
                index: 2,
                header: 'Alert!',
                body: 'Please login to Add Review'
            });
        }
    });

    $(document).off('click', '#save_review').on('click', '#save_review', function () {
        var ele = $(this);
        if (isLoginGlobal) {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                type: 'post',
                data: $('#add_review_form').serialize(),
                dataType: 'json',
                beforeSend: function () {
                    $('.error').html('');
                    $('.add_review_div .btn').prop('disabled', true);
                    ele.html('<i class="fa fa-circle-o-notch fa-spin"></i>');
                },
                success: function (result) {
                    $('.add_review_div .btn').prop('disabled', false);
                    ele.html('<i class="fa fa-save"></i>Save');
                    if (result.result == 'validation_error') {
                        $.each(result.data, function (i, val) {
                            $('#add_review_form #' + i + '_error').html(val);
                        });
                    } else if (result.result == 'already_exist_error') {
                        ele.closest('.modal').modal('hide');
                        $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> ' + result.message).slideDown();
                        $('.error_mesage_fixed_top').slideUp(5000);
                    } else if (result.result == 'success') {
                        $('#add_review_form')[0].reset();
                        ele.closest('.modal').modal('hide');
                        $('.success_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-check"></i> &nbsp; Review has been posted successfully').slideDown();
                        $('.success_mesage_fixed_top').slideUp(5000);
                        window.location.reload();
                    } else {
                        ele.closest('.modal').modal('hide');
                        $('.error_mesage_fixed_top').removeClass('hidden').html('<i class="fa fa-exclamation-circle"></i> Something Went Wrong..!!Please try after refreshing the page').slideDown();
                        $('.error_mesage_fixed_top').slideUp(5000);
                    }
                }
            });
        } else {
            generate_modal({
                element: ele,
                role: 'info',
                index: 2,
                header: 'Alert!',
                body: 'Please login to Add Review'
            });
        }
    });

    $(document).off('click', '.add-product-modal').on('click', '.add-product-modal', function () {
        var ele = $(this);
        generate_modal({
            element: ele,
            role: 'info',
            index: 2,
            header: 'Alert!',
            body: 'Please Login/SignUp to Add Product'
        });
    });

    /*====================================
     on scroll
     ======================================*/
    $(window).bind('scroll', function () {
        var navHeight = $(window).height() - 400;
        if (homeRoute) {
            if ($(window).scrollTop() > navHeight) {
                $('.home_header').addClass('on');
                console.log($('.home_search').length);
                $('.home_search').css({'visibility': 'visible'});
            } else {
                $('.home_header').removeClass('on');
                $('.home_search').css({'visibility': 'hidden'});
            }
        }
    });

});
