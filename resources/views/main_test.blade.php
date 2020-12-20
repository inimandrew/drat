@extends('includes.master')
@section('other_styles')
<style type="text/css">
    button {
        margin-top: 20px;
    }

    .inside {
        display: inline;
        text-align: left;
    }

    .left-align {
        margin-left: 60px;
    }


    .form-check .form-check-label {
        font-weight: bold;
    }



    ul {
        text-align: left;
    }

    .bb {
        min-width: 80px;
        padding: 15px;
        border-radius: 15px;
        background-color: #026088;
        color: #fff;
        text-transform: uppercase;
        font-weight: 800;
        font-size: 0.7em;
    }

    .new_card {
        padding-top: 50px;
        padding-bottom: 50px;
        font-size: xx-large;
        border-radius: 20px;
        border-color: black;
    }

    p {
        margin-left: 0 !important;
    }

    .pad {
        padding-left: 0;
    }

    #question {
        margin-top: 80px;
        font-size: 2.2em;
        font-weight: bold;
    }


    @media only screen and (max-width: 736px) {

        .text-change {
            font-size: 1.2em;
            line-height: 1;
            margin-top: 10px;
        }

        #answers {
            text-align: center;
            margin-left: 0 !important;
            margin-top: 20px;
        }

        #question {
            color: white !important;
            padding-bottom: 20px;
            padding-top: 20px;
            margin-bottom: 70px;
            margin-top: 80px !important;
            text-align: center;
        }

        .new_card {
            margin-left: 0 !important;
        }


    }
</style>
@endsection

@section('content')


<div class="row" style="margin-bottom: 90px;">
    <div class="col-md-8 col-lg-6 ml-md-5">
        <form action="#" class="form-horizontal" style="margin-top:10px;">
            {{ csrf_field() }}

            <input type="hidden" name="age" id="age" value="{{$age}}">
            <input type="hidden" name="gender" id="gender" value="{{$gender}}">
        </form>

        <div id="question" class="new_card col-md-8 col-lg-6" style="color:#707070;">
            {{$question->question}}

        </div>

        <div id="answers" class="col-md-8 col-lg-6 pad">
            @foreach ($question->option as $option)
            <div class="col-md-6 col-lg-6 inside">
                <button id="{{$question->id}}_{{$option->id}}" class="bb sweat-alert"
                    value='{{ $option->message->message }}'> {{$option->option}}</button>
            </div>
            @endforeach

        </div>
    </div>



</div>

@endsection
@section('other_scripts')

<script src="{{asset('assets/js/test.js')}}"></script>
<script src="{{asset('assets/js/sweet-alert.js')}}"></script>
@endsection
