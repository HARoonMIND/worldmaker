@extends("maker.layouts.app")

@section("contentheader_title")
    Student Categories
@endsection

@push('styles')
<style>
.sc-page {
    padding: 10px 5px;
}
.sc-title {
    text-align: center;
    font-size: 22px;
    font-weight: 700;
    color: #3c8dbc;
    letter-spacing: 1px;
    margin: 10px 0 35px 0;
    text-transform: uppercase;
}
.sc-cards-row {
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    margin: 0 -10px;
}
.sc-card-wrap {
    padding: 0 10px;
    margin-bottom: 22px;
    width: 160px;
}
.sc-card {
    display: block;
    background: #fff;
    border: 2px solid #eef2f5;
    border-radius: 10px;
    padding: 24px 14px 18px;
    text-align: center;
    color: #2c3e50;
    text-decoration: none;
    -webkit-transition: all 0.25s ease;
    transition: all 0.25s ease;
    height: 100%;
}
.sc-card:hover,
.sc-card:focus {
    -webkit-transform: translateY(-5px);
    transform: translateY(-5px);
    -webkit-box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    border-color: #3c8dbc;
    color: #3c8dbc;
    text-decoration: none;
}
.sc-icon-box {
    width: 70px;
    height: 70px;
    margin: 0 auto 14px;
    background: -webkit-linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    -webkit-transition: background 0.25s ease;
    transition: background 0.25s ease;
}
.sc-card:hover .sc-icon-box {
    background: -webkit-linear-gradient(135deg, #3c8dbc 0%, #2c3e50 100%);
    background: linear-gradient(135deg, #3c8dbc 0%, #2c3e50 100%);
}
.sc-icon-box i {
    font-size: 28px;
    color: #fff;
}
.sc-card-name {
    font-size: 13px;
    font-weight: 600;
    margin: 0;
    line-height: 1.4;
    word-break: break-word;
}
.sc-back {
    text-align: center;
    margin-top: 30px;
}
@media (max-width: 480px) {
    .sc-card-wrap {
        width: 140px;
    }
}
</style>
@endpush

@section("main-content")
<div class="sc-page">

    <div class="sc-title">Students</div>

    @if($categories->count() > 0)
        <div class="sc-cards-row">
            @foreach($categories as $category)
                <div class="sc-card-wrap">
                    <a href="{{ url('/admin/students/category/' . urlencode($category)) }}" class="sc-card">
                        <div class="sc-icon-box">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <p class="sc-card-name">{{ $category }}</p>
                        <span style="display:inline-block;margin-top:8px;background:#3c8dbc;color:#fff;border-radius:12px;padding:2px 10px;font-size:12px;font-weight:600;">
                            {{ $categoryCounts[$category] ?? 0 }} Students
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="alert alert-info text-center">
                    <i class="fa fa-info-circle"></i> No student categories found.
                </div>
            </div>
        </div>
    @endif

    <div class="sc-back">
        <a href="{{ url('/admin-dashboard') }}" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

</div>
@endsection
