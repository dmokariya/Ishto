@extends('layouts.default')
@section('head')
<title>Community Guidelines | Ishto</title>
<meta property="og:title" content="Community Guidelines | Ishto" />
<meta name="description" content="Ishto operates on such quality of being respectful and inspiring place for people. This is the list of rules we abide by to keep the purpose alive.">
<meta property="og:description" content="Ishto operates on such quality of being respectful and inspiring place for people. This is the list of rules we abide by to keep the purpose alive.">
<meta name="robots" content="index, follow, noarchive">
<meta property="og:site_name" content="Ishto" />
<meta property="og:type" content="website" />
<meta property="fb:app_id" content="169563306797382"/>
<meta property="og:url" content="https://www.ishtoapp.com/community" />
<meta property="og:image" content="http://lorempixel.com/1200/600/business/">
<link rel="publisher" href="https://plus.google.com/+Ishtoapp"/>
@stop
@section('content')
<!-- MAIN CONTENT -->
<div id="content-block">
    <div class="container be-detail-container">
        <ol class="breadcrumb mainbc">
            <li><a href="{{route('home')}}">Home</a></li>
            <li class="active">Community</li>
        </ol>
        <div class="discussionMainDiv">
            <h1>Community Guidelines - Ishto</h1>
            <div class="terms">
                <legend><b>The Short</b></legend>
                <p>Ishto is created with a purpose of serving people and helping them find business opportunities and grow. Users of Ishto are from various categories â€“ SMEs, Importers/Exporters, Distributors and Individuals. Help us serve this purpose better by following the law and respecting other human beings on Ishto. Don't spam on Ishto and post content that is suitable for and not offensive to the users on Ishto.</p>
                <legend><b>The Long</b></legend>
                <p>
                <h4>Do</h4>
                <ul>
                    <li>Do be kind and respectful to your business partners</li>
                    <li>Do utilize the space for its purpose</li>
                    <li>Do post your products lawfully</li>
                    <li>Do Participate in Exhibitions and get business leads</li>
                    <li>Do start convo with other users to understand their offers and products</li>
                    <li>Do follow other people to stay connected</li>
                    <li>Do understand how Ishto works</li>
                    <li>Do behave casually but make others feel welcome</li>
                    <li>Do be transparent</li>
                    <li>Do Hustle</li>
                    <li>Do help us keep Ishto a better place for everyone</li>
                    <li>Do grow by using Ishto</li>
                </ul>
                </p>
                <h4>Don't</h4>
                <p>
                <ul>
                    <li>Don't be a person people report</li>
                    <li>Don't use random hashtags</li>
                    <li>Don't just post anything anywhere</li>
                    <li>Don't be a jerk</li>
                    <li>Don't share content that is unlawful, spam, gross or otherwise unacceptable</li>
                    <li>Don't break any laws</li>
                    <li>Don't violate privacy and copyrights</li>
                    <li>Don't steal identity</li>
                </ul>
                </p>
                <p>Ishto community believes everyone is an essential part of the community. If you see something that should not be on Ishto - be sure to report it.<br />Thank you for helping us create a platform that helps everyone grow together and making the world a better place to do business.<br/>Team Ishto!</p>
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
