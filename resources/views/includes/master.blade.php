@include('includes.head')

<body id="background" class="{{$background}}">
<!-- Page Content -->
<div id="loader"></div>
<div class="container-fluid mt-5 mb-sm-5" style="float:left;">
    <div class="row arrange" >
        <div class="col-6">
            <a href="{{url('')}}"><img class="big-image" src="{{asset('assets/images/SIDHAS STRIP.jpg')}}" alt="" height="80" width="379">
            <img class="small-image" src="{{asset('assets/images/backgrounds/mobile/New Strip Resized.png')}}"></a>

        </div>
        <div class="col-6 text-right">
            <button class="right-side-toggle btn mt-sm-n2" ><i style="font-size:40px" class="mdi mdi-menu"></i></button>
        </div>

    </div>
    @yield('content')
    @include('includes.right-sidebar')
        @include('includes.footer')
        <div class="jquery-script-clear"></div>
    @include('includes.script')
</div>
</body>


</html>
