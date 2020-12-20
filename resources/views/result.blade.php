@extends('includes.master')
@section('other_styles')
<link rel="stylesheet" href="{{asset('assets/gauge-chart/dist/style.css')}}">
<link href="{{asset('assets/toast-master/css/jquery.toast.css')}}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style type="text/css">
    .lightboxcontainer {
        width: 100%;
        text-align: left;
    }

    .lightboxleft {
        width: 40%;
        float: left;
    }

    .lightboxright {
        width: 60%;
        float: left;
    }

    .lightboxright iframe {
        min-height: 390px;
    }

    .divtext {
        margin: 36px;
    }

    @media (max-width: 800px) {
        .lightboxleft {
            width: 100%;
        }

        .lightboxright {
            width: 100%;
        }

        .divtext {
            margin: 12px;
        }
    }

    .tohide {
        display: none;
    }

    .container-class {
        border-radius: 10px;
        border-color: black,
            border: 1px solid;
    }

    .input-style {
        font-style: italic;
        color: gray;
        font-size: 20px;
        border-color: black;
    }

    p {
        font-size: 1.5em;
        color: gray;
        font-family: 'Mukta', sans-serif;
    }

    .gauge-container {
        background: #000000;
    }

    .final_result {
        font-size: 2em;
    }

    .text-change {
        line-height: 2;
        font-size: 1.5em;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
    }

    .form-check .form-check-label {
        font-size: 1rem;
    }

    .form-check {
        text-align: left;
    }

    i {
        color: #000000;
    }

    .fa {
        color: white;
    }





    @media only screen and (max-width: 600px) {
        img {
            margin-left: 0 !important;
        }

        .text-change {
            font-size: 1.2em;
            line-height: 1;
            margin-top: 10px;
        }

    }
</style>
@endsection

@section('content')

<div class="row" style="margin-top:30px;">

    <div class="col-md-3 mx-auto text-center" style="max-width:100% !important;">

        <div class="gauge-container">
            <div class="gauge"></div>
        </div>
        <?php
                    if($score <= 25){
                        $result_class = 'result-green';
                    }else if($score >25 & $score <= 50){
                        $result_class = 'result-yellow';
                    }else if($score >50 & $score <= 75){
                        $result_class = 'result-reddish';
                    }else{
                        $result_class = 'result-red';
                    }

                ?>

        <svg width="0" height="0" version="1.1" class="gradient-mask" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="gradientGauge">
                    <stop class="color-green" offset="0%" />
                    <stop class="color-yellow" offset="17%" />
                    <stop class="color-yellow" offset="40%" />
                    <stop class="color-reddish" offset="87%" />
                    <stop class="color-red" offset="100%" />
                </linearGradient>
            </defs>
        </svg>
    </div>
</div>



<div class="row" style="margin-bottom: 100px;">
    <div class="col-md-8 offset-md-2 text-center">
        <p>Your risk score is <span class="final_result {{$result_class}}" id="score">{{$score}}</span> / 100
        </p>
        <p>You should get an HIV test done</p>
        <p>It is possible to check your status yourself by purchasing HIV self-test Kits or you can get linked
            to a testing facility</p>
        <p>For more Information and expert advice, call the contact number below</p>
        <p>+234 800 0000 0000</p>
        <button class="btn btn-gradient-dark btn-rounded" id="share"><i class="fa fa-share-alt"></i>
            SHARE</button>
        <a class="btn btn-gradient-success btn-rounded html5lightbox" style="color:white" id="video"
            href="https://www.youtube.com/watch?v=c9-gOVGjHvQ" data-titlestyle="bottom" data-width=600 data-height=400
            title="HIV SELF TESTING"
            data-description="WonderPlugin Carousel is a WordPress plugin that enables you to create WordPress posts carousel for categories, WordPress recent posts carousel, image carousel slider, image scroller and video LightBox. The plugin supports WordPress posts, images, YouTube, Vimeo, mp4 and webm videos. It's fully responsive, works on iPhone, iPad, Android, Firefox, Chrome, Safari, Opera and Internet Explorer 7/8/9/10/11.">
            <i style="color:red" class="fa fa-video-camera"></i>
            HIV SELF TESTING</a>
    </div>

</div>

<div id="alertbottomright" class="myadmin-alert alert-dark myadmin-alert-bottom-right">
    <a href="#" id="closed" class="closed">×</a>
    <h4>Link Copied to Clipboard!</h4>
</div>
@endsection

@section('other_scripts')
<script src="{{asset('assets/gauge-chart/dist/dx.js')}}"></script>
<script src="{{asset('assets/gauge-chart/dist/script.js')}}"></script>

<script src="{{asset('assets/toast-master/jquery.toast.js')}}"></script>
<script src="{{asset('assets/toast-master/toastr.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/html5lightbox/html5lightbox.js')}}"></script>

<script>
    var message = $('<p></p>').text('Hi, I just assessed my HIV risk level via this link. It is simple and all you need is a minute. Try this too!');
        $('#closed').click(function(e){
            $('#alertbottomright').css('display','none');
        });
        $('#share').click(function (e) {
            var parameters = {
            title: '   ',
            html: message,
            width : 600,
            padding: '3em',
            showCloseButton: true,
            focusConfirm: false,
            showConfirmButton : true,
            confirmButtonText: '<i class="mdi mdi-content-copy"></i> COPY LINK',
            imageUrl: '<?php echo url('/')."/assets/images/buttons-wired.png"; ?>',
            imageWidth: 300,
            imageHeight: 50,
            input: 'text',
            inputValue : '<?php echo route("test_page"); ?>',
            inputAttributes: {
            autocapitalize: 'off',
            autocomplete: 'off',
            },

        };
        const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-gradient-dark',
            'input' : 'input-style',
            'container' : 'container-class',
            closeButton : 'close-button'
        },
        buttonsStyling: false
})
        swalWithBootstrapButtons.fire(parameters).then((result) => {

            if (!result.dismiss) {
                var $temp = $("<input>");
                $("body").append($temp);
                $temp.val('<?php echo route("test_page"); ?>').select();
                document.execCommand("copy");
                $temp.remove();
                $("#alertbottomright").fadeToggle(350);
            }

});;

    });
</script>
@endsection
