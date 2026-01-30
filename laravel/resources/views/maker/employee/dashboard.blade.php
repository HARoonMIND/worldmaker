@extends("hr.layouts.app")

@section("contentheader_title")
    {{'My Profile'}}
@endsection

@section("main-content")

    @include("hr.message")

    <!-- Bootstrap Icons (Free) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Profile Section -->
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Student Profile</h3>
        </div>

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
            <div class="row text-center">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-buildings" style="font-size: 3rem;"></i>
                        </div>
                        <p>Other<br>Companies</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-person-badge" style="font-size: 3rem;"></i>
                        </div>
                        <p>Contractors</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-hammer" style="font-size: 3rem;"></i>
                        </div>
                        <p>Builders</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-clipboard-check" style="font-size: 3rem;"></i>
                        </div>
                        <p>Valuers</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-pencil-square" style="font-size: 3rem;"></i>
                        </div>
                        <p>Designers &<br>Planners</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
                        </div>
                        <p>Tender</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6 col-md-offset-3">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-house-door" style="font-size: 3rem;"></i>
                        </div>
                        <p>Property<br>Dealers</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-three-dots" style="font-size: 3rem;"></i>
                        </div>
                        <p>Other</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Suppliers Section -->
    <div class="box">
        <div class="box-header text-center">
            <h2 class="section-title">SUPPLIERS</h2>
        </div>
        <div class="box-body">
            <div class="row text-center">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-tools" style="font-size: 3rem;"></i>
                        </div>
                        <p>Machinery /<br>Tools</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-grid-3x3" style="font-size: 3rem;"></i>
                        </div>
                        <p>Tiles</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-wrench" style="font-size: 3rem;"></i>
                        </div>
                        <p>Plumbing<br>Accessories</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-droplet" style="font-size: 3rem;"></i>
                        </div>
                        <p>Water Tank<br>& Pipes</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-plug" style="font-size: 3rem;"></i>
                        </div>
                        <p>Electric<br>Fitting</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-tv" style="font-size: 3rem;"></i>
                        </div>
                        <p>Electronics</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-bricks" style="font-size: 3rem;"></i>
                        </div>
                        <p>Building<br>Materials</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-window" style="font-size: 3rem;"></i>
                        </div>
                        <p>Shuttering</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-paint-bucket" style="font-size: 3rem;"></i>
                        </div>
                        <p>Paints</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-chair" style="font-size: 3rem;"></i>
                        </div>
                        <p>Furnitures</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-cup-straw" style="font-size: 3rem;"></i>
                        </div>
                        <p>Kitchen<br>Accessories</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-flower1" style="font-size: 3rem;"></i>
                        </div>
                        <p>Interior<br>(objects)</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-gem" style="font-size: 3rem;"></i>
                        </div>
                        <p>Marble/Stone</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-tree" style="font-size: 3rem;"></i>
                        </div>
                        <p>Gardening</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-lightbulb" style="font-size: 3rem;"></i>
                        </div>
                        <p>Fancy Light</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-door-open" style="font-size: 3rem;"></i>
                        </div>
                        <p>Gate/grills</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-square-fill" style="font-size: 3rem;"></i>
                        </div>
                        <p>Carpets/Foam</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-house" style="font-size: 3rem;"></i>
                        </div>
                        <p>Tin/Fibers</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-layers" style="font-size: 3rem;"></i>
                        </div>
                        <p>Ceiling/POP</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-scissors" style="font-size: 3rem;"></i>
                        </div>
                        <p>Curtain /<br>Door / Win...</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-fire" style="font-size: 3rem;"></i>
                        </div>
                        <p>Gas<br>accessorie</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-phone" style="font-size: 3rem;"></i>
                        </div>
                        <p>Glass<br>accessorie</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-brightness-high" style="font-size: 3rem;"></i>
                        </div>
                        <p>Solar<br>light/tank</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-building" style="font-size: 3rem;"></i>
                        </div>
                        <p>Iron/Steel</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-image" style="font-size: 3rem;"></i>
                        </div>
                        <p>Wallpapers</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-door-closed" style="font-size: 3rem;"></i>
                        </div>
                        <p>Door /<br>Windows</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-water" style="font-size: 3rem;"></i>
                        </div>
                        <p>Water Pump</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-shield-check" style="font-size: 3rem;"></i>
                        </div>
                        <p>Security<br>accessories</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6 col-md-offset-3">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-grid" style="font-size: 3rem;"></i>
                        </div>
                        <p>Others</p>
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