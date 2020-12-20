@extends('template.master')

@section('content')
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <form class="forms-sample" method="POST" autocomplete="off" action="{{route('sequence_submit')}}" >
                {{ csrf_field() }}
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="exampleInputName1">Question</label>
                        <select id="question_id" name="question_id" class="form-control" required>
                            <option value="">Select a Question</option>
                            @foreach ($questions as $question)
                            <option value="{{$question->id}}">{{$question->question}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="exampleInputName1">Options</label>
                        <select id="options" name="option_id" class="form-control" required>

                        </select>
                    </div>

                    <div class="form-group col-md-12">
                        <label for="exampleInputName1">Next Question</label>
                        <select name="next_question_id" class="form-control" required>
                            <option value="">Select a Question</option>
                            @foreach ($questions as $question)
                            <option value="{{$question->id}}">{{$question->question}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-gradient-primary mr-2">Submit</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('other_scripts')
<script src="{{asset('assets/admin/js/sequence.js')}}"></script>

@endsection
