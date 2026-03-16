@extends("hr.layouts.app")

@section("contentheader_title")
    Supplier Categories
@endsection

@section("main-content")
    <div class="row">
        <div class="col-md-12">
            <div class="section-title">SUPPLIERS</div>
            
            @if($categories->count() > 0)
                <div class="row">
                    @foreach($categories as $category)
                        <div class="col-md-2 col-sm-4 col-xs-6">
                            <a href="{{ url('/suppliers/category/' . $category->id) }}" class="dashboard-card">
                                <div class="icon-box">
                                    <i class="bi {{ $category->icon ?? 'bi-box' }}"></i>
                                </div>
                                <p class="card-name">{{ $category->name }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No supplier categories found.
                </div>
            @endif

            <div class="back-button-container">
                <a href="{{ url('/hr/employee/dashboard') }}" class="btn btn-default">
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
    padding: 30px 15px;
    background: white;
    border: 2px solid #e8e8e8;
    border-radius: 12px;
    min-height: 180px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    color: inherit;
    margin-bottom: 30px;
}

.dashboard-card:hover {
    border-color: #74b0c1;
    box-shadow: 0 4px 12px rgba(116, 176, 193, 0.2);
    transform: translateY(-5px);
}

.icon-box {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #f5f5f5;
    color: #5a8fa3;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.dashboard-card:hover .icon-box {
    background: linear-gradient(135deg, #74b0c1 0%, #5a8fa3 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(116, 176, 193, 0.3);
}

.card-name {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin: 0;
    line-height: 1.4;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.back-button-container {
    text-align: center;
    margin-top: 30px;
    clear: both;
}

.back-button-container .btn {
    background: white;
    border: 2px solid #e8e8e8;
    color: #333;
    padding: 10px 20px;
    border-radius: 4px;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.back-button-container .btn:hover {
    border-color: #74b0c1;
    color: #74b0c1;
}

@media (max-width: 768px) {
    .section-title {
        font-size: 20px;
    }

    .dashboard-card {
        min-height: 150px;
        padding: 20px 10px;
    }

    .icon-box {
        width: 60px;
        height: 60px;
        font-size: 28px;
    }

    .card-name {
        font-size: 12px;
    }
}
</style>
@endsection
