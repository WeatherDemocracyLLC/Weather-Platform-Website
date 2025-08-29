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
                  <li class="breadcrumb-item active">Manage Page Content</li>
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
                     <h3 class="card-title">Page Content</h3>
                      <a href="{{route('Admin.page.content')}}" style="float: right;"><i class="fas fa-plus-square" style="font-size:25px;"></i></a>
                  </div>
                  @if(session('success'))
                  <div class="alert alert-success" style="padding: 5px 20px;margin-bottom: 5px;">{{ session('success') }}</div>
                  @endif
                  <!-- /.card-header -->
                  <div class="card-body">
                     <table id="privacy_and_policy_list" class="table table-bordered table-striped" data-order='[[ 0, "desc" ]]'>
                        <thead>
                           <tr>
                              <th>Id</th>
                              <th>Email</th>
                              <th>Address</th>
                              <th>Phone</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           @if ($page_contents)
                              <tr>
                                 <td>1</td>
                                 <td>{{$page_contents->email}}</td>
                                 <td>{{$page_contents->address}}</td>
                                 <td>{{$page_contents->phone}}</td>  

                                 <td>
                                    <div class="btn-group">
                                       <a class="dropdown-item" href="{{route('Admin.page.content.edit.form',[$page_contents->id])}}"><i class="fas fa-edit"></i></a>
                                    </div>
                                 </td>
                              </tr>
                           @else
                               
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
   {{-- @include('admin.admin.privacy-policy.view_privacy_and_policy') --}}
</div>
@endsection
@section('after-scripts')
<script src="{{asset('public/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script>
   $(function() {
       $("#privacy_and_policy_list").DataTable({
           "responsive": true,
           "autoWidth": false,
       });
   });
</script>
@endsection