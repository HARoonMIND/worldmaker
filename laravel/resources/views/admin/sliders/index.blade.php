@extends('layouts.app')

@section('title', 'Manage Sliders - Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('la-assets/css/admin-slider.css') }}">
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
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Manage Sliders</h3>
                    <a href="{{ route('sliders.create') }}" class="btn btn-primary btn-sm pull-right">
                        <i class="fa fa-plus"></i> Add New Slider
                    </a>
                </div>
                <div class="box-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fa fa-check"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    @if($sliders->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa fa-image fa-3x text-muted mb-3"></i>
                            <h4>No slider images found</h4>
                            <p class="text-muted">Click "Add New Slider" to create your first slider image.</p>
                            <a href="{{ route('sliders.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Add New Slider
                            </a>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> Drag and drop slider items to reorder them.
                        </div>
                        
                        <div id="sortable-container">
                            @foreach($sliders as $slider)
                                <div class="slider-item" data-id="{{ $slider->id }}">
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            @if($slider->image_path)
                                                <img src="{{ asset($slider->image_path) }}" 
                                                     alt="{{ $slider->title }}" 
                                                     class="slider-image">
                                            @else
                                                <div class="slider-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <h5>{{ $slider->title }}</h5>
                                            <p class="text-muted mb-1">{{ \Illuminate\Support\Str::limit($slider->caption, 100) }}</p>
                                            @if($slider->link_url)
                                                <small class="text-info">
                                                    <i class="fa fa-link"></i> {{ $slider->link_url }}
                                                </small>
                                            @endif
                                        </div>
                                        <div class="col-md-4">
                                            <div class="slider-actions justify-content-end">
                                                <span class="status-badge {{ $slider->is_enabled ? 'status-active' : 'status-inactive' }}">
                                                    {{ $slider->is_enabled ? 'Active' : 'Inactive' }}
                                                </span>
                                                
                                                <button type="button" 
                                                        class="btn btn-sm btn-warning toggle-status"
                                                        data-id="{{ $slider->id }}"
                                                        title="{{ $slider->is_enabled ? 'Disable' : 'Enable' }}">
                                                    <i class="fa fa-{{ $slider->is_enabled ? 'eye-slash' : 'eye' }}"></i>
                                                </button>
                                                
                                                <a href="{{ route('sliders.edit', $slider->id) }}" 
                                                   class="btn btn-sm btn-info"
                                                   title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger delete-slider"
                                                        data-id="{{ $slider->id }}"
                                                        title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                
                                                <i class="fa fa-bars text-muted ml-2" style="cursor: move;"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            </div>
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
</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sortable
    const sortableContainer = document.getElementById('sortable-container');
    if (sortableContainer) {
        new Sortable(sortableContainer, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            dragClass: 'dragging',
            onEnd: function(evt) {
                const order = Array.from(sortableContainer.children).map(item => item.dataset.id);
                
                fetch('/admin/sliders/update-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ order: order })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-success';
                        alert.innerHTML = '<i class="fa fa-check"></i> Slider order updated successfully.';
                        document.querySelector('.box-body').insertBefore(alert, document.querySelector('.box-body').firstChild);
                        
                        setTimeout(() => alert.remove(), 3000);
                    }
                })
                .catch(error => {
                    console.error('Error updating order:', error);
                });
            }
        });
    }
    
    // Toggle status
    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            
            fetch(`/admin/sliders/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error toggling status:', error);
            });
        });
    });
    
    // Delete slider
    document.querySelectorAll('.delete-slider').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this slider image?')) {
                const id = this.dataset.id;
                
                // Create form and submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/sliders/${id}`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
});
</script>
@endpush