@extends('layouts.app')

@section('title', 'Suppliers by Category - WorldMakers.in')

@push('styles')
<style>
    /* Sidebar styles for frontend layout */
    .main-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        background: #222d32;
        min-height: 100vh;
    }
    
    .sidebar {
        padding-top: 20px;
    }
    
    .sidebar-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .sidebar-menu > li {
        position: relative;
        margin: 0;
        padding: 0;
    }
    
    .sidebar-menu > li > a {
        padding: 12px 15px 12px 15px;
        display: block;
        color: #b8c7ce;
        text-decoration: none;
        border-left: 3px solid transparent;
    }
    
    .sidebar-menu > li > a:hover,
    .sidebar-menu > li.active > a {
        color: #fff;
        background: #1e282c;
        border-left-color: #3c8dbc;
    }
    
    .sidebar-menu > li > a > i {
        width: 20px;
        margin-right: 10px;
    }
    
    .sidebar-menu > li.header {
        padding: 10px 15px 10px 15px;
        background: #1a2226;
        color: #4b646f;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }
    
    /* Supplier card styles */
    .profile-header {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 30px;
        text-align: center;
    }
    
    .profile-header h3 {
        margin: 0 0 10px 0;
        font-size: 28px;
        font-weight: 600;
    }
    
    .profile-header p {
        margin: 0;
        opacity: 0.9;
    }
    
    .suppliers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .supplier-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #e9ecef;
    }
    
    .supplier-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .supplier-icon-box {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    
    .supplier-icon-box i {
        color: white;
        font-size: 24px;
    }
    
    .supplier-name {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin: 0 0 15px 0;
    }
    
    .supplier-info {
        margin-bottom: 20px;
    }
    
    .supplier-email {
        color: #666;
        font-size: 14px;
        margin-bottom: 10px;
    }
    
    .supplier-hours {
        display: flex;
        justify-content: space-around;
        background: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
    }
    
    .time-info {
        text-align: center;
        font-size: 13px;
        color: #666;
    }
    
    .time-info small {
        display: block;
        color: #999;
        margin-top: 2px;
    }
    
    .btn-view-profile {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        transition: opacity 0.3s ease;
        font-size: 14px;
    }
    
    .btn-view-profile:hover {
        color: white;
        opacity: 0.9;
        text-decoration: none;
    }
    
    .pagination-wrapper {
        text-align: center;
        margin-top: 30px;
    }
    
    /* Mobile sidebar toggle */
    .mobile-sidebar-toggle {
        display: none;
        position: fixed;
        top: 70px;
        left: 10px;
        z-index: 1000;
        background: #3c8dbc;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 5px;
    }
    
    @media (max-width: 767px) {
        .mobile-sidebar-toggle {
            display: block;
        }
        
        .main-sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100vh;
            z-index: 999;
            transition: left 0.3s ease;
        }
        
        .main-sidebar.show {
            left: 0;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 998;
            display: none;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
        
        .suppliers-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <!-- Mobile Sidebar Toggle -->
    <button class="mobile-sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-none d-md-block">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Mobile Sidebar -->
            <div class="main-sidebar d-md-none" id="mobileSidebar">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
<div class="container-fluid">
    <!-- Profile Section -->
    <div class="row">
            <div class="col-md-12">
                <div class="profile-header">
                    <h3>{{ $category->name ?? 'Suppliers' }}</h3>
                    <p class="text-muted">Suppliers in {{ $category->name ?? 'this category' }}</p>
                </div>
            </div>
        </div>

        <!-- Suppliers Grid View -->
        @if(isset($category) && isset($suppliers) && $suppliers->count() > 0)
            <div class="suppliers-grid">
                @foreach($suppliers as $supplier)
                    <div class="supplier-card">
                        <div class="supplier-icon-box">
                            <i class="fa fa-truck"></i>
                        </div>
                        <h4 class="supplier-name">{{ $supplier->name }}</h4>
                        <div class="supplier-info">
                            <p class="supplier-email">
                                <i class="fa fa-envelope" style="margin-right: 5px;"></i>{{ $supplier->email ?: 'N/A' }}
                            </p>
                            <div class="supplier-hours">
                                <span class="time-info">{{ $supplier->opening_time ?: '08:00 AM' }}<br><small>Opening</small></span>
                                <span class="time-info">{{ $supplier->closing_time ?: '08:00 AM' }}<br><small>Closing</small></span>
                            </div>
                        </div>
                        <a href="javascript:void(0)" class="btn btn-view-profile" onclick="viewSupplierProfile({{ $supplier->id }}, '{{ addslashes($supplier->name) }}')">
                            View Profile
                        </a>
                    </div>
                @endforeach
            </div>
            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $suppliers->links() }}
            </div>
        @else
            <div class="alert alert-info">
                No suppliers found in this category.
            </div>
        @endif

        <a href="{{ url('/suppliers') }}" class="btn btn-default back-btn">
            <i class="fa fa-arrow-left"></i> Back to Categories
        </a>
    </div>

<style>
    .profile-header {
        background: linear-gradient(135deg, #74b0c1 0%, #5a8fa3 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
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

    .suppliers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
        margin: 20px 0 30px 0;
    }

    .supplier-card {
        background: white;
        border: 2px solid #e8e8e8;
        border-radius: 12px;
        padding: 25px 15px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 300px;
        cursor: pointer;
    }

    .supplier-card:hover {
        transform: translateY(-5px);
        border-color: #74b0c1;
        box-shadow: 0 4px 16px rgba(116, 176, 193, 0.2);
    }

    .supplier-card:hover .supplier-icon-box {
        background: linear-gradient(135deg, #74b0c1 0%, #5a8fa3 100%);
    }

    .supplier-card:hover .supplier-icon-box i {
        color: white;
    }

    .supplier-icon-box {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        background: #f5f5f5;
        transition: all 0.3s ease;
    }

    .supplier-icon-box i {
        color: #5a8fa3;
        transition: color 0.3s ease;
        font-size: 2rem;
    }

    .supplier-name {
        font-size: 15px;
        font-weight: 600;
        color: #333;
        margin: 0 0 15px 0;
        line-height: 1.4;
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .supplier-info {
        width: 100%;
        margin-bottom: 15px;
        flex-grow: 1;
    }

    .supplier-email {
        color: #5a8fa3;
        font-size: 11px;
        margin: 0 0 10px 0;
        word-break: break-word;
    }

    .supplier-hours {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin: 10px 0;
    }

    .time-info {
        background: #f5f5f5;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
        color: #333;
    }

    .time-info small {
        display: block;
        color: #999;
        font-size: 10px;
        font-weight: 400;
        margin-top: 2px;
    }

    .btn-view-profile {
        display: inline-block;
        padding: 8px 16px;
        background: #74b0c1;
        color: white;
        border-radius: 4px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-view-profile:hover {
        background: #5a8fa3;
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
    }

    .back-btn:hover {
        border-color: #74b0c1;
        color: #74b0c1;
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
    }

    .alert-info {
        background-color: #d9edf7;
        border-color: #bce8f1;
        color: #31708f;
    }

    .alert-warning {
        background-color: #fcf8e3;
        border-color: #faebcc;
        color: #8a6d3b;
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

    .supplier-modal {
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

    .supplier-modal.active {
        display: block;
    }

    .modal-header {
        background: linear-gradient(135deg, #74b0c1 0%, #5a8fa3 100%);
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 8px 8px 0 0;
    }

    .modal-header h2 {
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

    @media (max-width: 768px) {
        .suppliers-grid {
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
        }

        .supplier-modal {
            width: 95%;
        }
    }
</style>

<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>

<!-- Supplier Profile Modal -->
<div id="supplierModal" class="supplier-modal">
    <div class="modal-header">
        <h2 id="modalSupplierName">Supplier Details</h2>
        <button class="modal-close" onclick="closeSupplierModal()">×</button>
    </div>
    <div class="modal-body" id="modalContent">
        <!-- Content will be loaded here -->
    </div>
</div>

<script>
function viewSupplierProfile(supplierId, supplierName) {
    // Show backdrop and modal
    document.getElementById('modalBackdrop').classList.add('active');
    document.getElementById('supplierModal').classList.add('active');
    
    // Update modal header
    document.getElementById('modalSupplierName').textContent = supplierName;
    
    // Fetch supplier details via API
    fetch('{{ url('/api/suppliers') }}/' + supplierId)
        .then(response => response.json())
        .then(data => {
            const contentHTML = `
                <div class="modal-field">
                    <label>Company Name</label>
                    <p>${data.name || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>Email Address</label>
                    <p>${data.email || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>Telephone</label>
                    <p>${data.telephone || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>Mobile</label>
                    <p>${data.mobile || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>Address</label>
                    <p>${data.address || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>City</label>
                    <p>${data.city || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>ZIP Code</label>
                    <p>${data.pin || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>Website</label>
                    <p><a href="https://${data.website}" target="_blank">${data.website || 'N/A'}</a></p>
                </div>
                <div class="modal-field">
                    <label>Opening Time</label>
                    <p>${data.opening_time || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>Closing Time</label>
                    <p>${data.closing_time || 'N/A'}</p>
                </div>
                <div class="modal-field">
                    <label>Overview</label>
                    <p>${data.overview || 'No overview available'}</p>
                </div>
            `;
            document.getElementById('modalContent').innerHTML = contentHTML;
        })
        .catch(error => {
            console.error('Error fetching supplier details:', error);
            document.getElementById('modalContent').innerHTML = '<p style="color: red;">Error loading supplier details</p>';
        });
}

function closeSupplierModal() {
    document.getElementById('modalBackdrop').classList.remove('active');
    document.getElementById('supplierModal').classList.remove('active');
}

// Close modal when clicking backdrop
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('modalBackdrop').addEventListener('click', closeSupplierModal);
});
</script>
@endsection

@push('scripts')
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

// Close sidebar when clicking outside
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const toggle = document.querySelector('.mobile-sidebar-toggle');
    
    if (!sidebar.contains(event.target) && !toggle.contains(event.target) && sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }
});
</script>
@endpush
    
            </div>
        </div>
    </div>
