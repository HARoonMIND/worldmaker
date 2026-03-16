@extends("hr.layouts.app")

@section("contentheader_title")
    Supplier Categories
@endsection

@section("main-content")
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Supplier Categories</h3>
                    <a href="{{ url('/hr/employee/dashboard') }}" class="btn btn-default btn-sm pull-right">
                        <i class="fa fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
                <div class="box-body">
                    @if($categories->count() > 0)
                        <div class="row">
                            @foreach($categories as $category)
                                <div class="col-md-3 col-sm-4 col-xs-6">
                                    <div class="category-card">
                                        <div class="icon-box">
                                            <i class="bi {{ $category->icon }}" style="font-size: 3rem;"></i>
                                        </div>
                                        <h4>{{ $category->name }}</h4>
                                        <a href="{{ url('/suppliers/category/' . $category->id) }}" class="btn btn-primary btn-sm">
                                            View Suppliers
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> No supplier categories found.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
.category-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    padding: 20px;
    text-align: center;
    transition: transform 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-card .icon-box {
    margin-bottom: 15px;
    color: #007cba;
}

.category-card h4 {
    margin: 0 0 15px 0;
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

.category-card .btn-primary {
    background: #007cba;
    border: none;
    border-radius: 4px;
    padding: 8px 16px;
    transition: background 0.3s ease;
}

.category-card .btn-primary:hover {
    background: #005a87;
}
</style>
@endsection
