<script src="{{asset('assets/js/jquery-3.2.1.slim.min.js')}}"></script>
<script src="{{asset('assets/js/popper.min.js')}}"></script>
<script src="{{('assets/js/bootstrap.min.js')}}"></script>
<script src="{{('assets/cookie/dist/jquery.cookieMessage.min.js')}}"></script>
<script src="{{asset('assets/js/sweet-alert.js')}}"></script>

<script type="text/javascript">
    $.cookieMessage({
'mainMessage': 'This website uses cookies. By using this website you consent to our use of these cookies. ',
'acceptButton': 'Got It!',
'fontSize': '16px',
'backgroundColor': '#3c3c3c',
});
</script>
<script type="text/javascript">
    var _gaq = _gaq || [];
_gaq.push(['_setAccount', 'UA-36251023-1']);
_gaq.push(['_setDomainName', 'jqueryscript.net']);
_gaq.push(['_trackPageview']);

(function() {
var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
})();

</script>

<!-- Menu Plugin JavaScript -->
<script src="{{asset('assets/right-sidebar/sidebar-nav/dist/sidebar-nav.min.js')}}"></script>
<!--slimscroll JavaScript -->
<script src="{{asset('assets/right-sidebar/js/jquery.slimscroll.js')}}"></script>


<!-- Custom Theme JavaScript -->
<script src="{{asset('assets/right-sidebar/js/custom.min.js')}}"></script>

@yield('other_scripts')
