@extends("layouts.app")

@section('title', 'Suppliers - WorldMakers.in')

@section("content")
<div class="suppliers-page">
    <section class="suppliers-hero">
        <div class="container">
            <h1>Suppliers</h1>
            <p>Find trusted material, machinery and construction suppliers by category</p>
        </div>
    </section>

    <section class="supplier-category-section">
        <div class="container">
            <div class="section-title">
                <h2>Browse Suppliers By Category</h2>
                <p>Select a category to view available suppliers</p>
            </div>

            @if($categories->count() > 0)
                <div class="supplier-category-grid">
                    @foreach($categories as $category)
                        @php
                            $icons = [
                                'Tiles' => 'fa-th-large',
                                'Marble' => 'fa-gem',
                                'Machinery' => 'fa-cogs',
                                'Tools' => 'fa-tools',
                                'Cement' => 'fa-cubes',
                                'Electric' => 'fa-bolt',
                                'Sanitary' => 'fa-shower',
                                'Kitchen' => 'fa-utensils',
                                'Furniture' => 'fa-couch',
                                'Glass' => 'fa-square',
                                'Iron' => 'fa-industry',
                                'Steel' => 'fa-industry',
                                'Security' => 'fa-shield-alt',
                            ];
                            $iconClass = 'fa-boxes';
                            foreach ($icons as $keyword => $icon) {
                                if (stripos($category->name, $keyword) !== false) {
                                    $iconClass = $icon;
                                    break;
                                }
                            }
                        @endphp
                        <a href="{{ url('/suppliers/category/' . $category->id) }}" class="supplier-category-card">
                            <div class="icon-box">
                                <i class="fas {{ $iconClass }}"></i>
                            </div>
                            <h3>{{ $category->name }}</h3>
                            @if(!empty($category->description))
                                <p>{{ \Illuminate\Support\Str::limit($category->description, 80) }}</p>
                            @else
                                <p>View suppliers in this category</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No supplier categories found.
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .suppliers-page {
        background: #f8f9fa;
        margin-top: -1.5rem;
        min-height: 100vh;
    }

    .suppliers-hero {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 90px 0;
        text-align: center;
    }

    .suppliers-hero h1 {
        font-size: 46px;
        font-weight: 700;
        margin: 0 0 15px;
    }

    .suppliers-hero p {
        font-size: 18px;
        margin: 0;
        color: rgba(255, 255, 255, 0.9);
    }

    .supplier-category-section {
        padding: 70px 0;
    }

    .section-title {
        text-align: center;
        margin-bottom: 45px;
    }

    .section-title h2 {
        color: #2c3e50;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .section-title p {
        color: #7f8c8d;
        font-size: 16px;
        margin: 0;
    }

    .supplier-category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 24px;
    }

    .supplier-category-card {
        background: white;
        border: 2px solid #e8e8e8;
        border-radius: 12px;
        padding: 34px 18px;
        text-align: center;
        text-decoration: none;
        color: #333;
        min-height: 225px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .supplier-category-card:hover {
        transform: translateY(-6px);
        border-color: #00b19e;
        box-shadow: 0 8px 24px rgba(0, 177, 158, 0.16);
        color: #333;
        text-decoration: none;
    }

    .icon-box {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: rgba(54, 139, 162, 0.1);
        color: #368ba2;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 18px;
        transition: all 0.3s ease;
    }

    .supplier-category-card:hover .icon-box {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
    }

    .supplier-category-card h3 {
        color: #2c3e50;
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 10px;
        line-height: 1.35;
    }

    .supplier-category-card p {
        color: #7f8c8d;
        font-size: 13px;
        line-height: 1.45;
        margin: 0;
    }

    @media (max-width: 768px) {
        .suppliers-hero {
            padding: 65px 15px;
        }

        .suppliers-hero h1 {
            font-size: 34px;
        }

        .section-title h2 {
            font-size: 28px;
        }

        .supplier-category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .supplier-category-card {
            min-height: 190px;
            padding: 24px 12px;
        }
    }

    @media (max-width: 480px) {
        .supplier-category-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
