@extends('includes.master')
@section('other_styles')
<style type="text/css">
    .text-change {
        line-height: 2;
        font-size: 1.5em;
        font-family: 'Mukta', sans-serif;
    }

    .form-rounded {
        border-radius: 1rem;
    }

    .form-check .form-check-label {
        font-size: 1rem;
    }

    .form-check {
        text-align: left;
    }


    .ml-md-5{
        margin-left: 2.9em !important;
    }

    .btn.btn-lg,
    .btn-group-lg>.btn {
        font-size: 1rem;
        font-weight: bold;
        text-transform: uppercase;
        height: 70px;
        line-height: 2;
    }

    @media only screen and (max-width: 600px) {
        img {
            margin-top: -20px;
        }

        .ml-md-5{
        margin-left: 0 !important;
    }

        .text-change {
            font-size: 1.5em;
            line-height: 1.5;
            margin-top: 10px;
            text-align: center;
        }

    }
</style>
@endsection

@section('content')

            <div class="row mx-auto" style="margin-top:90px;margin-bottom:90px;">
                <div class="col-md-3 ml-md-5">
                    <div class="text-change" style="margin-bottom: 60px;">To go further,
                        Kindly select your sex, and input your age. No Pressure!</div>
                    <form action="{{route('main_test_page')}}" method="POST" class="form-horizontal"
                        style="margin-top:10px;">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label for="gender">Sex</label>
                            <select name="gender" class="form-control form-rounded" required>
                                <option value="">Select a Sex</option>
                                @foreach ($genders as $gender)
                                <option value="{{$gender->id}}">{{$gender->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="gender">Age</label>
                            <input type="number" min="16" max="100" name="age" class="form-control" required />
                        </div>

                        <div class="form-check form-check-flat form-check-dark form-check-inline mb-3" >
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" required /> By Clicking on this box, you
                                agree that the
                                information you provide is valid. <i class="input-helper"></i></label>
                        </div>

                        <button type="submit" class="btn btn-rounded btn-dark btn-lg mt-2" style="margin-top:40px;">Continue</button>
                    </form>
                </div>

            </div>

@endsection
