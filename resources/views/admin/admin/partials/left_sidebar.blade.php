<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{route('Admin.Dashboard')}}" class="brand-link">
        <img src="{{asset('public/images/app_logo.png')}}" alt="Shaverse" class="brand-image img-circle elevation-3"
             style="opacity: .8;">
        <span class="brand-text font-weight-light"></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{auth()->user()->profile_image ?? asset('public/images/user-logo.png')}}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="{{route('Admin.Dashboard')}}" class="d-block">{{auth()->user()->name ?? ""}}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item {{ (request()->is('admin/profile')) || (request()->is('admin/change-password')) || (request()->is('admin/get-profile')) ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-info"></i>
                        <p>Manage Profile
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('Admin.Profile')}}" class="nav-link {{ (request()->is('admin/profile')) ? 'active-child' : '' }}">
                                <i class="fas fa-address-card nav-icon"></i>
                                <p>Profile</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('Admin.Change.Password.Form')}}" class="nav-link {{ (request()->is('admin/change-password')) ? 'active-child' : '' }}">
                                <i class="fas fa-key nav-icon"></i>
                                <p>Change Password</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{route('Admin.Users.List')}}" class="nav-link {{ (request()->is('admin/users-list')) || (request()->is('admin/add-user')) || (request()->is('admin/edit-user/*'))? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>
                            User Management
                        </p>
                    </a>
                </li> 


                <li class="nav-item">
                    <a href="{{route('Admin.Meteorologists.Lists')}}" class="nav-link {{ (request()->is('admin/meteorologists_list')) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-ruler"></i>
                        <p>
                            Meteorologists
                        </p>
                    </a>
                </li> 


                <li class="nav-item">
                    <a href="{{route('Admin.MonthMayor.Lists')}}" class="nav-link {{ (request()->is('admin/month_mayor_list')) ? 'active' : '' }}">
                        <i class="nav-icon fa fa-calendar"></i>
                        <p>
                            Weather Mayor
                        </p>
                    </a>
                </li> 

                <li class="nav-item">
                    <a href="{{route('Admin.Post.Lists')}}" class="nav-link {{ (request()->is('admin/post_list')) ? 'active' : '' }}">
                        <i class="nav-icon fa fa-paperclip"></i>
                        <p>
                            Post Management
                        </p>
                    </a>
                </li> 

                <li class="nav-item {{ (request()->is('admin/term_and_condition_list')) || (request()->is('admin/privacy_and_policy_list')) || (request()->is('admin/gallery_list')) || (request()->is('admin/contact_us')) ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-info"></i>
                        <p>Manage CMS
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('Admin.TermCondition.Lists')}}" class="nav-link {{ (request()->is('admin/term_and_condition_list')) || (request()->is('admin/add_term_and_condition')) || (request()->is('admin/edit_term_and_condition/*'))  ? 'active-child' : '' }}">
                                <i class="fa fa-gavel nav-icon"></i>
                                <p>Terms And Condition</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('Admin.PrivacyPolicy.Lists')}}" class="nav-link {{ (request()->is('admin/privacy_and_policy_list')) || (request()->is('admin/add_privacy_and_policy')) || (request()->is('admin/edit_privacy_and_policy/*')) ? 'active-child' : '' }}">
                                <i class="fa fa-shield nav-icon"></i>
                                <p>Privacy Policy</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('Admin.Gallery.Lists')}}" class="nav-link {{ (request()->is('admin/gallery_list')) || (request()->is('admin/add_gallery')) || (request()->is('admin/edit_gallery/*')) ? 'active-child' : '' }}">
                                <i class="fa fa-picture-o nav-icon"></i>
                                <p>Gallery</p>
                            </a>
                        </li>

                       <li class="nav-item">
                            <a href="{{route('Admin.ContactUs.Lists')}}" class="nav-link {{ (request()->is('admin/contact_us')) ? 'active-child' : '' }}">
                                 <i class="nav-icon fa fa-phone"></i>
                                <p>Contact Us</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{route('Admin.page.content.lists')}}" class="nav-link {{ (request()->is('admin/page_content_list')) ? 'active-child' : '' }}">
                                 <i class="nav-icon fa fa-phone"></i>
                                <p>Page Content</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>

                                   <li class="nav-item {{ (request()->is('admin/about_list')) || (request()->is('admin/information_list')) || (request()->is('admin/our_network_list')) ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa fa-address-card"></i>
                        <p>Manage About Us
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('Admin.About.Lists')}}" class="nav-link {{ (request()->is('admin/about_list')) || (request()->is('admin/add_about')) || (request()->is('admin/edit_about/*'))  ? 'active-child' : '' }}">
                                <i class="fa fa-user nav-icon"></i>
                                <p>About</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('Admin.Information.Lists')}}" class="nav-link {{ (request()->is('admin/information_list')) || (request()->is('admin/add_information')) || (request()->is('admin/edit_information/*'))  ? 'active-child' : '' }}">
                                <i class="fas fa-info nav-icon"></i>
                                <p>Information</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('Admin.OurNetwork.Lists')}}" class="nav-link {{ (request()->is('admin/our_network_list')) || (request()->is('admin/add_our_network')) || (request()->is('admin/edit_our_network/*'))  ? 'active-child' : '' }}">
                                <i class="fas fa-network-wired nav-icon"></i>
                                <p>Our Network</p>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a href="{{route('Admin.Logout')}}" class="nav-link">
                        <i class="fas fa-sign-out-alt nav-icon"></i>
                        <p>Logout</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>