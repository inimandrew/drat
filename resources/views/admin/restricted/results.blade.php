@extends('template.master')

@section('content')
<style>
    .btn-outline-primary.disabled, .btn-outline-primary:disabled {
    /* color: #b66dff; */
    background-color: #1d1b1b;
}
td{
    font-size: 1em;
}

.question{
    background-color:crimson;
    color:white;
}
.response{
    background-color: silver;
    color: white;
}
.score{
    background-color: black;
    color: white;
}
</style>
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table text-center table-hover">
                <thead>
                    <tr style="background-color: black;color:white;">
                        <th>#</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Sex</th>
                        <th>IP Address</th>
                        <th >Action</th>

                    </tr>
                </thead>
                <?php $i = 1;?>
                <?php $j = 1;?>
                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>{{$i++}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->age}}</td>
                        <td>{{$user->gender->name}}</td>
                        <td>{{$user->ip_address}}</td>
                        <td><button id="{{$user->id}}" class="btn btn-primary btn-circle btn-outline-primary response_button"> View Responses</button></td>
                    </tr>

                    @endforeach

                </tbody>

            </table>
            <div class="pagination">
                    {{ $users->links() }}

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="popupmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteLabel">Response</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr style="background-color:black;color:white;">
                            <th>Question</th>
                            <th>Response</th>
                        </tr>
                    </thead>
                    <tbody id="response_content">

                    </tbody>
                </table>

            </div>
          </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('other_scripts')
<script src="{{asset('assets/admin/js/responses.js')}}"></script>

@endsection
