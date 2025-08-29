@extends('admin.admin.index')

@section('after-style')
<style>

    a{

        color:inherit;
    }
</style>

@endsection

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Admin Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Admin Dashboard</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">

                <div class="col-12 col-sm-6 col-md-3">
                    <a href="{{route('Admin.Users.List')}}">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Users</span>
                                <span class="info-box-number">{{$countUsers ?? 0}}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                    </a>
                    <!-- /.info-box -->
                </div>

            <div class="col-12 col-sm-6 col-md-3">
                    <a href="{{route('Admin.Meteorologists.Lists')}}">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1" style="background-color: #d81b60!important;"><i class="fas fa-ruler"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Metrologists</span>
                                <span class="info-box-number">{{$countMetrologists ?? 0}}</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                    </a>
                    <!-- /.info-box -->
                </div>    

 

            </div>
            <!-- /.row -->
        </div><!--/. container-fluid -->
    </section>

    <!-- /.content -->
</div>
@endsection
