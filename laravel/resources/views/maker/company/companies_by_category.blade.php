@extends("layouts.app")

@section('title', ($category->name ?? 'Companies') . ' - WorldMakers.in')

@section("content")
<div class="company-category-page">
    <!-- Profile Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="profile-header">
                <h3>{{ $category->name ?? 'Companies' }}</h3>
                <p class="text-muted">Companies in {{ $category->name ?? 'this category' }}</p>
            </div>
        </div>
    </div>

    <!-- Companies Grid View -->
    @if($companies->count() > 0)
        <div class="company-search-row">
            <div class="company-search-box">
                <input type="text" placeholder="Search by City?">
                <button type="button"><i class="fa fa-search"></i></button>
            </div>
        </div>
        <div class="companies-grid">
            @foreach($companies as $company)
                <div class="company-card">
                    <div class="company-icon-box">
                        <img src="{{ asset('la-assets/img/logo.png') }}"
                             onerror="this.src='{{ asset('la-assets/img/logo.png') }}'"
                             alt="{{ $company['name'] ?? 'Company' }}"
                             style="width: 50px; height: 50px; object-fit: contain;">
                    </div>
                    <div class="company-card-content">
                        <h4 class="company-name">{{ $company['name'] }}</h4>
                        <div class="company-info">
                            <p class="company-email">
                                <i class="fa fa-envelope"></i>{{ $company['email'] ?? 'N/A' }}
                            </p>
                            <p class="company-website">
                                <i class="fa fa-globe"></i>{{ $company['website'] ?? 'N/A' }}
                            </p>
                            <div class="company-timings">
                                <span>{{ $company['opening_time'] ?? '10:00 AM' }}<small>Opening Time</small></span>
                                <span>{{ $company['closing_time'] ?? '10:00 AM' }}<small>Closing Time</small></span>
                            </div>
                        </div>
                        <a href="javascript:void(0)" class="btn btn-view-profile" onclick="viewCompanyDetails('{{ addslashes($company['name'] ?? '') }}')">
                            View Company
                        </a>
                    </div>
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

    <a href="{{ url('/companies') }}" class="btn btn-default back-btn">
        <i class="fa fa-arrow-left"></i> Back to Companies
    </a>
</div>

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 70px 30px;
        border-radius: 0;
        margin-bottom: 0;
        text-align: center;
    }

    .profile-header h3 {
        margin: 0 0 8px 0;
        font-size: 28px;
    }

    .profile-header .text-muted {
        color: rgba(255, 255, 255, 0.85) !important;
        margin: 0;
        font-size: 14px;
        font-weight: 400;
    }

    .company-category-page {
        background: #f8f9fa;
        padding-bottom: 60px;
        margin-top: -1.5rem;
    }

    .company-category-page > .companies-grid,
    .company-category-page > .company-search-row,
    .company-category-page > .alert,
    .company-category-page > .pagination-wrapper {
        max-width: 1140px;
        margin-left: auto;
        margin-right: auto;
    }

    .company-search-row {
        display: flex;
        justify-content: flex-end;
        padding: 35px 15px 10px;
    }

    .company-search-box {
        width: 280px;
        height: 42px;
        background: #368ba2;
        border-radius: 24px;
        display: flex;
        align-items: center;
        padding: 0 14px;
        box-shadow: 0 8px 20px rgba(54, 139, 162, 0.2);
    }

    .company-search-box input {
        flex: 1;
        background: transparent;
        border: 0;
        outline: 0;
        color: #fff;
        font-size: 12px;
    }

    .company-search-box input::placeholder {
        color: rgba(255, 255, 255, 0.9);
    }

    .company-search-box button {
        background: transparent;
        border: 0;
        color: #fff;
        font-size: 13px;
        padding: 0;
    }

    .companies-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 30px;
        margin-top: 15px;
        margin-bottom: 30px;
        padding: 0 15px;
    }

    .company-card {
        background: white;
        border: 0;
        border-radius: 8px;
        padding: 26px 35px 22px 95px;
        color: #333;
        transition: all 0.3s ease;
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: flex-start;
        min-height: 160px;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .company-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 58px;
        height: 58px;
        background: #79b9c8;
        border-bottom-left-radius: 58px;
    }

    .company-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 16px rgba(0, 177, 158, 0.2);
    }

    .company-card:hover .company-icon-box {
        background: transparent;
    }

    .company-icon-box {
        width: 54px;
        height: 54px;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0;
        background: transparent;
        transition: all 0.3s ease;
        position: absolute;
        left: 28px;
        top: 30px;
    }

    .company-name {
        font-size: 20px;
        font-weight: 600;
        color: #2b8ea7;
        margin: 0 0 6px 0;
        line-height: 1.4;
    }

    .company-info {
        width: 100%;
        margin-bottom: 8px;
    }

    .company-email,
    .company-website {
        color: #368ba2;
        font-size: 11px;
        margin: 0 0 4px;
        word-break: break-word;
    }

    .company-email i,
    .company-website i {
        margin-right: 6px;
        width: 12px;
    }

    .company-timings {
        display: flex;
        gap: 8px;
        margin: 8px 0;
    }

    .company-timings span {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 48px;
        min-height: 28px;
        border: 1px solid #2b8ea7;
        border-radius: 4px;
        color: #2b8ea7;
        font-size: 8px;
        line-height: 1.1;
        padding: 3px 5px;
    }

    .company-timings small {
        display: block;
        font-size: 6px;
        color: #2b8ea7;
    }

    .btn-view-profile {
        display: inline-block;
        padding: 4px 10px;
        background: #fff;
        color: #2b8ea7;
        border-radius: 4px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid #2b8ea7;
        cursor: pointer;
    }

    .btn-view-profile:hover {
        background: #2b8ea7;
        color: white;
        text-decoration: none;
    }

    .back-btn {
        margin-top: 20px;
        background: white;
        border: 2px solid #e8e8e8;
        color: #333;
        padding: 10px 20px;
        border-radius: 4px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        margin-left: calc((100% - 1140px) / 2 + 15px);
    }

    .back-btn:hover {
        border-color: #00b19e;
        color: #00b19e;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin: 30px 0;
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
        .company-search-row {
            justify-content: center;
        }

        .company-search-box {
            width: 100%;
        }

        .companies-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .company-card {
            min-height: 160px;
            padding: 24px 20px 20px 88px;
        }

        .company-icon-box {
            left: 22px;
            top: 28px;
        }

        .company-name {
            font-size: 17px;
        }

        .back-btn {
            margin-left: 15px;
        }
    }

    /* Modal Styles */
    .modal-backdrop {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }

    .modal-backdrop.active {
        display: block;
    }

    .company-modal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        z-index: 1000;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .company-modal.active {
        display: block;
    }

    .company-modal .modal-header {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 8px 8px 0 0;
    }

    .company-modal .modal-header h2 {
        margin: 0;
        font-size: 20px;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close:hover {
        opacity: 0.8;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-field {
        margin-bottom: 15px;
    }

    .modal-field label {
        font-weight: 600;
        color: #333;
        display: block;
        margin-bottom: 5px;
    }

    .modal-field p {
        margin: 0;
        color: #666;
    }

    .modal-field a {
        color: #0066cc;
        text-decoration: none;
    }

    .modal-field a:hover {
        text-decoration: underline;
    }
</style>
@endpush

<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>

<!-- Company Details Modal -->
<div id="companyModal" class="company-modal">
    <div class="modal-header">
        <h2 id="modalCompanyName">Company Details</h2>
        <button class="modal-close" onclick="closeCompanyModal()">×</button>
    </div>
    <div class="modal-body" id="modalContent">
        <!-- Content will be loaded here -->
    </div>
</div>

@endsection

@push('scripts')
<script>
function viewCompanyDetails(companyName) {
    // Show backdrop and modal
    document.getElementById('modalBackdrop').classList.add('active');
    document.getElementById('companyModal').classList.add('active');
    
    // Update modal header
    document.getElementById('modalCompanyName').textContent = companyName;
    
    // Display mock company details
    const contentHTML = `
        <div class="modal-field">
            <label>Company Name</label>
            <p>${companyName || 'N/A'}</p>
        </div>
        <div class="modal-field">
            <label>Email Address</label>
            <p>info@sample.com</p>
        </div>
        <div class="modal-field">
            <label>Telephone</label>
            <p>1234567890</p>
        </div>
        <div class="modal-field">
            <label>Mobile</label>
            <p>9876543210</p>
        </div>
        <div class="modal-field">
            <label>Address</label>
            <p>Sample Address</p>
        </div>
        <div class="modal-field">
            <label>City</label>
            <p>Sample City</p>
        </div>
        <div class="modal-field">
            <label>ZIP Code</label>
            <p>12345</p>
        </div>
        <div class="modal-field">
            <label>Website</label>
            <p><a href="https://www.sample.com" target="_blank">www.sample.com</a></p>
        </div>
        <div class="modal-field">
            <label>Opening Time</label>
            <p>9:00 AM</p>
        </div>
        <div class="modal-field">
            <label>Closing Time</label>
            <p>6:00 PM</p>
        </div>
        <div class="modal-field">
            <label>Overview</label>
            <p>Sample company overview text here.</p>
        </div>
    `;
    document.getElementById('modalContent').innerHTML = contentHTML;
}

function closeCompanyModal() {
    document.getElementById('modalBackdrop').classList.remove('active');
    document.getElementById('companyModal').classList.remove('active');
}

// Close modal when clicking backdrop
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('modalBackdrop').addEventListener('click', closeCompanyModal);
});
</script>
@endpush
