<!DOCTYPE html>
<html>

<head>
    <title>{{config('app.name')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <link rel="stylesheet" href="{{asset('assets/css/bootstrap.css')}}"> --}}
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/mdi/css/materialdesignicons.min.css')}}">
    <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <!-- Menu CSS -->
    <link href="{{asset('assets/right-sidebar/sidebar-nav/dist/sidebar-nav.min.css')}}" rel="stylesheet">
    {{-- <link href="{{asset('assets/right-sidebar/css/style.css')}}" rel="stylesheet"> --}}
    <meta name="base_url" content="{{url('/')}}">

    <link rel="stylesheet" href="{{asset('assets/css/sweet-alert.css')}}" id="theme-styles">

    <link href="https://fonts.googleapis.com/css2?family=Mukta;&display=swap" rel="stylesheet">
    <style>
        

        .small-image {
            display: none;
        }

        i {
            color: white;
        }

        @media only screen and (max-width: 790px) {
            img {
                margin-top: -20px;
            }

            .small-image {
                display: inline;
                padding-top: 15px;
            }

            .big-image {
                display: none;
            }

            .mt-sm-n2 {
                margin-top: -25px !important;
            }

            .arrange {
                padding-bottom: 20px;
                padding-top: 20px;
                background-color: white;
            }

        }

        @media only screen and (max-width: 1449px) {
            i {
                color: black;
            }

        }
    </style>
    @yield('other_styles')

</head>
