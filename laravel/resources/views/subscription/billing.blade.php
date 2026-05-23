@extends('layouts.app')

@section('title', 'Billing History - WorldMakers.in')

@push('styles')
<style>
    /* AdminLTE Box Styles */
    .box {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        border: none;
    }
    
    .box-header {
        background: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 1px solid #e9ecef;
        border-radius: 8px 8px 0 0;
    }
    
    .box-header.with-border {
        border-bottom: 1px solid #e9ecef;
    }
    
    .box-body {
        padding: 20px;
    }
    
    /* Small box styles */
    .small-box {
        border-radius: 8px;
        margin-bottom: 20px;
        display: block;
        position: relative;
        overflow: hidden;
    }
    
    .small-box .inner {
        padding: 15px;
    }
    
    .small-box h3 {
        font-size: 28px;
        font-weight: bold;
        margin: 0 0 5px 0;
        white-space: nowrap;
        padding: 0;
    }
    
    .small-box p {
        font-size: 15px;
        margin: 0;
    }
    
    .small-box .icon {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 40px;
        opacity: 0.3;
    }
    
    .bg-aqua { background: #00c0ef !important; color: #fff !important; }
    .bg-green { background: #00a65a !important; color: #fff !important; }
    .bg-yellow { background: #f39c12 !important; color: #fff !important; }
    .bg-red { background: #dd4b39 !important; color: #fff !important; }
    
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

    @include("maker.message")

    <!-- Bootstrap Icons (Free) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @php
        // Get user from appropriate guard
        $user = null;
        $guardName = 'web';
        
        if (Auth::guard('student')->check()) {
            $user = Auth::guard('student')->user();
            $guardName = 'student';
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            $user = auth()->user();
        }
        
        $userType = $user ? $user->type : 'student';
    @endphp

    @if($user)
    <!-- Page Header -->
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-file-invoice me-2"></i>Billing History</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8">
                    <h4>Transaction History</h4>
                    <p class="text-muted">View all your subscription payments and transactions</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ url('/subscription/my-plan') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-2"></i>Back to My Plan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-md-4">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3>₹{{ number_format($totalSpent, 0) }}</h3>
                    <p>Total Spent</p>
                </div>
                <div class="icon">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="small-box bg-aqua">
                <div class="inner">
                    <h3>{{ $completedOrders }}</h3>
                    <p>Completed Orders</p>
                </div>
                <div class="icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3>{{ $pendingOrders ?? 0 }}</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="icon">
                    <i class="bi bi-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Billing Table -->
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-receipt me-2"></i>Payment History</h3>
            <div class="box-tools pull-right">
                <button class="btn btn-sm btn-default" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
        </div>
        <div class="box-body">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Method</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>
                                    <strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $order->plan_name }}</span>
                                </td>
                                <td>
                                    <strong>₹{{ number_format($order->amount, 2) }}</strong>
                                </td>
                                <td>
                                    @if($order->status == 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($order->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Failed</span>
                                    @endif
                                </td>
                                <td>
                                    <i class="bi bi-credit-card"></i> {{ $order->payment_method ?? 'PayU' }}
                                </td>
                                <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-info" onclick="viewOrderDetails({{ $order->id }})">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        @if($order->status == 'completed')
                                            <button class="btn btn-sm btn-success" onclick="downloadInvoice({{ $order->id }})">
                                                <i class="bi bi-download"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="row">
                    <div class="col-sm-5">
                        <div class="dataTables_info">
                            Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} entries
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="dataTables_paginate paging_simple_numbers">
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle me-2"></i>
                    <h4>No Billing History</h4>
                    <p>You haven't made any subscription purchases yet.</p>
                    <a href="{{ url('/subscription') }}" class="btn btn-primary">
                        <i class="bi bi-star me-2"></i>View Subscription Plans
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Order Details</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="orderDetailsContent">
                    <!-- Content will be loaded via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i> User information not available. Please log in.
    </div>
    @endif

            </div>
        </div>
    </div>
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

function viewOrderDetails(orderId) {
    // In a real application, this would fetch order details via AJAX
    // For now, we'll show a simple message
    const content = `
        <div class="text-center">
            <i class="bi bi-info-circle" style="font-size: 48px; color: #3c8dbc;"></i>
            <h4>Order #${String(orderId).padStart(6, '0')}</h4>
            <p>Order details would be loaded here in a full implementation.</p>
            <p>This would include payment information, transaction ID, and detailed breakdown.</p>
        </div>
    `;
    
    document.getElementById('orderDetailsContent').innerHTML = content;
    $('#orderDetailsModal').modal('show');
}

function downloadInvoice(orderId) {
    // In a real application, this would generate and download a PDF invoice
    alert('Invoice download would be initiated for order #' + String(orderId).padStart(6, '0') + '. This feature would generate a PDF invoice in a full implementation.');
}
</script>
@endpush
