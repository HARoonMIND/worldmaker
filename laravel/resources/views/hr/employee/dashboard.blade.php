@extends("hr.layouts.app")

@section("contentheader_title")
    {{'My Profile'}}
@endsection

@section("main-content")

    @include("hr.message")
    <!-- Font Awesome 4.7 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
          integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <!-- Profile Section -->
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Employee Profile</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Employee Id:</strong>
                        <p>{{$employee->emp_code}}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Name:</strong>
                        <p>{{$employee->name}}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Email:</strong>
                        <p>{{$employee->email}}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Job Title:</strong>
                        <p>{{$employee->job_title}}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Hiring Date:</strong>
                        <p>{{$employee->date_hire}}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Work Location:</strong>
                        <p>{{$employee->work_location}}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Company/BU:</strong>
                        <p>{{$employee->company_bu}}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="profile-item">
                        <strong>Department:</strong>
                        <p>{{$employee->department}}</p>
                    </div>
                </div>
                @if($manager)
                    <div class="col-md-4">
                        <div class="profile-item">
                            <strong>Manager:</strong>
                            <p>{{$manager}}</p>
                        </div>
                    </div>
                @endif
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
                            <i class="fa fa-building fa-3x"></i>
                        </div>
                        <p>Other<br>Companies</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-hard-hat fa-3x"></i>
                        </div>
                        <p>Contractors</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-hammer fa-3x"></i>
                        </div>
                        <p>Builders</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-clipboard-check fa-3x"></i>
                        </div>
                        <p>Valuers</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-pencil-ruler fa-3x"></i>
                        </div>
                        <p>Designers &<br>Planners</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-file-invoice-dollar fa-3x"></i>
                        </div>
                        <p>Tender</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6 col-md-offset-3">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-handshake fa-3x"></i>
                        </div>
                        <p>Property<br>Dealers</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-recycle fa-3x"></i>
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
                            <i class="fa fa-tools fa-3x"></i>
                        </div>
                        <p>Machinery /<br>Tools</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-th fa-3x"></i>
                        </div>
                        <p>Tiles</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-wrench fa-3x"></i>
                        </div>
                        <p>Plumbing<br>Accessories</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-tint fa-3x"></i>
                        </div>
                        <p>Water Tank<br>& Pipes</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-plug fa-3x"></i>
                        </div>
                        <p>Electric<br>Fitting</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-tv fa-3x"></i>
                        </div>
                        <p>Electronics</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-cubes fa-3x"></i>
                        </div>
                        <p>Building<br>Materials</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-window-maximize fa-3x"></i>
                        </div>
                        <p>Shuttering</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-paint-brush fa-3x"></i>
                        </div>
                        <p>Paints</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-couch fa-3x"></i>
                        </div>
                        <p>Furnitures</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-utensils fa-3x"></i>
                        </div>
                        <p>Kitchen<br>Accessories</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-leaf fa-3x"></i>
                        </div>
                        <p>Interior<br>(objects)</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-gem fa-3x"></i>
                        </div>
                        <p>Marble/Stone</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-seedling fa-3x"></i>
                        </div>
                        <p>Gardening</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-lightbulb fa-3x"></i>
                        </div>
                        <p>Fancy Light</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-door-open fa-3x"></i>
                        </div>
                        <p>Gate/grills</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-square fa-3x"></i>
                        </div>
                        <p>Carpets/Foam</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-tent fa-3x"></i>
                        </div>
                        <p>Tin/Fibers</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-bars fa-3x"></i>
                        </div>
                        <p>Ceiling/POP</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-cut fa-3x"></i>
                        </div>
                        <p>Curtain /<br>Door / Win...</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-fire fa-3x"></i>
                        </div>
                        <p>Gas<br>accessorie</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-mobile-alt fa-3x"></i>
                        </div>
                        <p>Glass<br>accessorie</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-solar-panel fa-3x"></i>
                        </div>
                        <p>Solar<br>light/tank</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-industry fa-3x"></i>
                        </div>
                        <p>Iron/Steel</p>
                    </a>
                </div>
            </div>
            <div class="row text-center" style="margin-top: 20px;">
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-image fa-3x"></i>
                        </div>
                        <p>Wallpapers</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-door-closed fa-3x"></i>
                        </div>
                        <p>Door /<br>Windows</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-water fa-3x"></i>
                        </div>
                        <p>Water Pump</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-shield-alt fa-3x"></i>
                        </div>
                        <p>Security<br>accessories</p>
                    </a>
                </div>
                <div class="col-md-2 col-sm-4 col-xs-6 col-md-offset-3">
                    <a href="#" class="dashboard-card">
                        <div class="icon-box">
                            <i class="fa fa-recycle fa-3x"></i>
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

        .icon-box {
            margin-bottom: 10px;
        }

        .icon-box i {
            color: #333;
        }

        .dashboard-card p {
            font-size: 14px;
            font-weight: 600;
            margin: 0;
            line-height: 1.4;
        }
    </style>
@endsection