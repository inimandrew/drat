@extends('template.master')

@section('content')
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <form class="forms-sample" method="POST" autocomplete="off" action="{{route('new_question_action')}}" >
                {{ csrf_field() }}
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="exampleInputName1">Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select a Category</option>
                            @foreach ($categories as $category)
                            <option @if($category->id == '1') selected @endif value="{{$category->id}}">{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="exampleInputName1">Question Type</label>
                        <select id="question_type" name="question_type_id" class="form-control" required>
                            <option value="">Select a Question Type</option>
                            @foreach ($question_types as $type)
                            <option value="{{$type->id}}">{{$type->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="exampleInputName1">Question</label>
                        <input type="text" name="question" class="form-control" value="{{old('question')}}" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-gradient-primary mr-2">Submit</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('other_scripts')
<script src="{{asset('assets/admin/js/questions.js')}}"></script>

@endsection
