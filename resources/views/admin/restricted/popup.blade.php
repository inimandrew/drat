@extends('template.master')

@section('content')
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <form class="forms-sample" method="POST" autocomplete="off" action="{{route('popup_message_action')}}" >
                {{ csrf_field() }}
                    <div class="form-group ">
                        <label for="exampleInputName1">Pop up Message for <span class="badge badge-info">{{$option->option}} </span> - <span class="badge badge-success">{{$option->question->question}} </span></label>
                        <textarea class="form-control" id="editor" name="message" required>
                            @if ($option->message()->count())
                            {{$option->message->message}}
                            @endif
                        </textarea>
                    </div>
                    <input type="hidden" name="option_id" value="{{$option->id}}">



                <button type="submit" class="btn btn-gradient-success mr-2">Submit</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('other_scripts')
<script src="{{asset('assets/ckeditor/ckeditor.js')}}"></script>

<script>
    CKEDITOR.replace( 'editor' );
</script>

@endsection
