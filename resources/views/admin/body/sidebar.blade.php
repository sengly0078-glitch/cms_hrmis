<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper text-center d-none d-lg-flex align-items-center justify-content-center fixed-top"
        style="height: 100px !important;">
        <a class="sidebar-brand brand-logo" href="{{ route('home') }}"
            style="width: auto !important; height: auto !important; padding: 0 !important;">
            <img src="{{ asset('frontend/assets/imagecms/MEoys.png') }}" alt="logo"
                style="height: 80px !important; max-height: none !important; width: auto !important;" />
        </a>
        <a class="sidebar-brand brand-logo-mini" href="{{ route('home') }}"
            style="width: auto !important; height: auto !important; padding: 0 !important;">
            <img src="{{ asset('frontend/assets/imagecms/MEoys.png') }}" alt="logo"
                style="height: 75px !important; max-height: none !important; width: auto !important;" />
        </a>
    </div>
    <ul class="nav" style="margin-top: 40px !important;">
        <li class="nav-item profile">
            <div class="profile-desc">
                <div class="profile-pic">
                    <div class="count-indicator">
                        <img class="img-xs rounded-circle " src=" {{ asset($data->image ?? auth()->user()->image) }}"
                            alt="" style="width: 45px; height: 45px; object-fit: cover;">
                        <span class="count bg-success"></span>
                    </div>
                    <div class="profile-name">
                        <h5 class="mb-0 font-weight-normal">{{ auth()->user()->name }}</h5>
                        <span>
                            @if(auth()->user()->hasRole('super-admin'))
                                Super Administrator
                            @elseif(auth()->user()->hasRole('admin'))
                                Administrator Staff
                            @else
                                User Staff
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>

        <!-- Dashboard: មើលបានគ្រប់គ្នាដែលមានសិទ្ធិ view-user -->
        @can('view-user')
            <li class="nav-item menu-items">
                <a class="nav-link" href="{{ route('home') }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-speedometer"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
        @endcan

        <!-- User Management: សម្រាប់ Admin និង Edit Role-->
        @can('edit-user')
            <li class="nav-item menu-items">
                <a class="nav-link" data-bs-toggle="collapse" href="#user-management" aria-expanded="false"
                    aria-controls="user-management">
                    <span class="menu-icon">
                        <i class="mdi mdi-account-multiple"></i>
                    </span>
                    <span class="menu-title">User Management</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="user-management">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.index') }}">Users</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('role.index') }}">Roles</a>
                        </li>
                    </ul>
                </div>
            </li>
        @endcan

        <!-- Manage Content: សម្រាប់ Super-Admin និង Admin -->
        @can('edit-user')
            <li class="nav-item menu-items">
                <a class="nav-link" data-bs-toggle="collapse" href="#content-management" aria-expanded="false"
                    aria-controls="content-management">
                    <span class="menu-icon">
                        <i class="mdi mdi-folder-outline"></i>
                    </span>
                    <span class="menu-title">Manage Content</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="content-management">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> <a class="nav-link" href="{{ route('main.index') }}">Main Pages</a></li>
                        <li class="nav-item"> <a class="nav-link" href="{{ route('sub.index') }}">Sub Pages</a></li>
                        <li class="nav-item"> <a class="nav-link" href="{{ route('post.index') }}">Post</a></li>
                        <li class="nav-item"> <a class="nav-link" href="{{ route('slider.index') }}">Slider</a></li>
                        <li class="nav-item"> <a class="nav-link" href="{{ route('gallery.index') }}">Gallery</a></li>
                        <li class="nav-item"> <a class="nav-link" href="{{ route('document.index') }}">Document</a></li>
                        <li class="nav-item"> <a class="nav-link"
                                href="{{ route('organization-chart.index') }}">Organization</a></li>
                    </ul>
                </div>
            </li>
        @endcan

        <!-- Contact: សម្រាប់គ្រប់ User ទាំងអស់ (ទាមទារ view-user) -->
        @can('view-user')
            <li class="nav-item menu-items">
                <a class="nav-link" href="{{ route('contact.index') }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-contacts"></i>
                    </span>
                    <span class="menu-title">Contact</span>
                </a>
            </li>
        @endcan

        <!-- Settings: សម្រាប់គ្រប់ User ទាំងអស់ (ទាមទារ view-user) -->
        @can('view-user')
            <li class="nav-item menu-items">
                <a class="nav-link" href="{{ route('setting.index') }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-settings"></i>
                    </span>
                    <span class="menu-title">Settings</span>
                </a>
            </li>
        @endcan
    </ul>
</nav>