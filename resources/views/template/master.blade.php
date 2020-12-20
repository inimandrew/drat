@include('template.head')

<body>
    <div class="container-scroller">
        @include('template.navbar')

        <div class="container-fluid page-body-wrapper">
            @include('template.sidebar')
            <div class="main-panel">
                <div class="content-wrapper">
                    @if(count($errors) > 0)
                    @include('template.errors')
                @endif
                    <div class="page-header">
                        <h3 class="page-title">
                            <span class="page-title-icon bg-gradient-primary text-white mr-2">
                                <i class="mdi mdi-home"></i>
                            </span> {{$title}} </h3>

                    </div>
                    @yield('content')
                </div>
                @include('template.footer')

            </div>
        </div>
    </div>

    @include('template.scripts')
    @yield('other_scripts')
</body>

</html>
