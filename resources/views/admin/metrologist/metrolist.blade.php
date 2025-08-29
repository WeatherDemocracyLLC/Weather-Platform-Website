@extends('app')
@section('content')

    <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6"></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active">Users</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Meterologist List</h3>
              </div>
               @if(Session::has('success'))
                   <div class="alert alert-success" role="alert">{{Session::get('success')}}</div>
                   @elseif(Session::has('message'))
                   <div class="alert alert-danger" role="alert">{{Session::get('message')}}</div>
                @endif
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                  @foreach($metro as $metos)
                  <tr>
                    <td>{{$metos->name}}</td>
                    <td>{{$metos->email}}</td>
                    <td>{{$metos->phone}}</td> 
                    <td>{{$metos->city}}</td>

                    <td>@if($metos->status==1)Active @else In-active @endif</td>
                    <td>
                        <div class="btn-group">
                    <button type="button" class="btn btn-info">Action</button>
                    <button type="button" class="btn btn-info dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu" role="menu" style="">
                      {{-- <a class="dropdown-item" href="{{route('metos-profile',$metos->id)}}">View Profile</a>
                      <a class="dropdown-item" href="{{route('metos-details',$metos->id)}}">Edit Profile</a>
                      <a class="dropdown-item" href="{{route('metos-delete',$metos->id)}}">Delete</a> --}}
                      @if($metos->status==1)
                       {{-- <a class="dropdown-item" href="{{route('metos-deactive',$metos->id)}}">In-active</a> --}}
                      @else
                         {{-- <a class="dropdown-item" href="{{route('metos-active',$metos->id)}}">Active</a> --}}
                      @endif
                    </div>
                  </div>
                    </td>
                    

                  </tr>
                  @endforeach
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
  </div>
  <!-- /.content-wrapper -->
@endsection
<!-- /.content-wrapper -->
