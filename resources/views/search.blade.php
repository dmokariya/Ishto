@extends('layouts.default')
@section('head')
<title>Search - {{$searchKey}}</title>
<meta name="keywords" content="search products, search wholesalers, search people, find customers">
<meta name="description" content="Search for products and people in your industry for wholesale buying and selling.">
<meta name="robots" content="follow, noarchive">

@stop
@section('content')
    <!-- MAIN CONTENT -->
    <div id="content-block">
        <div class="search_div">
            <div class="container">
                <ol class="breadcrumb mainbc">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li class="active">Search {{ucfirst($searchType)}}</li>
                </ol>
                <legend>Search Result for "{{$searchKey}}"</legend>
                <div id="searchList"></div>
            </div>
        </div>
    </div>
    <script>
        var loadable = true;
        var page = 1;
        $(document).ready(function () {

            $(window).scroll(function () {
                if ($("#searchList").find(".loader_large").length) {
                    return false;
                } else {
                    if (loadable) {
                        if ($(window).scrollTop() >= ($(window).height() - $(window).height()) * 0.7) {
                            page++;
                            showData(page);
                        }
                    }
                }
            });

            showData(page);
        });

        function showData(page) {
            page = typeof page !== 'undefined' ? page : 1;

            $.ajax({
                url: "{{ route('search',array($searchType,$searchKey)) }}",
                cache: false,
                dataType: 'json',
                type: "get",
                data: {page: page},
                beforeSend: function () {

                    if (page == 1) {
                        $("#searchList").html('<div class="loader_large col-xs-12 "><center><i class="fa fa-circle-o-notch fa-spin fa-4x theme_color"></i></center></div>');
                    } else {
                        $("#searchList").append('<div class="loader_large col-xs-12"><center><i class="fa fa-circle-o-notch fa-spin fa-4x theme_color"></i></center></div>');
                    }

                },
                success: function (result) {
                    //---this will make empty the 'div' and it will fill it with requested data--------

                    if (result.result == "success") {

                        $("#searchList .loader_large").remove();
                        if (result.data == "0") {
                            loadable = false;
                            if (page == 1) {
                                $("#searchList").html("<div class='text-center'>No data found.</div>");
                            }
                        } else {
                            $("#searchList").append(result.data);
                        }

                    } else {
                        loadable = false;
                        $("#searchList").html('<div class="alert alert-danger text-center">Oops ! Something went wrong. Please refresh the page.</div>');
                    }
                }
            });

        }

    </script>
@endsection
