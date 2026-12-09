@extends('layouts.default')
@section('head')
<title>Cookies | Ishto</title>
<meta name="keywords" content="terms, cookies, terms and conditions, wholesalers, foodstuff, sellers, buyers, apparel, finding customers, modern marketplace, import and export, ishto ">
<meta name="description" content="How we utilize cookies?">
<meta name="robots" content="index, follow, noarchive">
<meta property="og:image" content="http://lorempixel.com/1200/600/business/">

@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container be-detail-container terms_div">
        <div class="row">
            <h1>Cookie Policy</h1>
            <div class="terms">
                <legend>The Terms and Conditions - Ishto Technologies FZE</legend>

                <p></b> &nbsp;Cookies are small amount of data that is left behind in your browser to load up faster next time. And to allow us serve you better and for you to have great experience.<br />
                    </b> &nbsp;You automatically accept that you agree to our actions by visiting our site and making an account with us on Ishto. Many companies utilize cookies and just like that we do too, but we limit ourselves to leaving traces of very small data that has no harm on your personal identity or your data.<br />
               </p>

                
                <h4><b>13 &nbsp;OUR CONTACT DETAILS</b></h4>

                <p><b>Our Office Address:</b></p>

                <p>Ishto Tech FZE<br />
                    DTEC<br />
                    Dubai Silicon Oasis<br />
                    DXB<br />
                    United Arab Emirates<br />
                    legal@ishtoapp.com<br />
                    +971555389031</p>

                <p>For any further information please call or email <a href="mailto:legal@ishtoapp.com"> Ishto Technologies FZE </a>Team</p>

                <p>Last Edited on 2016-07-01</p>



            </div>
        </div>
    </div>
</div>
<script>
    isSocialRegister = '{{ Session::has("socialSignupUserData") ? true : false }}';
    $(document).ready(function () {
        if (isSocialRegister) {
            $(".large-popup.register").slideDown();
        }
    });
</script>
@endsection
