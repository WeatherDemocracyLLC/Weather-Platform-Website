@extends('admin.admin.index')
@section('after-style')
<link rel="stylesheet" href="{{asset('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
@endsection
@section('content')
<div class="content-wrapper">
   <section class="content-header">
      <div class="container-fluid">
         <div class="row mb-2">
            <div class="col-sm-6">
            </div>
            <div class="col-sm-6">
               <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="{{route('Admin.Dashboard')}}">Home</a></li>
                  <li class="breadcrumb-item active">Vote Details</li>
               </ol>
            </div>
         </div>
      </div>
      <!-- /.container-fluid -->
   </section>
   <!-- Main content -->
   <section class="content">
      <div class="container-fluid">
         <div class="row">
            <div class="col-12">
               <div class="card">
                  <div class="card-header">
                     <h3 class="card-title">Vote Details List</h3>
                  </div>
                  @if(session('message'))
                  <div class="alert alert-success" style="padding: 5px 20px;margin-bottom: 5px;">{{ session('message') }}</div>
                  @endif
                  <!-- /.card-header -->
                  <div class="card-body">
                     <table id="user_vote_list" class="table table-bordered table-striped" data-order='[[ 0, "desc" ]]'>
                        <thead>
                           <tr>
                              <th>Id</th>
                              <th>Name</th>
                              <th>Voting Date</th>
                              <th>Temp</th>
                              <th>Vote Temp Value</th>
                              <th>Precipitations</th>
                              <th>Day Max Weather</th>
                              <th>Day Min Weather</th>
                              <th>Vote Accurate</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           @if(isset($myvote) && $myvote != null)
                           @foreach($myvote as $myvotes)
                           <tr>
                              <td>{{$loop->iteration}}</td>
                              <td>@if($myvotes->user) {{$myvotes->user->name}} @endif</td>
                              <td>{{date('d-m-Y', strtotime($myvotes->weatherdate))}}</td>
                              <td style="text-align:center">
                                 @if($myvotes->is_temp == 1)
                                 <p style="color:green">High Temp</p>
                                 @elseif($myvotes->is_temp == 0)
                                 <p style="color:red">Low Temp</p>
                                 @endif
                              </td>
                              <td>{{$myvotes->temp_value}}</td>
                              <td>@if($myvotes->precipitation) {{$myvotes->precipitation->precipitation_name}} @endif</td>
                              <td>{{$myvotes->max_weather}}</td>
                              <td>{{$myvotes->min_weather}}</td>
                              <td style="text-align:center">
                                 @if($myvotes->vote_accurate == 1)
                                 <p style="color:green">Yes</p>
                                 @elseif($myvotes->vote_accurate == 2)
                                 <p style="color:red">No</p>
                                 @endif
                              </td>
                              <td>
                                 <div class="btn-group">
                                    <button type="button" class="btn btn-info">Action</button>
                                    <button type="button" class="btn btn-info dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                                    <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu" role="menu" style="">
                                       <a href="javascript:void();" data-toggle="modal" data-target="#myvotes-info{{$myvotes->id}}" class="dropdown-item" href="">View Details</a>                                    
                                       <a class="dropdown-item" href="{{route('Admin.Delete.UserVote',[$myvotes->id])}}">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           @endforeach
                           @endif
                        </tbody>
                     </table>
                  </div>
                  <!-- /.card-body -->
               </div>
               <!-- /.card -->
            </div>
            <!-- /.col -->
         </div>
         <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
   </section>
   <!-- /.content -->
   @include('admin.admin.vote.view_user_vote')
</div>
@endsection
@section('after-scripts')
<script src="{{asset('public/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script>
   $(function() {
       $("#user_vote_list").DataTable({
           "responsive": true,
           "autoWidth": false,
       });
   });
</script>
@endsection