@extends('admin.admin.index')
@section('after-style')
    <link rel="stylesheet" href="{{ asset('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <style>
        .approve {
            border-radius: 8px;
            border-color: green !important;
            background-color: #fff !important;
            display: inline-block;
            padding: 8px 16px;
            vertical-align: middle;
            overflow: hidden;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            white-space: nowrap;
            margin-bottom: 10px;
            width: 103px;
            height: 49px;
            border-left-width: 1px !important;
            border-bottom-width: 1px !important;
            border: 1px solid green !important;
        }
      img#meteorologist_docs {
         height: 350px;
         width: 750px;
      }
    </style>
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
                            <li class="breadcrumb-item"><a href="{{ route('Admin.Dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Manage Meteorologists</li>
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
                                <h3 class="card-title">Meteorologists List</h3>
                            </div>
                            @if (session('message'))
                                <div class="alert alert-success" style="padding: 5px 20px;margin-bottom: 5px;">
                                    {{ session('message') }}</div>
                            @endif
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="meteorologists_list" class="table table-bordered table-striped"
                                    data-order='[[ 0, "desc" ]]'>
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>City</th>
                                            <th>My Vote</th>
                                            <th>Certificate</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (isset($meteorologists) && $meteorologists != null)
                                            @foreach ($meteorologists as $meteorologist)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $meteorologist->name }}</td>
                                                    <td>{{ $meteorologist->email }}</td>
                                                    <td>{{ $meteorologist->phone }}</td>
                                                    <td>{{ $meteorologist->city }}</td>
                                                    <td><a
                                                            href="{{ url('admin/meteorologist_vote_list/' . $meteorologist->id) }}"><i
                                                                class="fas fa-eye"></i>&nbsp;&nbsp;</a></td>
                                                    <td style="text-align:center">
                                                        @if ($meteorologist->is_approve == 1)
                                                            <p class="approve" style="color:green">Approve</p>
                                                        @elseif($meteorologist->is_approve == 2)
                                                            <p class="approve" style="color:red">Disapprove</p>
                                                        @endif
                                                    </td>
                                                    <td style="text-align:center">
                                                        @if ($meteorologist->status == 1)
                                                            <p style="color:green">Active</p>
                                                        @elseif($meteorologist->status == 2)
                                                            <p style="color:red">In-active</p>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-info">Action</button>
                                                            <button type="button"
                                                                class="btn btn-info dropdown-toggle dropdown-icon"
                                                                data-toggle="dropdown" aria-expanded="false">
                                                                <span class="sr-only">Toggle Dropdown</span>
                                                            </button>
                                                            <div class="dropdown-menu" role="menu" style="">
                                                                <a href="javascript:void();" data-toggle="modal"
                                                                    data-target="#meteorologist-info{{ $meteorologist->id }}"
                                                                    class="dropdown-item" href="">View Details</a>
                                                                <a class="dropdown-item"
                                                                    href="{{ Route('Admin.Delete.Meteorologists', [$meteorologist->id]) }}">Delete</a>
                                                                @if ($meteorologist->is_approve == 1)
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('Admin.Inapprove.Meteorologists', $meteorologist->id) }}">Disapprove</a>
                                                                @else
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('Admin.Approve.Meteorologists', $meteorologist->id) }}">Approve</a>
                                                                @endif

                                                                @if ($meteorologist->status == 1)
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('Admin.Deactive.Meteorologists', $meteorologist->id) }}">In-active</a>
                                                                @else
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('Admin.Active.Meteorologists', $meteorologist->id) }}">Active</a>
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
        @include('admin.admin.meteorologists.view_meteorologist')
    </div>
@endsection
@section('after-scripts')
    <script src="{{ asset('public/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        $(function() {
            $("#meteorologists_list").DataTable({
                "responsive": true,
                "autoWidth": false,
            });
        });
    </script>
@endsection
