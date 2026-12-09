<!--footer-->
<footer class="footer1">
    <div class="container">
        <div class="row"><!-- row -->
            <div class="col-lg-3 col-md-3"><!-- widgets column left -->
                <ul class="list-unstyled clear-margins"><!-- widgets -->
                    <li class="widget-container widget_nav_menu"><!-- widgets list -->
                        <h1 class="title-widget">About Us</h1>
                        <div class="footerp">                            
                            <p>Ishto is a community and a social network for people involved in wholesale and import/export trading. Ishto offers them a place to ask questions, offer assitance, find connections, chat with other people and find best opportunities.</p>
                            <p>We have features like Exhibitions, Showcase, Instant Messaging, Q&A, Timeline and Discover - which are all free.</p>
                            <p>We encourage you to signup, follow people, add your products, complete your profiles with pictures and start chatting with live people in order to make friends in the industry that will lead you to make connections and find customers and suppliers.</p>
                        </div>
                    </li>
                </ul>
            </div><!-- widgets column left end -->
            <div class="col-lg-3 col-md-3"><!-- widgets column left -->
                <ul class="list-unstyled clear-margins"><!-- widgets -->
                    <li class="widget-container widget_nav_menu"><!-- widgets list -->       
                        <h1 class="title-widget">Links</h1>
                        <ul>
                            <li><a href="https://www.ishtoapp.com/discuss" target="_blank">Ask a Question and Discuss</a></li>
                            <li><a href="{{route('howItWorks')}}">How It Works</a></li>
                            <li><a href="https://www.ishtoapp.com/find-friends" target="_blank">Find or Invite Friends</a></li>
                            <li><a href="https://www.ishtoapp.com/faq" target="_blank">FAQs</a></li>
                            <li><a href="http://blog.ishtoapp.com" target="_blank">Blog</a></li>
                            <li><a href="{{route('community')}}" target="_blank">Community</a></li>
                            <li><a href="{{route('terms')}}" target="_blank">Terms</a></li>
                            <li><a href="{{route('privacy')}}" target="_blank">Privacy</a></li>
                            <li><a href="https://www.ishtoapp.com/sitemap.xml" target="_blank">Sitemap</a></li>                            
                            @if(!Auth::check())
                            <li>
                                <a href="{{route('login')}}">
                                    <button class="btn color-11 size-2 hover-11" type="button">Login</button>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('signup')}}">
                                    <button class="btn color-11 size-2 hover-11" type="button">Signup</button>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                </ul>
            </div>
            <!-- widgets column left end -->
            <?php
            $categories = App\Http\Traits\CategoryTrait::getCategory();
//            $categoriesCount = count($categories);
//            $firstHalf = 0;
//            if ($categoriesCount > 0) {
//                $firstHalf = ceil($categoriesCount / 2);
//            }
//            if($i > $firstHalf)
//                            break
//                            endif
            ?>
            <div class="col-lg-3 col-md-3"><!-- widgets column left -->
                <ul class="list-unstyled clear-margins"><!-- widgets -->
                    <li class="widget-container widget_nav_menu"><!-- widgets list -->
                        <h1 class="title-widget">Categories</h1>
                        @if(!empty($categories))
                        <ul>
                            @foreach($categories as $i => $c)                            
                            <li><a href="{{route('products',[$c['id'],slugify($c['text'])])}}">{{ucwords($c['text'])}}</a></li>
                            @endforeach                            
                        </ul>
                        @endif
                    </li>
                </ul>
            </div><!-- widgets column left end -->
            <div class="col-lg-3 col-md-3" id="contact"><!-- widgets column center -->
                <ul class="list-unstyled clear-margins"><!-- widgets -->
                    <li class="widget-container widget_nav_menu"><!-- widgets list -->
                        <h1 class="title-widget">Contact</h1>
                        <div class="footerp">                            
                            <p>Ishto</p> 
                            <p>DTEC, Dubai Silicon Oasis, Dubai, UAE.</p> 
                            <p>Phone: +971 55 5389031</p> 
                            <p> </p> 
                            <p>Email: <a href="mailto:help@ishtoapp.com">help@ishtoapp.com</a></p>                            
                        </div>
                        </br>
                        <div class="social-icons">
                            <ul class="nomargin">
                                <a href="https://www.facebook.com/ishtoapp/" target="_blank"><i class="fa fa-facebook-square fa-3x social-fb" id="social"></i></a>
                                <a href="https://twitter.com/ishtoapp" target="_blank"><i class="fa fa-twitter-square fa-3x social-tw" id="social"></i></a>
                                <a href="https://plus.google.com/+Ishtoapp" target="_blank"><i class="fa fa-google-plus-square fa-3x social-gp" id="social"></i></a>
                                <a href="https://www.linkedin.com/company/ishto" target="_blank"><i class="fa fa-linkedin-square fa-3x social-gp" id="social"></i></a>
                                <a href="https://www.instagram.com/ishtoapp/" target="_blank"><i class="fa fa-instagram fa-3x social-gp" id="social"></i></a>
                                <a href="https://www.youtube.com/ishtoapp" target="_blank"><i class="fa fa-youtube-play fa-3x social-gp" id="social"></i></a>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <!-- android button -->
                        <a target="_blank" class="android-btn" href="https://play.google.com/store/apps/details?id=com.ishto">
                            <img src="{{asset('assets/img/google_play.png')}}" style="width: 70%;">
                        </a>
                    </li>
                    </br>
                </ul>
            </div>
        </div>
    </div>
</footer>
<!--header-->
<div class="footer-bottom">
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 xs-text-center">
                <div class="copyright">
                    © {{date('Y')}}, <span class="white"><a href="mailto:legal@ishtoapp.com"> Ishto fze.</a></span>, All rights reserved.
                </div>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="design">
                    Web Design & Development by <span class="white"><a target="_blank" href="http://www.emergingcoders.com">EMERGING CODERS</a></span>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="{{ asset('assets/script/jquery-ui.min.js') }}"></script>
<script src="{{asset('assets/script/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/script/idangerous.swiper.min.js')}}"></script>
<script src="{{asset('assets/script/isotope.pkgd.min.js')}}"></script>
<script src="{{asset('assets/script/jquery.viewportchecker.min.js')}}"></script>
<script src="{{asset('assets/script/responsiveslides.min.js')}}"></script>
<script src="{{asset('assets/script/owl.carousel.min.js')}}"></script>
<script src="{{asset('assets/script/blurAvatar.min.js')}}"></script>
<script src="{{asset('assets/script/rating.min.js')}}"></script>
<!----select2 js --->
<script src="{{ asset('assets/select2/select2.min.js') }}"></script>
<!----modal config js --->
<script src="{{ asset('assets/script/modal_config.min.js') }}"></script>
<script src="{{ asset('assets/script/easyzoom.min.js') }}"></script>
<script src="{{ asset('assets/script/jquery.ba-bbq.min.js') }}"></script>
<script>
var isLoginGlobal = '{{Auth::check() ? true : false}}';
var homeRoute = "{{Route::is('home') && !Auth::check() ? true : false}}";
</script>
<script src="{{asset('assets/script/global.js')}}"></script>
<!--File uploading-->
<script src="{{ asset('assets/jquery_uploader/js/vendor/jquery.ui.widget.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/load-image.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/canvas-to-blob.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.blueimp-gallery.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.iframe-transport.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.fileupload.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.fileupload-process.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.fileupload-image.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.fileupload-audio.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.fileupload-video.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.fileupload-validate.min.js') }}"></script>
<script src="{{ asset('assets/jquery_uploader/js/jquery.fileupload-ui.min.js') }}"></script>
<!--lightbox-->
<script src="{{ asset('assets/lightbox/js/lightbox.min.js') }}"></script>
<!--typeahead-->
<script src="{{ asset('assets/script/typeahead.bundle.min.js') }}"></script>
<script src="{{ asset('assets/script/handlebars.min.js') }}"></script>
<!--socialshare js-->
<script src="{{ asset('assets/script/SocialShare.min.js') }}"></script>
<!--onesignal-->
<script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async></script>
<script>
var OneSignal = window.OneSignal || [];
OneSignal.push(["init", {
        appId: "ee678362-6194-4c59-8dd9-5d7bad21d799",
        autoRegister: false,
        notifyButton: {
            enable: false /* Set to false to hide */
        }
    }]);

// GOOGLE ANALYTICS
(function (i, s, o, g, r, a, m) {
    i['GoogleAnalyticsObject'] = r;
    i[r] = i[r] || function () {
        (i[r].q = i[r].q || []).push(arguments)
    }, i[r].l = 1 * new Date();
    a = s.createElement(o),
            m = s.getElementsByTagName(o)[0];
    a.async = 1;
    a.src = g;
    m.parentNode.insertBefore(a, m)
})(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');

ga('create', 'UA-64678667-1', 'auto');
ga('send', 'pageview');
// END GOOGLE ANALYTICS

//Start of Tawk.to Script
var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
(function () {
    var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
    s1.async = true;
    s1.src = 'https://embed.tawk.to/562803459c915fd2294c7f36/default';
    s1.charset = 'UTF-8';
    s1.setAttribute('crossorigin', '*');
    s0.parentNode.insertBefore(s1, s0);
})();
//End of Tawk.to Script
</script>

<!-- Cometchat -->
<script type="text/javascript" src="/cometchat/cometchatjs.php" charset="utf-8"></script>

<!-- Go to www.addthis.com/dashboard to customize your tools -->
<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-58109ab77a88f2dc"></script>