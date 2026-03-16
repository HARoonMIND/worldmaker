@extends("hr.layouts.app")

@section("contentheader_title")
    Supplier Categories
@endsection

@section("main-content")
    <div class="suppliers-container">
        <h1 class="suppliers-title">SUPPLIERS</h1>
        
        @if($categories->count() > 0)
            <div class="categories-grid">
                @foreach($categories as $category)
                    <div class="category-card-item">
                        <div class="category-card-icon">
                            <i class="bi {{ $category->icon ?? 'bi-box' }}" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="category-card-name">{{ $category->name }}</h4>
                        <a href="{{ url('/suppliers/category/' . $category->id) }}" class="category-card-link">
                            View Suppliers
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
@endsection

@section('styles')
<style>
.suppliers-container {
    padding: 40px 20px;
    background: #f8f9fa;
    min-height: 100vh;
}

.suppliers-title {
    text-align: center;
    font-size: 36px;
    font-weight: 600;
    color: #5a8fa3;
    margin: 0 0 50px 0;
    letter-spacing: 2px;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
    max-width: 1400px;
    margin-left: auto;
    margin-right: auto;
}

.category-card-item {
    background: white;
    border: 2px solid #e8e8e8;
    border-radius: 12px;
    padding: 30px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 200px;
}

.category-card-item:hover {
    border-color: #74b0c1;
    box-shadow: 0 4px 12px rgba(116, 176, 193, 0.2);
    transform: translateY(-3px);
}

.category-card-icon {
    margin-bottom: 15px;
    color: #5a8fa3;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
}

.category-card-name {
    margin: 10px 0;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.category-card-link {
    display: none;
}

.category-card-item:hover .category-card-link {
    display: inline-block;
    padding: 8px 16px;
    background: #74b0c1;
    color: white;
    border-radius: 4px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    transition: background 0.3s ease;
}

.category-card-item:hover .category-card-link:hover {
    background: #5a8fa3;
}

.back-button-container {
    text-align: center;
    margin-top: 30px;
}

.back-button-container .btn {
    background: white;
    border: 2px solid #e8e8e8;
    color: #333;
    padding: 10px 20px;
    border-radius: 4px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.back-button-container .btn:hover {
    border-color: #74b0c1;
    color: #74b0c1;
}

@media (max-width: 768px) {
    .categories-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }

    .suppliers-title {
        font-size: 28px;
    }
}
</style>
@endsection
