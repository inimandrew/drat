<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name')}} - {{$title}}</title>
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}" type="image/x-icon">
    <link rel="icon" href="{{asset('assets/images/favicon.png')}}" type="image/x-icon">
    <meta name="base_url" content="{{url('/')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/mdi/css/materialdesignicons.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/css/vendor.bundle.base.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <style>
        .sidebar .nav .nav-item.active>.nav-link .menu-title {
            color: #4c8dae;
            font-family: "ubuntu-medium", sans-serif;
        }

        .bg-gradient-primary {
            background: -webkit-gradient(linear, left top, right top, from(#4c8dae), to(#4c8dae)) !important;
            background: linear-gradient(to right, #4c8dae, #4c8dae) !important;
        }

        .sidebar .nav .nav-item.active>.nav-link i {
            color: #4c8dae;
        }

        .sidebar .nav.sub-menu .nav-item .nav-link.active {
            color: #4c8dae;
            background: transparent;
        }

        .text-primary,
        .list-wrapper .completed .remove {
            color: #4c8dae !important;
        }

        .btn-outline-primary {
            color: #4c8dae;
            border-color: #4c8dae;
        }

        .btn-primary {
            color: #fff;
            background-color: #4c8dae;
            border-color: #4c8dae;
        }

        .btn-gradient-primary {
            background: -webkit-gradient(linear, left top, right top, from(#4c8dae), to(#4c8dae));
            background: linear-gradient(to right, #4c8dae, #4c8dae);
        }
    </style>
    @yield('other_styles')
</head>
