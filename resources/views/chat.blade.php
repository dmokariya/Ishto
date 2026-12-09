@extends('layouts.default')
@section('head')
<title>Chat with wholesalers | Ishto</title>
<meta name="keywords" content="frequently, asked, questions, faq, foodstuff, sellers, buyers, apparel, finding customers, modern marketplace, import and export, ishto ">
<meta name="description" content="We have tried to answer some frequently asked questions by our users. Feel free to reach out if your don't find an answer to your question.">
<meta name="robots" content="index, follow, noarchive">
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="cometchat_embed_synergy_container" style="width:350px;height:420px;max-width:100%;border:1px solid #CCCCCC;border-radius:5px;overflow:hidden;" ></div><script src="/cometchat/js.php?type=core&name=embedcode" type="text/javascript"></script><script>var iframeObj = {};iframeObj.module="synergy";iframeObj.style="min-height:420px;min-width:350px;";iframeObj.width="350px";iframeObj.height="420px";iframeObj.src="/cometchat/cometchat_embedded.php"; if(typeof(addEmbedIframe)=="function"){addEmbedIframe(iframeObj);}</script>

<script>
    isSocialRegister = '{{ Session::has("socialSignupUserData") ? true : false }}';
    $(document).ready(function () {
        if (isSocialRegister) {
            $(".large-popup.register").slideDown();
        }
    });
</script>
@endsection
