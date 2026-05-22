@extends("maker.layouts.app")

@section("contentheader_title")
    Student Categories
@endsection

@section("main-content")
    <div class="row">
        <div class="col-md-12">
            <div class="section-title">STUDENTS</div>
            
            @if($categories->count() > 0)
                <div class="row">
                    @foreach($categories as $category)
                        <div class="col-md-2 col-sm-4 col-xs-6">
                            <a href="{{ url('/admin/students/category/' . urlencode($category)) }}" class="dashboard-card">
                                <div class="icon-box">
                                    <i class="bi bi-mortarboard"></i>
                                </div>
                                <p class="card-name">{{ $category }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No student categories found.
                </div>
            @endif

            <div class="back-button-container">
                <a href="{{ url('/admin-dashboard') }}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
.section-title {
    text-align: center;
    font-size: 24px;
    font-weight: 600;
    color: #3c8dbc;
    margin: 0 0 40px 0;
    letter-spacing: 1px;
}

.dashboard-card {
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
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-color: #3c8dbc;
    color: #3c8dbc;
}

.icon-box {
    width: 80px;
    height: 80px;
    margin: 0 auto 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.dashboard-card:hover .icon-box {
    background: linear-gradient(135deg, #3c8dbc 0%, #2c3e50 100%);
}

.icon-box i {
    font-size: 32px;
    color: white;
}

.card-name {
    font-size: 14px;
    font-weight: 600;
    margin: 0;
    line-height: 1.4;
}

.back-button-container {
    text-align: center;
    margin-top: 40px;
}

.btn-default {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #6c757d;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-default:hover {
    background: #e9ecef;
    color: #495057;
    text-decoration: none;
}
</style>
@endsection
