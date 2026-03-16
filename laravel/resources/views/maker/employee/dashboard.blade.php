@extends("hr.layouts.app")

@section("contentheader_title")
    {{'Student Profile'}}
@endsection

@section("main-content")

    @include("hr.message")

    <!-- Bootstrap Icons (Free) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Profile Section -->
    <div class="box">
       {{-- <div class="box-header">
            <h3 class="box-title">Student Profile</h3>
        </div>--}}

        <div class="box-body">

            {{-- Profile Photo --}}
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="col-md-12 text-center">

                        @php
                            $photo = $student->photo
                                ? asset('storage/'.$student->photo)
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
                    <p>{{ $student->student_name }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Username:</strong>
                    <p>{{ $student->username }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Email:</strong>
                    <p>{{ $student->email }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong>Mobile:</strong>
                    <p>{{ $student->mobile }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Gender:</strong>
                    <p>{{ ucfirst($student->gender) }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Date of Birth:</strong>
                    <p>{{ $student->dob ? $student->dob->format('d M Y') : '' }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong>Course:</strong>
                    <p>{{ $student->course }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Qualification:</strong>
                    <p>{{ $student->qualification }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Experience:</strong>
                    <p>{{ $student->experience }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong>City:</strong>
                    <p>{{ $student->city }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Nationality:</strong>
                    <p>{{ $student->nationality }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Marital Status:</strong>
                    <p>{{ $student->marital_status }}</p>
                </div>
            </div>

            {{-- Resume Link --}}
            <div class="row">
                <div class="col-md-12 text-center">
                    @if($student->resume)
                        <a href="{{ asset('storage/'.$student->resume) }}" target="_blank" class="btn btn-primary">
                            View CV / Resume
                        </a>
                    @endif
                </div>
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
                    <div class="col-md-2 col-sm-4 col-xs-6 col-md-offset-3">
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
            padding: 20px 10px;
            margin-bottom: 20px;
            background: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-decoration: none;
            border-color: #3c8dbc;
        }

        .dashboard-card:hover .icon-box i {
            color: #3c8dbc;
        }

        .icon-box {
            margin-bottom: 10px;
        }

        .icon-box i {
            color: #555;
            transition: color 0.3s;
        }

        .dashboard-card p {
            font-size: 14px;
            font-weight: 600;
            margin: 0;
            line-height: 1.4;
        }
    </style>
@endsection