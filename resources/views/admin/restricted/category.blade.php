@extends('template.master')

@section('content')
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <form class="forms-sample" method="POST" autocomplete="off" action="{{route('category_action')}}" >
                {{ csrf_field() }}
                    <div class="form-group">
                        <label for="exampleInputName1">Category Name</label>
                        <input type="text" name="name" class="form-control" value="{{old('name')}}" required>
                    </div>

                <button type="submit" class="btn btn-gradient-primary mr-3">Submit</button>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12 grid-margin stretch-card">

    <div class="card">

        <div class="card-body table-responsive">
            <h4 class="card-title">Categories</h4>
            <table class="table table-hover table-condensed table-bordered text-center">
                <thead>
                    <tr style="background-color: black;color:white;">
                        <th>#</th>
                        <th style="width:500px;">Name</th>
                        <th>Total Questions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <?php $i = 0;?>
                <tbody>
                    @foreach ($categories as $category)
                    <tr>
                        <td>{{$i+=1}}</td>
                        <td>{{$category->name}}</td>
                        <td>{{$category->questions->count()}}</td>
                        <td>
                            @if ($category->default == '0')
                            <span class="badge badge-info text-center badge">Not-Default</span>
                            @else
                            <span class="badge badge-success text-center badge">Default</span>
                            @endif

                            @if ($category->active == '0')
                            <span class="badge badge-danger text-center badge">Disabled</span>
                            @else
                            <span class="badge badge-success text-center badge">Active</span>
                            @endif
                        </td>
                        <td>
                            @if ($category->default == '0')
                            <a href="{{route('make_default_action',[$category->id])}}" class="btn btn-gradient-success btn-rounded btn-sm text-center">Make Default</a>
                            @endif

                            @if ($category->active == '0')
                            <a href="{{route('activate',[$category->id,'1'])}}" class="btn btn-secondary btn-rounded btn-sm text-center">Activate</a>
                            @else
                            <a href="{{route('activate',[$category->id,'0'])}}" class="btn btn-warning btn-rounded btn-sm text-center">Disable</a>
                            @endif
                            @if($category->questions->count() > 0)
                            <a href="{{route('view_questions_page',[$category->id])}}" class="btn btn-gradient-primary btn-rounded btn-sm text-center">View Questions</a>
                            @endif

                            @if($category->questions->count() > 1)
                            <a href="{{route('sequence_page',[$category->id])}}" class="btn btn-gradient-dark btn-rounded btn-sm text-center">Queue Questions</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('other_scripts')
<script src="{{asset('assets/admin/js/questions.js')}}"></script>

@endsection
