@extends('layouts.default')
@section('adiinviter_head')
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="keywords" content="Find Friends, Import Contacts, AdiInviter Pro, AdiInviter, ishto, wholesalers, community, Social network, Showcase, Add product, buyers, apparel, finding customers, modern marketplace, import and export, ishto ">
<meta name="description" content="Find your friends using AdiInviter Pro.">
<meta property="og:image" content="https://media.arabnet.me/startupdb/uploads/logos/2016/09/04/New_Ishto_Logo_-_Social_And_Marketing.jpg">
<meta name="author" content="AdiInviter Pro" />
<meta name="robots" content="follow, index, noarchive">
<title>{{ $adi_title }} | Ishto</title>
<link rel="stylesheet" type="text/css" href="{{ asset('find_friends/adiinviter_css.php') }}">
<script data-cfasync="false" type="text/javascript" src="{{ asset('find_friends/adiinviter/js/jquery.min.js') }}"></script>
<script data-cfasync="false" type="text/javascript" src="{{ asset('find_friends/adiinviter/js/adiinviter.js') }}"></script>
<script data-cfasync="false" type="text/javascript" src="{{ asset('find_friends/adiinviter_params.php') }}"></script>
@endsection
@section('content')

<div style="margin:150px 0px 100px 0px;"><center>
	{!! $adi_contents !!}
</center></div>

@endsection