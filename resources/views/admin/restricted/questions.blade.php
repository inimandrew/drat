@extends('template.master')

@section('content')

<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table">
                <thead>
                    <tr style="background-color: black;color:white;">
                        <th>#</th>
                        <th>Question Type</th>
                        <th>Question</th>
                        <th>Action</th>
                        <th>Options</th>

                    </tr>
                </thead>
                <?php $i = 0;?>
                <?php $j = 1;?>
                <tbody>
                    @foreach ($questions as $question)

                    <tr>
                        <td>{{$i+=1}}</td>
                        <td>{{$question->question_type->name}}</td>
                        <td>{{$question->question}}</td>
                        <td><a href="{{ route('delete_question',[$question->id] )}}" data-toggle="tooltip" data-placement="top" title="Delete Question" class="btn btn-gradient-dark btn-outline-danger btn-circle btn-sm text-left"><i class="mdi mdi-trash-can"></i></a></td>
                        <td>
                            @foreach ($question->option as $option)
                            <span class="badge badge-info" >{{$option->option}}</span>    @if ($option->message()->count())
                            <a href="{{ route('popup_message_page',[$option->id] )}}" class="btn btn-gradient-primary btn-sm text-left">Edit Popup Message</a>
                            @else
                            <a href="{{ route('popup_message_page',[$option->id] )}}" class="btn btn-gradient-success btn-sm text-left">Add Popup Message</a>
                            @endif
                            <br>
                            @if ($j == $question->option()->count())
                            <?php $j = 1;?>
                            @else
                            <hr>
                            <?php $j = $j + 1;?>
                            @endif
                            @endforeach
                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>
            <div class="pagination">
                    {{ $questions->links() }}

            </div>
        </div>
    </div>
</div>
@endsection

@section('other_scripts')
<script src="{{asset('assets/admin/js/questions.js')}}"></script>

@endsection
