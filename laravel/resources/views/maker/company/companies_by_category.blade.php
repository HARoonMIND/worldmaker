@extends("hr.layouts.app")

@section("contentheader_title")
    {{ $category->name ?? 'Companies' }}
@endsection

@section("main-content")
    <div class="companies-container">
        <h1 class="companies-title">{{ $category->name ?? 'COMPANIES' }}</h1>
        
        @if($companies->count() > 0)
            <div class="companies-grid">
                @foreach($companies as $company)
                    <div class="company-card-item">
                        <div class="company-card-logo">
                            <img decoding="async" src="{{ $company['logo'] ?? asset('la-assets/img/company.png') }}"
                                 onerror="this.src='{{ asset('la-assets/img/company.png') }}'"
                                 alt="{{ $company['name'] ?? 'Company' }}">
                        </div>
                        <h4 class="company-card-name">{{ $company['name'] ?? 'Company Name' }}</h4>
                        <a href="javascript:void(0)" class="company-card-link" onclick="viewCompanyDetails('{{ addslashes($company['name'] ?? '') }}')">
                            View Details
                        </a>
                    </div>
                @endforeach
            </div>
            
            @if($companies->hasPages())
                <div class="pagination-wrapper">
                    {{ $companies->links() }}
                </div>
            @endif
        @else
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> No companies found in this category.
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
.companies-container {
    padding: 40px 20px;
    background: #f8f9fa;
    min-height: 100vh;
}

.companies-title {
    text-align: center;
    font-size: 36px;
    font-weight: 600;
    color: #5a8fa3;
    margin: 0 0 50px 0;
    letter-spacing: 2px;
}

.companies-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
    max-width: 1400px;
    margin-left: auto;
    margin-right: auto;
}

.company-card-item {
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

.company-card-item:hover {
    border-color: #74b0c1;
    box-shadow: 0 4px 12px rgba(116, 176, 193, 0.2);
    transform: translateY(-3px);
}

.company-card-logo {
    width: 60px;
    height: 60px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #f5f5f5;
    overflow: hidden;
}

.company-card-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 5px;
}

.company-card-name {
    margin: 10px 0;
    font-size: 14px;
    font-weight: 600;
    color: #333;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.company-card-link {
    display: none;
}

.company-card-item:hover .company-card-link {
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

.company-card-item:hover .company-card-link:hover {
    background: #5a8fa3;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin: 30px 0;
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

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
    text-align: center;
    background-color: #d9edf7;
    border-color: #bce8f1;
    color: #31708f;
}

@media (max-width: 768px) {
    .companies-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }

    .companies-title {
        font-size: 28px;
    }

    .company-card-item {
        min-height: 200px;
    }
}
</style>
@endsection
