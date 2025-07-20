<!-- Sidebar -->
@push('styles')
    <style>
        #accordionSidebar::-webkit-scrollbar {
            display: none;
        }
    </style>
@endpush

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar"
    style="overflow-y: auto; scrollbar-width: none; -ms-overflow-style: none;">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        {{-- <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div> --}}
        <img src="{{ getSiteLogoUrl() }}" alt="" width="60">
        <div class="sidebar-brand-text mx-3">Admin</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Modules
    </div>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.users.index') }}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Users</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.transactions.index') }}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Transactions</span></a>
    </li>
     <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.transaction.deposit') }}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Deposit Transactions</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.transaction.withdraw') }}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Withdraw Transactions</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.newsletter.subscribers') }}">
            <i class="fas fa-envelope"></i>
            <span>Newsletter Subscribers</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Pages
    </div>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.homePage') }}">
            <i class="fas fa-fw fa-edit"></i>
            <span>Home Page</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.faqs.index') }}">
            <i class="fas fa-fw fa-edit"></i>
            <span>FAQs</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.terms') }}">
            <i class="fas fa-fw fa-edit"></i>
            <span>Terms of Service</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.aboutUs') }}">
            <i class="fas fa-fw fa-edit"></i>
            <span>About Us</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.privacyPolicy') }}">
            <i class="fas fa-fw fa-edit"></i>
            <span>Privacy Policy</span></a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Settings
    </div>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.site-settings.index') }}">
            <i class="fas fa-fw fa-cog"></i>
            <span>Site Settings</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>


</ul>
<!-- End of Sidebar -->
