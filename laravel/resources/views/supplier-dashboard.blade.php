@extends("maker.layouts.app")

@section("contentheader_title")
    {{'Supplier Profile'}}
@endsection

@section("main-content")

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
                    <p><span class="badge bg-primary">{{ auth()->user()->type ?? 'Supplier' }}</span></p>
                </div>

                <div class="col-md-4">
                    <strong>Status:</strong>
                    <p>{{ (auth()->user()->is_active ?? true) ? 'Active' : 'Inactive' }}</p>
                </div>
            </div>

            {{-- Supplier Profile Info --}}
            @if(auth()->user() && auth()->user()->supplierProfile)
                <div class="row">
                    <div class="col-md-4">
                        <strong>Phone:</strong>
                        <p>{{ auth()->user()->supplierProfile->phone ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Contact Person:</strong>
                        <p>{{ auth()->user()->supplierProfile->contact_person ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Supplier Category:</strong>
                        <p>{{ auth()->user()->supplierProfile->category->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Description:</strong>
                        <p>{{ auth()->user()->supplierProfile->description ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Services:</strong>
                        <p>{{ auth()->user()->supplierProfile->services ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <strong>Opening Time:</strong>
                        <p>{{ auth()->user()->supplierProfile->opening_time ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Closing Time:</strong>
                        <p>{{ auth()->user()->supplierProfile->closing_time ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>City:</strong>
                        <p>{{ auth()->user()->supplierProfile->city ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <strong>Pincode:</strong>
                        <p>{{ auth()->user()->supplierProfile->pincode ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Address:</strong>
                        <p>{{ auth()->user()->supplierProfile->address ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Terms Accepted:</strong>
                        <p>{{ auth()->user()->supplierProfile->terms_accepted ? 'Yes' : 'No' }}</p>
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <strong>Supplier Profile:</strong> Not completed yet. Please update your profile information.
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

    <!-- Supplier Quick Actions -->
    <div class="box">
        <div class="box-header text-center">
            <h2 class="section-title">SUPPLIER ACTIONS</h2>
        </div>
        <div class="box-body">
            <div class="row text-center">
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-box-seam" style="font-size: 3rem;"></i>
                        </div>
                        <p>Manage Products</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-cart-check" style="font-size: 3rem;"></i>
                        </div>
                        <p>View Orders</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-person-gear" style="font-size: 3rem;"></i>
                        </div>
                        <p>Profile Settings</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-graph-up" style="font-size: 3rem;"></i>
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
@endsection
