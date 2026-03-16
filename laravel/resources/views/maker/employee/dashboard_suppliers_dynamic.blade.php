@extends('maker.layouts.app')

@section('title', 'Employee Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Profile Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="profile-header">
                    <h3>Welcome, {{ auth()->guard('student')->user()->name }}!</h3>
                    <p class="text-muted">Employee Dashboard</p>
                </div>
            </div>
        </div>

        <!-- Companies Section -->
    <div class="box">
        <div class="box-header text-center">
            <h2 class="section-title">COMPANIES</h2>
        </div>
        <div class="box-body">
            @php
                $categories = \App\Http\Controllers\Maker\CompanyController::getCategoriesForDashboard();
            @endphp

            <div class="row text-center">
                @foreach($categories as $index => $category)
                    @if($index < 6)
                        <div class="col-md-2 col-sm-4 col-xs-6">
                            <a href="{{ url('/companies/category/' . $category->id) }}" class="dashboard-card">
                                <div class="icon-box">
                                    <i class="bi {{ $category->icon }}" style="font-size: 3rem;"></i>
                                </div>
                                <p>{{ $category->name }}</p>
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                @if($categories->count() > 6)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/companies/category/' . $categories[6]->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $categories[6]->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $categories[6]->name }}</p>
                        </a>
                    </div>
                @endif
                @if($categories->count() > 7)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/companies/category/' . $categories[7]->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $categories[7]->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $categories[7]->name }}</p>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <!-- Suppliers Section -->
    <div class="box">
        <div class="box-header text-center">
            <h2 class="section-title">SUPPLIERS</h2>
        </div>
        <div class="box-body">
            @php
                $supplierCategories = \App\Http\Controllers\Maker\SupplierController::getCategoriesForDashboard();
            @endphp

            <div class="row text-center">
                @foreach($supplierCategories as $index => $category)
                    @if($index < 6)
                        <div class="col-md-2 col-sm-4 col-xs-6">
                            <a href="{{ url('/suppliers/category/' . $category->id) }}" class="dashboard-card">
                                <div class="icon-box">
                                    <i class="bi {{ $category->icon }}" style="font-size: 3rem;"></i>
                                </div>
                                <p>{{ $category->name }}</p>
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                @if($supplierCategories->count() > 6)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/suppliers/category/' . $supplierCategories[6]->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $supplierCategories[6]->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $supplierCategories[6]->name }}</p>
                        </a>
                    </div>
                @endif
                @if($supplierCategories->count() > 7)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/suppliers/category/' . $supplierCategories[7]->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $supplierCategories[7]->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $supplierCategories[7]->name }}</p>
                        </a>
                    </div>
                @endif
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

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }

        .dashboard-card {
            display: block;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            margin-bottom: 15px;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            text-decoration: none;
            color: inherit;
        }

        .icon-box {
            margin-bottom: 15px;
            color: #667eea;
        }

        .dashboard-card p {
            margin: 0;
            font-weight: 500;
            font-size: 14px;
        }

        .section-title {
            color: #333;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .box {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .box-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }

        .box-body {
            padding: 20px;
        }
    </style>
    </div>
</div>
@endsection
