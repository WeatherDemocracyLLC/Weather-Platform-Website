@extends('admin.admin.index')
@section('content')
<!-- <div class="wrapper"> -->
<div class="content-wrapper">
   <section class="content-header">
      <div class="container-fluid">
         <div class="row mb-2">
            <div class="col-sm-6">
            </div>
            <div class="col-sm-6">
               <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="{{url('admin/dashboard')}}">Home</a></li>
                  <li class="breadcrumb-item active">Edit Page Content</li>
               </ol>
            </div>
         </div>
      </div>
      <!-- /.container-fluid -->
   </section>
   <section class="content">
      <div class="container-fluid">
         <div class="row">
            <div class="col-1"></div>
            <div class="col-10">
               <div class="card card-info">
                  <div class="card-header">
                     <h3 class="card-title">Edit Page Content</strong></h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->
                  @include('admin.admin.partials.messages')
                  <form class="form-horizontal" method="post" action="{{route('Admin.page.content.edit')}}" enctype="multipart/form-data">
                     @csrf
                     <div class="card-body">

                        <div class="form-group row">
                           <label for="Title" class="col-sm-2 col-form-label">Email</label>
                           <div class="col-sm-10">
                              <input type="text" class="form-control" id="email" name="email" value="{{$page_contents->email}}" placeholder="email"/>
                              <input type="hidden" name="id" value="{{$page_contents->id}}">
                           </div>
                        </div>

                        <div class="form-group row">
                           <label for="Title" class="col-sm-2 col-form-label">Address</label>
                           <div class="col-sm-10">
                              <input type="text" class="form-control" id="address" name="address" value="{{$page_contents->address}}" placeholder="address"/>
                           </div>
                        </div>

                        <div class="form-group row">
                           <label for="Title" class="col-sm-2 col-form-label">Phone</label>
                           <div class="col-sm-10">
                              <input type="text" class="form-control" id="phone" name="phone" value="{{$page_contents->phone}}" placeholder="phone"/>
                           </div>
                        </div>
                        
                     </div>
                     <!-- /.card-body -->
                     <div class="card-footer">
                        <button type="submit" class="btn btn-info">Update</button>
                        <a href="{{route('Admin.page.content.lists')}}" class="btn btn-default custom-btn">Cancel</a>
                     </div>
                     <!-- /.card-footer -->
                  </form>
               </div>
            </div>
            <div class="col-1"></div>
         </div>
      </div>
   </section>
</div>
<!-- </div> -->
@endsection
@section('after-scripts')
<script src="{{asset('public/plugins/summernote/summernote-bs4.min.js')}}"></script>
<script>
   $(function () {
     // Summernote
     $('.textarea').summernote()
   })
</script>
@endsection
@section('after-style')
<link rel="stylesheet" href="{{asset('public/plugins/summernote/summernote-bs4.css')}}">
@endsection