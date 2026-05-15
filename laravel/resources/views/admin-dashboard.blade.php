@extends('layouts.app')

@section('title', 'Admin Dashboard - WorldMakers.in')

@push('styles')
<style>
    .main-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        background: #222d32;
        min-height: 100vh;
    }

    .sidebar {
        padding-top: 20px;
    }

    .sidebar-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sidebar-menu > li {
        position: relative;
        margin: 0;
        padding: 0;
    }

    .sidebar-menu > li > a {
        padding: 12px 15px;
        display: block;
        color: #b8c7ce;
        text-decoration: none;
        border-left: 3px solid transparent;
    }

    .sidebar-menu > li > a:hover,
    .sidebar-menu > li.active > a {
        color: #fff;
        background: #1e282c;
        border-left-color: #3c8dbc;
    }

    .sidebar-menu > li > a > i {
        width: 20px;
        margin-right: 10px;
    }

    .sidebar-menu > li.header {
        padding: 10px 15px;
        background: #1a2226;
        color: #4b646f;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .admin-dashboard-page {
        background: #f8f9fa;
        min-height: 100vh;
        padding-bottom: 40px;
    }

    .dashboard-hero {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: #fff;
        border-radius: 10px;
        padding: 34px 28px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(54, 139, 162, 0.18);
    }

    .dashboard-hero h1 {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 700;
    }

    .dashboard-hero p {
        margin: 0;
        color: rgba(255, 255, 255, 0.9);
    }

    .stat-card {
        background: #fff;
        border-radius: 10px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 130px;
        border-left: 4px solid #368ba2;
    }

    .stat-card h3 {
        color: #2c3e50;
        font-size: 32px;
        margin: 0 0 5px;
        font-weight: 700;
    }

    .stat-card p {
        color: #7f8c8d;
        margin: 0;
        font-size: 14px;
    }

    .stat-card .icon {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        background: rgba(54, 139, 162, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #368ba2;
        font-size: 28px;
    }

    .box {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        border: none;
    }

    .box-header {
        background: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 1px solid #e9ecef;
        border-radius: 8px 8px 0 0;
    }

    .box-body {
        padding: 20px;
    }

    .section-title {
        color: #2c3e50;
        font-size: 22px;
        font-weight: 700;
    }

    .admin-action-card {
        display: block;
        background: #fff;
        border: 2px solid #eef2f5;
        border-radius: 10px;
        padding: 26px 18px;
        text-align: center;
        color: #2c3e50;
        text-decoration: none;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        min-height: 150px;
    }

    .admin-action-card:hover {
        border-color: #00b19e;
        box-shadow: 0 6px 18px rgba(0,177,158,0.16);
        transform: translateY(-4px);
        color: #2c3e50;
        text-decoration: none;
    }

    .admin-action-card i {
        color: #368ba2;
        font-size: 34px;
        margin-bottom: 14px;
    }

    .admin-action-card h4 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .admin-action-card p {
        color: #7f8c8d;
        font-size: 13px;
        margin: 0;
    }

    .mobile-sidebar-toggle {
        display: none;
        position: fixed;
        top: 70px;
        left: 10px;
        z-index: 1000;
        background: #3c8dbc;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 5px;
    }

    @media (max-width: 767px) {
        .mobile-sidebar-toggle {
            display: block;
        }

        .main-sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100vh;
            z-index: 999;
            transition: left 0.3s ease;
        }

        .main-sidebar.show {
            left: 0;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 998;
            display: none;
        }

        .sidebar-overlay.show {
            display: block;
        }
    }
</style>
@endpush

@section('content')
    <button class="mobile-sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <div class="container-fluid admin-dashboard-page">
        <div class="row">
            <div class="col-md-3 col-lg-2 d-none d-md-block">
                @include('maker.layouts.partials.sidebar')
            </div>

            <div class="main-sidebar d-md-none" id="mobileSidebar">
                @include('maker.layouts.partials.sidebar')
            </div>

            <div class="col-md-9 col-lg-10 py-4">
                @include('maker.message')

                <div class="dashboard-hero">
                    <h1>Admin Dashboard</h1>
                    <p>Manage students, companies, suppliers, jobs, subscriptions and website content.</p>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="stat-card">
                            <div>
                                <h3>{{ \App\Models\Student::count() }}</h3>
                                <p>Total Students</p>
                            </div>
                            <div class="icon"><i class="fas fa-users"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="stat-card">
                            <div>
                                <h3>{{ \App\Models\User::where('type', 'company')->count() }}</h3>
                                <p>Total Companies</p>
                            </div>
                            <div class="icon"><i class="fas fa-building"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="stat-card">
                            <div>
                                <h3>{{ \App\Models\User::where('type', 'supplier')->count() }}</h3>
                                <p>Total Suppliers</p>
                            </div>
                            <div class="icon"><i class="fas fa-truck"></i></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="stat-card">
                            <div>
                                <h3>{{ \App\Models\Job::count() }}</h3>
                                <p>Total Jobs</p>
                            </div>
                            <div class="icon"><i class="fas fa-briefcase"></i></div>
                        </div>
                    </div>
                </div>

                <div class="box">
                    <div class="box-header text-center">
                        <h2 class="section-title mb-0">ADMIN QUICK ACTIONS</h2>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ url('/admin/students') }}" class="admin-action-card">
                                    <i class="fas fa-user-graduate"></i>
                                    <h4>Students</h4>
                                    <p>Manage student accounts</p>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ url('/admin/companies') }}" class="admin-action-card">
                                    <i class="fas fa-building"></i>
                                    <h4>Companies</h4>
                                    <p>Manage company listings</p>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ url('/admin/suppliers') }}" class="admin-action-card">
                                    <i class="fas fa-truck"></i>
                                    <h4>Suppliers</h4>
                                    <p>Manage supplier listings</p>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ url('/admin/jobs') }}" class="admin-action-card">
                                    <i class="fas fa-briefcase"></i>
                                    <h4>Jobs</h4>
                                    <p>Manage job posts</p>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ url('/admin/blogs') }}" class="admin-action-card">
                                    <i class="fas fa-blog"></i>
                                    <h4>Blogs</h4>
                                    <p>Manage blog content</p>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ url('/companies') }}" class="admin-action-card">
                                    <i class="fas fa-layer-group"></i>
                                    <h4>Company Categories</h4>
                                    <p>View frontend company categories</p>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ url('/suppliers') }}" class="admin-action-card">
                                    <i class="fas fa-boxes"></i>
                                    <h4>Supplier Categories</h4>
                                    <p>View frontend supplier categories</p>
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('profile') }}" class="admin-action-card">
                                    <i class="fas fa-user-cog"></i>
                                    <h4>Profile</h4>
                                    <p>Update account details</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.querySelector('.sidebar-overlay');
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }
</script>
@endpush
