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
                  <li class="breadcrumb-item active">Manage Our Network</li>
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
                     <h3 class="card-title">Our Network List</h3>
                      <a href="{{route('Admin.Add.OurNetwork.Form')}}" style="float: right;"><i class="fas fa-plus-square" style="font-size:25px;"></i></a>
                  </div>
                  @if(session('message'))
                  <div class="alert alert-success" style="padding: 5px 20px;margin-bottom: 5px;">{{ session('message') }}</div>
                  @endif
                  <!-- /.card-header -->
                  <div class="card-body">
                     <table id="our_network_list" class="table table-bordered table-striped" data-order='[[ 0, "desc" ]]'>
                        <thead>
                           <tr>
                              <th>Id</th>
                              <th>Image</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           @if(isset($network) && $network != null)
                           @foreach($network as $networks)
                           <tr>
                              <td>{{$loop->iteration}}</td>                       
                              <td><img src="{{ asset($networks['image']) }}" width="150px" height="100"></td>

                              <td style="text-align:center">
                                 @if($networks->status == 1)
                                 <p style="color:green">Active</p>
                                 @elseif($networks->status == 0)
                                 <p style="color:red">In-active</p>
                                 @endif
                              </td>
                              <td>
                                 <div class="btn-group">
                                    <button type="button" class="btn btn-info">Action</button>
                                    <button type="button" class="btn btn-info dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                                    <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu" role="menu" style="">
                                       <a href="javascript:void();" data-toggle="modal" data-target="#networks-info{{$networks->id}}" class="dropdown-item" href="">View Details</a>
                                       <a class="dropdown-item" href="{{route('Admin.Edit.OurNetwork',[$networks->id])}}">Edit</a>
                                       <a class="dropdown-item" href="{{route('Admin.Delete.OurNetwork',[$networks->id])}}">Delete</a>
                                       @if($networks->status==1)
                                       <a class="dropdown-item" href="{{route('Admin.Deactive.OurNetwork',$networks->id)}}">In-active</a>
                                       @else
                                       <a class="dropdown-item" href="{{route('Admin.Active.OurNetwork',$networks->id)}}">Active</a>
                                       @endif
                                       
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
   @include('admin.admin.our-network.view_our_network')
</div>
@endsection
@section('after-scripts')
<script src="{{asset('public/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script>
   $(function() {
       $("#our_network_list").DataTable({
           "responsive": true,
           "autoWidth": false,
       });
   });
</script>
@endsection