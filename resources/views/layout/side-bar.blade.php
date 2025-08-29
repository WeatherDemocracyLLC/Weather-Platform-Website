<aside class="main-sidebar sidebar-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('dashboard')}}" class="brand-link">
        <img src="{{asset('assets/images/logo.png')}}" alt="Weather platform logo"
             class="brand-image img-circle elevation-3" style="opacity: .8;">
        {{-- <span class="brand-text font-weight-light">Weather Platform</span> --}}
        <br>
        <p class="brand-text font-weight-light">Weather Platform</p>
    </a>
    <style>
        .nav-sidebar .nav-link p {
   
    margin: -8px !important;

}
.side-active{
    background:#9e3058 !important;
}
.user-panel img {
    height: 30px!important;
}

    </style>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                <li class="nav-item menu-open @if(URL::current()==url('dashboard')) {{'side-active'}} @endif">
                    <a href="#" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/userlist')}}" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                         <p class="text">User Management</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/metrolist')}}" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                         <p class="text">Meterologist Management</p>
                    </a>
                </li>
               
                <li class="nav-item">
                    <a href="{{url('admin/terms-conditions')}}" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                         <p class="text">Term Conditions</p>
                    </a>
                </li>
                 {{-- <li class="nav-item">
                    <a href="{{url('community-qns')}}" class="nav-link">
                    <i class="nav-icon fas fa-users"></i>
                         <p class="text">Communites Qns</p>
                    </a>
                </li> --}}
                {{-- <li class="nav-item">
                    <a href="{{url('communities')}}" class="nav-link">
                    <i class="nav-icon far fas fa-users"></i>
                         <p class="text">All Community</p>
                    </a>
                </li> --}}
                 {{-- <li class="nav-item">
                    <a href="{{url('community-post')}}" class="nav-link">
                    <i class=" nav-icon fas fa-money-check-alt"></i>
                         <p class="text">Community Post's</p>
                    </a>
                </li>  --}}
                {{-- <li class="nav-item">
                    <a href="{{url('mentor/post')}}" class="nav-link">
                    <i class=" nav-icon fas fa-money-check-alt"></i>
                         <p class="text">Mentor Post's</p>
                    </a>
                </li>  --}}
				<li class="nav-item">
                    <a href="{{url('logoutinadmin')}}" class="nav-link">
                         <i class="fas fa-sign-out-alt nav-icon"></i>
                         <p class="text">Logout</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
<script>
    $(function(){
    $('a[href*="#"]').on('click', function(e) {
        alert("hi0");
        e.preventDefault()
    
        oldObjChild=$('.active > a'); //gets active nav-item child nav-link
        oldObj = $('.active'); //gets the active nav-item
        oldObj.removeClass('active'); //remove active from old nav-item
        oldObjChild.css('background-color','transparent'); //clear old active nav-item and nav-link style for bg color
        $(this).parent().addClass('active'); //set the active class on the nav-item that called the function
        $(this).css('background-color','red'); //set active clas background to red
      });
});
</script>
