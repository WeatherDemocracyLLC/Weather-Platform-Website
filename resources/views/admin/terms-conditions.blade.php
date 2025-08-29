@extends('app')
@section('content')

 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('dashboard')}}">Home</a></li>
              <li class="breadcrumb-item active"></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-outline card-info">
            <div class="card-header">
              <h3 class="card-title">
                 Terms and Conditions for users
              </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
               @if(Session::has('message'))
                    <div class="alert alert-danger" role="alert">{{Session::get('message')}}</div>

                  @elseif(Session::has('success'))
                   <div class="alert alert-success" role="alert">{{Session::get('success')}}</div>
                @endif
               <form method="post" action="{{url('admin/update-terms')}}">
                @csrf
                @foreach($data as $tc)    
                {{-- @dd($tc) --}}
                <textarea id="summernote" name="content">{{$tc->content}}</textarea>
                @endforeach
                <br>
                  <center><button class="btn btn-success text-bold">Update</button></center>
              </form>
            </div>
          </div>
        </div>
        <!-- /.col-->
      </div>
      <!-- ./row -->

    </section>
    <!-- /.content -->
  </div>
  @endsection
<!-- /.content-wrapper -->