@extends('includes.master')
@section('other_styles')
<style type="text/css">
    .text-change {
        font-family: 'Mukta', sans-serif;
    }

    .btn.btn-lg,
    .btn-group-lg>.btn {
        font-size: 1rem;
        font-weight: bold;
        text-transform: uppercase;
        line-height: 2;
    }

    .lead {
        font-size: 1.50rem;
        margin-top: 50px;
    }

    p {
        font-size: 3.5em;
    }

    p>span {
        color: #026088;
        font-weight: bold;
    }

    .form-check .form-check-label {
        font-size: 1rem;
    }

    .form-check {
        text-align: left;
    }


    @media only screen and (max-width: 768px) {

        .text-change {
            font-size: 1.2em;
            line-height: 1;
            margin-top: 10px;
        }

        .mb-sm-5 {
            margin-bottom: 100px;
        }

        p {
        font-size: 3em;
        text-align: center;
        line-height: 1;
        }
    }
</style>
@endsection

@section('content')

    <div class="row mx-auto" style="margin-top:50px;">

        <div class="col-md-4 ml-md-5 mt-md-5 " >
            <div class="text-change" style="margin-bottom:90px;">
                <p>When i <span>ball,</span></p>
                <p>I smash <span>tight!!!</span></p>

                <p class="lead" style="margin-top: 80px;">
                    Sure you want to know how i do it, it'll only take a second smash the button to see how.
                </p>
            </div>

            <a href="{{route('test_page')}}" class="btn btn-dark btn-lg btn-rounded">Take the Test</a>
        </div>

    </div>


@endsection
