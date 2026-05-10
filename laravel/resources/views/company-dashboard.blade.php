@extends('layouts.app')

@section('title', 'Company Dashboard - WorldMakers.in')

@push('styles')
<style>
    /* Sidebar styles for frontend layout */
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
        padding: 12px 15px 12px 15px;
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
        padding: 10px 15px 10px 15px;
        background: #1a2226;
        color: #4b646f;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }
    
    /* Override box styles for better frontend integration */
    .box {
        background: white;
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
    
    /* Mobile sidebar toggle */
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
    <!-- Mobile Sidebar Toggle -->
    <button class="mobile-sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-none d-md-block">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Mobile Sidebar -->
            <div class="main-sidebar d-md-none" id="mobileSidebar">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">

    @include("maker.message")

    <!-- Bootstrap Icons (Free) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Profile Section -->
    <div class="box">
        <div class="box-body">

            {{-- Profile Photo --}}
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="col-md-12 text-center">

                        @php
                            $user = auth()->user();
                            $photo = ($user && $user->photo)
                                ? asset('storage/'.$user->photo)
                                : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                        @endphp

                        <img src="{{ $photo }}"
                             style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #ddd;">
                        <br><br>

                    </div>
                    <br><br>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong>Name:</strong>
                    <p>{{ auth()->user()->name ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Username:</strong>
                    <p>{{ auth()->user()->username ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Email:</strong>
                    <p>{{ auth()->user()->email ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong>Mobile:</strong>
                    <p>{{ auth()->user()->phone ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Account Type:</strong>
                    <p><span class="badge bg-success">{{ auth()->user()->type ?? 'Company' }}</span></p>
                </div>

                <div class="col-md-4">
                    <strong>Status:</strong>
                    <p>{{ (auth()->user()->is_active ?? true) ? 'Active' : 'Inactive' }}</p>
                </div>
            </div>

            {{-- Company Profile Info --}}
            @if(auth()->user() && auth()->user()->companyProfile)
                <div class="row">
                    <div class="col-md-4">
                        <strong>Company Type:</strong>
                        <p>{{ auth()->user()->companyProfile->company_type ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Company Name:</strong>
                        <p>{{ auth()->user()->companyProfile->company_name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Company Status:</strong>
                        <p>{{ auth()->user()->companyProfile->is_active ? 'Active' : 'Inactive' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <strong>Age of Company:</strong>
                        <p>{{ auth()->user()->companyProfile->age_of_company ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Number of Members:</strong>
                        <p>{{ auth()->user()->companyProfile->number_of_members ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Telephone:</strong>
                        <p>{{ auth()->user()->companyProfile->telephone ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Mobile:</strong>
                        <p>{{ auth()->user()->companyProfile->mobile ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <strong>Fax:</strong>
                        <p>{{ auth()->user()->companyProfile->fax ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Opening Time:</strong>
                        <p>{{ auth()->user()->companyProfile->opening_time ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Closing Time:</strong>
                        <p>{{ auth()->user()->companyProfile->closing_time ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Working Days:</strong>
                        <p>{{ auth()->user()->companyProfile->working_days_from ?? 'N/A' }} - {{ auth()->user()->companyProfile->working_days_to ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Website:</strong>
                        <p><a href="{{ auth()->user()->companyProfile->website ?? '#' }}" target="_blank">{{ auth()->user()->companyProfile->website ?? 'N/A' }}</a></p>
                    </div>
                    <div class="col-md-3">
                        <strong>City:</strong>
                        <p>{{ auth()->user()->companyProfile->city ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Pincode:</strong>
                        <p>{{ auth()->user()->companyProfile->pincode ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Address:</strong>
                        <p>{{ auth()->user()->companyProfile->address ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Overview:</strong>
                        <p>{{ auth()->user()->companyProfile->overview ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Terms Accepted:</strong>
                        <p>{{ auth()->user()->companyProfile->terms_accepted ? 'Yes' : 'No' }}</p>
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <strong>Company Profile:</strong> Not completed yet. Please update your profile information.
                </div>
            @endif

        </div>
    </div>

    <!-- Companies Section -->
    <div class="box">
        <div class="box-header text-center" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="section-title" style="flex: 1; margin: 0;">COMPANIES</h2>
            <a href="{{ url('/companies') }}" class="btn btn-sm btn-primary" style="background: #74b0c1; border: none;">
                <i class="fa fa-arrow-right"></i> View All
            </a>
        </div>
        <div class="box-body">
            @php
                $categories = \App\Http\Controllers\Maker\CompanyController::getCategoriesForDashboard();
            @endphp

            <div class="row text-center">
                @foreach($categories as $index => $category)

                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/companies/category/' . $category->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $category->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $category->name }}</p>
                        </a>
                    </div>

                @endforeach
            </div>

        </div>
    </div>

    <!-- Suppliers Section -->
    <div class="box">
        <div class="box-header text-center" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="section-title" style="flex: 1; margin: 0;">SUPPLIERS</h2>
            <a href="{{ url('/suppliers') }}" class="btn btn-sm btn-primary" style="background: #74b0c1; border: none;">
                <i class="fa fa-arrow-right"></i> View All
            </a>
        </div>
        <div class="box-body">
            @php
                $supplierCategories = \App\Http\Controllers\Maker\SupplierController::getCategoriesForDashboard();
            @endphp

            <div class="row text-center">
                @foreach($supplierCategories as $category)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/suppliers/category/' . $category->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $category->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $category->name }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Company Quick Actions -->
    <div class="box">
        <div class="box-header text-center">
            <h2 class="section-title">COMPANY ACTIONS</h2>
        </div>
        <div class="box-body">
            <div class="row text-center">
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-briefcase" style="font-size: 3rem;"></i>
                        </div>
                        <p>Post Jobs</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-people" style="font-size: 3rem;"></i>
                        </div>
                        <p>Manage Candidates</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-building" style="font-size: 3rem;"></i>
                        </div>
                        <p>Company Profile</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-file-text" style="font-size: 3rem;"></i>
                        </div>
                        <p>Reports</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .profile-item {
            padding: 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }

        .profile-item strong {
            display: block;
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .profile-item p {
            margin: 0;
            color: #333;
            font-size: 15px;
            font-weight: 500;
        }

        .section-title {
            color: #3c8dbc;
            font-weight: 600;
            margin: 20px 0;
        }

        .dashboard-card {
            display: block;
            padding: 30px 15px;
            margin-bottom: 20px;
            background: white;
            border: 2px solid #e8e8e8;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            min-height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            border-color: #74b0c1;
            box-shadow: 0 4px 16px rgba(116, 176, 193, 0.2);
            text-decoration: none;
        }

        .dashboard-card:hover .icon-box {
            background: linear-gradient(135deg, #74b0c1 0%, #5a8fa3 100%);
        }

        .dashboard-card:hover .icon-box i {
            color: white;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            background: #f5f5f5;
            transition: all 0.3s ease;
        }

        .icon-box i {
            color: #5a8fa3;
            transition: color 0.3s ease;
            font-size: 2rem;
        }

        .dashboard-card p {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
            line-height: 1.5;
            color: #333;
            text-align: center;
        }
    </style>
@push('scripts')
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

// Close sidebar when clicking outside
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const toggle = document.querySelector('.mobile-sidebar-toggle');
    
    if (!sidebar.contains(event.target) && !toggle.contains(event.target) && sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }
});
</script>
@endpush
    
            </div>
        </div>
    </div>
@endsection
