@php
$menus = [
    (object) [
    "title" => "Dashboard",
    "path" => "dashboard",
    "icon" => "fas fa-fw fa-tachometer-alt",
    ],
    (object) [
    "title" => "Data Pemilik UMKM",
    "path" => "umkm",
    "icon" => "fas fa-fw fa-user",
    ],
    (object) [
    "title" => "Status Usaha",
    "path" => "statususaha",
    "icon" => "fas fa-fw fa-chart-line",
    ],
    (object) [
    "title" => "Jenis Usaha",
    "path" => "jenisusaha",
    "icon" => "fas fa-fw fa-briefcase",
    ],
];
// 2 => [
//        (object) [
//       'title' => 'Dashboard',
//       'path' => 'dashboard',
//       'icon' => 'fas fa-fw fa-tachometer-alt',
//   ],
// ];
@endphp

<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center">
        <!-- <div class="sidebar-brand-icon rotate-n-15"> -->
            <!-- <i class="fas fa-laugh-wink"></i> -->
        <!-- </div> -->
        <div class="sidebar-brand-text mt-3 mb-3">DATA UMKM</BR>BUNGIN JAYA</div> <br>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <!-- <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    <li class="nav-item {{ request()->is('mahasiswa') ? 'active' : '' }}">
        <a class="nav-link" href="/mahasiswa">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Mahasiswa</span></a>
    </li> -->
    @foreach ($menus as $menu)
    <li class="nav-item {{ request()->is($menu->path . '*') ? 'active' : '' }}">
        <a class="nav-link" href="/{{ $menu->path }}">
            <i class="{{ $menu->icon }}"></i>
            <span>{{ $menu->title }}</span></a>
    </li>
    @endforeach
    <!-- Divider -->
    <!-- <hr class="sidebar-divider"> -->

    <!-- Heading -->
    <!-- <div class="sidebar-heading">
                Manajemen Data
            </div> -->
    <!-- Nav Item - Tables -->



    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>